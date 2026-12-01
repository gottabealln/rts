<?php
require_once __DIR__ . '/../lib/auth.php';
header('Content-Type: application/json; charset=utf-8');

if (!admin_current()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please log in.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

if (!admin_csrf_verify()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token.']);
    exit;
}

if (empty($_FILES['image']) || !is_uploaded_file($_FILES['image']['tmp_name'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please choose an image file to upload.']);
    exit;
}

$file = $_FILES['image'];
if ((int)$file['size'] > 5 * 1024 * 1024) {
    http_response_code(413);
    echo json_encode(['success' => false, 'message' => 'Image must be smaller than 5 MB.']);
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = (string)$finfo->file($file['tmp_name']);
$allowedMimes = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];

if (!isset($allowedMimes[$mime])) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Unsupported format. Please upload JPG, PNG, WebP, or GIF.']);
    exit;
}

$uploadDir = realpath(__DIR__ . '/../../assets/images') . DIRECTORY_SEPARATOR . 'blogs';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not create uploads directory.']);
    exit;
}

$baseName = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo((string)$file['name'], PATHINFO_FILENAME));
$baseName = trim((string)$baseName, '-') ?: 'blog-img';
$fileName = substr($baseName, 0, 48) . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $allowedMimes[$mime];
$destPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save uploaded image.']);
    exit;
}

$relativePath = 'assets/images/blogs/' . $fileName;
echo json_encode([
    'success'     => true,
    'path'        => $relativePath,
    'preview_url' => site_url($relativePath),
]);
