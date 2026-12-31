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
        pipeline = joblib.load(model_path)
        prediction = str(pipeline.predict(X)[0])

        probabilities = None
        if hasattr(pipeline, "predict_proba"):
            probs = pipeline.predict_proba(X)[0]
            classes = [str(c) for c in pipeline.classes_]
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
