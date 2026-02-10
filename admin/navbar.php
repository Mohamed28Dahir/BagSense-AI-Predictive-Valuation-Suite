<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Bag Price ML</a>
        <div class="navbar-nav">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
            <a class="nav-link" href="add_prediction.php">New Prediction</a>
            <a class="nav-link" href="view_predictions.php">History</a>
            <a class="nav-link text-warning" href="logout.php">Logout (<?php echo $_SESSION['admin']; ?>)</a>
        </div>
    </div>
</nav>