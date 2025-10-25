<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test - Medical Record System</title>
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
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        h1::before {
            content: '🔌';
            font-size: 32px;
        }
        
        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
        }
        
        .test-box {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #e5e7eb;
        }
        
        .test-box h2 {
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
        
        .detail strong {
            color: #4f46e5;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        table th,
        table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        table th {
            background: #f9fafb;
            font-weight: 600;
            color: #1f2937;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s;
            margin: 5px;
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
        
        .instructions {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .instructions h3 {
            color: #1e40af;
            margin-bottom: 10px;
        }
        
        .instructions ol {
            margin-left: 20px;
        }
        
        .instructions li {
            margin-bottom: 8px;
            color: #1f2937;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Database Connection Test</h1>
        <p class="subtitle">Testing connection to MySQL database for Medical Record System</p>
        
        <?php
        $allPassed = true;
        
        // Test 1: Check if database config file exists
        echo '<div class="test-box">';
        echo '<h2>Test 1: Configuration File</h2>';
        
        if (file_exists('config/database.php')) {
            echo '<div class="status status-success">';
            echo '<span class="icon">✓</span>';
            echo '<span>Database configuration file found</span>';
            echo '</div>';
            echo '<div class="detail">';
            echo '<strong>File Path:</strong> config/database.php';
            echo '</div>';
        } else {
            echo '<div class="status status-error">';
            echo '<span class="icon">✗</span>';
            echo '<span>Database configuration file NOT found</span>';
            echo '</div>';
            $allPassed = false;
        }
        echo '</div>';
        
        // Test 2: Check if PDO MySQL extension is loaded
        echo '<div class="test-box">';
        echo '<h2>Test 2: PDO MySQL Extension</h2>';
        
        if (extension_loaded('pdo_mysql')) {
            echo '<div class="status status-success">';
            echo '<span class="icon">✓</span>';
            echo '<span>PDO MySQL extension is loaded</span>';
            echo '</div>';
        } else {
            echo '<div class="status status-error">';
            echo '<span class="icon">✗</span>';
            echo '<span>PDO MySQL extension is NOT loaded</span>';
            echo '</div>';
            echo '<div class="status status-warning">';
            echo '<span class="icon">⚠</span>';
            echo '<span>Enable pdo_mysql extension in php.ini</span>';
            echo '</div>';
            $allPassed = false;
        }
        echo '</div>';
        
        // Test 3: Test database connection
        echo '<div class="test-box">';
        echo '<h2>Test 3: Database Connection</h2>';
        
        try {
            include_once 'config/database.php';
            $database = new Database();
            $conn = $database->getConnection();
            
            if ($conn) {
                echo '<div class="status status-success">';
                echo '<span class="icon">✓</span>';
                echo '<span>Successfully connected to MySQL database</span>';
                echo '</div>';
                
                echo '<div class="detail">';
                echo '<strong>Host:</strong> localhost<br>';
                echo '<strong>Database:</strong> medical_record_system<br>';
                echo '<strong>Status:</strong> Connected';
                echo '</div>';
                
                // Test 4: Check database tables
                echo '</div>';
                echo '<div class="test-box">';
                echo '<h2>Test 4: Database Tables</h2>';
                
                $stmt = $conn->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                if (count($tables) > 0) {
                    echo '<div class="status status-success">';
                    echo '<span class="icon">✓</span>';
                    echo '<span>Found ' . count($tables) . ' table(s) in database</span>';
                    echo '</div>';
                    
                    echo '<div class="detail">';
                    echo '<strong>Tables:</strong>';
                    echo '<table>';
                    echo '<thead><tr><th>#</th><th>Table Name</th><th>Status</th></tr></thead>';
                    echo '<tbody>';
                    
                    $requiredTables = ['users', 'patients', 'medical_records', 'appointments', 'lab_results'];
                    $i = 1;
                    foreach ($tables as $table) {
                        $isRequired = in_array($table, $requiredTables);
                        $status = $isRequired ? '✓ Required' : '• Found';
                        echo "<tr><td>$i</td><td>$table</td><td>$status</td></tr>";
                        $i++;
                    }
                    
                    echo '</tbody></table>';
                    echo '</div>';
                    
                    // Check for missing required tables
                    $missingTables = array_diff($requiredTables, $tables);
                    if (!empty($missingTables)) {
                        echo '<div class="status status-warning">';
                        echo '<span class="icon">⚠</span>';
                        echo '<span>Missing required tables: ' . implode(', ', $missingTables) . '</span>';
                        echo '</div>';
                        $allPassed = false;
                    }
                } else {
                    echo '<div class="status status-error">';
                    echo '<span class="icon">✗</span>';
                    echo '<span>No tables found in database</span>';
                    echo '</div>';
                    echo '<div class="status status-warning">';
                    echo '<span class="icon">⚠</span>';
                    echo '<span>You need to import database/medical_records.sql</span>';
                    echo '</div>';
                    $allPassed = false;
                }
                
                // Test 5: Check users table
                if (in_array('users', $tables)) {
                    echo '</div>';
                    echo '<div class="test-box">';
                    echo '<h2>Test 5: Users Table</h2>';
                    
                    $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
                    $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    
                    if ($userCount > 0) {
                        echo '<div class="status status-success">';
                        echo '<span class="icon">✓</span>';
                        echo '<span>Found ' . $userCount . ' user(s) in database</span>';
                        echo '</div>';
                        
                        // Show sample users
                        $stmt = $conn->query("SELECT user_id, username, full_name, role FROM users LIMIT 5");
                        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        echo '<div class="detail">';
                        echo '<strong>Sample Users:</strong>';
                        echo '<table>';
                        echo '<thead><tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th></tr></thead>';
                        echo '<tbody>';
                        foreach ($users as $user) {
                            echo '<tr>';
                            echo '<td>' . $user['user_id'] . '</td>';
                            echo '<td>' . $user['username'] . '</td>';
                            echo '<td>' . $user['full_name'] . '</td>';
                            echo '<td>' . $user['role'] . '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                        echo '</div>';
                    } else {
                        echo '<div class="status status-warning">';
                        echo '<span class="icon">⚠</span>';
                        echo '<span>Users table is empty</span>';
                        echo '</div>';
                    }
                }
                
            } else {
                echo '<div class="status status-error">';
                echo '<span class="icon">✗</span>';
                echo '<span>Failed to connect to database</span>';
                echo '</div>';
                $allPassed = false;
            }
            
        } catch (Exception $e) {
            echo '<div class="status status-error">';
            echo '<span class="icon">✗</span>';
            echo '<span>Database connection error</span>';
            echo '</div>';
            
            echo '<div class="detail">';
            echo '<strong>Error:</strong> ' . $e->getMessage();
            echo '</div>';
            
            $allPassed = false;
        }
        
        echo '</div>';
        
        // Final Summary
        echo '<div class="test-box" style="border-left-color: ' . ($allPassed ? '#10b981' : '#ef4444') . ';">';
        echo '<h2>Summary</h2>';
        
        if ($allPassed) {
            echo '<div class="status status-success">';
            echo '<span class="icon">🎉</span>';
            echo '<span><strong>All tests passed!</strong> Database is connected and ready to use.</span>';
            echo '</div>';
        } else {
            echo '<div class="status status-error">';
            echo '<span class="icon">⚠</span>';
            echo '<span><strong>Some tests failed.</strong> Please follow the instructions below.</span>';
            echo '</div>';
        }
        
        echo '</div>';
        ?>
        
        <?php if (!$allPassed): ?>
        <div class="instructions">
            <h3>📋 How to Fix Database Connection Issues</h3>
            <ol>
                <li><strong>Start XAMPP Services:</strong>
                    <ul style="margin-left: 20px; margin-top: 5px;">
                        <li>Open XAMPP Control Panel</li>
                        <li>Click "Start" next to Apache (should turn green)</li>
                        <li>Click "Start" next to MySQL (should turn green)</li>
                    </ul>
                </li>
                <li><strong>Import Database:</strong>
                    <ul style="margin-left: 20px; margin-top: 5px;">
                        <li>Open phpMyAdmin: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a></li>
                        <li>Click "Import" tab</li>
                        <li>Choose file: <code>database/medical_records.sql</code></li>
                        <li>Click "Go" button</li>
                    </ul>
                </li>
                <li><strong>Verify Connection:</strong>
                    <ul style="margin-left: 20px; margin-top: 5px;">
                        <li>Refresh this page</li>
                        <li>All tests should pass</li>
                    </ul>
                </li>
            </ol>
        </div>
        <?php endif; ?>
        
        <div style="margin-top: 30px; text-align: center;">
            <?php if ($allPassed): ?>
                <a href="index.html" class="btn btn-success">✓ Go to Login Page</a>
                <a href="register.html" class="btn btn-success">✓ Register New User</a>
            <?php else: ?>
                <a href="http://localhost/phpmyadmin" target="_blank" class="btn">Open phpMyAdmin</a>
                <a href="javascript:location.reload()" class="btn">Refresh Test</a>
            <?php endif; ?>
            <a href="welcome.html" class="btn">Back to Welcome</a>
        </div>
    </div>
</body>
</html>
