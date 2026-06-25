<?php
/**
 * Quick check: Apakah user ada di database?
 * Akses: http://localhost/ci3_praktikum9/check_users.php
 * HAPUS file ini setelah selesai check!
 */

// Database config
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'ci3_praktikum9';

echo "<h2>🔍 Check Users di Database</h2>";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    
    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error);
    }
    
    echo "✅ Database connected!<br><br>";
    
    // Get all users
    $sql = "SELECT id, Nama, Email, Role, Status, created_at FROM users ORDER BY id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr style='background: #667eea; color: white;'>";
        echo "<th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th></tr>";
        
        while($row = $result->fetch_assoc()) {
            $status_text = $row['Status'] == 1 ? '✅ Active' : '❌ Inactive';
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['Nama']}</td>";
            echo "<td><strong>{$row['Email']}</strong></td>";
            echo "<td>{$row['Role']}</td>";
            echo "<td>{$status_text}</td>";
            echo "<td>{$row['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<br><br>";
        echo "<h3>📝 Default Credentials:</h3>";
        echo "<pre>";
        echo "Email: admin@example.com\n";
        echo "Password: 123456\n\n";
        echo "Email: user@example.com\n";
        echo "Password: 123456\n";
        echo "</pre>";
        
        // Check password hash
        echo "<h3>🔐 Check Password Hash:</h3>";
        $check = $conn->query("SELECT Email, Password FROM users WHERE Email = 'admin@example.com'");
        if ($check && $check->num_rows > 0) {
            $admin = $check->fetch_assoc();
            echo "Email: {$admin['Email']}<br>";
            echo "Password Hash: {$admin['Password']}<br><br>";
            
            // Test password
            $test_password = '123456';
            if (password_verify($test_password, $admin['Password'])) {
                echo "✅ Password '123456' MATCH dengan hash!<br>";
            } else {
                echo "❌ Password '123456' TIDAK MATCH dengan hash!<br>";
                echo "⚠️ Password di database mungkin berbeda atau corrupt.<br>";
            }
        }
        
    } else {
        echo "❌ <strong>TIDAK ADA USER DI DATABASE!</strong><br><br>";
        echo "Solusi: Import file <code>database.sql</code> ke phpMyAdmin!";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}

echo "<br><br><hr>";
echo "<p style='color: red;'><strong>⚠️ HAPUS FILE INI SETELAH SELESAI CHECK!</strong></p>";
?>
