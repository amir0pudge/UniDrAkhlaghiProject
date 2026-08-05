<?php
require_once __DIR__ . '/../includes/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['ok' => false, 'message' => 'این درخواست مجاز نیست.'], 405);
}

try {
    $pdo = db();
    $courses = (int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    $topics = (int)$pdo->query('SELECT COUNT(*) FROM forum_topics')->fetchColumn();
    $assignments = (int)$pdo->query('SELECT COUNT(*) FROM assignments')->fetchColumn();
    json_response(['ok' => true, 'stats' => ['courses' => $courses, 'topics' => $topics, 'assignments' => $assignments]]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'دریافت آمار سامانه با خطا مواجه شد.'], 500);
}
