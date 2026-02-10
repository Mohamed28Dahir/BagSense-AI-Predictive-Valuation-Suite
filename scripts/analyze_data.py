import pandas as pd
import numpy as np
from sklearn.preprocessing import LabelEncoder
import matplotlib.pyplot as plt
import seaborn as sns

def analyze():
    # Load data
    try:
        df = pd.read_csv("dataset/Student Bag Price Prediction Dataset.csv")
    except FileNotFoundError:
        print("Dataset not found!")
        return

    print("Dataset Shape:", df.shape)
    print("\nColumns:", df.columns.tolist())

    # Encode categoricals for correlation analysis
    df_encoded = df.copy()
    label_encoders = {}
    for col in df_encoded.select_dtypes(include=['object']).columns:
        le = LabelEncoder()
        df_encoded[col] = le.fit_transform(df_encoded[col])
        label_encoders[col] = le

    # Calculate correlation with Price
    corr = df_encoded.corr()['Price'].sort_values(ascending=False)
    print("\nCorrelation with Price:")
    print(corr)

    # Check for constant values or near-zero variance
    print("\nFeature Variance:")
    print(df_encoded.var())

    # Scatter plot of Weight vs Price (just one example)
    plt.figure(figsize=(10, 6))
    sns.scatterplot(x=df['Weight Capacity (kg)'], y=df['Price'])
    plt.title('Weight vs Price')
    plt.savefig('weight_price_scatter.png')
    print("\nSaved scatter plot to weight_price_scatter.png")

if __name__ == "__main__":
    analyze()
