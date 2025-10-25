<?php
/**
 * Database Connection Fix Tool
 * This script helps you find the correct MySQL password and update the configuration
 */

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Fix - Medical Record System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        h1 {
            color: #4f46e5;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
        }
        
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
        }
        
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #4f46e5;
        }
        
        .btn {
            background: #4f46e5;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #4338ca;
        }
        
        .result {
            margin-top: 20px;
            padding: 20px;
            border-radius: 8px;
        }
        
        .result-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .result-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        
        .info-box {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            color: #1e40af;
            margin-bottom: 10px;
        }
        
        code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Database Connection Fix</h1>
        <p class="subtitle">Test and update MySQL connection settings</p>
        
        <div class="info-box">
            <h3>Current Issue</h3>
            <p>MySQL is rejecting the connection because the root user requires a password, but the configuration has no password set.</p>
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Database Host</label>
                <input type="text" name="host" value="localhost" required>
            </div>
            
            <div class="form-group">
                <label>Database Name</label>
                <input type="text" name="dbname" value="medical_record_system" required>
            </div>
            
            <div class="form-group">
                <label>Database Username</label>
                <input type="text" name="username" value="root" required>
            </div>
            
            <div class="form-group">
                <label>Database Password</label>
                <input type="password" name="password" placeholder="Enter your MySQL password (leave empty if no password)">
            </div>
            
            <button type="submit" name="test_connection" class="btn">Test Connection</button>
        </form>
        
        <?php
        if (isset($_POST['test_connection'])) {
            $host = $_POST['host'];
            $dbname = $_POST['dbname'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            echo '<div class="result ';
            
            try {
                $conn = new PDO(
                    "mysql:host=$host;dbname=$dbname",
                    $username,
                    $password
                );
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo 'result-success">';
                echo '<h3>✓ Connection Successful!</h3>';
                echo '<p>Successfully connected to MySQL database.</p>';
                echo '<hr style="margin: 15px 0; border: none; border-top: 1px solid #10b981;">';
                echo '<p><strong>Next Step:</strong> Click the button below to update your configuration file.</p>';
                
                echo '<form method="POST" action="">';
                echo '<input type="hidden" name="host" value="' . htmlspecialchars($host) . '">';
                echo '<input type="hidden" name="dbname" value="' . htmlspecialchars($dbname) . '">';
                echo '<input type="hidden" name="username" value="' . htmlspecialchars($username) . '">';
                echo '<input type="hidden" name="password" value="' . htmlspecialchars($password) . '">';
                echo '<button type="submit" name="update_config" class="btn" style="background: #10b981;">Update Configuration File</button>';
                echo '</form>';
                
                echo '</div>';
                
            } catch (PDOException $e) {
                echo 'result-error">';
                echo '<h3>✗ Connection Failed</h3>';
                echo '<p><strong>Error:</strong> ' . $e->getMessage() . '</p>';
                echo '<hr style="margin: 15px 0; border: none; border-top: 1px solid #ef4444;">';
                echo '<p><strong>Common Solutions:</strong></p>';
                echo '<ul style="margin-left: 20px; margin-top: 10px;">';
                echo '<li>Make sure MySQL service is running</li>';
                echo '<li>Check if the password is correct</li>';
                echo '<li>Try common passwords: empty, root, admin, password</li>';
                echo '<li>Create the database if it doesn\'t exist</li>';
                echo '</ul>';
                echo '</div>';
            }
        }
        
        if (isset($_POST['update_config'])) {
            $host = $_POST['host'];
            $dbname = $_POST['dbname'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            $configContent = '<?php
// Database Configuration for XAMPP

class Database {
    private $host = "' . $host . '";
    private $db_name = "' . $dbname . '";
    private $username = "' . $username . '";
    private $password = "' . addslashes($password) . '";
    public $conn;

    // Get database connection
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
            
            $configFile = 'config/database.php';
            
            // Create backup
            if (file_exists($configFile)) {
                copy($configFile, $configFile . '.backup.' . date('Y-m-d-His'));
            }
            
            // Write new configuration
            if (file_put_contents($configFile, $configContent)) {
                echo '<div class="result result-success">';
                echo '<h3>✓ Configuration Updated!</h3>';
                echo '<p>Database configuration has been updated successfully.</p>';
                echo '<p>A backup of the old configuration was created: <code>' . $configFile . '.backup.' . date('Y-m-d-His') . '</code></p>';
                echo '<hr style="margin: 15px 0; border: none; border-top: 1px solid #10b981;">';
                echo '<p><strong>Next Steps:</strong></p>';
                echo '<ol style="margin-left: 20px; margin-top: 10px;">';
                echo '<li>Test the connection: <a href="test-database-connection.php" style="color: #4f46e5; text-decoration: underline;">Run Database Test</a></li>';
                echo '<li>Try registering again: <a href="register.html" style="color: #4f46e5; text-decoration: underline;">Go to Register Page</a></li>';
                echo '</ol>';
                echo '</div>';
            } else {
                echo '<div class="result result-error">';
                echo '<h3>✗ Update Failed</h3>';
                echo '<p>Could not write to configuration file. Please check file permissions.</p>';
                echo '</div>';
            }
        }
        ?>
        
        <div style="margin-top: 30px; text-align: center;">
            <a href="welcome.html" style="color: #4f46e5; text-decoration: none;">← Back to Welcome</a>
        </div>
    </div>
</body>
</html>
