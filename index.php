<!doctype html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>سامانه آموزشی دکتر اخلاقی</title>
  <meta name="description" content="سامانه آموزشی استاد با پنل دانشجو، ورود استاد، درس‌ها، منابع، گفتگو و ارسال تمرین">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <div class="bg-orb orb-one"></div>
  <div class="bg-orb orb-two"></div>
  <div class="bg-orb orb-three"></div>

  <header class="site-header" id="top">
    <nav class="navbar container" aria-label="منوی اصلی">
      <a class="brand" href="#top">
        <span class="brand-logo">د</span>
        <span>
          <strong>دکتر اخلاقی</strong>
          <small>سامانه آموزشی کلاس‌ها</small>
        </span>
      </a>
      <button class="nav-toggle" id="navToggle" type="button" aria-label="نمایش منو">☰</button>
      <div class="nav-links" id="navLinks">
        <a href="#student-panel">پنل دانشجو</a>
        <a href="#courses">درس‌ها</a>
        <a href="#materials">منابع</a>
        <a href="#forum">گفتگو</a>
        <a href="#assignments">ارسال تمرین</a>
        <a href="admin/" class="nav-cta">ورود استاد</a>
      </div>
    </nav>
  </header>

  <main>
    <section class="hero section-space">
      <div class="container hero-grid">
        <div class="hero-content fade-up">
          <p class="eyebrow">سامانه آموزشی دکتر اخلاقی</p>
          <h1>دسترسی مرتب به کلاس‌ها، منابع آموزشی و تمرین‌ها</h1>
          <p class="hero-text">دانشجویان در این سامانه می‌توانند درس‌های فعال، جزوه‌ها، ارائه‌های آنلاین و تاپیک‌های
            هفتگی تعریف‌شده توسط استاد را مشاهده کنند و فایل تمرین خود را برای بررسی ارسال کنند.</p>
          <div class="hero-actions">
            <a href="#student-panel" class="btn primary">ورود به بخش دانشجو</a>
            <a href="admin/" class="btn secondary">ورود استاد</a>
          </div>
          <div class="stats">
            <div><strong id="courseCount">۰</strong><span>درس فعال</span></div>
            <div><strong id="topicCount">۰</strong><span>تاپیک استاد</span></div>
            <div><strong id="assignmentCount">۰</strong><span>تکلیف فعال</span></div>
          </div>
        </div>

        <aside class="professor-card fade-up delay-one">
          <div class="portrait-ring">
            <div class="portrait">د.ا</div>
          </div>
          <h2>دکتر اخلاقی</h2>
          <p>عضو هیئت علمی گروه مهندسی کامپیوتر</p>
          <ul>
            <li><span>ایمیل</span><b>professor@university.ac.ir</b></li>
            <li><span>دفتر</span><b>دانشکده فنی، اتاق ۴۱۲</b></li>
            <li><span>ساعت ملاقات</span><b>دوشنبه ۱۲ تا ۱۳</b></li>
          </ul>
        </aside>
      </div>
    </section>

    <section class="container panel-switch fade-up">
      <a class="panel-choice student-choice" href="#student-panel">
        <span>پنل دانشجو</span>
        <h2>مشاهده و ارسال</h2>
        <p>درس‌ها، جزوه‌ها، ارائه‌های آنلاین، تاپیک‌های هفتگی و فرم ارسال تمرین در این بخش قرار دارد.</p>
        <b>ورود دانشجو</b>
      </a>
      <a class="panel-choice teacher-choice" href="admin/">
        <span>پنل استاد</span>
        <h2>تعریف و مدیریت</h2>
        <p>تعریف درس، جزوه، ارائه، تکلیف، تاپیک هفتگی و مشاهده تمرین‌های دانشجویان فقط با ورود استاد امکان‌پذیر است.</p>
        <b>ورود استاد </b>
      </a>
    </section>

    <section class="container notice-card fade-up">
      <div>
        <span class="notice-icon">✦</span>
        <h2>اطلاعیه کلاس</h2>
        <p>برای مشاهده آخرین تکلیف‌ها و مهلت‌های ارسال، بخش پنل دانشجو را بررسی کنید.</p>
      </div>
      <a href="#assignments" class="btn mini">ارسال تمرین</a>
    </section>

    <section class="panel-title section-space" id="student-panel">
      <div class="container">
        <p class="eyebrow">پنل دانشجو</p>
        <h2>دسترسی دانشجو فقط به بخش‌های آموزشی عمومی</h2>
        <p>دانشجو می‌تواند منابع و تاپیک‌های تعریف‌شده توسط استاد را ببیند، به گفتگوها پاسخ دهد و تمرین خود را ارسال
          کند. بخش تعریف و مدیریت فقط در اختیار استاد است.</p>
      </div>
    </section>

    <section class="section-space panel-body" id="courses">
      <div class="container">
        <div class="section-heading fade-up">
          <p class="eyebrow">درس‌ها</p>
          <h2>درس‌های تعریف‌شده توسط استاد</h2>
          <p>اطلاعات هر درس از پنل استاد ثبت می‌شود و پس از ثبت برای دانشجویان نمایش داده می‌شود.</p>
        </div>
        <div class="course-grid" id="courseGrid">
          <article class="skeleton"></article>
          <article class="skeleton"></article>
          <article class="skeleton"></article>
        </div>
      </div>
    </section>

    <section class="section-space blue-soft" id="materials">
      <div class="container">
        <div class="section-heading fade-up">
          <p class="eyebrow">منابع آموزشی</p>
          <h2>جزوه‌ها و ارائه‌های آنلاین</h2>
          <p>جزوه‌ها، فایل‌های ارائه و لینک جلسات آنلاین پس از تعریف توسط استاد در این بخش نمایش داده می‌شود.</p>
        </div>
        <div class="tabs-shell fade-up">
          <div class="course-tabs" id="courseTabs" role="tablist"></div>
          <div class="material-layout">
            <div class="glass-card">
              <div class="card-title-row">
                <h3>فایل‌های آموزشی</h3>
                <span class="badge">PDF / PPT</span>
              </div>
              <div class="resource-list" id="materialList"></div>
            </div>
            <div class="glass-card online-card">
              <div class="card-title-row">
                <h3>ارائه‌ها و کلاس آنلاین</h3>
                <span class="badge light">Online</span>
              </div>
              <div class="resource-list" id="onlineList"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section-space" id="forum">
      <div class="container forum-grid compact-forum-grid">
        <div class="section-heading sticky-block fade-up">
          <p class="eyebrow">گفتگوی کلاسی</p>
          <h2>تاپیک‌های هفتگی استاد</h2>
          <p>تاپیک‌های گفتگو توسط استاد از پنل مدیریت تعریف می‌شوند. دانشجویان فقط می‌توانند پاسخ خود را زیر تاپیک‌های
            موجود ثبت کنند.</p>
          <div class="locked-note">
            <strong>مدیریت تاپیک‌ها</strong>
            <span>ایجاد، حذف و تنظیم تاپیک‌ها فقط در پنل استاد انجام می‌شود.</span>
          </div>
        </div>

        <div class="topics-panel fade-up delay-one">
          <div class="toolbar">
            <h3>تاپیک‌های فعال</h3>
            <select id="topicFilter" aria-label="فیلتر درس‌ها"></select>
          </div>
          <div class="topics-list" id="topicsList"></div>
        </div>
      </div>
    </section>

    <section class="section-space blue-soft" id="assignments">
      <div class="container assignment-grid">
        <div class="upload-card fade-up">
          <p class="eyebrow">ارسال تکلیف</p>
          <h2>بارگذاری تمرین دانشجو</h2>
          <p>پس از انتخاب درس و وارد کردن مشخصات، فایل تمرین در سامانه ثبت می‌شود و فقط استاد در پنل مدیریت آن را مشاهده
            می‌کند.</p>
          <form class="classic-form" id="assignmentForm" enctype="multipart/form-data">
            <label>درس<select name="course_id" id="assignmentCourse" required></select></label>
            <label>عنوان تمرین<input name="assignment_title" type="text" placeholder="مثلاً تمرین ۱" required></label>
            <div class="two-col">
              <label>نام دانشجو<input name="student_name" type="text" placeholder="نام و نام خانوادگی" required></label>
              <label>شماره دانشجویی<input name="student_number" type="text" placeholder="مثلاً ۴۰۱۱۲۳۴۵۶"
                  required></label>
            </div>
            <label>توضیحات کوتاه<textarea name="note" rows="3"
                placeholder="توضیحات اختیاری برای استاد"></textarea></label>
            <label class="file-drop" for="homeworkFile">
              <input id="homeworkFile" name="file" type="file" required>
              <span>فایل خود را انتخاب کنید</span>
              <small>PDF, DOCX, PPTX, ZIP تا ۱۰ مگابایت</small>
            </label>
            <button class="btn primary full" type="submit">ارسال تمرین</button>
            <p class="form-message" id="assignmentMessage" role="status"></p>
          </form>
        </div>

        <aside class="assignment-info fade-up delay-one">
          <h3>تکلیف‌های تعریف‌شده</h3>
          <p>لیست مهلت‌ها توسط استاد ثبت می‌شود و دانشجو می‌تواند فایل مرتبط را از همین بخش ارسال کند.</p>
          <div class="mini-calendar">
            <span>مهلت‌های نزدیک</span>
            <div id="deadlineList"></div>
          </div>
        </aside>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <strong>سامانه آموزشی دکتر اخلاقی</strong>
        <p>مدیریت درس‌ها، منابع، گفتگوها و تمرین‌های دانشجویان</p>
      </div>
      <a href="#">بازگشت به بالا ↑</a>
    </div>
  </footer>

  <script src="assets/js/app.js"></script>
</body>

</html>