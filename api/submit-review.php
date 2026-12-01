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

$clientName = trim((string)($input['client_name'] ?? ''));
$clientRole = trim((string)($input['client_role'] ?? 'Student'));
$institution = trim((string)($input['company_or_university'] ?? ''));
$rating = (int)($input['rating'] ?? 5);
$quote = trim((string)($input['quote'] ?? ''));

if ($rating < 1 || $rating > 5) {
    $rating = 5;
}

if ($clientName === '' || mb_strlen($quote) < 12) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your name and a review of at least 12 characters.',
    ]);
    exit;
}

$pdo = getDbConnection();
if (!$pdo) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection is currently unavailable. Please try again shortly.',
    ]);
    exit;
}

$insertSql = 'INSERT INTO testimonials (client_name, client_role, company_or_university, rating, quote, is_featured, display_order, status)
              VALUES (:client_name, :client_role, :company_or_university, :rating, :quote, 0, 99, :status)';

$params = [
    ':client_name'           => mb_substr($clientName, 0, 120),
    ':client_role'           => mb_substr($clientRole !== '' ? $clientRole : 'Student', 0, 150),
    ':company_or_university' => $institution !== '' ? mb_substr($institution, 0, 180) : null,
    ':rating'                => $rating,
    ':quote'                 => $quote,
    ':status'                => 'pending',
];

try {
    $stmt = $pdo->prepare($insertSql);
    $stmt->execute($params);

    echo json_encode([
        'success' => true,
        'id'      => (int)$pdo->lastInsertId(),
        'status'  => 'pending',
        'message' => 'Thank you! Your review has been submitted and will go live once approved by our admin team.',
    ]);
} catch (PDOException $e) {
    // Fallback to 'draft' if an older local DB table ENUM has not yet added 'pending'
    try {
        $params[':status'] = 'draft';
        $stmt = $pdo->prepare($insertSql);
        $stmt->execute($params);

        echo json_encode([
            'success' => true,
            'id'      => (int)$pdo->lastInsertId(),
            'status'  => 'draft',
            'message' => 'Thank you! Your review has been submitted and will go live once approved by our admin team.',
        ]);
    } catch (PDOException $e2) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Could not save your review right now. Please try again later.',
        ]);
    }
}
