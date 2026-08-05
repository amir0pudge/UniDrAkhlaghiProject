CREATE DATABASE IF NOT EXISTS professor_classic_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE professor_classic_site;

DROP TABLE IF EXISTS forum_replies;
DROP TABLE IF EXISTS forum_topics;
DROP TABLE IF EXISTS submissions;
DROP TABLE IF EXISTS assignments;
DROP TABLE IF EXISTS online_sessions;
DROP TABLE IF EXISTS materials;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL,
  title VARCHAR(180) NOT NULL,
  teacher VARCHAR(120) NOT NULL,
  term VARCHAR(80) NOT NULL,
  schedule_text VARCHAR(160) NOT NULL,
  room VARCHAR(160) NOT NULL,
  summary TEXT NOT NULL,
  accent VARCHAR(50) DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE materials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  week VARCHAR(60) NOT NULL,
  material_type VARCHAR(80) NOT NULL,
  file_format VARCHAR(30) NOT NULL,
  link VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE online_sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  session_date VARCHAR(80) NOT NULL,
  link VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  deadline VARCHAR(80) NOT NULL,
  status VARCHAR(80) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  assignment_title VARCHAR(200) NOT NULL,
  student_name VARCHAR(120) NOT NULL,
  student_number VARCHAR(60) NOT NULL,
  note TEXT,
  file_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE forum_topics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  week VARCHAR(60) NOT NULL,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(120) NOT NULL,
  body TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE forum_replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  topic_id INT NOT NULL,
  author VARCHAR(120) NOT NULL,
  text TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (topic_id) REFERENCES forum_topics(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO admins (full_name, username, password_hash) VALUES
('دکتر محمدی', 'admin', '$2y$12$BiRBkfahxw3O51Y186ps9uPBCIuNr7J0E2kK0xBvwGYOYxaq2g/8K');

INSERT INTO courses (id, code, title, teacher, term, schedule_text, room, summary, accent, sort_order) VALUES
(1, 'CE-301', 'طراحی وب', 'دکتر محمدی', 'نیم‌سال اول ۱۴۰۴', 'شنبه و دوشنبه ۱۰ تا ۱۲', 'کلاس ۲۰۴', 'آموزش طراحی صفحات واکنش‌گرا، اصول تجربه کاربری و ساخت رابط‌های زیبا برای وب.', 'blue', 1),
(2, 'CE-322', 'پایگاه داده', 'دکتر محمدی', 'نیم‌سال اول ۱۴۰۴', 'یکشنبه ۸ تا ۱۰', 'آزمایشگاه ۳', 'مفاهیم طراحی دیتابیس، SQL، رابطه‌ها، نرمال‌سازی و پیاده‌سازی پروژه‌های داده‌محور.', 'cyan', 2),
(3, 'CE-410', 'مهندسی نرم‌افزار', 'دکتر محمدی', 'نیم‌سال اول ۱۴۰۴', 'سه‌شنبه ۱۳ تا ۱۵', 'کلاس ۳۰۱', 'بررسی فرایند توسعه نرم‌افزار، تحلیل نیازمندی‌ها، طراحی سیستم و مدیریت پروژه.', 'navy', 3);

INSERT INTO materials (course_id, title, week, material_type, file_format, link) VALUES
(1, 'جزوه مقدمات HTML و ساختار صفحه', 'هفته ۱', 'جزوه', 'PDF', 'files/web-html.pdf'),
(1, 'اسلاید CSS و طراحی واکنش‌گرا', 'هفته ۲', 'ارائه', 'PPT', 'files/web-css.pptx'),
(1, 'نمونه پروژه JavaScript', 'هفته ۳', 'نمونه کد', 'ZIP', 'files/web-js.zip'),
(2, 'جزوه مدل رابطه‌ای', 'هفته ۱', 'جزوه', 'PDF', 'files/db-relational.pdf'),
(2, 'اسلاید SQL مقدماتی', 'هفته ۲', 'ارائه', 'PPT', 'files/db-sql.pptx'),
(3, 'جزوه تحلیل نیازمندی‌ها', 'هفته ۱', 'جزوه', 'PDF', 'files/se-requirements.pdf'),
(3, 'ارائه UML و طراحی سیستم', 'هفته ۲', 'ارائه', 'PPT', 'files/se-uml.pptx');

INSERT INTO online_sessions (course_id, title, session_date, link) VALUES
(1, 'ارائه آنلاین طراحی صفحه اصلی', '۱۴۰۴/۰۷/۲۰', 'https://meet.google.com/example-web'),
(1, 'رفع اشکال پروژه فرانت', '۱۴۰۴/۰۸/۰۵', 'https://meet.google.com/example-front'),
(2, 'کلاس آنلاین کوئری‌نویسی SQL', '۱۴۰۴/۰۷/۲۷', 'https://meet.google.com/example-sql'),
(3, 'جلسه آنلاین تحلیل پروژه', '۱۴۰۴/۰۸/۰۱', 'https://meet.google.com/example-se');

INSERT INTO assignments (course_id, title, deadline, status) VALUES
(1, 'تمرین ۱: طراحی صفحه معرفی استاد', '۱۴۰۴/۰۸/۱۰', 'فعال'),
(1, 'تمرین ۲: فرم و اعتبارسنجی JavaScript', '۱۴۰۴/۰۸/۲۴', 'فعال'),
(2, 'تمرین ۱: طراحی ERD', '۱۴۰۴/۰۸/۱۲', 'فعال'),
(3, 'تمرین ۱: سند نیازمندی‌ها', '۱۴۰۴/۰۸/۱۸', 'فعال');

INSERT INTO forum_topics (course_id, week, title, author, body, created_at) VALUES
(1, 'هفته ۲', 'پرسش‌های مربوط به طراحی ریسپانسیو', 'دکتر محمدی', 'سؤال‌های این هفته درباره ساختار کارت‌ها، منوی موبایل و چینش واکنش‌گرا را در این بخش بنویسید.', '2026-06-24 10:30:00'),
(2, 'هفته ۱', 'تمرین گفتگوی پایگاه داده', 'دکتر محمدی', 'درباره کلید اصلی، کلید خارجی و رابطه بین جدول‌ها پرسش‌های خود را در این تاپیک ثبت کنید.', '2026-06-24 11:15:00');

INSERT INTO forum_replies (topic_id, author, text, created_at) VALUES
(1, 'سارا کریمی', 'برای کارت‌ها استفاده از CSS Grid نتیجه مرتب‌تری دارد.', '2026-06-24 12:00:00'),
(2, 'نیما فلاح', 'برای رابطه چندبه‌چند معمولاً یک جدول واسط لازم است.', '2026-06-24 12:20:00');
