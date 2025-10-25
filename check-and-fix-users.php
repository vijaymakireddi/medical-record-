<!DOCTYPE html>
<html>
<head>
    <title>Check & Fix Users</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: 600; }
        button { background: #007bff; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin: 5px; }
        button:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; color: #d63384; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Check & Fix Database Users</h1>
        
        <?php
        include_once 'config/database.php';
        
        $database = new Database();
        $db = $database->getConnection();
        
        if (!$db) {
            echo '<div class="error">';
            echo '<h2>❌ Database Connection Failed</h2>';
            echo '<p>Cannot connect to database. Please run the <a href="find-password.php">Password Finder</a> first.</p>';
            echo '</div>';
            exit();
        }
        
        echo '<div class="success">';
        echo '<h3>✅ Database Connected</h3>';
        echo '</div>';
        
        // Check if users table exists
        try {
            $stmt = $db->query("SHOW TABLES LIKE 'users'");
            if ($stmt->rowCount() == 0) {
                echo '<div class="error">';
                echo '<h3>❌ Users Table Not Found</h3>';
                echo '<p>The users table does not exist. Importing schema...</p>';
                echo '</div>';
                
                // Import schema
                $sqlFile = __DIR__ . '/database/medical_records.sql';
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    try {
                        $db->exec($sql);
                        echo '<div class="success"><p>✓ Schema imported successfully!</p></div>';
                        echo '<meta http-equiv="refresh" content="2">';
                    } catch (PDOException $e) {
                        echo '<div class="error"><p>Import error: ' . $e->getMessage() . '</p></div>';
                    }
                }
                exit();
            }
            
            // Check existing users
            echo '<h3>Current Users in Database:</h3>';
            $stmt = $db->query("SELECT user_id, username, email, full_name, role, is_active FROM users");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($users) > 0) {
                echo '<table>';
                echo '<thead><tr><th>ID</th><th>Username</th><th>Full Name</th><th>Email</th><th>Role</th><th>Active</th></tr></thead>';
                echo '<tbody>';
                foreach ($users as $user) {
                    $activeStatus = $user['is_active'] ? '✓ Yes' : '✗ No';
                    $activeColor = $user['is_active'] ? 'green' : 'red';
                    echo '<tr>';
                    echo '<td>' . $user['user_id'] . '</td>';
                    echo '<td><strong>' . $user['username'] . '</strong></td>';
                    echo '<td>' . $user['full_name'] . '</td>';
                    echo '<td>' . $user['email'] . '</td>';
                    echo '<td>' . ucfirst($user['role']) . '</td>';
                    echo '<td style="color: ' . $activeColor . ';">' . $activeStatus . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table>';
                
                // Check if admin exists
                $adminExists = false;
                foreach ($users as $user) {
                    if ($user['username'] === 'admin') {
                        $adminExists = true;
                        echo '<div class="info">';
                        echo '<h4>Admin Account Found</h4>';
                        echo '<p>Username: <code>admin</code></p>';
                        echo '<p>Status: ' . ($user['is_active'] ? '<span style="color: green;">Active</span>' : '<span style="color: red;">Inactive</span>') . '</p>';
                        
                        // Test password
                        $testPassword = 'admin123';
                        $stmt = $db->prepare("SELECT password FROM users WHERE username = 'admin'");
                        $stmt->execute();
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if (password_verify($testPassword, $row['password'])) {
                            echo '<p>Password: <code>admin123</code> ✓ Correct</p>';
                            echo '</div>';
                            
                            if ($user['is_active']) {
                                echo '<div class="success">';
                                echo '<h3>🎉 Everything is Correct!</h3>';
                                echo '<p>The admin account exists and the password is correct.</p>';
                                echo '<p><strong>Try logging in again:</strong></p>';
                                echo '<ul>';
                                echo '<li>Username: <code>admin</code></li>';
                                echo '<li>Password: <code>admin123</code></li>';
                                echo '</ul>';
                                echo '<a href="index.html"><button class="btn-success">Go to Login Page</button></a>';
                                echo '</div>';
                            } else {
                                echo '<div class="error">';
                                echo '<h4>⚠️ Account is Inactive</h4>';
                                echo '<p>The admin account exists but is disabled.</p>';
                                echo '<form method="POST">';
                                echo '<button type="submit" name="activate_admin">Activate Admin Account</button>';
                                echo '</form>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p>Password: <span style="color: red;">✗ Wrong hash</span></p>';
                            echo '</div>';
                            echo '<div class="error">';
                            echo '<h4>⚠️ Password Hash is Wrong</h4>';
                            echo '<p>The admin account exists but the password hash doesn\'t match "admin123".</p>';
                            echo '<form method="POST">';
                            echo '<button type="submit" name="fix_admin_password">Fix Admin Password</button>';
                            echo '</form>';
                            echo '</div>';
                        }
                        break;
                    }
                }
                
                if (!$adminExists) {
                    echo '<div class="error">';
                    echo '<h4>❌ Admin Account Not Found</h4>';
                    echo '<p>The users table exists but there is no admin account.</p>';
                    echo '<form method="POST">';
                    echo '<button type="submit" name="create_admin">Create Admin Account</button>';
                    echo '</form>';
                    echo '</div>';
                }
                
            } else {
                echo '<div class="error">';
                echo '<h4>❌ No Users Found</h4>';
                echo '<p>The users table is empty.</p>';
                echo '<form method="POST">';
                echo '<button type="submit" name="create_default_users">Create Default Users</button>';
                echo '</form>';
                echo '</div>';
            }
            
            // Handle form submissions
            if (isset($_POST['create_admin']) || isset($_POST['create_default_users'])) {
                $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
                
                $insertQuery = "INSERT INTO users (username, password, email, full_name, role, is_active) VALUES 
                    ('admin', :password, 'admin@medical.com', 'System Administrator', 'admin', 1)";
                
                try {
                    $stmt = $db->prepare($insertQuery);
                    $stmt->bindParam(':password', $passwordHash);
                    $stmt->execute();
                    
                    echo '<div class="success">';
                    echo '<h4>✅ Admin Account Created!</h4>';
                    echo '<p>Username: <code>admin</code></p>';
                    echo '<p>Password: <code>admin123</code></p>';
                    echo '<p><a href="index.html"><button class="btn-success">Go to Login</button></a></p>';
                    echo '</div>';
                    echo '<meta http-equiv="refresh" content="2;url=index.html">';
                } catch (PDOException $e) {
                    echo '<div class="error"><p>Error: ' . $e->getMessage() . '</p></div>';
                }
            }
            
            if (isset($_POST['fix_admin_password'])) {
                $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
                $updateQuery = "UPDATE users SET password = :password WHERE username = 'admin'";
                
                try {
                    $stmt = $db->prepare($updateQuery);
                    $stmt->bindParam(':password', $passwordHash);
                    $stmt->execute();
                    
                    echo '<div class="success">';
                    echo '<h4>✅ Password Fixed!</h4>';
                    echo '<p>The admin password has been reset to: <code>admin123</code></p>';
                    echo '<p><a href="index.html"><button class="btn-success">Go to Login</button></a></p>';
                    echo '</div>';
                    echo '<meta http-equiv="refresh" content="2;url=index.html">';
                } catch (PDOException $e) {
                    echo '<div class="error"><p>Error: ' . $e->getMessage() . '</p></div>';
                }
            }
            
            if (isset($_POST['activate_admin'])) {
                $updateQuery = "UPDATE users SET is_active = 1 WHERE username = 'admin'";
                $db->exec($updateQuery);
                
                echo '<div class="success">';
                echo '<h4>✅ Account Activated!</h4>';
                echo '<p><a href="index.html"><button class="btn-success">Go to Login</button></a></p>';
                echo '</div>';
                echo '<meta http-equiv="refresh" content="2;url=index.html">';
            }
            
        } catch (PDOException $e) {
            echo '<div class="error">';
            echo '<h3>Error</h3>';
            echo '<p>' . $e->getMessage() . '</p>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
