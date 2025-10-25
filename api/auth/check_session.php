<?php
session_start();
include_once '../../config/cors.php';

if (isset($_SESSION['user_id'])) {
    http_response_code(200);
    echo json_encode(array(
        "success" => true,
        "authenticated" => true,
        "data" => array(
            "user_id" => $_SESSION['user_id'],
            "username" => $_SESSION['username'],
            "full_name" => $_SESSION['full_name'],
            "role" => $_SESSION['role']
        )
    ));
} else {
    http_response_code(401);
    echo json_encode(array(
        "success" => false,
        "authenticated" => false,
        "message" => "Not authenticated"
    ));
}
?>
