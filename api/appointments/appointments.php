<?php
include_once '../../config/cors.php';
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single appointment
            $query = "SELECT a.*, 
                     CONCAT(p.first_name, ' ', p.last_name) as patient_name,
                     p.phone as patient_phone,
                     u.full_name as doctor_name
                     FROM appointments a
                     JOIN patients p ON a.patient_id = p.patient_id
                     JOIN users u ON a.doctor_id = u.user_id
                     WHERE a.appointment_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_GET['id']);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $appointment = $stmt->fetch(PDO::FETCH_ASSOC);
                echo json_encode(array("success" => true, "data" => $appointment));
            } else {
                http_response_code(404);
                echo json_encode(array("success" => false, "message" => "Appointment not found"));
            }
        } else {
            // Get appointments with filters
            $status = isset($_GET['status']) ? $_GET['status'] : '';
            $date = isset($_GET['date']) ? $_GET['date'] : '';
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $offset = ($page - 1) * $limit;
            
            $query = "SELECT a.*, 
                     CONCAT(p.first_name, ' ', p.last_name) as patient_name,
                     p.phone as patient_phone,
                     u.full_name as doctor_name
                     FROM appointments a
                     JOIN patients p ON a.patient_id = p.patient_id
                     JOIN users u ON a.doctor_id = u.user_id
                     WHERE 1=1";
            
            if ($status) {
                $query .= " AND a.status = :status";
            }
            if ($date) {
                $query .= " AND DATE(a.appointment_date) = :date";
            }
            
            $query .= " ORDER BY a.appointment_date ASC LIMIT :limit OFFSET :offset";
            
            $stmt = $db->prepare($query);
            if ($status) $stmt->bindParam(':status', $status);
            if ($date) $stmt->bindParam(':date', $date);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(array("success" => true, "data" => $appointments));
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        $query = "INSERT INTO appointments 
                 (patient_id, doctor_id, appointment_date, duration, reason, notes) 
                 VALUES 
                 (:patient_id, :doctor_id, :appointment_date, :duration, :reason, :notes)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':patient_id', $data->patient_id);
        $stmt->bindParam(':doctor_id', $data->doctor_id);
        $stmt->bindParam(':appointment_date', $data->appointment_date);
        $stmt->bindParam(':duration', $data->duration);
        $stmt->bindParam(':reason', $data->reason);
        $stmt->bindParam(':notes', $data->notes);
        
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(array(
                "success" => true,
                "message" => "Appointment created successfully",
                "appointment_id" => $db->lastInsertId()
            ));
        } else {
            http_response_code(500);
            echo json_encode(array("success" => false, "message" => "Failed to create appointment"));
        }
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        
        $query = "UPDATE appointments SET 
                 appointment_date = :appointment_date,
                 duration = :duration,
                 status = :status,
                 reason = :reason,
                 notes = :notes
                 WHERE appointment_id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data->appointment_id);
        $stmt->bindParam(':appointment_date', $data->appointment_date);
        $stmt->bindParam(':duration', $data->duration);
        $stmt->bindParam(':status', $data->status);
        $stmt->bindParam(':reason', $data->reason);
        $stmt->bindParam(':notes', $data->notes);
        
        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Appointment updated successfully"));
        } else {
            http_response_code(500);
            echo json_encode(array("success" => false, "message" => "Failed to update appointment"));
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['id'])) {
            $query = "DELETE FROM appointments WHERE appointment_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_GET['id']);
            
            if ($stmt->execute()) {
                echo json_encode(array("success" => true, "message" => "Appointment deleted successfully"));
            } else {
                http_response_code(500);
                echo json_encode(array("success" => false, "message" => "Failed to delete appointment"));
            }
        }
        break;
}
?>
