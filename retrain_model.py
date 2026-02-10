import pandas as pd
import numpy as np
import joblib
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestRegressor
from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import OneHotEncoder
from sklearn.pipeline import Pipeline
import os

# 1. Load data
data_path = "dataset/Student Bag Price Prediction Dataset.csv"
print(f"Loading data from {data_path}...")
df = pd.read_csv(data_path)

# 2. Define features and target
# Based on the CSV headers: Brand,Material,Size,Compartments,Laptop Compartment,Waterproof,Style,Color,Weight Capacity (kg),Price
X = df.drop('Price', axis=1)
y = df['Price']

# 3. Identify categorical and numerical columns
categorical_cols = ['Brand', 'Material', 'Size', 'Laptop Compartment', 'Waterproof', 'Style', 'Color']
numerical_cols = ['Compartments', 'Weight Capacity (kg)']

# 4. Create preprocessing and modeling pipeline
preprocessor = ColumnTransformer(
    transformers=[
        ('cat', OneHotEncoder(handle_unknown='ignore'), categorical_cols)
    ],
    remainder='passthrough'
)

pipeline = Pipeline(steps=[
    ('preprocessor', preprocessor),
    ('regressor', RandomForestRegressor(n_estimators=100, random_state=42))
])

# 5. Train model
print("Training model...")
pipeline.fit(X, y)

# 6. Save model
model_name = "best_bag_price_model.pkl"
print(f"Saving model to {model_name}...")
joblib.dump(pipeline, model_name)

print("SUCCESS: Model retrained and saved.")
