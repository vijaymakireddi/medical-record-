<?php
include_once '../../config/cors.php';
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single medical record
            $query = "SELECT mr.*, 
                     CONCAT(p.first_name, ' ', p.last_name) as patient_name,
                     u.full_name as doctor_name
                     FROM medical_records mr
                     JOIN patients p ON mr.patient_id = p.patient_id
                     JOIN users u ON mr.doctor_id = u.user_id
                     WHERE mr.record_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_GET['id']);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $record = $stmt->fetch(PDO::FETCH_ASSOC);
                echo json_encode(array("success" => true, "data" => $record));
            } else {
                http_response_code(404);
                echo json_encode(array("success" => false, "message" => "Record not found"));
            }
        } elseif (isset($_GET['patient_id'])) {
            // Get all records for a patient
            $query = "SELECT mr.*, 
                     u.full_name as doctor_name
                     FROM medical_records mr
                     JOIN users u ON mr.doctor_id = u.user_id
                     WHERE mr.patient_id = :patient_id
                     ORDER BY mr.visit_date DESC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':patient_id', $_GET['patient_id']);
            $stmt->execute();
            
            $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(array("success" => true, "data" => $records));
        } else {
            // Get all medical records with pagination
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $offset = ($page - 1) * $limit;
            
            $query = "SELECT mr.*, 
                     CONCAT(p.first_name, ' ', p.last_name) as patient_name,
                     u.full_name as doctor_name
                     FROM medical_records mr
                     JOIN patients p ON mr.patient_id = p.patient_id
                     JOIN users u ON mr.doctor_id = u.user_id
                     ORDER BY mr.visit_date DESC
                     LIMIT :limit OFFSET :offset";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get total count
            $countQuery = "SELECT COUNT(*) as total FROM medical_records";
            $countStmt = $db->prepare($countQuery);
            $countStmt->execute();
            $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            echo json_encode(array(
                "success" => true,
                "data" => $records,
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
        
        $query = "INSERT INTO medical_records 
                 (patient_id, doctor_id, visit_date, diagnosis, symptoms, treatment, prescriptions, notes, follow_up_date) 
                 VALUES 
                 (:patient_id, :doctor_id, :visit_date, :diagnosis, :symptoms, :treatment, :prescriptions, :notes, :follow_up_date)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':patient_id', $data->patient_id);
        $stmt->bindParam(':doctor_id', $data->doctor_id);
        $stmt->bindParam(':visit_date', $data->visit_date);
        $stmt->bindParam(':diagnosis', $data->diagnosis);
        $stmt->bindParam(':symptoms', $data->symptoms);
        $stmt->bindParam(':treatment', $data->treatment);
        $stmt->bindParam(':prescriptions', $data->prescriptions);
        $stmt->bindParam(':notes', $data->notes);
        $stmt->bindParam(':follow_up_date', $data->follow_up_date);
        
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(array(
                "success" => true,
                "message" => "Medical record created successfully",
                "record_id" => $db->lastInsertId()
            ));
        } else {
            http_response_code(500);
            echo json_encode(array("success" => false, "message" => "Failed to create record"));
        }
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        
        $query = "UPDATE medical_records SET 
                 diagnosis = :diagnosis,
                 symptoms = :symptoms,
                 treatment = :treatment,
                 prescriptions = :prescriptions,
                 notes = :notes,
                 follow_up_date = :follow_up_date
                 WHERE record_id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data->record_id);
        $stmt->bindParam(':diagnosis', $data->diagnosis);
        $stmt->bindParam(':symptoms', $data->symptoms);
        $stmt->bindParam(':treatment', $data->treatment);
        $stmt->bindParam(':prescriptions', $data->prescriptions);
        $stmt->bindParam(':notes', $data->notes);
        $stmt->bindParam(':follow_up_date', $data->follow_up_date);
        
        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Record updated successfully"));
        } else {
            http_response_code(500);
            echo json_encode(array("success" => false, "message" => "Failed to update record"));
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            $query = "DELETE FROM medical_records WHERE record_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_GET['id']);
            
            if ($stmt->execute()) {
                echo json_encode(array("success" => true, "message" => "Record deleted successfully"));
            } else {
                http_response_code(500);
                echo json_encode(array("success" => false, "message" => "Failed to delete record"));
            }
        }
        break;
}
?>
