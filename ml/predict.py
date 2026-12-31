"""Prediction entrypoint invoked by Laravel via stdin/stdout JSON.

Never fabricates predictions: if the trained model artifact does not exist,
returns a structured JSON status `model_not_ready`.
"""

from __future__ import annotations

import json
import sys
from pathlib import Path

DEFAULT_MODEL_PATH = Path(__file__).resolve().parent / "artifacts" / "model.joblib"


def emit(payload: dict, exit_code: int = 0) -> None:
    sys.stdout.write(json.dumps(payload, ensure_ascii=False))
    sys.stdout.flush()
    sys.exit(exit_code)


def main() -> None:
    model_path = Path(sys.argv[1]) if len(sys.argv) > 1 else DEFAULT_MODEL_PATH

    if not model_path.exists():
        emit(
            {
                "status": "model_not_ready",
                "message": "Model Machine Learning belum dilatih. Silakan latih model terlebih dahulu menggunakan dataset asli (ml/train.py).",
            },
            exit_code=0,
        )

    try:
        import joblib
        from preprocess import prepare_features_dataframe
    except ImportError as exc:
        emit(
            {
                "status": "error",
                "message": f"Dependensi Python tidak lengkap: {exc}",
            },
            exit_code=1,
        )

    try:
        raw_input = sys.stdin.read()
        data = json.loads(raw_input)
        X = prepare_features_dataframe([data])
        loaded = joblib.load(model_path)
        estimator = loaded["model"] if isinstance(loaded, dict) and "model" in loaded else loaded
        class_mapping = loaded.get("class_mapping", {}) if isinstance(loaded, dict) else {}
        model_features = (
            loaded.get("feature_names")
            if isinstance(loaded, dict) and loaded.get("feature_names")
            else getattr(estimator, "feature_names_in_", None)
        )

        if model_features is not None:
            alias_map = {
                "Systolic BP": "SystolicBP",
                "Diastolic": "DiastolicBP",
                "Body Temp": "BodyTemp",
                "Heart Rate": "HeartRate",
            }
            target_columns = [str(col) for col in model_features]
            X = X.rename(columns={v: k for k, v in alias_map.items() if k in target_columns})[target_columns]

        label_norm = {"low": "Low Risk", "low risk": "Low Risk", "high": "High Risk", "high risk": "High Risk"}

        def format_label(raw_label):
            key = raw_label.item() if hasattr(raw_label, "item") else raw_label
            mapped = class_mapping.get(key, class_mapping.get(str(key), key))
            text = str(mapped).strip()
            return label_norm.get(text.lower(), text)

        prediction = format_label(estimator.predict(X)[0])

        probabilities = None
        if hasattr(estimator, "predict_proba"):
            probs = estimator.predict_proba(X)[0]
            classes = [format_label(c) for c in estimator.classes_]
            probabilities = {
                cls: round(float(prob) * 100.0, 2) for cls, prob in zip(classes, probs)
            }

        emit(
            {
                "status": "ok",
                "risk_level": prediction,
                "probabilities": probabilities,
            },
            exit_code=0,
        )
    except Exception as exc:
        emit(
            {
                "status": "error",
                "message": f"Gagal memproses prediksi: {exc}",
            },
            exit_code=1,
        )


if __name__ == "__main__":
    main()
