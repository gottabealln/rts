<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$fullName    = trim((string)($input['name'] ?? ''));
$email       = trim((string)($input['email'] ?? ''));
$phone       = trim((string)($input['phone'] ?? ''));
$stage       = trim((string)($input['stage'] ?? 'student'));
$inquiryType = trim((string)($input['inquiry_type'] ?? 'counselling'));
$message     = trim((string)($input['message'] ?? ''));

$allowedTypes = ['counselling', 'assessment', 'contact'];
if (!in_array($inquiryType, $allowedTypes, true)) {
    $inquiryType = 'counselling';
}

if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '') {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please provide a valid full name, email address, and phone number.',
    ]);
    exit;
}

$pdo = getDbConnection();
if (!$pdo) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection is currently unavailable. Please start MySQL in XAMPP and try again.',
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO leads (inquiry_type, full_name, email, phone, stage, message)
         VALUES (:inquiry_type, :full_name, :email, :phone, :stage, :message)'
    );
    $stmt->execute([
        ':inquiry_type' => $inquiryType,
        ':full_name'    => $fullName,
        ':email'        => $email,
        ':phone'        => $phone,
        ':stage'        => $stage !== '' ? $stage : 'student',
        ':message'      => $message !== '' ? $message : null,
    ]);

    echo json_encode([
        'success' => true,
        'id'      => (int)$pdo->lastInsertId(),
        'message' => "Thank you, {$fullName}! Your request has been saved and our RTS team will contact you shortly.",
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Could not save your request right now. Please try again later.',
    ]);
}
