# 🎒 BagSense AI: Predictive Valuation Suite

> **An Enterprise-Grade Machine Learning Solution for Intelligent Bag Price Estimation.**

---

## 📖 Project Overview

**BagSense AI** is a state-of-the-art predictive analytics platform designed to bring transparency and precision to the student bag market. By leveraging advanced regression algorithms and an extensive dataset of material qualities, brand equity, and ergonomic features, BagSense AI provides instantaneous, data-driven market valuations. This system serves as a bridge between complex machine learning and practical, everyday utility for students and retailers alike.

---

## ❗ The Problem & The Solution

### The Problem
The market for student bags is diverse and often lacks transparent pricing models. Students frequently overpay for features they don't need, or conversely, buy low-quality bags that don't satisfy their requirements (like laptop protection or waterproofing). For manufacturers, determining a competitive yet fair price point based on material costs and features can be complex.

### The Solution
This project provides a **standardized valuation tool**. By analyzing a dataset of thousands of bag configurations, our Machine Learning model has learned the "weight" of each feature on the final price. The result is a system that:
- **Removes Guesswork**: Provides objective price estimates.
- **Optimizes Features**: Helps users understand which features drive costs.
- **Centralizes Data**: Stores all predictions in a managed database for historical analysis.

---

## 🎯 Key Objectives

- **Intelligent Prediction**: Use a Random Forest Regressor to provide high-accuracy bag price estimations.
- **Data Visualisation**: Provide an intuitive admin dashboard with real-time charts showing pricing trends.
- **Feature-Rich Management**: Allow administrators to add, edit, and track historical predictions in a structured "Album" view.
- **High Reliability**: Bypassing system conflicts through a dedicated, multi-tier architecture.

---

## 🏗️ System Architecture

The project follows a modern three-tier architecture to ensure scalability, maintainability, and security:

```mermaid
graph TD
    %% Web Interface Section
    subgraph WebInterface ["Web Interface"]
        direction LR
        B5["Bootstrap 5 UI"]
        JS["Chart.js / AJAX"]
        CSS["Custom Aesthetics"]
    end

    %% Logic Layer Section
    subgraph LogicLayer ["Logic & API Layer"]
        direction TB
        PHP["PHP Business Logic"]
        FLASK["Flask Python API"]
        Model["Random Forest Regressor"]
        
        PHP -->|cURL| FLASK
        FLASK -->|Prediction| Model
    end

    %% Database Section
    subgraph MySQLInstance ["MySQL Instance"]
        direction LR
        Admins[("Admin Accounts")]
        Prices[("Bag Predictions")]
    end

    %% Connections
    B5 --> PHP
    JS --> PHP
    LogicLayer --> MySQLInstance
```

1.  **Presentation Layer (Frontend)**: A modern, responsive web interface built with **PHP** and **Bootstrap 5**. It handles user interactions, data entry, and dashboard visualizations.
2.  **Logic Layer (Backend API)**: A high-performance **Flask API** (Python) that serves as the bridge between the web interface and the machine learning model.
3.  **Data Layer (Storage)**: A **MySQL** database that persists prediction history, admin credentials, and system configurations.


---

## 📂 File Structure Explanation

The project is organized logically to separate concerns between Machine Learning, Backend Logic, and Frontend Presentation.

### **Root Directory**
- `app.py`: The main Flask API server. Handles routing and prediction requests.
- `best_bag_price_model.pkl`: The trained and serialized Random Forest model.
- `Bag_Price_ml_system.sql`: The database schema for easy initialization.
- `requirements.txt`: Python dependency manifest.
- `retrain_model.py`: Utility script to regenerate the model file.
- `index.html`: Optimized landing page for quick system access.
- `test_system.php`: Diagnostic tool to verify system health.

### **`admin/` - The Web Management Panel**
- `login/logout.php`: Robust session-based authentication.
- `dashboard.php`: The nerve center, featuring `Chart.js` visualizations.
- `add_prediction.php`: Integrated interface that communicates with the Flask API via cURL.
- `view_predictions.php`: The "Album" view for managing historical records.
- `edit_prediction.php`: Interface for refining existing data entries.
- `config.php`: Centralized database connection management.

### **`dataset/` - Raw Data Hub**
- `Student Bag Price Prediction Dataset.csv`: The source of truth used for model training.

### **`scripts/` - ML Utility Hub**
- `train_model.py`: Original training logic.
- `analyze_data.py`: Pre-training data distribution analysis.
- `generate_synthetic_data.py`: Tool used for creating balanced training sets.

---

## 🛠️ Installation & Setup

### 1. Web & Database Setup
1.  **Clone** this repository to your XAMPP `htdocs` folder.
2.  Start **Apache** and **MySQL** via the XAMPP Control Panel.
3.  Access **phpMyAdmin** and create a database named `student_bag_ml_system`.
4.  **Import** the `Bag_Price_ml_system.sql` file provided in the root.

### 2. Machine Learning API Setup
1.  Ensure you have **Python 3.x** installed.
2.  Open a terminal in the project root and install dependencies:
    ```bash
    pip install -r requirements.txt
    ```
3.  Launch the API server:
    ```bash
    python app.py
    ```
    *Note: The API will run on **Port 5001** to avoid system conflicts.*

---

## 🚀 Usage Guide

1.  Open your browser and navigate to `http://localhost/B/`.
2.  Log in using the default credentials:
    - **Username**: `admin`
    - **Password**: `admin123`
3.  Go to **New Prediction**, enter the bag specifications, and hit **Predict & Save**.
4.  View your newly generated valuation in the **History** (Album) section.

---

## 💻 Technologies Used

- **Languages**: PHP, Python, SQL, JavaScript, HTML/CSS
- **Frameworks**: Flask (Python), Bootstrap 5 (CSS)
- **Machine Learning**: Scikit-learn, Pandas, NumPy, Joblib
- **Database**: MySQL (MariaDB)
- **Visuals**: Chart.js, Mermaid.js

---

> [!IMPORTANT]
> **Production Service Notice**: The Flask API must be active in the background for price predictions to function within the PHP dashboard. If the API is offline, the system will gracefully notify you of the connection error.

---

## 👥 Contributors & Credits

- **Abdirahman**: The visionary behind this project. He originated the core idea and laid the initial foundation for the system's development.
- **Project Lead**: Responsible for finalizing the system architecture, optimizing the machine learning model, and completing the full-stack implementation.

---
*Created with professionalism for the next generation of smart student shopping.*
