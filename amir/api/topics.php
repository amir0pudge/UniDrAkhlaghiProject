<?php
require_once __DIR__ . '/../includes/database.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = db();

    if ($method === 'GET') {
        $courseId = (int)($_GET['course_id'] ?? 0);
        if ($courseId > 0) {
            $stmt = $pdo->prepare('SELECT id, course_id, week, title, author, body, DATE_FORMAT(created_at, "%Y/%m/%d - %H:%i") AS created_at FROM forum_topics WHERE course_id = ? ORDER BY created_at DESC, id DESC');
            $stmt->execute([$courseId]);
        } else {
            $stmt = $pdo->query('SELECT id, course_id, week, title, author, body, DATE_FORMAT(created_at, "%Y/%m/%d - %H:%i") AS created_at FROM forum_topics ORDER BY created_at DESC, id DESC');
        }

        $topics = $stmt->fetchAll();
        $topicIds = array_map('intval', array_column($topics, 'id'));
        $replies = [];

        if ($topicIds) {
            $placeholders = implode(',', array_fill(0, count($topicIds), '?'));
            $replyStmt = $pdo->prepare("SELECT topic_id, author, text, DATE_FORMAT(created_at, '%Y/%m/%d - %H:%i') AS created_at FROM forum_replies WHERE topic_id IN ($placeholders) ORDER BY created_at, id");
            $replyStmt->execute($topicIds);
            foreach ($replyStmt->fetchAll() as $row) {
                $replies[(int)$row['topic_id']][] = $row;
            }
        }

        foreach ($topics as &$topic) {
            $topic['id'] = (string)$topic['id'];
            $topic['course_id'] = (string)$topic['course_id'];
            $topic['replies'] = $replies[(int)$topic['id']] ?? [];
        }
        unset($topic);

        json_response(['ok' => true, 'topics' => $topics]);
    }

    if ($method === 'POST') {
        $action = clean_text($_POST['action'] ?? 'reply', 30);
        if ($action !== 'reply') {
            json_response(['ok' => false, 'message' => 'ایجاد و مدیریت تاپیک فقط از پنل استاد انجام می‌شود.'], 403);
        }

        $topicId = (int)($_POST['topic_id'] ?? 0);
        $author = clean_text($_POST['author'] ?? '', 80);
        $text = clean_text($_POST['text'] ?? '', 700);

        if ($topicId < 1 || $author === '' || $text === '') {
            json_response(['ok' => false, 'message' => 'نام، متن پاسخ و شناسه تاپیک الزامی است.'], 422);
        }

        $check = $pdo->prepare('SELECT id FROM forum_topics WHERE id = ?');
        $check->execute([$topicId]);
        if (!$check->fetch()) {
            json_response(['ok' => false, 'message' => 'تاپیک پیدا نشد.'], 404);
        }

        $stmt = $pdo->prepare('INSERT INTO forum_replies (topic_id, author, text, created_at) VALUES (?, ?, ?, ?)');
        $stmt->execute([$topicId, $author, $text, now_string()]);
        json_response(['ok' => true, 'message' => 'پاسخ ثبت شد.'], 201);
    }

    json_response(['ok' => false, 'message' => 'این درخواست مجاز نیست.'], 405);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'عملیات گفتگو با خطا مواجه شد.'], 500);
}
