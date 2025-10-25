<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Check - Medical Record System</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        h1 {
            color: #4f46e5;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .check-item {
            display: flex;
            align-items: center;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #f9fafb;
            border-left: 4px solid #e5e7eb;
        }
        
        .check-item.success {
            border-left-color: #10b981;
            background: #d1fae5;
        }
        
        .check-item.error {
            border-left-color: #ef4444;
            background: #fee2e2;
        }
        
        .check-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 20px;
        }
        
        .success .check-icon {
            background: #10b981;
            color: white;
        }
        
        .error .check-icon {
            background: #ef4444;
            color: white;
        }
        
        .check-info h3 {
            margin-bottom: 5px;
            color: #1f2937;
        }
        
        .check-info p {
            color: #6b7280;
            font-size: 14px;
        }
        
        .summary {
            margin-top: 30px;
            padding: 20px;
            background: #4f46e5;
            color: white;
            border-radius: 8px;
            text-align: center;
        }
        
        .summary h2 {
            margin-bottom: 10px;
        }
        
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: white;
            color: #4f46e5;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏥 Medical Record System - Installation Check</h1>
        
        <?php
        $checks = [];
        $allPassed = true;
        
        // Check PHP Version
        $phpVersion = phpversion();
        $phpOk = version_compare($phpVersion, '7.4.0', '>=');
        $checks[] = [
            'name' => 'PHP Version',
            'status' => $phpOk,
            'message' => $phpOk ? "PHP $phpVersion is installed ✓" : "PHP 7.4+ required (current: $phpVersion)"
        ];
        if (!$phpOk) $allPassed = false;
        
        // Check PDO MySQL Extension
        $pdoOk = extension_loaded('pdo_mysql');
        $checks[] = [
            'name' => 'PDO MySQL Extension',
            'status' => $pdoOk,
            'message' => $pdoOk ? 'PDO MySQL is enabled ✓' : 'PDO MySQL extension is not loaded'
        ];
        if (!$pdoOk) $allPassed = false;
        
        // Check Database Connection
        $dbOk = false;
        $dbMessage = '';
        try {
            include_once 'config/database.php';
            $database = new Database();
            $conn = $database->getConnection();
            if ($conn) {
                $dbOk = true;
                $dbMessage = 'Database connection successful ✓';
            }
        } catch (Exception $e) {
            $dbMessage = 'Database connection failed: ' . $e->getMessage();
        }
        $checks[] = [
            'name' => 'Database Connection',
            'status' => $dbOk,
            'message' => $dbMessage
        ];
        if (!$dbOk) $allPassed = false;
        
        // Check if tables exist
        $tablesOk = false;
        $tablesMessage = '';
        if ($dbOk) {
            try {
                $stmt = $conn->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                $requiredTables = ['users', 'patients', 'medical_records', 'appointments', 'lab_results'];
                $missingTables = array_diff($requiredTables, $tables);
                
                if (empty($missingTables)) {
                    $tablesOk = true;
                    $tablesMessage = 'All required tables exist ✓';
                } else {
                    $tablesMessage = 'Missing tables: ' . implode(', ', $missingTables);
                }
            } catch (Exception $e) {
                $tablesMessage = 'Error checking tables: ' . $e->getMessage();
            }
        } else {
            $tablesMessage = 'Cannot check tables (database not connected)';
        }
        $checks[] = [
            'name' => 'Database Tables',
            'status' => $tablesOk,
            'message' => $tablesMessage
        ];
        if (!$tablesOk) $allPassed = false;
        
        // Check if sample data exists
        $dataOk = false;
        $dataMessage = '';
        if ($dbOk && $tablesOk) {
            try {
                $stmt = $conn->query("SELECT COUNT(*) FROM users");
                $userCount = $stmt->fetchColumn();
                
                if ($userCount > 0) {
                    $dataOk = true;
                    $dataMessage = "Sample data loaded ($userCount users) ✓";
                } else {
                    $dataMessage = 'No users found - sample data may not be loaded';
                }
            } catch (Exception $e) {
                $dataMessage = 'Error checking sample data';
            }
        } else {
            $dataMessage = 'Cannot check sample data';
        }
        $checks[] = [
            'name' => 'Sample Data',
            'status' => $dataOk,
            'message' => $dataMessage
        ];
        
        // Check file permissions
        $filesOk = true;
        $requiredFiles = [
            'index.html',
            'dashboard.html',
            'patients.html',
            'appointments.html',
            'records.html'
        ];
        
        $missingFiles = [];
        foreach ($requiredFiles as $file) {
            if (!file_exists($file)) {
                $missingFiles[] = $file;
                $filesOk = false;
            }
        }
        
        $checks[] = [
            'name' => 'Required Files',
            'status' => $filesOk,
            'message' => $filesOk ? 'All HTML files exist ✓' : 'Missing files: ' . implode(', ', $missingFiles)
        ];
        if (!$filesOk) $allPassed = false;
        
        // Display checks
        foreach ($checks as $check) {
            $class = $check['status'] ? 'success' : 'error';
            $icon = $check['status'] ? '✓' : '✗';
            echo "
            <div class='check-item $class'>
                <div class='check-icon'>$icon</div>
                <div class='check-info'>
                    <h3>{$check['name']}</h3>
                    <p>{$check['message']}</p>
                </div>
            </div>
            ";
        }
        ?>
        
        <div class="summary">
            <?php if ($allPassed): ?>
                <h2>🎉 All Checks Passed!</h2>
                <p>Your Medical Record System is ready to use.</p>
                <a href="index.html" class="btn">Go to Login Page</a>
            <?php else: ?>
                <h2>⚠️ Setup Required</h2>
                <p>Please resolve the issues above before proceeding.</p>
                <a href="README.md" class="btn">View Setup Guide</a>
            <?php endif; ?>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #f9fafb; border-radius: 8px; text-align: center;">
            <p style="color: #6b7280; font-size: 14px;">
                <strong>Default Login:</strong> admin / admin123<br>
                Need help? Check README.md or QUICK_START.txt
            </p>
        </div>
    </div>
</body>
</html>
