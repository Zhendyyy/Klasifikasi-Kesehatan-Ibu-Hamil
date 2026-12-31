"""Training entrypoint for the maternal pregnancy risk model.

Usage:
    python ml/train.py --data ml/data/dataset.csv --output ml/artifacts/model.joblib
"""

from __future__ import annotations

import argparse
from pathlib import Path

import joblib
import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import classification_report
from sklearn.model_selection import train_test_split
from sklearn.pipeline import Pipeline

from preprocess import build_preprocessor, split_features_and_target


def train_model(data_path: Path, output_path: Path, test_size: float = 0.2, seed: int = 42) -> None:
    """Load real dataset CSV, fit preprocessing + classifier, and save artifact."""
    if not data_path.exists():
        raise FileNotFoundError(f"Dataset file not found: {data_path}")

    df = pd.read_csv(data_path)
    X, y = split_features_and_target(df)

    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=test_size, random_state=seed, stratify=y
    )

    pipeline = Pipeline(
        steps=[
            ("preprocessor", build_preprocessor()),
            (
                "classifier",
                RandomForestClassifier(
                    n_estimators=200,
                    random_state=seed,
                    class_weight="balanced",
                ),
            ),
        ]
    )

    pipeline.fit(X_train, y_train)
    y_pred = pipeline.predict(X_test)

    print("Evaluation on held-out test split:")
    print(classification_report(y_test, y_pred, digits=4))

    output_path.parent.mkdir(parents=True, exist_ok=True)
    joblib.dump(pipeline, output_path)
    print(f"Model saved to: {output_path}")


def main() -> None:
    parser = argparse.ArgumentParser(description="Train maternal pregnancy risk model.")
    parser.add_argument("--data", type=Path, required=True, help="Path to CSV dataset.")
    parser.add_argument(
        "--output",
        type=Path,
        default=Path(__file__).resolve().parent / "artifacts" / "model.joblib",
        help="Output path for trained joblib pipeline.",
    )
    args = parser.parse_args()
    train_model(args.data, args.output)


if __name__ == "__main__":
    main()
