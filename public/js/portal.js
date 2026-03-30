// Googaa Health Portal — JS

// ── Sidebar mobile overlay ──────────────────────────────────
document.addEventListener('click', function (e) {
  const sidebar = document.getElementById('sidebar');
  const toggle  = document.querySelector('.sidebar-toggle');
  if (!sidebar || !toggle) return;
  if (sidebar.classList.contains('open') &&
      !sidebar.contains(e.target) &&
      e.target !== toggle) {
    sidebar.classList.remove('open');
  }
});

// ── Alert auto-dismiss ──────────────────────────────────────
document.querySelectorAll('.alert').forEach(function (el) {
  setTimeout(function () {
    el.style.transition = 'opacity .5s';
    el.style.opacity = '0';
    setTimeout(function () { el.remove(); }, 500);
  }, 4000);
});

// ── Active nav from URL ─────────────────────────────────────
(function () {
  const path = window.location.pathname;
  document.querySelectorAll('.nav-item').forEach(function (a) {
    if (a.getAttribute('href') && path.startsWith(a.getAttribute('href'))) {
      a.classList.add('active');
    }
  });
})();

// ── Calendar strip active day ───────────────────────────────
document.querySelectorAll('.cal-day').forEach(function (day) {
  day.addEventListener('click', function () {
    document.querySelectorAll('.cal-day').forEach(function (d) { d.classList.remove('active'); });
    this.classList.add('active');
  });
});

// ── Confirm before destructive actions ─────────────────────
document.querySelectorAll('[data-confirm]').forEach(function (el) {
  el.addEventListener('click', function (e) {
    if (!confirm(this.dataset.confirm)) e.preventDefault();
  });
});

// ── Auto-calculate BMI if weight & height present ──────────
function calcBMI() {
  var w = parseFloat(document.getElementById('weight_kg')?.value);
  var h = parseFloat(document.getElementById('height_cm')?.value);
  var bmiField = document.getElementById('bmi');
  if (w && h && bmiField) {
    bmiField.value = (w / ((h / 100) ** 2)).toFixed(1);
  }
}
['weight_kg', 'height_cm'].forEach(function (id) {
  var el = document.getElementById(id);
  if (el) el.addEventListener('input', calcBMI);
});

// ── Progress bars animate on load ──────────────────────────
window.addEventListener('load', function () {
  document.querySelectorAll('.progress-fill').forEach(function (bar) {
    var target = bar.style.width;
    bar.style.width = '0%';
    setTimeout(function () { bar.style.width = target; }, 100);
  });
});
