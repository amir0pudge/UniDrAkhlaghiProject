<?php
require_once __DIR__ . '/../includes/auth.php';

start_admin_session();
$error = '';
$message = clean_text($_GET['msg'] ?? '', 220);
$messageType = clean_text($_GET['type'] ?? 'success', 20);

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function go_admin(string $msg, string $type = 'success'): void
{
    header('Location: index.php?msg=' . urlencode($msg) . '&type=' . urlencode($type));
    exit;
}

function course_options(array $courses, int $selected = 0): string
{
    $html = '';
    foreach ($courses as $course) {
        $id = (int)$course['id'];
        $label = $course['title'] . ' - ' . $course['code'];
        $isSelected = $id === $selected ? ' selected' : '';
        $html .= '<option value="' . e((string)$id) . '"' . $isSelected . '>' . e($label) . '</option>';
    }
    return $html;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $username = clean_text($_POST['username'] ?? '', 80);
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'نام کاربری و رمز عبور را وارد کنید.';
    } else {
        try {
            $pdo = db();
            $stmt = $pdo->prepare('SELECT id, full_name, username, password_hash FROM admins WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                header('Location: index.php');
                exit;
            }

            $error = 'نام کاربری یا رمز عبور اشتباه است.';
        } catch (Throwable $e) {
            $error = 'اتصال به دیتابیس با خطا مواجه شد.';
        }
    }
}

$loggedIn = admin_logged_in();

if ($loggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = clean_text($_POST['action'] ?? '', 60);
    try {
        $pdo = db();

        if ($action === 'save_course') {
            $id = (int)($_POST['id'] ?? 0);
            $code = clean_text($_POST['code'] ?? '', 50);
            $title = clean_text($_POST['title'] ?? '', 180);
            $teacher = clean_text($_POST['teacher'] ?? '', 120);
            $term = clean_text($_POST['term'] ?? '', 80);
            $schedule = clean_text($_POST['schedule_text'] ?? '', 160);
            $room = clean_text($_POST['room'] ?? '', 160);
            $summary = clean_text($_POST['summary'] ?? '', 1200);
            $accent = clean_text($_POST['accent'] ?? 'blue', 50);
            $sortOrder = (int)($_POST['sort_order'] ?? 0);

            if ($code === '' || $title === '' || $teacher === '' || $term === '' || $schedule === '' || $room === '' || $summary === '') {
                go_admin('همه فیلدهای اصلی درس الزامی هستند.', 'error');
            }

            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE courses SET code = ?, title = ?, teacher = ?, term = ?, schedule_text = ?, room = ?, summary = ?, accent = ?, sort_order = ? WHERE id = ?');
                $stmt->execute([$code, $title, $teacher, $term, $schedule, $room, $summary, $accent, $sortOrder, $id]);
                go_admin('درس با موفقیت ویرایش شد.');
            }

            $stmt = $pdo->prepare('INSERT INTO courses (code, title, teacher, term, schedule_text, room, summary, accent, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$code, $title, $teacher, $term, $schedule, $room, $summary, $accent, $sortOrder]);
            go_admin('درس جدید با موفقیت ثبت شد.');
        }

        if ($action === 'delete_course') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
                $stmt->execute([$id]);
            }
            go_admin('درس و اطلاعات وابسته حذف شد.');
        }

        if ($action === 'add_material') {
            $courseId = (int)($_POST['course_id'] ?? 0);
            $title = clean_text($_POST['title'] ?? '', 200);
            $week = clean_text($_POST['week'] ?? '', 60);
            $materialType = clean_text($_POST['material_type'] ?? '', 80);
            $fileFormat = clean_text($_POST['file_format'] ?? '', 30);
            $link = clean_text($_POST['link'] ?? '', 255);

            if ($courseId < 1 || $title === '' || $week === '' || $materialType === '' || $fileFormat === '' || $link === '') {
                go_admin('اطلاعات منبع آموزشی کامل نیست.', 'error');
            }

            $stmt = $pdo->prepare('INSERT INTO materials (course_id, title, week, material_type, file_format, link) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$courseId, $title, $week, $materialType, $fileFormat, $link]);
            go_admin('منبع آموزشی ثبت شد.');
        }

        if ($action === 'delete_material') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM materials WHERE id = ?');
                $stmt->execute([$id]);
            }
            go_admin('منبع آموزشی حذف شد.');
        }

        if ($action === 'add_online') {
            $courseId = (int)($_POST['course_id'] ?? 0);
            $title = clean_text($_POST['title'] ?? '', 200);
            $sessionDate = clean_text($_POST['session_date'] ?? '', 80);
            $link = clean_text($_POST['link'] ?? '', 255);

            if ($courseId < 1 || $title === '' || $sessionDate === '' || $link === '') {
                go_admin('اطلاعات جلسه آنلاین کامل نیست.', 'error');
            }

            $stmt = $pdo->prepare('INSERT INTO online_sessions (course_id, title, session_date, link) VALUES (?, ?, ?, ?)');
            $stmt->execute([$courseId, $title, $sessionDate, $link]);
            go_admin('ارائه یا جلسه آنلاین ثبت شد.');
        }

        if ($action === 'delete_online') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM online_sessions WHERE id = ?');
                $stmt->execute([$id]);
            }
            go_admin('جلسه آنلاین حذف شد.');
        }

        if ($action === 'add_assignment') {
            $courseId = (int)($_POST['course_id'] ?? 0);
            $title = clean_text($_POST['title'] ?? '', 200);
            $deadline = clean_text($_POST['deadline'] ?? '', 80);
            $status = clean_text($_POST['status'] ?? '', 80);

            if ($courseId < 1 || $title === '' || $deadline === '' || $status === '') {
                go_admin('اطلاعات تکلیف کامل نیست.', 'error');
            }

            $stmt = $pdo->prepare('INSERT INTO assignments (course_id, title, deadline, status) VALUES (?, ?, ?, ?)');
            $stmt->execute([$courseId, $title, $deadline, $status]);
            go_admin('تکلیف جدید ثبت شد.');
        }

        if ($action === 'delete_assignment') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM assignments WHERE id = ?');
                $stmt->execute([$id]);
            }
            go_admin('تکلیف حذف شد.');
        }

        if ($action === 'add_topic') {
            $courseId = (int)($_POST['course_id'] ?? 0);
            $week = clean_text($_POST['week'] ?? '', 60);
            $title = clean_text($_POST['title'] ?? '', 200);
            $body = clean_text($_POST['body'] ?? '', 1200);
            $author = admin_name();

            if ($courseId < 1 || $week === '' || $title === '' || $body === '') {
                go_admin('اطلاعات تاپیک کامل نیست.', 'error');
            }

            $stmt = $pdo->prepare('INSERT INTO forum_topics (course_id, week, title, author, body, created_at) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$courseId, $week, $title, $author, $body, now_string()]);
            go_admin('تاپیک هفتگی توسط استاد ثبت شد.');
        }

        if ($action === 'delete_topic') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM forum_topics WHERE id = ?');
                $stmt->execute([$id]);
            }
            go_admin('تاپیک و پاسخ‌های آن حذف شد.');
        }

        if ($action === 'delete_submission') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('SELECT file_path FROM submissions WHERE id = ?');
                $stmt->execute([$id]);
                $submission = $stmt->fetch();
                $stmt = $pdo->prepare('DELETE FROM submissions WHERE id = ?');
                $stmt->execute([$id]);
                if ($submission && !empty($submission['file_path'])) {
                    $filePath = realpath(__DIR__ . '/../' . $submission['file_path']);
                    $uploadRoot = realpath(__DIR__ . '/../uploads/submissions');
                    if ($filePath && $uploadRoot && substr($filePath, 0, strlen($uploadRoot)) === $uploadRoot && is_file($filePath)) {
                        unlink($filePath);
                    }
                }
            }
            go_admin('تمرین ارسال‌شده حذف شد.');
        }

        go_admin('درخواست معتبر نیست.', 'error');
    } catch (Throwable $e) {
        go_admin('عملیات با خطا مواجه شد. ساختار دیتابیس را بررسی کنید.', 'error');
    }
}

$coursesCount = 0;
$topicsCount = 0;
$submissionsCount = 0;
$materialsCount = 0;
$courses = [];
$materials = [];
$onlineSessions = [];
$assignments = [];
$submissions = [];
$topics = [];
$editCourse = null;

if ($loggedIn) {
    try {
        $pdo = db();
        $coursesCount = (int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
        $topicsCount = (int)$pdo->query('SELECT COUNT(*) FROM forum_topics')->fetchColumn();
        $submissionsCount = (int)$pdo->query('SELECT COUNT(*) FROM submissions')->fetchColumn();
        $materialsCount = (int)$pdo->query('SELECT COUNT(*) FROM materials')->fetchColumn();
        $courses = $pdo->query('SELECT id, code, title, teacher, term, schedule_text, room, summary, accent, sort_order FROM courses ORDER BY sort_order, id')->fetchAll();
        $materials = $pdo->query('SELECT m.id, m.title, m.week, m.material_type, m.file_format, m.link, c.title AS course_title FROM materials m INNER JOIN courses c ON c.id = m.course_id ORDER BY m.id DESC')->fetchAll();
        $onlineSessions = $pdo->query('SELECT o.id, o.title, o.session_date, o.link, c.title AS course_title FROM online_sessions o INNER JOIN courses c ON c.id = o.course_id ORDER BY o.id DESC')->fetchAll();
        $assignments = $pdo->query('SELECT a.id, a.title, a.deadline, a.status, c.title AS course_title FROM assignments a INNER JOIN courses c ON c.id = a.course_id ORDER BY a.id DESC')->fetchAll();
        $submissionsStmt = $pdo->query('SELECT s.id, s.assignment_title, s.student_name, s.student_number, s.note, s.file_name, s.file_path, c.title AS course_title, DATE_FORMAT(s.created_at, "%Y/%m/%d - %H:%i") AS created_at FROM submissions s INNER JOIN courses c ON c.id = s.course_id ORDER BY s.created_at DESC, s.id DESC');
        $submissions = $submissionsStmt->fetchAll();
        $topicsStmt = $pdo->query('SELECT t.id, t.title, t.week, t.author, t.body, c.title AS course_title, DATE_FORMAT(t.created_at, "%Y/%m/%d - %H:%i") AS created_at FROM forum_topics t INNER JOIN courses c ON c.id = t.course_id ORDER BY t.created_at DESC, t.id DESC');
        $topics = $topicsStmt->fetchAll();
        $editId = (int)($_GET['edit_course'] ?? 0);
        if ($editId > 0) {
            $stmt = $pdo->prepare('SELECT id, code, title, teacher, term, schedule_text, room, summary, accent, sort_order FROM courses WHERE id = ?');
            $stmt->execute([$editId]);
            $editCourse = $stmt->fetch() ?: null;
        }
    } catch (Throwable $e) {
        $error = 'دریافت اطلاعات پنل استاد با خطا مواجه شد.';
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>پنل استاد</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-page">
  <div class="bg-orb orb-one"></div>
  <div class="bg-orb orb-two"></div>
  <header class="site-header">
    <nav class="navbar container" aria-label="منوی پنل استاد">
      <a class="brand" href="../index.php">
        <span class="brand-logo">د</span>
        <span>
          <strong>پنل استاد</strong>
          <small>مدیریت کامل کلاس‌ها</small>
        </span>
      </a>
      <div class="nav-links admin-nav-links">
        <a href="../index.php">صفحه دانشجو</a>
        <?php if ($loggedIn): ?>
          <a href="#course-form">تعریف درس</a>
          <a href="#admin-resources">منابع</a>
          <a href="#admin-topics">تاپیک‌ها</a>
          <a href="#admin-submissions">تمرین‌ها</a>
          <a href="logout.php" class="nav-cta">خروج</a>
        <?php endif; ?>
      </div>
    </nav>
  </header>

  <?php if (!$loggedIn): ?>
    <main class="admin-login-main">
      <section class="container login-grid">
        <div class="login-intro fade-up">
          <p class="eyebrow">ورود استاد</p>
          <h1>دسترسی امن به پنل مدیریت کلاس‌ها</h1>
          <p class="hero-text">تعریف درس، جزوه، ارائه آنلاین، تکلیف، تاپیک هفتگی و مشاهده تمرین‌های دانشجویان فقط بعد از ورود استاد امکان‌پذیر است.</p>
          <div class="login-note">
            <strong>مسیر ورود</strong>
          </div>
        </div>
        <form class="login-card classic-form fade-up delay-one" method="post" action="index.php">
          <input type="hidden" name="action" value="login">
          <div class="portrait-ring small-ring">
            <div class="portrait small-portrait">د.م</div>
          </div>
          <h2>ورود به پنل استاد</h2>
          <label>نام کاربری<input name="username" type="text" autocomplete="username" required></label>
          <label>رمز عبور<input name="password" type="password" autocomplete="current-password" required></label>
          <button class="btn primary full" type="submit">ورود</button>
          <?php if ($error !== ''): ?>
            <p class="form-message error"><?= e($error) ?></p>
          <?php endif; ?>
        </form>
      </section>
    </main>
  <?php else: ?>
    <main>
      <section class="panel-title section-space admin-hero-panel">
        <div class="container admin-title-row">
          <div>
            <p class="eyebrow">داشبورد استاد</p>
            <h1>خوش آمدید دکتر شمیرانی</h1>
            <p>همه محتوای آموزشی از این بخش تعریف می‌شود و دانشجو فقط به صفحه عمومی و فرم ارسال تمرین دسترسی دارد.</p>
          </div>
          <a href="logout.php" class="btn secondary">خروج از پنل</a>
        </div>
      </section>

      <section class="container admin-stats fade-up">
        <div><strong><?= e((string)$coursesCount) ?></strong><span>درس</span></div>
        <div><strong><?= e((string)$materialsCount) ?></strong><span>منبع</span></div>
        <div><strong><?= e((string)$topicsCount) ?></strong><span>تاپیک</span></div>
        <div><strong><?= e((string)$submissionsCount) ?></strong><span>تمرین رسیده</span></div>
      </section>

      <?php if ($message !== ''): ?>
        <section class="container admin-alert <?= $messageType === 'error' ? 'error' : '' ?>"><?= e($message) ?></section>
      <?php endif; ?>
      <?php if ($error !== ''): ?>
        <section class="container admin-alert error"><?= e($error) ?></section>
      <?php endif; ?>

      <section class="section-space" id="course-form">
        <div class="container admin-two-column">
          <div class="glass-card fade-up">
            <div class="card-title-row">
              <h2><?= $editCourse ? 'ویرایش درس' : 'تعریف درس جدید' ?></h2>
              <span class="badge">Courses</span>
            </div>
            <form class="classic-form admin-form" method="post" action="index.php">
              <input type="hidden" name="action" value="save_course">
              <input type="hidden" name="id" value="<?= e($editCourse['id'] ?? '0') ?>">
              <div class="two-col">
                <label>کد درس<input name="code" type="text" value="<?= e($editCourse['code'] ?? '') ?>" required></label>
                <label>عنوان درس<input name="title" type="text" value="<?= e($editCourse['title'] ?? '') ?>" required></label>
              </div>
              <div class="two-col">
                <label>نام استاد<input name="teacher" type="text" value="<?= e($editCourse['teacher'] ?? 'دکتر شمیرانی') ?>" required></label>
                <label>نیم‌سال<input name="term" type="text" value="<?= e($editCourse['term'] ?? '') ?>" required></label>
              </div>
              <div class="two-col">
                <label>زمان کلاس<input name="schedule_text" type="text" value="<?= e($editCourse['schedule_text'] ?? '') ?>" required></label>
                <label>محل کلاس<input name="room" type="text" value="<?= e($editCourse['room'] ?? '') ?>" required></label>
              </div>
              <div class="two-col">
                <!-- <label>رنگ کارت<select name="accent"><option value="blue" <?= (($editCourse['accent'] ?? '') === 'blue') ? 'selected' : '' ?>>آبی</option><option value="cyan" <?= (($editCourse['accent'] ?? '') === 'cyan') ? 'selected' : '' ?>>فیروزه‌ای</option><option value="navy" <?= (($editCourse['accent'] ?? '') === 'navy') ? 'selected' : '' ?>>سرمه‌ای</option></select></label> -->
                <label>ترتیب نمایش<input name="sort_order" type="number" value="<?= e($editCourse['sort_order'] ?? '0') ?>"></label>
              </div>
              <label>توضیح درس<textarea name="summary" rows="4" required><?= e($editCourse['summary'] ?? '') ?></textarea></label>
              <button class="btn primary full" type="submit"><?= $editCourse ? 'ذخیره تغییرات درس' : 'ثبت درس' ?></button>
              <?php if ($editCourse): ?>
                <a class="btn secondary full text-center" href="index.php#course-form">انصراف از ویرایش</a>
              <?php endif; ?>
            </form>
          </div>

          <div class="glass-card fade-up delay-one">
            <div class="card-title-row">
              <h2>درس‌های ثبت‌شده</h2>
              <span class="badge light">List</span>
            </div>
            <div class="admin-list">
              <?php if (!$courses): ?>
                <div class="empty-state">هنوز درسی ثبت نشده است.</div>
              <?php endif; ?>
              <?php foreach ($courses as $course): ?>
                <article class="admin-list-item">
                  <div>
                    <strong><?= e($course['title']) ?></strong>
                    <small><?= e($course['code']) ?> | <?= e($course['term']) ?> | <?= e($course['schedule_text']) ?></small>
                  </div>
                  <div class="admin-actions">
                    <a href="index.php?edit_course=<?= e($course['id']) ?>#course-form">ویرایش</a>
                    <form method="post" action="index.php" onsubmit="return confirm('این درس و اطلاعات وابسته حذف شود؟')">
                      <input type="hidden" name="action" value="delete_course">
                      <input type="hidden" name="id" value="<?= e($course['id']) ?>">
                      <button type="submit">حذف</button>
                    </form>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <section class="section-space blue-soft" id="admin-resources">
        <div class="container admin-three-column">
          <div class="glass-card fade-up">
            <div class="card-title-row">
              <h2>تعریف جزوه و فایل</h2>
              <span class="badge">Material</span>
            </div>
            <form class="classic-form admin-form" method="post" action="index.php">
              <input type="hidden" name="action" value="add_material">
              <label>درس<select name="course_id" required><?= course_options($courses) ?></select></label>
              <label>عنوان<input name="title" type="text" required></label>
              <div class="two-col">
                <label>هفته<input name="week" type="text" placeholder="هفته ۱" required></label>
                <label>نوع<input name="material_type" type="text" placeholder="جزوه یا ارائه" required></label>
              </div>
              <div class="two-col">
                <label>فرمت<input name="file_format" type="text" placeholder="PDF" required></label>
                <label>لینک فایل<input name="link" type="text" placeholder="files/sample.pdf" required></label>
              </div>
              <button class="btn primary full" type="submit">ثبت منبع</button>
            </form>
            <div class="admin-mini-list">
              <?php foreach ($materials as $item): ?>
                <article>
                  <span><?= e($item['title']) ?></span>
                  <small><?= e($item['course_title']) ?> | <?= e($item['file_format']) ?></small>
                  <form method="post" action="index.php" onsubmit="return confirm('منبع حذف شود؟')">
                    <input type="hidden" name="action" value="delete_material">
                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                    <button type="submit">حذف</button>
                  </form>
                </article>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="glass-card fade-up delay-one">
            <div class="card-title-row">
              <h2>تعریف ارائه آنلاین</h2>
              <span class="badge light">Online</span>
            </div>
            <form class="classic-form admin-form" method="post" action="index.php">
              <input type="hidden" name="action" value="add_online">
              <label>درس<select name="course_id" required><?= course_options($courses) ?></select></label>
              <label>عنوان جلسه<input name="title" type="text" required></label>
              <label>تاریخ<input name="session_date" type="text" placeholder="۱۴۰۴/۰۸/۰۱" required></label>
              <label>لینک جلسه<input name="link" type="text" placeholder="https://..." required></label>
              <button class="btn primary full" type="submit">ثبت ارائه آنلاین</button>
            </form>
            <div class="admin-mini-list">
              <?php foreach ($onlineSessions as $item): ?>
                <article>
                  <span><?= e($item['title']) ?></span>
                  <small><?= e($item['course_title']) ?> | <?= e($item['session_date']) ?></small>
                  <form method="post" action="index.php" onsubmit="return confirm('جلسه حذف شود؟')">
                    <input type="hidden" name="action" value="delete_online">
                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                    <button type="submit">حذف</button>
                  </form>
                </article>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="glass-card fade-up delay-two">
            <div class="card-title-row">
              <h2>تعریف تکلیف</h2>
              <span class="badge">Homework</span>
            </div>
            <form class="classic-form admin-form" method="post" action="index.php">
              <input type="hidden" name="action" value="add_assignment">
              <label>درس<select name="course_id" required><?= course_options($courses) ?></select></label>
              <label>عنوان تکلیف<input name="title" type="text" required></label>
              <div class="two-col">
                <label>مهلت<input name="deadline" type="text" placeholder="۱۴۰۴/۰۸/۱۰" required></label>
                <label>وضعیت<input name="status" type="text" value="فعال" required></label>
              </div>
              <button class="btn primary full" type="submit">ثبت تکلیف</button>
            </form>
            <div class="admin-mini-list">
              <?php foreach ($assignments as $item): ?>
                <article>
                  <span><?= e($item['title']) ?></span>
                  <small><?= e($item['course_title']) ?> | <?= e($item['deadline']) ?></small>
                  <form method="post" action="index.php" onsubmit="return confirm('تکلیف حذف شود؟')">
                    <input type="hidden" name="action" value="delete_assignment">
                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                    <button type="submit">حذف</button>
                  </form>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <section class="section-space" id="admin-topics">
        <div class="container admin-two-column">
          <div class="glass-card fade-up">
            <div class="card-title-row">
              <h2>تعریف تاپیک هفتگی</h2>
              <span class="badge">Forum</span>
            </div>
            <form class="classic-form admin-form" method="post" action="index.php">
              <input type="hidden" name="action" value="add_topic">
              <label>درس<select name="course_id" required><?= course_options($courses) ?></select></label>
              <label>هفته<input name="week" type="text" placeholder="هفته ۱" required></label>
              <label>عنوان تاپیک<input name="title" type="text" required></label>
              <label>متن تاپیک<textarea name="body" rows="5" required></textarea></label>
              <button class="btn primary full" type="submit">ثبت تاپیک برای دانشجوها</button>
            </form>
          </div>

          <div class="glass-card fade-up delay-one">
            <div class="card-title-row">
              <h2>تاپیک‌های تعریف‌شده</h2>
              <span class="badge light">Topics</span>
            </div>
            <div class="admin-list topic-admin-list">
              <?php if (!$topics): ?>
                <div class="empty-state">هنوز تاپیکی ثبت نشده است.</div>
              <?php endif; ?>
              <?php foreach ($topics as $topic): ?>
                <article class="admin-list-item">
                  <div>
                    <strong><?= e($topic['title']) ?></strong>
                    <small><?= e($topic['course_title']) ?> | <?= e($topic['week']) ?> | <?= e($topic['created_at']) ?></small>
                    <p><?= e($topic['body']) ?></p>
                  </div>
                  <div class="admin-actions">
                    <form method="post" action="index.php" onsubmit="return confirm('تاپیک و پاسخ‌های دانشجوها حذف شود؟')">
                      <input type="hidden" name="action" value="delete_topic">
                      <input type="hidden" name="id" value="<?= e($topic['id']) ?>">
                      <button type="submit">حذف</button>
                    </form>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <section class="section-space blue-soft" id="admin-submissions">
        <div class="container">
          <div class="glass-card fade-up">
            <div class="card-title-row">
              <h2>تمرین‌های ارسال‌شده دانشجویان</h2>
              <span class="badge">Submissions</span>
            </div>
            <div class="submission-list admin-submission-list">
              <?php if (!$submissions): ?>
                <div class="empty-state">هنوز تمرینی ارسال نشده است.</div>
              <?php endif; ?>
              <?php foreach ($submissions as $submission): ?>
                <article class="submission-item">
                  <div>
                    <strong><?= e($submission['assignment_title']) ?></strong>
                    <small><?= e($submission['student_name']) ?> | <?= e($submission['student_number']) ?> | <?= e($submission['course_title']) ?> | <?= e($submission['created_at']) ?></small>
                    <?php if ((string)$submission['note'] !== ''): ?>
                      <p><?= e($submission['note']) ?></p>
                    <?php endif; ?>
                  </div>
                  <div class="admin-actions">
                    <a href="download.php?id=<?= e($submission['id']) ?>">دانلود</a>
                    <form method="post" action="index.php" onsubmit="return confirm('این تمرین حذف شود؟')">
                      <input type="hidden" name="action" value="delete_submission">
                      <input type="hidden" name="id" value="<?= e($submission['id']) ?>">
                      <button type="submit">حذف</button>
                    </form>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>
    </main>
  <?php endif; ?>
</body>
</html>
