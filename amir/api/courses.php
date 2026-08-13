<?php
require_once __DIR__ . '/../includes/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['ok' => false, 'message' => 'این درخواست مجاز نیست.'], 405);
}

try {
    $pdo = db();
    $courses = $pdo->query('SELECT id, code, title, teacher, term, schedule_text AS schedule, room, summary, accent FROM courses ORDER BY sort_order, id')->fetchAll();
    $courseIds = array_map('intval', array_column($courses, 'id'));
    $materials = [];
    $online = [];
    $assignments = [];

    if ($courseIds) {
        $placeholders = implode(',', array_fill(0, count($courseIds), '?'));

        $stmt = $pdo->prepare("SELECT course_id, title, week, material_type AS type, file_format AS format, link FROM materials WHERE course_id IN ($placeholders) ORDER BY id");
        $stmt->execute($courseIds);
        foreach ($stmt->fetchAll() as $row) {
            $materials[(int)$row['course_id']][] = $row;
        }

        $stmt = $pdo->prepare("SELECT course_id, title, session_date AS date, link FROM online_sessions WHERE course_id IN ($placeholders) ORDER BY session_date DESC, id DESC");
        $stmt->execute($courseIds);
        foreach ($stmt->fetchAll() as $row) {
            $online[(int)$row['course_id']][] = $row;
        }

        $stmt = $pdo->prepare("SELECT course_id, title, deadline, status FROM assignments WHERE course_id IN ($placeholders) ORDER BY deadline, id");
        $stmt->execute($courseIds);
        foreach ($stmt->fetchAll() as $row) {
            $assignments[(int)$row['course_id']][] = $row;
        }
    }

    foreach ($courses as &$course) {
        $courseId = (int)$course['id'];
        $course['id'] = (string)$courseId;
        $course['materials'] = $materials[$courseId] ?? [];
        $course['online'] = $online[$courseId] ?? [];
        $course['assignments'] = $assignments[$courseId] ?? [];
    }
    unset($course);

    json_response(['ok' => true, 'courses' => $courses]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'اتصال به دیتابیس یا دریافت درس‌ها با خطا مواجه شد.'], 500);
}
