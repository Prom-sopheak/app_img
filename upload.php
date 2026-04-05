<?php
// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Max-Age: 3600');

// ដោះស្រាយ preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Simple upload endpoint for profile images
// Saves uploads to ./uploads and returns JSON { success: true, path: 'full_url' }

// Get base URL dynamically
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $protocol . '://' . $host;

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Cannot create uploads directory']);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

if (empty($_FILES['file'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No file uploaded']);
    exit;
}

$file = $_FILES['file'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    $errorMsg = match($file['error']) {
        1 => 'File exceeds upload_max_filesize',
        2 => 'File exceeds MAX_FILE_SIZE',
        3 => 'File was only partially uploaded',
        4 => 'No file was uploaded',
        6 => 'Missing temporary folder',
        7 => 'Failed to write file to disk',
        8 => 'Upload stopped by extension',
        default => 'Unknown upload error'
    };
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $errorMsg]);
    exit;
}

// Check file size (Max 5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'File too large (max 5MB)']);
    exit;
}

// ពិនិត្យប្រភេទឯកសារ
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, ['image/jpeg','image/png','image/webp','image/gif'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, GIF, WebP allowed']);
    exit;
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$destName = 'img_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$destPath = $uploadDir . '/' . $destName;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to save file']);
    exit;
}

// ផ្តល់ full URL ដែលអាចចូលប្រើបាន - រក្សាទុក relative path ក្នុង /app/api/uploads
$publicPath = $baseUrl . '/app/api/uploads/' . $destName;

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => true,
    'path' => $publicPath,
    'filename' => $destName,
    'size' => $file['size']
]);
?>