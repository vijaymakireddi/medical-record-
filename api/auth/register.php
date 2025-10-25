<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors to user
ini_set('log_errors', 1);

include_once '../../config/cors.php';
include_once '../../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        http_response_code(500);
        echo json_encode(array(
            "success" => false,
            "message" => "Database connection failed. Please check your database settings."
        ));
        exit();
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        "success" => false,
        "message" => "Database connection error: " . $e->getMessage()
    ));
    exit();
}

$data = json_decode(file_get_contents("php://input"));

// Validate required fields
if (!empty($data->username) && !empty($data->password) && !empty($data->email) && 
    !empty($data->full_name) && !empty($data->role)) {
    
    // Validate role
    $allowedRoles = ['doctor', 'nurse', 'receptionist'];
    if (!in_array($data->role, $allowedRoles)) {
        http_response_code(400);
        echo json_encode(array(
            "success" => false,
            "message" => "Invalid role selected"
        ));
        exit();
    }
    
    // Check if username already exists
    $checkQuery = "SELECT user_id FROM users WHERE username = :username LIMIT 1";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(":username", $data->username);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(array(
            "success" => false,
            "message" => "Username already exists. Please choose another."
        ));
        exit();
    }
    
    // Check if email already exists
    $checkEmailQuery = "SELECT user_id FROM users WHERE email = :email LIMIT 1";
    $checkEmailStmt = $db->prepare($checkEmailQuery);
    $checkEmailStmt->bindParam(":email", $data->email);
    $checkEmailStmt->execute();
    
    if ($checkEmailStmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(array(
            "success" => false,
            "message" => "Email already registered. Please use another email."
        ));
        exit();
    }
    
    // Validate email format
    if (!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(array(
            "success" => false,
            "message" => "Invalid email format"
        ));
        exit();
    }
    
    // Validate password length
    if (strlen($data->password) < 6) {
        http_response_code(400);
        echo json_encode(array(
            "success" => false,
            "message" => "Password must be at least 6 characters long"
        ));
        exit();
    }
    
    // Hash the password
    $hashedPassword = password_hash($data->password, PASSWORD_DEFAULT);
    
    // Insert new user
    try {
        $query = "INSERT INTO users (username, password, email, full_name, role, is_active) 
                  VALUES (:username, :password, :email, :full_name, :role, TRUE)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":username", $data->username);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":email", $data->email);
        $stmt->bindParam(":full_name", $data->full_name);
        $stmt->bindParam(":role", $data->role);
        
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(array(
                "success" => true,
                "message" => "Registration successful! You can now login.",
                "data" => array(
                    "user_id" => $db->lastInsertId(),
                    "username" => $data->username,
                    "full_name" => $data->full_name,
                    "email" => $data->email,
                    "role" => $data->role
                )
            ));
        } else {
            http_response_code(500);
            echo json_encode(array(
                "success" => false,
                "message" => "Registration failed. Please try again."
            ));
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array(
            "success" => false,
            "message" => "Database error: " . $e->getMessage()
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        "success" => false,
        "message" => "All fields are required"
    ));
}
?>
