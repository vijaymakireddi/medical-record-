<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Registration - Medical Record System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 { color: #4f46e5; margin-bottom: 30px; }
        .test-section {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .test-section h2 {
            color: #1f2937;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .result {
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        pre {
            background: #1f2937;
            color: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            margin-top: 10px;
        }
        .btn {
            padding: 12px 24px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        .btn:hover { background: #4338ca; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Registration System Test</h1>
        
        <?php
        // Test 1: Check if registration file exists
        echo '<div class="test-section">';
        echo '<h2>Test 1: Check Registration File</h2>';
        $registerFile = 'api/auth/register.php';
        if (file_exists($registerFile)) {
            echo '<div class="result success">✓ Registration file exists: ' . $registerFile . '</div>';
        } else {
            echo '<div class="result error">✗ Registration file NOT found: ' . $registerFile . '</div>';
        }
        echo '</div>';
        
        // Test 2: Check database connection
        echo '<div class="test-section">';
        echo '<h2>Test 2: Database Connection</h2>';
        try {
            include_once 'config/database.php';
            $database = new Database();
            $db = $database->getConnection();
            if ($db) {
                echo '<div class="result success">✓ Database connection successful</div>';
                
                // Check if users table exists
                $stmt = $db->query("SHOW TABLES LIKE 'users'");
                if ($stmt->rowCount() > 0) {
                    echo '<div class="result success">✓ Users table exists</div>';
                } else {
                    echo '<div class="result error">✗ Users table NOT found</div>';
                }
            } else {
                echo '<div class="result error">✗ Database connection failed</div>';
            }
        } catch (Exception $e) {
            echo '<div class="result error">✗ Database error: ' . $e->getMessage() . '</div>';
        }
        echo '</div>';
        
        // Test 3: Check API endpoint URL
        echo '<div class="test-section">';
        echo '<h2>Test 3: API Configuration</h2>';
        echo '<p>Expected API URL: <strong>http://localhost/medical%20record/api/auth/register.php</strong></p>';
        echo '<p>Test this URL by clicking the button below:</p>';
        echo '<button class="btn" onclick="testEndpoint()">Test API Endpoint</button>';
        echo '<div id="endpointResult"></div>';
        echo '</div>';
        
        // Test 4: Manual registration test
        echo '<div class="test-section">';
        echo '<h2>Test 4: Manual Registration Test</h2>';
        echo '<button class="btn" onclick="testRegistration()">Test Registration</button>';
        echo '<div id="registrationResult"></div>';
        echo '</div>';
        
        // Test 5: Show configuration
        echo '<div class="test-section">';
        echo '<h2>Test 5: Current Configuration</h2>';
        echo '<p><strong>Base Path:</strong> ' . __DIR__ . '</p>';
        echo '<p><strong>Server Name:</strong> ' . $_SERVER['SERVER_NAME'] . '</p>';
        echo '<p><strong>Document Root:</strong> ' . $_SERVER['DOCUMENT_ROOT'] . '</p>';
        echo '</div>';
        ?>
        
        <div class="test-section">
            <h2>Quick Fixes</h2>
            <p>If registration is not working, try these solutions:</p>
            <ol style="margin-left: 20px; margin-top: 10px;">
                <li>Ensure XAMPP Apache and MySQL are running (green in control panel)</li>
                <li>Database must be imported (check phpMyAdmin)</li>
                <li>Check browser console (F12) for error messages</li>
                <li>Try accessing: <a href="api/auth/register.php" target="_blank">api/auth/register.php</a> directly</li>
                <li>Clear browser cache and cookies</li>
            </ol>
        </div>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="register.html" class="btn">Go to Registration Page</a>
            <a href="index.html" class="btn" style="background: #10b981;">Go to Login Page</a>
        </div>
    </div>
    
    <script>
        function testEndpoint() {
            const resultDiv = document.getElementById('endpointResult');
            resultDiv.innerHTML = '<p>Testing endpoint...</p>';
            
            fetch('api/auth/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                resultDiv.innerHTML = '<div class="result success">✓ Endpoint accessible! Response: ' + JSON.stringify(data) + '</div>';
            })
            .catch(error => {
                resultDiv.innerHTML = '<div class="result error">✗ Endpoint error: ' + error.message + '</div>';
            });
        }
        
        function testRegistration() {
            const resultDiv = document.getElementById('registrationResult');
            resultDiv.innerHTML = '<p>Testing registration...</p>';
            
            const testData = {
                full_name: 'Test User',
                username: 'testuser' + Date.now(),
                email: 'test' + Date.now() + '@example.com',
                role: 'nurse',
                password: 'test123'
            };
            
            fetch('api/auth/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(testData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultDiv.innerHTML = '<div class="result success">✓ Registration successful!<pre>' + JSON.stringify(data, null, 2) + '</pre></div>';
                } else {
                    resultDiv.innerHTML = '<div class="result error">✗ Registration failed: ' + data.message + '<pre>' + JSON.stringify(data, null, 2) + '</pre></div>';
                }
            })
            .catch(error => {
                resultDiv.innerHTML = '<div class="result error">✗ Network error: ' + error.message + '</div>';
            });
        }
    </script>
</body>
</html>
