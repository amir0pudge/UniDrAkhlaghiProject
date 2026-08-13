const state = {
  courses: [],
  topics: [],
  stats: {
    courses: 0,
    topics: 0,
    assignments: 0
  },
  activeCourseId: null
};

const $ = selector => document.querySelector(selector);
const $$ = selector => Array.from(document.querySelectorAll(selector));

const els = {
  navToggle: $('#navToggle'),
  navLinks: $('#navLinks'),
  courseGrid: $('#courseGrid'),
  courseTabs: $('#courseTabs'),
  materialList: $('#materialList'),
  onlineList: $('#onlineList'),
  assignmentCourse: $('#assignmentCourse'),
  topicFilter: $('#topicFilter'),
  topicsList: $('#topicsList'),
  assignmentForm: $('#assignmentForm'),
  assignmentMessage: $('#assignmentMessage'),
  deadlineList: $('#deadlineList'),
  courseCount: $('#courseCount'),
  topicCount: $('#topicCount'),
  assignmentCount: $('#assignmentCount'),
  homeworkFile: $('#homeworkFile')
};

async function requestJson(url, options = {}) {
  const response = await fetch(url, options);
  const data = await response.json();
  if (!response.ok || data.ok === false) {
    throw new Error(data.message || 'درخواست با خطا مواجه شد.');
  }
  return data;
}

function escapeHtml(value = '') {
  return String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

function courseTitle(courseId) {
  return state.courses.find(course => String(course.id) === String(courseId))?.title || courseId;
}

function setMessage(element, message, type = 'success') {
  element.textContent = message;
  element.classList.toggle('error', type === 'error');
}

function renderStats() {
  els.courseCount.textContent = Number(state.stats.courses || state.courses.length).toLocaleString('fa-IR');
  els.topicCount.textContent = Number(state.stats.topics || state.topics.length).toLocaleString('fa-IR');
  els.assignmentCount.textContent = Number(state.stats.assignments || 0).toLocaleString('fa-IR');
}

function renderCourseCards() {
  if (!state.courses.length) {
    els.courseGrid.innerHTML = '<div class="empty-state">هنوز درسی توسط استاد ثبت نشده است.</div>';
    return;
  }

  els.courseGrid.innerHTML = state.courses.map(course => `
    <article class="course-card ${escapeHtml(course.accent || '')}">
      <div class="course-meta">
        <span class="badge">${escapeHtml(course.code)}</span>
        <span class="badge light">${escapeHtml(course.term)}</span>
      </div>
      <h3>${escapeHtml(course.title)}</h3>
      <p>${escapeHtml(course.summary)}</p>
      <div class="course-footer">
        <span><b>زمان کلاس</b>${escapeHtml(course.schedule)}</span>
        <span><b>محل برگزاری</b>${escapeHtml(course.room)}</span>
        <span><b>مدرس</b>${escapeHtml(course.teacher)}</span>
      </div>
    </article>
  `).join('');
}

function renderSelectOptions() {
  const options = state.courses.map(course => `
    <option value="${escapeHtml(course.id)}">${escapeHtml(course.title)} - ${escapeHtml(course.code)}</option>
  `).join('');
  els.assignmentCourse.innerHTML = options;
  els.topicFilter.innerHTML = `<option value="all">همه درس‌ها</option>${options}`;
}

function renderTabs() {
  if (!state.courses.length) {
    els.courseTabs.innerHTML = '<div class="empty-state">درسی برای نمایش منابع وجود ندارد.</div>';
    els.materialList.innerHTML = '<div class="empty-state">جزوه‌ای ثبت نشده است.</div>';
    els.onlineList.innerHTML = '<div class="empty-state">ارائه‌ای ثبت نشده است.</div>';
    return;
  }
  if (!state.activeCourseId) {
    state.activeCourseId = String(state.courses[0].id);
  }
  els.courseTabs.innerHTML = state.courses.map(course => `
    <button class="tab-btn ${String(course.id) === String(state.activeCourseId) ? 'active' : ''}" data-course-id="${escapeHtml(course.id)}" type="button">${escapeHtml(course.title)}</button>
  `).join('');
  renderMaterials();
}

function renderMaterials() {
  const course = state.courses.find(item => String(item.id) === String(state.activeCourseId)) || state.courses[0];
  if (!course) {
    return;
  }

  const materials = course.materials || [];
  const online = course.online || [];

  els.materialList.innerHTML = materials.length ? materials.map(item => `
    <article class="resource-item">
      <div class="resource-icon">${escapeHtml(item.format || 'FILE')}</div>
      <div>
        <strong>${escapeHtml(item.title)}</strong>
        <small>${escapeHtml(item.week)} · ${escapeHtml(item.type)}</small>
      </div>
      <a class="resource-link" href="${escapeHtml(item.link || '#')}" target="_blank" rel="noopener">مشاهده</a>
    </article>
  `).join('') : '<div class="empty-state">برای این درس هنوز جزوه‌ای ثبت نشده است.</div>';

  els.onlineList.innerHTML = online.length ? online.map(item => `
    <article class="resource-item">
      <div class="resource-icon">LIVE</div>
      <div>
        <strong>${escapeHtml(item.title)}</strong>
        <small>تاریخ: ${escapeHtml(item.date)}</small>
      </div>
      <a class="resource-link" href="${escapeHtml(item.link || '#')}" target="_blank" rel="noopener">ورود</a>
    </article>
  `).join('') : '<div class="empty-state">جلسه آنلاین ثبت نشده است.</div>';
}

function renderDeadlines() {
  const deadlines = state.courses.flatMap(course => (course.assignments || []).map(assignment => ({ ...assignment, courseTitle: course.title }))).slice(0, 5);
  els.deadlineList.innerHTML = deadlines.length ? deadlines.map(item => `
    <div class="deadline-item">
      <strong>${escapeHtml(item.title)}</strong>
      <small>${escapeHtml(item.courseTitle)} · مهلت: ${escapeHtml(item.deadline)} · ${escapeHtml(item.status)}</small>
    </div>
  `).join('') : '<div class="empty-state">مهلتی توسط استاد ثبت نشده است.</div>';
}

function renderTopics() {
  const filter = els.topicFilter.value || 'all';
  const topics = filter === 'all' ? state.topics : state.topics.filter(topic => String(topic.course_id) === String(filter));

  if (!topics.length) {
    els.topicsList.innerHTML = '<div class="empty-state">هنوز تاپیکی برای این درس توسط استاد ثبت نشده است.</div>';
    return;
  }

  els.topicsList.innerHTML = topics.map(topic => {
    const replies = Array.isArray(topic.replies) ? topic.replies : [];
    return `
      <article class="topic-item">
        <h3><span class="badge light">${escapeHtml(topic.week)}</span>${escapeHtml(topic.title)}</h3>
        <div class="topic-meta">${escapeHtml(courseTitle(topic.course_id))} · تعریف‌شده توسط ${escapeHtml(topic.author)} · ${escapeHtml(topic.created_at)}</div>
        <p>${escapeHtml(topic.body)}</p>
        <div class="reply-area">
          <div class="reply-list">
            ${replies.length ? replies.map(reply => `
              <div class="reply"><strong>${escapeHtml(reply.author)}:</strong> ${escapeHtml(reply.text)}</div>
            `).join('') : '<small>هنوز پاسخی ثبت نشده است.</small>'}
          </div>
          <form class="reply-form" data-topic-id="${escapeHtml(topic.id)}">
            <input name="author" type="text" placeholder="نام شما" required>
            <input name="text" type="text" placeholder="پاسخ کوتاه خود را بنویسید" required>
            <button type="submit">ارسال</button>
          </form>
        </div>
      </article>
    `;
  }).join('');
}

async function loadCourses() {
  const data = await requestJson('api/courses.php');
  state.courses = data.courses || [];
}

async function loadTopics() {
  const data = await requestJson('api/topics.php');
  state.topics = data.topics || [];
}

async function loadStats() {
  const data = await requestJson('api/stats.php');
  state.stats = data.stats || state.stats;
}

function renderAll() {
  renderStats();
  renderCourseCards();
  renderSelectOptions();
  renderTabs();
  renderDeadlines();
  renderTopics();
}

function bindEvents() {
  els.navToggle.addEventListener('click', () => {
    els.navLinks.classList.toggle('open');
  });

  $$('.nav-links a').forEach(link => {
    link.addEventListener('click', () => els.navLinks.classList.remove('open'));
  });

  els.courseTabs.addEventListener('click', event => {
    const button = event.target.closest('[data-course-id]');
    if (!button) {
      return;
    }
    state.activeCourseId = button.dataset.courseId;
    renderTabs();
  });

  els.topicFilter.addEventListener('change', renderTopics);

  els.topicsList.addEventListener('submit', async event => {
    const form = event.target.closest('.reply-form');
    if (!form) {
      return;
    }
    event.preventDefault();
    try {
      const formData = new FormData(form);
      formData.append('action', 'reply');
      formData.append('topic_id', form.dataset.topicId);
      await requestJson('api/topics.php', { method: 'POST', body: formData });
      await loadTopics();
      renderTopics();
    } catch (error) {
      alert(error.message);
    }
  });

  els.homeworkFile.addEventListener('change', () => {
    const fileName = els.homeworkFile.files?.[0]?.name;
    const labelText = document.querySelector('.file-drop span');
    labelText.textContent = fileName || 'فایل خود را انتخاب کنید';
  });

  els.assignmentForm.addEventListener('submit', async event => {
    event.preventDefault();
    setMessage(els.assignmentMessage, 'در حال ارسال فایل');
    try {
      const formData = new FormData(els.assignmentForm);
      await requestJson('api/assignments.php', { method: 'POST', body: formData });
      els.assignmentForm.reset();
      document.querySelector('.file-drop span').textContent = 'فایل خود را انتخاب کنید';
      setMessage(els.assignmentMessage, 'تمرین با موفقیت ارسال شد.');
    } catch (error) {
      setMessage(els.assignmentMessage, error.message, 'error');
    }
  });
}

async function init() {
  try {
    await Promise.all([loadCourses(), loadTopics(), loadStats()]);
    renderAll();
    bindEvents();
  } catch (error) {
    els.courseGrid.innerHTML = `<div class="empty-state">خطا در دریافت اطلاعات: ${escapeHtml(error.message)}</div>`;
  }
}

init();
