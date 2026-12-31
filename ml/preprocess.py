"""Preprocessing utilities for maternal pregnancy risk classification.

Separates feature validation, missing-value imputation, and scaling from
training and prediction so the exact same pipeline is reused everywhere.
"""

from __future__ import annotations

from typing import List, Tuple

import pandas as pd
from sklearn.compose import ColumnTransformer
from sklearn.impute import SimpleImputer
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import StandardScaler

NUMERIC_FEATURES: List[str] = [
    "Age",
    "SystolicBP",
    "DiastolicBP",
    "BS",
    "BodyTemp",
    "BMI",
    "HeartRate",
]

BINARY_FEATURES: List[str] = [
    "Previous Complications",
    "Preexisting Diabetes",
    "Gestational Diabetes",
    "Mental Health",
]

FEATURE_COLUMNS: List[str] = [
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

TARGET_COLUMN = "RiskLevel"
VALID_CLASSES = ("Low Risk", "High Risk")


def build_preprocessor() -> ColumnTransformer:
    """Create a ColumnTransformer for the 7 numeric and 4 binary features."""
    numeric_pipeline = Pipeline(
        steps=[
            ("imputer", SimpleImputer(strategy="median")),
            ("scaler", StandardScaler()),
        ]
    )

    binary_pipeline = Pipeline(
        steps=[
            ("imputer", SimpleImputer(strategy="most_frequent")),
        ]
    )

    return ColumnTransformer(
        transformers=[
            ("num", numeric_pipeline, NUMERIC_FEATURES),
            ("bin", binary_pipeline, BINARY_FEATURES),
        ],
        remainder="drop",
    )


def prepare_features_dataframe(records: list[dict]) -> pd.DataFrame:
    """Convert raw input dictionaries into an ordered DataFrame."""
    df = pd.DataFrame(records)
    missing = [col for col in FEATURE_COLUMNS if col not in df.columns]
    if missing:
        raise ValueError(f"Missing required feature columns: {', '.join(missing)}")

    ordered = df[FEATURE_COLUMNS].copy()
    for col in NUMERIC_FEATURES:
        ordered[col] = pd.to_numeric(ordered[col], errors="raise")
    for col in BINARY_FEATURES:
        ordered[col] = pd.to_numeric(ordered[col], errors="raise").astype(int)

    return ordered


def split_features_and_target(df: pd.DataFrame) -> Tuple[pd.DataFrame, pd.Series]:
    """Validate and split a training DataFrame into X and y."""
    if TARGET_COLUMN not in df.columns:
        raise ValueError(f"Target column '{TARGET_COLUMN}' not found in dataset.")

    X = prepare_features_dataframe(df[FEATURE_COLUMNS].to_dict(orient="records"))
    y = df[TARGET_COLUMN].astype(str).str.strip()

    invalid_labels = set(y.unique()) - set(VALID_CLASSES)
    if invalid_labels:
        raise ValueError(
            f"Unexpected target labels: {sorted(invalid_labels)}. Expected {VALID_CLASSES}."
        )

    return X, y
