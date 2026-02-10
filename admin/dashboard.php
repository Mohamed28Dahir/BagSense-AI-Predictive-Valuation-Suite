<?php 
include 'config.php'; 
if(!isset($_SESSION['admin'])) header("Location: login.php");

$total = $conn->query("SELECT COUNT(*) as count FROM student_bag_prices")->fetch_assoc()['count'];
$avg = $conn->query("SELECT AVG(predicted_price) as avg FROM student_bag_prices")->fetch_assoc()['avg'];

// Data for Charts
// 1. Price by Brand
$brandData = $conn->query("SELECT brand, AVG(predicted_price) as price FROM student_bag_prices GROUP BY brand");
$brands = [];
$prices = [];
while($row = $brandData->fetch_assoc()){
    $brands[] = $row['brand'];
    $prices[] = round($row['price'], 2);
}

// 2. Material Distribution
$matData = $conn->query("SELECT material, COUNT(*) as count FROM student_bag_prices GROUP BY material");
$materials = [];
$counts = [];
while($row = $matData->fetch_assoc()){
    $materials[] = $row['material'];
    $counts[] = $row['count'];
}

include 'header.php'; 
?>

<div class="container mt-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold mb-0">Dashboard Overview</h2>
            <p class="text-muted">Welcome back, <?php echo $_SESSION['admin']; ?>!</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="add_prediction.php" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>New Prediction
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Total Predictions Card -->
        <div class="col-md-6">
            <div class="card stat-card border-0 h-100 p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-3">Total Predictions</h6>
                        <h1 class="display-4 fw-bold text-dark mb-0"><?php echo number_format($total); ?></h1>
                    </div>
                    <div class="icon-box bg-light rounded-circle p-3">
                        <i class="bi bi-layers text-primary fs-3"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-success small"><i class="bi bi-arrow-up-short"></i> All time records</span>
                </div>
            </div>
        </div>

        <!-- Average Price Card -->
        <div class="col-md-6">
            <div class="card stat-card border-0 h-100 p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-3">Average Bag Price</h6>
                        <h1 class="display-4 fw-bold text-dark mb-0">$<?php echo number_format($avg, 2); ?></h1>
                    </div>
                    <div class="icon-box bg-light rounded-circle p-3">
                        <i class="bi bi-currency-dollar text-success fs-3"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-muted small">Based on predicted data</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mt-5">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Price Trends by Brand</h5>
                </div>
                <div class="card-body">
                    <canvas id="brandChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Material Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="materialChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions / Illustration Area -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 p-5 text-center bg-white shadow-sm">
                <div class="mb-4">
                    <i class="bi bi-robot fs-1 text-primary opacity-50"></i>
                </div>
                <h4 class="fw-bold">Ready to Predict?</h4>
                <p class="text-muted mx-auto" style="max-width: 500px;">
                    Use our advanced Machine Learning model to estimate bag prices based on brand, material, size, and features.
                </p>
                <div class="mt-3">
                    <a href="add_prediction.php" class="btn btn-outline-primary px-4 me-2">Start Prediction</a>
                    <a href="view_predictions.php" class="btn btn-link text-decoration-none text-muted">View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Brand Chart
    const ctxBrand = document.getElementById('brandChart').getContext('2d');
    new Chart(ctxBrand, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($brands); ?>,
            datasets: [{
                label: 'Avg Price ($)',
                data: <?php echo json_encode($prices); ?>,
                backgroundColor: 'rgba(118, 75, 162, 0.6)',
                borderColor: 'rgba(118, 75, 162, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } },
            responsive: true
        }
    });

    // Material Chart
    const ctxMat = document.getElementById('materialChart').getContext('2d');
    new Chart(ctxMat, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($materials); ?>,
            datasets: [{
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>

<?php include 'footer.php'; ?>