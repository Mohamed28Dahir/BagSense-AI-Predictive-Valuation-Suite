from flask import Flask, request, jsonify
import joblib
import pandas as pd
import os
import logging
import traceback

# Configure Logging
logging.basicConfig(level=logging.INFO, format='%(asctime)s - %(levelname)s - %(message)s')

app = Flask(__name__)

# Global model variable
model = None

def load_model():
    global model
    if model is not None:
        return model
    
    try:
        model_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "best_bag_price_model.pkl")
        logging.info(f"Loading model from: {model_path}")
        
        if os.path.exists(model_path):
            model = joblib.load(model_path)
            logging.info("SUCCESS: Model loaded successfully.")
        else:
            logging.error(f"ERROR: Model file not found at {model_path}")
            # Try current directory as fallback
            if os.path.exists("best_bag_price_model.pkl"):
                model = joblib.load("best_bag_price_model.pkl")
                logging.info("SUCCESS: Model loaded from current directory fallback.")
    except Exception as e:
        logging.error(f"FAILURE: Model loading failed. Error: {e}")
        logging.error(traceback.format_exc())
        model = None
    
    return model

@app.route('/')
def index():
    return jsonify({
        "status": "online", 
        "message": "Student Bag Price Prediction API is Ready.",
        "model_loaded": model is not None
    })

@app.route('/predict', methods=['POST'])
def predict():
    m = load_model()
    
    unique_tag = "FIX_TRACE_999"
    logging.info(f"[{unique_tag}] Predict route hit. m type: {type(m)}, m is None: {m is None}")
    
    if m is None:
        logging.error(f"[{unique_tag}] CRITICAL: m is None in predict route!")
        return jsonify({"error": "Model file missing or failed to load on server.", "tag": unique_tag}), 500
    
    try:
        data = request.get_json()
        if not data:
            return jsonify({"error": "No input data provided"}), 400

        logging.info(f"Prediction Request: {data}")

        # Map frontend keys to model training columns
        # Required columns: ['Brand', 'Material', 'Size', 'Compartments', 'Laptop Compartment', 'Waterproof', 'Style', 'Color', 'Weight Capacity (kg)']
        
        input_df = pd.DataFrame([{
            "Brand": data.get('brand'),
            "Material": data.get('material'),
            "Size": data.get('size'),
            "Compartments": float(data.get('compartments', 1)),
            "Laptop Compartment": data.get('laptop'),
            "Waterproof": data.get('waterproof'),
            "Style": data.get('style'),
            "Color": data.get('color'),
            "Weight Capacity (kg)": float(data.get('weight', 0))
        }])

        # Generate prediction
        prediction = m.predict(input_df)[0]
        # Price sanity check
        final_price = max(10, round(float(prediction), 2))

        logging.info(f"Prediction Result: ${final_price}")
        return jsonify({"predicted_price": final_price})

    except Exception as e:
        logging.error(f"Prediction Route Error: {e}")
        logging.error(traceback.format_exc())
        return jsonify({"error": str(e)}), 400

if __name__ == '__main__':
    # Initialize model at startup
    load_model()
    app.run(host='0.0.0.0', port=5001, debug=False)
