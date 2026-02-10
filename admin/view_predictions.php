<?php 
include 'config.php'; 
if(!isset($_SESSION['admin'])) header("Location: login.php");

// Handle Delete logic
if(isset($_GET['delete'])){
    $del_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM student_bag_prices WHERE id = $del_id");
    header("Location: view_predictions.php?msg=deleted");
    exit();
}

$search = $_GET['search'] ?? '';
if($search){
    $stmt = $conn->prepare("SELECT * FROM student_bag_prices WHERE brand LIKE ? OR material LIKE ? OR style LIKE ? OR color LIKE ? ORDER BY created_at DESC");
    $term = "%$search%";
    $stmt->bind_param("ssss", $term, $term, $term, $term);
    $stmt->execute();
    $results = $stmt->get_result();
} else {
    $results = $conn->query("SELECT * FROM student_bag_prices ORDER BY created_at DESC");
}

include 'header.php'; 
?>

<div class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Prediction History</h2>
            <p class="text-muted small">Manage past price estimations</p>
        </div>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search brand, material..." value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-outline-primary" type="submit">Search</button>
                    <?php if($search): ?>
                        <a href="view_predictions.php" class="btn btn-outline-secondary" title="Clear Search"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                </div>
            </form>
            <a href="add_prediction.php" class="btn btn-primary rounded-pill shadow-sm text-nowrap">
                <i class="bi bi-plus-lg me-1"></i> New Prediction
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 text-muted text-uppercase small fw-bold">Brand & Style</th>
                        <th class="text-muted text-uppercase small fw-bold">Features</th>
                        <th class="text-muted text-uppercase small fw-bold">Capacity</th>
                        <th class="text-muted text-uppercase small fw-bold">Predicted Price</th>
                        <th class="text-muted text-uppercase small fw-bold">Date</th>
                        <th class="text-end pe-4 text-muted text-uppercase small fw-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if($results->num_rows > 0): ?>
                        <?php while($row = $results->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-3 text-primary">
                                        <i class="bi bi-handbag-fill"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= $row['brand'] ?></div>
                                        <div class="small text-muted"><?= $row['style'] ?> • <?= $row['color'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border me-1"><?= $row['material'] ?></span>
                                <span class="badge bg-info bg-opacity-10 text-info fw-normal"><?= $row['size'] ?></span>
                                <?php if($row['laptop_compartment'] == 'Yes'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success" title="Laptop Comp."><i class="bi bi-laptop"></i></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small fw-bold"><?= $row['weight_capacity_kg'] ?> kg</div>
                                <div class="small text-muted"><?= $row['compartments'] ?> compartments</div>
                            </td>
                            <td>
                                <h5 class="mb-0 text-primary fw-bold">$<?= number_format($row['predicted_price'], 2) ?></h5>
                            </td>
                            <td>
                                <span class="small text-muted"><?= date('M d, Y', strtotime($row['created_at'])) ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="edit_prediction.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-1" onclick="return confirm('Delete this record?')">Del</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted opacity-25"></i>
                                <p class="text-muted mt-2">No predictions found yet.</p>
                                <a href="add_prediction.php" class="btn btn-sm btn-primary mt-2">Create First Prediction</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>