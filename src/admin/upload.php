<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/jwt.php';

$token = $_COOKIE['vs_session'] ?? '';
$auth  = $token ? jwt_verify($token) : null;

if (!$auth)                      { header('Location: /');     exit; }
if ($auth['role'] !== 'admin')   { http_response_code(403); die('Forbidden'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/'); exit; }

header('Content-Type: application/json');

if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'message' => 'No file received or upload error.']);
    exit;
}

$file = $_FILES['avatar'];

// Vulnerability: trust the client-supplied Content-Type, never inspect actual bytes
$allowed = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($file['type'], $allowed, true)) {
    echo json_encode(['ok' => false, 'message' => 'Only image files are allowed (JPEG, PNG, GIF).']);
    exit;
}

if ($file['size'] > 2 * 1024 * 1024) {
    echo json_encode(['ok' => false, 'message' => 'File exceeds 2 MB limit.']);
    exit;
}

// Vulnerability: preserve original filename — allows .php extension through
$filename = basename($file['name']);
$dest     = UPLOAD_DIR . $filename;

if (move_uploaded_file($file['tmp_name'], $dest)) {
    echo json_encode([
        'ok'      => true,
        'message' => 'Asset uploaded successfully.',
        'path'    => '/uploads/' . $filename,
    ]);
} else {
    echo json_encode(['ok' => false, 'message' => 'Could not save file. Check server permissions.']);
}
