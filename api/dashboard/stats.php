<?php
include_once '../../config/cors.php';
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get dashboard statistics
$stats = array();

// Total patients
$query = "SELECT COUNT(*) as total FROM patients";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_patients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Today's appointments
$query = "SELECT COUNT(*) as total FROM appointments WHERE DATE(appointment_date) = CURDATE() AND status = 'scheduled'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['today_appointments'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total medical records
$query = "SELECT COUNT(*) as total FROM medical_records";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_records'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Pending lab results
$query = "SELECT COUNT(*) as total FROM lab_results WHERE status = 'pending'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['pending_labs'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Recent appointments
$query = "SELECT a.*, 
         CONCAT(p.first_name, ' ', p.last_name) as patient_name,
         u.full_name as doctor_name
         FROM appointments a
         JOIN patients p ON a.patient_id = p.patient_id
         JOIN users u ON a.doctor_id = u.user_id
         WHERE a.appointment_date >= NOW()
         ORDER BY a.appointment_date ASC
         LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['upcoming_appointments'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent patients
$query = "SELECT * FROM patients ORDER BY created_at DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['recent_patients'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(array("success" => true, "data" => $stats));
?>
