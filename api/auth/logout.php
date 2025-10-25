<?php
session_start();
include_once '../../config/cors.php';

session_unset();
session_destroy();

http_response_code(200);
echo json_encode(array(
    "success" => true,
    "message" => "Logout successful"
));
?>
