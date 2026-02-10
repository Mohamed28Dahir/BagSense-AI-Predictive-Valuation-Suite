<?php 
include 'config.php'; 
if(!isset($_SESSION['admin'])) header("Location: login.php");

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $data = [
        "brand" => $_POST['brand'],
        "material" => $_POST['material'],
        "size" => $_POST['size'],
        "compartments" => $_POST['compartments'],
        "laptop" => $_POST['laptop'],
        "waterproof" => $_POST['waterproof'],
        "style" => $_POST['style'],
        "color" => $_POST['color'],
        "weight" => $_POST['weight']
    ];

    // 1. Send data to Flask API via cURL
    $ch = curl_init("http://127.0.0.1:5001/predict");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    
    if(curl_errno($ch)){
        $message = "<div class='alert alert-danger shadow-sm'>❌ Error: Flask API Connection Failed. Is 'app.py' running?</div>";
    } else {
        $result = json_decode($response, true);

        if(isset($result['predicted_price'])){
            $price = $result['predicted_price'];
            
            // 2. Save result to MySQL database
            $stmt = $conn->prepare("INSERT INTO student_bag_prices (brand, material, size, compartments, laptop_compartment, waterproof, style, color, weight_capacity_kg, predicted_price) VALUES (?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssissssdd", $data['brand'], $data['material'], $data['size'], $data['compartments'], $data['laptop'], $data['waterproof'], $data['style'], $data['color'], $data['weight'], $price);
            
            if($stmt->execute()){
                $message = "<div class='alert alert-success shadow-sm d-flex align-items-center'><i class='bi bi-check-circle-fill fs-4 me-2'></i> <div>Prediction Successful! Estimated Price: <strong class='fs-5'>$$price</strong></div></div>";
            } else {
                $message = "<div class='alert alert-danger'>Database Error: " . $conn->error . "</div>";
            }
        } else {
            $err = $result['error'] ?? 'Unknown Error';
            $message = "<div class='alert alert-danger shadow-sm'>❌ API Error: $err</div>";
        }
    }
    curl_close($ch);
}

include 'header.php'; 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 overflow-hidden">
                <div class="card-header bg-white border-0 py-4 px-5">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="bi bi-magic text-primary fs-3"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">New Bag Price Prediction</h4>
                            <p class="text-muted mb-0 small">Enter bag details to get an AI-powered estimated price</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-5 pt-2">
                    <?= $message ?>
                    
                    <form method="POST">
                        <h6 class="text-uppercase text-muted fw-bold mb-4 mt-2 small border-bottom pb-2">Bag Specifications</h6>
                        
                        <div class="row g-4">
                            <!-- Column 1 -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Brand</label>
                                <select name="brand" class="form-select text-dark fw-bold" required>
                                    <option value="" disabled selected>Select Brand</option>
                                    <option>Adidas</option><option>Nike</option><option>Puma</option><option>Jansport</option><option>Under Armour</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Material</label>
                                <select name="material" class="form-select" required>
                                    <option value="" disabled selected>Select Material</option>
                                    <option>Nylon</option><option>Canvas</option><option>Leather</option><option>Polyester</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Size</label>
                                <select name="size" class="form-select" required>
                                    <option value="" disabled selected>Select Size</option>
                                    <option>Small</option><option>Medium</option><option>Large</option>
                                </select>
                            </div>

                            <!-- Column 2 -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Style</label>
                                <select name="style" class="form-select" required>
                                    <option>Backpack</option><option>Tote</option><option>Messenger</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Laptop Compartment</label>
                                <select name="laptop" class="form-select" required>
                                    <option>Yes</option><option>No</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Waterproof</label>
                                <select name="waterproof" class="form-select" required>
                                    <option>Yes</option><option>No</option>
                                </select>
                            </div>

                            <!-- Column 3 -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Compartments (Qty)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-grid-3x3"></i></span>
                                    <input type="number" name="compartments" class="form-control border-start-0 ps-0" min="1" max="15" value="1" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Weight Capacity (kg)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-speedometer2"></i></span>
                                    <input type="number" step="0.01" name="weight" class="form-control border-start-0 ps-0" placeholder="e.g. 15.5" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Color</label>
                                <select name="color" class="form-select">
                                    <option>Black</option><option>Blue</option><option>Gray</option><option>Green</option><option>Pink</option><option>Red</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-between">
                            <a href="dashboard.php" class="btn btn-outline-secondary px-4">Back</a>
                            <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm rounded-pill">
                                <i class="bi bi-lightning-charge-fill me-2"></i>Predict Price
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>