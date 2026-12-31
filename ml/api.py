"""FastAPI REST API for maternal pregnancy risk classification.

Designed to load a pre-trained model exported from Google Colab (.joblib or .pkl)
without requiring changes to the Laravel frontend.

Run locally:
    uvicorn ml.api:app --host 127.0.0.1 --port 8001 --reload
"""

from __future__ import annotations

import os
import pickle
from pathlib import Path
from typing import Any, Dict, Optional

import joblib
import pandas as pd
from fastapi import FastAPI
from fastapi.responses import JSONResponse
from pydantic import BaseModel, ConfigDict, Field

ARTIFACTS_DIR = Path(__file__).resolve().parent / "artifacts"
DEFAULT_MODEL_CANDIDATES = [
    ARTIFACTS_DIR / "model.joblib",
    ARTIFACTS_DIR / "model.pkl",
    ARTIFACTS_DIR / "model.pickle",
]

FEATURE_COLUMNS = [
    "Age",
    "SystolicBP",
    "DiastolicBP",
    "BS",
    "BodyTemp",
    "BMI",
    "Previous Complications",
    "Preexisting Diabetes",
    "Gestational Diabetes",
    "Mental Health",
    "HeartRate",
]

FEATURE_ALIAS_TO_API = {
    "Age": "Age",
    "SystolicBP": "SystolicBP",
    "Systolic BP": "SystolicBP",
    "DiastolicBP": "DiastolicBP",
    "Diastolic": "DiastolicBP",
    "BS": "BS",
    "BodyTemp": "BodyTemp",
    "Body Temp": "BodyTemp",
    "BMI": "BMI",
    "Previous Complications": "Previous Complications",
    "Preexisting Diabetes": "Preexisting Diabetes",
    "Gestational Diabetes": "Gestational Diabetes",
    "Mental Health": "Mental Health",
    "HeartRate": "HeartRate",
    "Heart Rate": "HeartRate",
}

LABEL_NORMALIZATION = {
    "low": "Low Risk",
    "low risk": "Low Risk",
    "high": "High Risk",
    "high risk": "High Risk",
}


class PregnancyFeatures(BaseModel):
    model_config = ConfigDict(populate_by_name=True)

    age: float = Field(..., alias="Age", ge=10, le=65)
    systolic_bp: float = Field(..., alias="SystolicBP", ge=50, le=250)
    diastolic_bp: float = Field(..., alias="DiastolicBP", ge=30, le=160)
    bs: float = Field(..., alias="BS", ge=1, le=600)
    body_temp: float = Field(..., alias="BodyTemp", ge=90, le=110)
    bmi: float = Field(..., alias="BMI", ge=10, le=70)
    previous_complications: int = Field(..., alias="Previous Complications", ge=0, le=1)
    preexisting_diabetes: int = Field(..., alias="Preexisting Diabetes", ge=0, le=1)
    gestational_diabetes: int = Field(..., alias="Gestational Diabetes", ge=0, le=1)
    mental_health: int = Field(..., alias="Mental Health", ge=0, le=1)
    heart_rate: float = Field(..., alias="HeartRate", ge=30, le=220)


app = FastAPI(
    title="Maternal Pregnancy Risk API",
    description="FastAPI prediction endpoint for Colab-trained maternal risk models.",
    version="1.0.0",
)

_loaded_model: Any = None
_loaded_model_path: Optional[Path] = None


def resolve_model_path() -> Optional[Path]:
    env_path = os.getenv("ML_MODEL_PATH")
    if env_path:
        candidate = Path(env_path)
        return candidate if candidate.exists() else None

    for candidate in DEFAULT_MODEL_CANDIDATES:
        if candidate.exists():
            return candidate
    return None


def get_model() -> tuple[Any, Optional[Path]]:
    global _loaded_model, _loaded_model_path
    model_path = resolve_model_path()
    if model_path is None:
        _loaded_model = None
        _loaded_model_path = None
        return None, None

    if _loaded_model is not None and _loaded_model_path == model_path:
        return _loaded_model, _loaded_model_path

    if model_path.suffix.lower() in {".pkl", ".pickle"}:
        with model_path.open("rb") as fh:
            _loaded_model = pickle.load(fh)
    else:
        _loaded_model = joblib.load(model_path)

    _loaded_model_path = model_path
    return _loaded_model, _loaded_model_path


@app.get("/health")
def health_check() -> Dict[str, Any]:
    model, path = get_model()
    return {
        "status": "ok" if model is not None else "model_not_ready",
        "model_loaded": model is not None,
        "model_path": str(path) if path else None,
    }


@app.post("/predict")
def predict(features: PregnancyFeatures) -> JSONResponse:
    model, path = get_model()
    if model is None:
        return JSONResponse(
            status_code=503,
            content={
                "status": "model_not_ready",
                "message": "Model hasil training Google Colab belum tersedia di server API (ml/artifacts/model.joblib atau model.pkl).",
            },
        )

    row = {
        "Age": features.age,
        "SystolicBP": features.systolic_bp,
        "DiastolicBP": features.diastolic_bp,
        "BS": features.bs,
        "BodyTemp": features.body_temp,
        "BMI": features.bmi,
        "Previous Complications": features.previous_complications,
        "Preexisting Diabetes": features.preexisting_diabetes,
        "Gestational Diabetes": features.gestational_diabetes,
        "Mental Health": features.mental_health,
        "HeartRate": features.heart_rate,
    }
    X = pd.DataFrame([row], columns=FEATURE_COLUMNS)

    try:
        estimator = model["model"] if isinstance(model, dict) and "model" in model else model
        class_mapping = model.get("class_mapping", {}) if isinstance(model, dict) else {}
        model_features = (
            model.get("feature_names")
            if isinstance(model, dict) and model.get("feature_names")
            else getattr(estimator, "feature_names_in_", None)
        )

        if model_features is not None:
            target_columns = [str(col) for col in model_features]
            aligned_row = {
                col: row[FEATURE_ALIAS_TO_API.get(col, col)] for col in target_columns
            }
            X = pd.DataFrame([aligned_row], columns=target_columns)

        def format_label(raw_label: Any) -> str:
            key = raw_label.item() if hasattr(raw_label, "item") else raw_label
            mapped = class_mapping.get(key, class_mapping.get(str(key), key))
            text = str(mapped).strip()
            return LABEL_NORMALIZATION.get(text.lower(), text)

        raw_pred = estimator.predict(X)[0]
        risk_level = format_label(raw_pred)

        probabilities: Optional[Dict[str, float]] = None
        if hasattr(estimator, "predict_proba"):
            probs = estimator.predict_proba(X)[0]
            classes = [format_label(c) for c in estimator.classes_]
            probabilities = {
                cls: round(float(prob) * 100.0, 2) for cls, prob in zip(classes, probs)
            }

        return JSONResponse(
            status_code=200,
            content={
                "status": "ok",
                "risk_level": risk_level,
                "probabilities": probabilities,
                "model_file": path.name if path else None,
            },
        )
    except Exception as exc:
        return JSONResponse(
            status_code=500,
            content={
                "status": "error",
                "message": f"Gagal menjalankan prediksi pada model: {exc}",
            },
        )
