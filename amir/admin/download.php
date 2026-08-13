<?php
require_once __DIR__ . '/../includes/auth.php';

require_admin_page();

try {
    $id = (int)($_GET['id'] ?? 0);
    if ($id < 1) {
        http_response_code(404);
        exit;
    }

    $pdo = db();
    $stmt = $pdo->prepare('SELECT file_name, file_path FROM submissions WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $file = $stmt->fetch();

    if (!$file) {
        http_response_code(404);
        exit;
    }

    $path = realpath(__DIR__ . '/../' . $file['file_path']);
    $root = realpath(__DIR__ . '/../uploads/submissions');

    if (!$path || !$root || substr($path, 0, strlen($root)) !== $root || !is_file($path)) {
        http_response_code(404);
        exit;
    }

    $name = basename((string)$file['file_name']);
    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . filesize($path));
    header('Content-Disposition: attachment; filename="' . rawurlencode($name) . '"');
    readfile($path);
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    exit;
}
