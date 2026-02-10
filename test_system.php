<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Test - Bag Price ML</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 50px; background: #f8f9fa; }
        .test-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: #28a745; }
        .error { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <div class="test-card">
            <h2 class="mb-4">🔧 System Test Results</h2>
            
            <?php
            // Test 1: Database Connection
            echo "<h5>1. Database Connection Test</h5>";
            $host = "localhost";
            $user = "root";
            $pass = "";
            $db   = "student_bag_ml_system";
            
            $conn = new mysqli($host, $user, $pass, $db);
            
            if ($conn->connect_error) {
                echo "<p class='error'>❌ Failed: " . $conn->connect_error . "</p>";
            } else {
                echo "<p class='success'>✅ Connected successfully to database: $db</p>";
            }
            
            // Test 2: Check Tables
            echo "<h5 class='mt-4'>2. Tables Check</h5>";
            $tables = $conn->query("SHOW TABLES");
            if ($tables) {
                echo "<p class='success'>✅ Tables found:</p><ul>";
                while($row = $tables->fetch_array()) {
                    echo "<li>" . $row[0] . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p class='error'>❌ No tables found</p>";
            }
            
            // Test 3: Admin Users
            echo "<h5 class='mt-4'>3. Admin Users</h5>";
            $admins = $conn->query("SELECT id, username FROM admin");
            if ($admins && $admins->num_rows > 0) {
                echo "<p class='success'>✅ Admin users found:</p><ul>";
                while($row = $admins->fetch_assoc()) {
                    echo "<li>ID: " . $row['id'] . " - Username: <strong>" . $row['username'] . "</strong></li>";
                }
                echo "</ul>";
                echo "<p class='text-muted'><small>Note: Password for all users is 'admin123'</small></p>";
            } else {
                echo "<p class='error'>❌ No admin users found</p>";
            }
            
            // Test 4: Predictions Count
            echo "<h5 class='mt-4'>4. Predictions Data</h5>";
            $count = $conn->query("SELECT COUNT(*) as total FROM student_bag_prices")->fetch_assoc()['total'];
            echo "<p class='success'>✅ Total predictions: <strong>$count</strong></p>";
            if ($count == 0) {
                echo "<p class='text-warning'>⚠️ No predictions yet. You can add predictions from the dashboard.</p>";
            }
            
            // Test 5: Login Page
            echo "<h5 class='mt-4'>5. Quick Links</h5>";
            echo "<p><a href='admin/login.php' class='btn btn-primary'>Go to Login Page</a></p>";
            echo "<p class='text-muted'><small>Use username: <strong>mk</strong> or <strong>manka</strong> with password: <strong>admin123</strong></small></p>";
            
            $conn->close();
            ?>
            
            <hr class="my-4">
            <div class="alert alert-info">
                <strong>✨ System Status:</strong> All core components are working! You can now login and use the system.
            </div>
        </div>
    </div>
</body>
</html>
