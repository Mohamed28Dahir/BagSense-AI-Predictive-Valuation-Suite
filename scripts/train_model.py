import pandas as pd
import numpy as np
import joblib
import os

from sklearn.model_selection import train_test_split
from sklearn.preprocessing import OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.metrics import mean_absolute_error, r2_score

from sklearn.linear_model import LinearRegression
from sklearn.tree import DecisionTreeRegressor
from sklearn.ensemble import RandomForestRegressor

def train_and_evaluate():
    print("Loading dataset...")
    # Load dataset
    base_dir = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    dataset_path = os.path.join(base_dir, "dataset", "Student Bag Price Prediction Dataset.csv")
    
    if not os.path.exists(dataset_path):
        print(f"Error: Dataset not found at {dataset_path}")
        return

    df = pd.read_csv(dataset_path)

    # Ensure target column is float
    df["Price"] = df["Price"].astype(float)

    # Cleaning: Remove outliers (Optional - maybe skip for synthetic data as it is clean)
    # But let's keep it to be safe, maybe loosen it?
    # For synthetic data, we generated it clean, so outliers removal might not be needed or could truncate valid ranges.
    # Let's comment unlikely outlier removal for now to trust the generation logic.
    # print("Cleaning data...")
    # numeric_cols = df.select_dtypes(include=np.number).columns
    # Q1 = df[numeric_cols].quantile(0.25)
    # Q3 = df[numeric_cols].quantile(0.75)
    # IQR = Q3 - Q1
    # df = df[~((df[numeric_cols] < (Q1 - 1.5 * IQR)) |
    #           (df[numeric_cols] > (Q3 + 1.5 * IQR))).any(axis=1)]

    # Split features and target
    X = df.drop("Price", axis=1)
    y = df["Price"]

    # Identify Column Types
    cat_cols = X.select_dtypes(include=["object"]).columns
    num_cols = X.select_dtypes(exclude=["object"]).columns

    # Preprocessing pipeline
    preprocessor = ColumnTransformer(
        transformers=[
            ("cat", OneHotEncoder(handle_unknown="ignore"), cat_cols),
            ("num", "passthrough", num_cols)
        ]
    )

    # Split dataset
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.2, random_state=42
    )

    # Define models
    models = {
        "Linear Regression": LinearRegression(),
        "Decision Tree": DecisionTreeRegressor(random_state=42),
        "Random Forest": RandomForestRegressor(n_estimators=100, random_state=42)
    }

    results = {}

    print("\nTraining Models on Synthetic Data...")
    print("=" * 30)

    for name, model in models.items():
        # Create pipeline
        pipeline = Pipeline(steps=[
            ("preprocessor", preprocessor),
            ("model", model)
        ])
        
        # Train
        pipeline.fit(X_train, y_train)
        
        # Predict
        y_pred = pipeline.predict(X_test)
        
        # Evaluate
        mae = mean_absolute_error(y_test, y_pred)
        r2 = r2_score(y_test, y_pred)
        
        results[name] = {"MAE": mae, "R2": r2, "Pipeline": pipeline}
        
        print(f"{name}:")
        print(f"  MAE: {mae:.2f}")
        print(f"  R² Score: {r2:.4f}\n")

    # Select Best Model
    best_model_name = max(results, key=lambda x: results[x]["R2"])
    best_pipeline = results[best_model_name]["Pipeline"]
    best_r2 = results[best_model_name]["R2"]
    
    print("=" * 30)
    print(f"BEST MODEL: {best_model_name}")
    print(f"R² Score: {best_r2:.4f}")
    
    # Save Model
    model_path = os.path.join(base_dir, "best_bag_price_model.pkl")
    joblib.dump(best_pipeline, model_path)
    print(f"\nModel saved to: {model_path}")

if __name__ == "__main__":
    train_and_evaluate()
