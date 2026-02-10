<?php 
include 'config.php'; 
if(!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'] ?? null;
if(!$id)header("Location: view_predictions.php");

$stmt = $conn->prepare("SELECT * FROM student_bag_prices WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if(!$row) die("Record not found.");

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

    // Re-predict
    $ch = curl_init("http://127.0.0.1:5000/predict");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    
    if(curl_errno($ch)){
        $message = "<div class='alert alert-danger'>API Error. Is 'app.py' running?</div>";
    } else {
        $result = json_decode($response, true);
        if(isset($result['predicted_price'])){
            $new_price = $result['predicted_price'];
            
            $update = $conn->prepare("UPDATE student_bag_prices SET brand=?, material=?, size=?, compartments=?, laptop_compartment=?, waterproof=?, style=?, color=?, weight_capacity_kg=?, predicted_price=? WHERE id=?");
            $update->bind_param("sssissssddi", $data['brand'], $data['material'], $data['size'], $data['compartments'], $data['laptop'], $data['waterproof'], $data['style'], $data['color'], $data['weight'], $new_price, $id);
            
            if($update->execute()){
                header("Location: view_predictions.php?msg=updated");
                exit();
            }
        } else {
            $message = "<div class='alert alert-danger'>API Error: " . ($result['error'] ?? 'Unknown') . "</div>";
        }
    }
    curl_close($ch);
}

include 'header.php'; 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow border-0">
                <div class="card-header bg-warning bg-opacity-10 border-0 py-3 px-4">
                    <h5 class="mb-0 text-warning fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Prediction #<?= $id ?></h5>
                </div>
                <div class="card-body p-5">
                    <?= $message ?>
                    
                    <form method="POST">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Brand</label>
                                <select name="brand" class="form-select">
                                    <?php $bds=['Adidas','Nike','Puma','Jansport','Under Armour']; 
                                    foreach($bds as $b) echo "<option ".($row['brand']==$b?'selected':'').">$b</option>"; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Material</label>
                                <select name="material" class="form-select">
                                    <?php $mats=['Nylon','Canvas','Leather','Polyester']; 
                                    foreach($mats as $m) echo "<option ".($row['material']==$m?'selected':'').">$m</option>"; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Size</label>
                                <select name="size" class="form-select">
                                    <?php $szs=['Small','Medium','Large']; 
                                    foreach($szs as $s) echo "<option ".($row['size']==$s?'selected':'').">$s</option>"; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Style</label>
                                <select name="style" class="form-select">
                                    <?php $styles=['Backpack','Tote','Messenger']; 
                                    foreach($styles as $st) echo "<option ".($row['style']==$st?'selected':'').">$st</option>"; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Laptop Compartment</label>
                                <select name="laptop" class="form-select">
                                    <option value="Yes" <?= ($row['laptop_compartment']=='Yes'?'selected':'') ?>>Yes</option>
                                    <option value="No" <?= ($row['laptop_compartment']=='No'?'selected':'') ?>>No</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Waterproof</label>
                                <select name="waterproof" class="form-select">
                                    <option value="Yes" <?= ($row['waterproof']=='Yes'?'selected':'') ?>>Yes</option>
                                    <option value="No" <?= ($row['waterproof']=='No'?'selected':'') ?>>No</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Compartments</label>
                                <input type="number" name="compartments" class="form-control" value="<?= $row['compartments'] ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Weight Capacity (kg)</label>
                                <input type="number" step="0.01" name="weight" class="form-control" value="<?= $row['weight_capacity_kg'] ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">Color</label>
                                <select name="color" class="form-select">
                                    <?php $clrs=['Black','Blue','Gray','Green','Pink','Red']; 
                                    foreach($clrs as $c) echo "<option ".($row['color']==$c?'selected':'').">$c</option>"; ?>
                                </select>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-4 d-flex align-items-center border-0 shadow-sm">
                            <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                            <div>
                                <strong>Current Value in DB:</strong> <br>
                                <span class="h4 text-dark fw-bold">$<?= number_format($row['predicted_price'], 2) ?></span>
                            </div>
                        </div>

                        <div class="mt-4 pb-2">
                            <button type="submit" class="btn btn-warning px-5 shadow-sm rounded-pill fw-bold text-dark">
                                Recalculate & Update
                            </button>
                            <a href="view_predictions.php" class="btn btn-light ms-2 rounded-pill px-4 text-muted">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>