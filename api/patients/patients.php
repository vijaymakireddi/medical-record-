<?php
include_once '../../config/cors.php';
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single patient
            $query = "SELECT * FROM patients WHERE patient_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_GET['id']);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $patient = $stmt->fetch(PDO::FETCH_ASSOC);
                echo json_encode(array("success" => true, "data" => $patient));
            } else {
                http_response_code(404);
                echo json_encode(array("success" => false, "message" => "Patient not found"));
            }
        } else {
            // Get all patients with search and pagination
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $offset = ($page - 1) * $limit;
            
            $query = "SELECT * FROM patients WHERE 
                     CONCAT(first_name, ' ', last_name) LIKE :search 
                     OR phone LIKE :search 
                     OR email LIKE :search 
                     ORDER BY created_at DESC 
                     LIMIT :limit OFFSET :offset";
            
            $stmt = $db->prepare($query);
            $searchParam = "%{$search}%";
            $stmt->bindParam(':search', $searchParam);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count
            $countQuery = "SELECT COUNT(*) as total FROM patients WHERE 
                          CONCAT(first_name, ' ', last_name) LIKE :search 
                          OR phone LIKE :search 
                          OR email LIKE :search";
            $countStmt = $db->prepare($countQuery);
            $countStmt->bindParam(':search', $searchParam);
            $countStmt->execute();
            $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            echo json_encode(array(
                "success" => true,
                "data" => $patients,
                "pagination" => array(
                    "total" => $total,
                    "page" => $page,
                    "limit" => $limit,
                    "pages" => ceil($total / $limit)
                )
            ));
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        $query = "INSERT INTO patients 
                 (first_name, last_name, date_of_birth, gender, blood_type, phone, email, address, emergency_contact_name, emergency_contact_phone) 
                 VALUES 
                 (:first_name, :last_name, :dob, :gender, :blood_type, :phone, :email, :address, :ec_name, :ec_phone)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':first_name', $data->first_name);
        $stmt->bindParam(':last_name', $data->last_name);
        $stmt->bindParam(':dob', $data->date_of_birth);
        $stmt->bindParam(':gender', $data->gender);
        $stmt->bindParam(':blood_type', $data->blood_type);
        $stmt->bindParam(':phone', $data->phone);
        $stmt->bindParam(':email', $data->email);
        $stmt->bindParam(':address', $data->address);
        $stmt->bindParam(':ec_name', $data->emergency_contact_name);
        $stmt->bindParam(':ec_phone', $data->emergency_contact_phone);
        
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(array(
                "success" => true,
                "message" => "Patient created successfully",
                "patient_id" => $db->lastInsertId()
            ));
        } else {
            http_response_code(500);
            echo json_encode(array("success" => false, "message" => "Failed to create patient"));
        }
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        
        $query = "UPDATE patients SET 
                 first_name = :first_name,
                 last_name = :last_name,
                 date_of_birth = :dob,
                 gender = :gender,
                 blood_type = :blood_type,
                 phone = :phone,
                 email = :email,
                 address = :address,
                 emergency_contact_name = :ec_name,
                 emergency_contact_phone = :ec_phone
                 WHERE patient_id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data->patient_id);
        $stmt->bindParam(':first_name', $data->first_name);
        $stmt->bindParam(':last_name', $data->last_name);
        $stmt->bindParam(':dob', $data->date_of_birth);
        $stmt->bindParam(':gender', $data->gender);
        $stmt->bindParam(':blood_type', $data->blood_type);
        $stmt->bindParam(':phone', $data->phone);
        $stmt->bindParam(':email', $data->email);
        $stmt->bindParam(':address', $data->address);
        $stmt->bindParam(':ec_name', $data->emergency_contact_name);
        $stmt->bindParam(':ec_phone', $data->emergency_contact_phone);
        
        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Patient updated successfully"));
        } else {
            http_response_code(500);
            echo json_encode(array("success" => false, "message" => "Failed to update patient"));
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            $query = "DELETE FROM patients WHERE patient_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_GET['id']);
            
            if ($stmt->execute()) {
                echo json_encode(array("success" => true, "message" => "Patient deleted successfully"));
            } else {
                http_response_code(500);
                echo json_encode(array("success" => false, "message" => "Failed to delete patient"));
            }
        }
        break;
}
?>
