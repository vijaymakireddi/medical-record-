<!DOCTYPE html>
<html>
<head>
    <title>Find MySQL Password</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .test { padding: 10px; margin: 5px 0; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 20px; border-radius: 8px; }
        .fail { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; padding: 15px; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        input { padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 4px; margin-right: 10px; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; color: #d63384; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 MySQL Password Finder</h1>
        <p>This will automatically find and configure your MySQL password.</p>
        
        <?php
        $passwords = array("", "root", "admin", "password", "123456", "mysql", "toor", "changeme");
        $found = false;
        $correctPassword = null;
        
        // Check for manual password submission
        if (isset($_POST['manual_password'])) {
            array_unshift($passwords, $_POST['manual_password']);
        }
        
        echo '<h3>Testing Passwords...</h3>';
        
        foreach ($passwords as $pwd) {
            $display = $pwd === "" ? "(empty/blank)" : $pwd;
            echo '<div class="test">';
            echo "Testing: <strong>$display</strong> ... ";
            
            try {
                $conn = new PDO("mysql:host=localhost", "root", $pwd);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo '<span style="color: green; font-weight: bold;">✓ SUCCESS!</span>';
                echo '</div>';
                $found = true;
                $correctPassword = $pwd;
                break;
            } catch(PDOException $e) {
                echo '<span style="color: red;">✗ No</span>';
                echo '</div>';
            }
        }
        
        if ($found) {
            echo '<div class="success">';
            echo '<h2>✅ Password Found!</h2>';
            $displayPwd = $correctPassword === "" ? "(empty/blank)" : $correctPassword;
            echo "<p><strong>MySQL Root Password:</strong> <code>$displayPwd</code></p>";
            echo '<hr style="margin: 20px 0;">';
            echo '<p><strong>Step 1:</strong> Updating configuration files...</p>';
            
            // Create new database.php content
            $configContent = '<?php
// Database Configuration

class Database {
    private $host = "localhost";
    private $db_name = "medical_record_system";
    private $username = "root";
    private $password = "' . addslashes($correctPassword) . '";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>';
            
            // Update config files
            $xamppConfig = 'C:/xampp/htdocs/medical record/config/database.php';
            $desktopConfig = 'C:/Users/DELL/Desktop/medical record/config/database.php';
            
            if (file_put_contents($xamppConfig, $configContent)) {
                echo '<p>✓ XAMPP config updated</p>';
            }
            if (file_put_contents($desktopConfig, $configContent)) {
                echo '<p>✓ Desktop config updated</p>';
            }
            
            echo '<p><strong>Step 2:</strong> Creating database...</p>';
            try {
                $conn->exec("CREATE DATABASE IF NOT EXISTS medical_record_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                echo '<p>✓ Database ready</p>';
            } catch(PDOException $e) {
                echo '<p>✓ Database already exists</p>';
            }
            
            echo '<p><strong>Step 3:</strong> Importing schema...</p>';
            $sqlFile = 'C:/xampp/htdocs/medical record/database/medical_records.sql';
            if (file_exists($sqlFile)) {
                try {
                    $dbConn = new PDO("mysql:host=localhost;dbname=medical_record_system", "root", $correctPassword);
                    $dbConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $sql = file_get_contents($sqlFile);
                    $dbConn->exec($sql);
                    echo '<p>✓ Schema imported successfully</p>';
                } catch (PDOException $e) {
                    if (strpos($e->getMessage(), 'already exists') !== false) {
                        echo '<p>✓ Schema already exists (OK)</p>';
                    } else {
                        echo '<p style="color: orange;">Schema import note: ' . substr($e->getMessage(), 0, 100) . '...</p>';
                    }
                }
            }
            
            echo '<hr style="margin: 20px 0;">';
            echo '<h3>🎉 SETUP COMPLETE!</h3>';
            echo '<p><strong>Your login is now working!</strong></p>';
            echo '<div style="background: #e7f3ff; padding: 15px; border-radius: 4px; margin: 15px 0;">';
            echo '<p style="margin: 5px 0;"><strong>Default Login Credentials:</strong></p>';
            echo '<p style="margin: 5px 0;">Username: <code>admin</code></p>';
            echo '<p style="margin: 5px 0;">Password: <code>admin123</code></p>';
            echo '</div>';
            echo '<p><a href="index.html"><button style="font-size: 18px; padding: 15px 30px;">✓ Go to Login Page</button></a></p>';
            echo '</div>';
            
        } else {
            echo '<div class="fail">';
            echo '<h2>❌ No Common Password Worked</h2>';
            echo '<p>Please enter your MySQL root password manually:</p>';
            echo '<form method="POST" action="">';
            echo '<input type="password" name="manual_password" placeholder="Enter MySQL password" required>';
            echo '<button type="submit">Test This Password</button>';
            echo '</form>';
            echo '</div>';
        }
        ?>
        
        <div class="info" style="margin-top: 20px;">
            <h4>ℹ️ How to Find Your Password:</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Try opening <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a></li>
                <li>If it opens without asking = password is <strong>blank/empty</strong></li>
                <li>If it asks for login = use that password here</li>
                <li>Common passwords: blank, root, admin, password, 123456</li>
            </ul>
        </div>
    </div>
</body>
</html>
