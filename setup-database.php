<?php
/**
 * Complete Database Setup Script
 * This will create the database and import the schema automatically
 */

header('Content-Type: text/html; charset=UTF-8');

// Try different common passwords
$passwords = ['', 'root', 'admin', 'password', '123456', 'mysql'];
$host = 'localhost';
$username = 'root';
$dbname = 'medical_record_system';

$successPassword = null;
$conn = null;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Database Setup - Medical Record System</title>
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
            max-width: 900px;
            margin: 20px auto;
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        h1 {
            color: #4f46e5;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        .step {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #e5e7eb;
        }
        
        .step h2 {
            color: #1f2937;
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .status {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .status-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .status-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        
        .status-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }
        
        .status-info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }
        
        .icon {
            font-size: 20px;
        }
        
        .detail {
            background: white;
            padding: 15px;
            border-radius: 6px;
            margin-top: 10px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 28px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s;
            margin: 5px;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }
        
        .btn:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: #10b981;
        }
        
        .btn-success:hover {
            background: #059669;
        }
        
        code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
            color: #ef4444;
        }
        
        pre {
            background: #1f2937;
            color: #10b981;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Complete Database Setup</h1>
        <p class="subtitle">Automated setup for Medical Record System database</p>
        
        <?php
        // Step 1: Find working password
        echo '<div class="step">';
        echo '<h2>Step 1: Testing MySQL Connections</h2>';
        
        foreach ($passwords as $pwd) {
            try {
                $testConn = new PDO(
                    "mysql:host=$host",
                    $username,
                    $pwd
                );
                $testConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo '<div class="status status-success">';
                echo '<span class="icon">✓</span>';
                echo '<span>Found working password: <code>' . ($pwd === '' ? '(empty)' : $pwd) . '</code></span>';
                echo '</div>';
                
                $successPassword = $pwd;
                $conn = $testConn;
                break;
                
            } catch (PDOException $e) {
                // Continue trying
            }
        }
        
        if ($conn === null) {
            echo '<div class="status status-error">';
            echo '<span class="icon">✗</span>';
            echo '<span>Could not connect with any common password</span>';
            echo '</div>';
            
            echo '<div class="status status-warning">';
            echo '<span class="icon">⚠</span>';
            echo '<span>Please manually enter your MySQL password below:</span>';
            echo '</div>';
            
            echo '<form method="POST" action="" style="margin-top: 20px;">';
            echo '<div style="margin-bottom: 15px;">';
            echo '<label style="display: block; margin-bottom: 5px; font-weight: 600;">MySQL Root Password:</label>';
            echo '<input type="password" name="manual_password" placeholder="Enter password" style="width: 100%; padding: 10px; border: 2px solid #e5e7eb; border-radius: 6px;">';
            echo '</div>';
            echo '<button type="submit" name="test_manual" class="btn">Test Connection</button>';
            echo '</form>';
            
            if (isset($_POST['test_manual'])) {
                try {
                    $manualPwd = $_POST['manual_password'];
                    $testConn = new PDO(
                        "mysql:host=$host",
                        $username,
                        $manualPwd
                    );
                    $testConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    echo '<div class="status status-success">';
                    echo '<span class="icon">✓</span>';
                    echo '<span>Connection successful with provided password!</span>';
                    echo '</div>';
                    
                    $successPassword = $manualPwd;
                    $conn = $testConn;
                    
                } catch (PDOException $e) {
                    echo '<div class="status status-error">';
                    echo '<span class="icon">✗</span>';
                    echo '<span>Connection failed: ' . $e->getMessage() . '</span>';
                    echo '</div>';
                }
            }
        }
        
        echo '</div>';
        
        // Continue only if connection succeeded
        if ($conn !== null):
        ?>
        
        <!-- Step 2: Create Database -->
        <div class="step">
            <h2>Step 2: Create Database</h2>
            <?php
            try {
                // Check if database exists
                $stmt = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbname'");
                $dbExists = $stmt->rowCount() > 0;
                
                if ($dbExists) {
                    echo '<div class="status status-success">';
                    echo '<span class="icon">✓</span>';
                    echo '<span>Database <code>' . $dbname . '</code> already exists</span>';
                    echo '</div>';
                } else {
                    // Create database
                    $conn->exec("CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    
                    echo '<div class="status status-success">';
                    echo '<span class="icon">✓</span>';
                    echo '<span>Database <code>' . $dbname . '</code> created successfully</span>';
                    echo '</div>';
                }
                
                // Connect to the database
                $conn = new PDO(
                    "mysql:host=$host;dbname=$dbname",
                    $username,
                    $successPassword
                );
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
            } catch (PDOException $e) {
                echo '<div class="status status-error">';
                echo '<span class="icon">✗</span>';
                echo '<span>Error creating database: ' . $e->getMessage() . '</span>';
                echo '</div>';
            }
            ?>
        </div>
        
        <!-- Step 3: Import Schema -->
        <div class="step">
            <h2>Step 3: Import Database Schema</h2>
            <?php
            try {
                $sqlFile = __DIR__ . '/database/medical_records.sql';
                
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    
                    // Execute the SQL file
                    $conn->exec($sql);
                    
                    echo '<div class="status status-success">';
                    echo '<span class="icon">✓</span>';
                    echo '<span>Database schema imported successfully</span>';
                    echo '</div>';
                    
                    // Verify tables
                    $stmt = $conn->query("SHOW TABLES");
                    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    
                    echo '<div class="detail">';
                    echo '<strong>Created Tables:</strong><br>';
                    foreach ($tables as $table) {
                        echo '• ' . $table . '<br>';
                    }
                    echo '</div>';
                    
                } else {
                    echo '<div class="status status-error">';
                    echo '<span class="icon">✗</span>';
                    echo '<span>SQL file not found at: <code>' . $sqlFile . '</code></span>';
                    echo '</div>';
                }
                
            } catch (PDOException $e) {
                echo '<div class="status status-warning">';
                echo '<span class="icon">⚠</span>';
                echo '<span>Schema might already exist or there was an error: ' . $e->getMessage() . '</span>';
                echo '</div>';
            }
            ?>
        </div>
        
        <!-- Step 4: Update Configuration -->
        <div class="step">
            <h2>Step 4: Update Configuration Files</h2>
            <?php
            $configContent = '<?php
// Database Configuration for XAMPP

class Database {
    private $host = "' . $host . '";
    private $db_name = "' . $dbname . '";
    private $username = "' . $username . '";
    private $password = "' . addslashes($successPassword) . '";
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
            
            $configFiles = [
                __DIR__ . '/config/database.php',
                'C:/xampp/htdocs/medical record/config/database.php'
            ];
            
            $updatedCount = 0;
            foreach ($configFiles as $configFile) {
                $configDir = dirname($configFile);
                
                if (is_dir($configDir)) {
                    // Create backup
                    if (file_exists($configFile)) {
                        copy($configFile, $configFile . '.backup.' . date('YmdHis'));
                    }
                    
                    // Write new configuration
                    if (file_put_contents($configFile, $configContent)) {
                        echo '<div class="status status-success">';
                        echo '<span class="icon">✓</span>';
                        echo '<span>Updated: <code>' . $configFile . '</code></span>';
                        echo '</div>';
                        $updatedCount++;
                    }
                }
            }
            
            if ($updatedCount === 0) {
                echo '<div class="status status-error">';
                echo '<span class="icon">✗</span>';
                echo '<span>Could not update any configuration files</span>';
                echo '</div>';
            }
            ?>
        </div>
        
        <!-- Step 5: Verify -->
        <div class="step">
            <h2>Step 5: Verify Setup</h2>
            <?php
            try {
                include_once __DIR__ . '/config/database.php';
                $database = new Database();
                $testConn = $database->getConnection();
                
                if ($testConn) {
                    echo '<div class="status status-success">';
                    echo '<span class="icon">✓</span>';
                    echo '<span>Configuration verified - Database class working correctly!</span>';
                    echo '</div>';
                    
                    // Check for users
                    $stmt = $testConn->query("SELECT COUNT(*) as count FROM users");
                    $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    
                    echo '<div class="detail">';
                    echo '<strong>Database Status:</strong><br>';
                    echo '• Connection: <span style="color: #10b981;">Active</span><br>';
                    echo '• Users in database: ' . $userCount . '<br>';
                    echo '• Password: <code>' . ($successPassword === '' ? '(empty)' : $successPassword) . '</code>';
                    echo '</div>';
                    
                    echo '<div style="margin-top: 20px; padding: 20px; background: #d1fae5; border-radius: 8px; border-left: 4px solid #10b981;">';
                    echo '<h3 style="color: #065f46; margin-bottom: 10px;">🎉 Setup Complete!</h3>';
                    echo '<p style="color: #065f46;">Your database is now configured and ready to use.</p>';
                    echo '</div>';
                    
                } else {
                    echo '<div class="status status-error">';
                    echo '<span class="icon">✗</span>';
                    echo '<span>Configuration verification failed</span>';
                    echo '</div>';
                }
                
            } catch (Exception $e) {
                echo '<div class="status status-error">';
                echo '<span class="icon">✗</span>';
                echo '<span>Verification error: ' . $e->getMessage() . '</span>';
                echo '</div>';
            }
            ?>
        </div>
        
        <!-- Final Actions -->
        <div style="margin-top: 30px; text-align: center;">
            <a href="register.html" class="btn btn-success">✓ Go to Registration</a>
            <a href="index.html" class="btn btn-success">✓ Go to Login</a>
            <a href="test-database-connection.php" class="btn">Run Connection Test</a>
        </div>
        
        <?php endif; ?>
        
    </div>
</body>
</html>
