<?php
require_once __DIR__ . '/../includes/database.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = db();

    if ($method === 'GET') {
        require_once __DIR__ . '/../includes/auth.php';
        require_admin_json();
        $courseId = (int)($_GET['course_id'] ?? 0);
        if ($courseId > 0) {
            $stmt = $pdo->prepare('SELECT s.id, s.course_id, c.title AS course_title, s.assignment_title, s.student_name, s.student_number, s.note, s.file_name, s.file_path, DATE_FORMAT(s.created_at, "%Y/%m/%d - %H:%i") AS created_at FROM submissions s INNER JOIN courses c ON c.id = s.course_id WHERE s.course_id = ? ORDER BY s.created_at DESC, s.id DESC');
            $stmt->execute([$courseId]);
        } else {
            $stmt = $pdo->query('SELECT s.id, s.course_id, c.title AS course_title, s.assignment_title, s.student_name, s.student_number, s.note, s.file_name, s.file_path, DATE_FORMAT(s.created_at, "%Y/%m/%d - %H:%i") AS created_at FROM submissions s INNER JOIN courses c ON c.id = s.course_id ORDER BY s.created_at DESC, s.id DESC');
        }
        json_response(['ok' => true, 'submissions' => $stmt->fetchAll()]);
    }

    if ($method === 'POST') {
        $courseId = (int)($_POST['course_id'] ?? 0);
        $assignmentTitle = clean_text($_POST['assignment_title'] ?? '', 160);
        $studentName = clean_text($_POST['student_name'] ?? '', 90);
        $studentNumber = clean_text($_POST['student_number'] ?? '', 40);
        $note = clean_text($_POST['note'] ?? '', 600);

        if ($courseId < 1 || $assignmentTitle === '' || $studentName === '' || $studentNumber === '') {
            json_response(['ok' => false, 'message' => 'درس، عنوان تمرین، نام دانشجو و شماره دانشجویی الزامی است.'], 422);
        }

        $check = $pdo->prepare('SELECT id FROM courses WHERE id = ?');
        $check->execute([$courseId]);
        if (!$check->fetch()) {
            json_response(['ok' => false, 'message' => 'درس انتخاب‌شده معتبر نیست.'], 422);
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            json_response(['ok' => false, 'message' => 'فایل تمرین بارگذاری نشد.'], 422);
        }

        $file = $_FILES['file'];
        $maxSize = 10 * 1024 * 1024;
        if (($file['size'] ?? 0) > $maxSize) {
            json_response(['ok' => false, 'message' => 'حجم فایل باید کمتر از ۱۰ مگابایت باشد.'], 422);
        }

        $originalName = basename((string)$file['name']);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip', 'rar', 'txt', 'png', 'jpg', 'jpeg'];
        if (!in_array($extension, $allowed, true)) {
            json_response(['ok' => false, 'message' => 'فرمت فایل مجاز نیست.'], 422);
        }

        $safeBase = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
        $storedName = 'hw_' . time() . '_' . random_int(1000, 9999) . '_' . $safeBase . '.' . $extension;
        $targetPath = upload_path() . '/' . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            json_response(['ok' => false, 'message' => 'ذخیره فایل با خطا مواجه شد.'], 500);
        }

        $relativePath = 'uploads/submissions/' . $storedName;
        $stmt = $pdo->prepare('INSERT INTO submissions (course_id, assignment_title, student_name, student_number, note, file_name, file_path, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$courseId, $assignmentTitle, $studentName, $studentNumber, $note, $originalName, $relativePath, now_string()]);

        json_response(['ok' => true, 'message' => 'تمرین با موفقیت ارسال شد.', 'submission_id' => (int)$pdo->lastInsertId()], 201);
    }

    json_response(['ok' => false, 'message' => 'این درخواست مجاز نیست.'], 405);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'عملیات تمرین با خطا مواجه شد.'], 500);
}
