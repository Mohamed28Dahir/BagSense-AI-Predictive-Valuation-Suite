import pandas as pd
import numpy as np
import random

def generate_data(num_samples=5000):
    brands = ['Adidas', 'Nike', 'Puma', 'Jansport', 'Under Armour']
    materials = ['Leather', 'Canvas', 'Nylon', 'Polyester']
    sizes = ['Small', 'Medium', 'Large']
    styles = ['Backpack', 'Messenger', 'Tote']
    binary = ['Yes', 'No']
    colors = ['Black', 'Blue', 'Red', 'Green', 'Gray', 'Pink']

    data = []

    for _ in range(num_samples):
        brand = random.choice(brands)
        material = random.choice(materials)
        size = random.choice(sizes)
        style = random.choice(styles)
        laptop = random.choice(binary)
        waterproof = random.choice(binary)
        color = random.choice(colors)
        compartments = random.randint(1, 10)
        weight = round(random.uniform(5.0, 30.0), 2)

        # Base Price
        price = 30.0

        # Brand Premium
        if brand == 'Nike': price += 25
        elif brand == 'Under Armour': price += 22
        elif brand == 'Adidas': price += 20
        elif brand == 'Puma': price += 18
        elif brand == 'Jansport': price += 15

        # Material Cost
        if material == 'Leather': price += 60
        elif material == 'Canvas': price += 30
        elif material == 'Nylon': price += 20
        elif material == 'Polyester': price += 10

        # Size Cost
        if size == 'Large': price += 40
        elif size == 'Medium': price += 25
        elif size == 'Small': price += 10

        # Feature Costs
        if laptop == 'Yes': price += 20
        if waterproof == 'Yes': price += 15
        
        if style == 'Backpack': price += 15
        elif style == 'Messenger': price += 10
        elif style == 'Tote': price += 5

        price += compartments * 2
        price += weight * 0.5 

        # Add Noise
        noise = random.uniform(-10, 10)
        price += noise
        
        # Ensure positive
        price = max(10, price)

        data.append([brand, material, size, float(compartments), laptop, waterproof, style, color, weight, round(price, 2)])

    columns = ['Brand', 'Material', 'Size', 'Compartments', 'Laptop Compartment', 'Waterproof', 'Style', 'Color', 'Weight Capacity (kg)', 'Price']
    df = pd.DataFrame(data, columns=columns)
    
    output_path = "dataset/Student Bag Price Prediction Dataset.csv"
    df.to_csv(output_path, index=False)
    print(f"Generated {num_samples} samples to {output_path}")

if __name__ == "__main__":
    generate_data()
