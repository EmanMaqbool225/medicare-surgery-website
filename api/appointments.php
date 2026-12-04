<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'book') {
    $name   = trim($input['patient_name'] ?? '');
    $phone  = trim($input['patient_phone'] ?? '');
    $dept   = trim($input['department_name'] ?? '');
    $doctor = trim($input['doctor_name'] ?? '');
    $date   = trim($input['preferred_date'] ?? '');
    $time   = trim($input['preferred_time'] ?? '11:00 AM');
    $vType  = trim($input['visit_type'] ?? 'Surgical Consultation');
    $notes  = trim($input['notes'] ?? '');

    if ($name === '' || $phone === '' || $date === '') {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    $ref = 'MED-' . random_int(4020, 9999);
    $ins = $pdo->prepare("
        INSERT INTO appointments (booking_ref, user_id, patient_name, patient_phone, department_name, doctor_name, preferred_date, preferred_time, visit_type, notes, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')
    ");
    $ins->execute([$ref, $userId, $name, $phone, $dept, $doctor, $date, $time, $vType, $notes]);

    echo json_encode(['success' => true, 'booking_ref' => $ref]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
