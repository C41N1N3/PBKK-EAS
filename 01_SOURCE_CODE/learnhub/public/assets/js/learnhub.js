(function () {
  const STORAGE_KEY = 'learnhub_theme';

  function applyTheme(theme) {
    document.documentElement.setAttribute('data-bs-theme', theme);
    document.querySelectorAll('[data-theme-icon]').forEach(function (el) {
      el.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
    });
  }

  const saved = localStorage.getItem(STORAGE_KEY) || 'light';
  applyTheme(saved);

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-toggle-theme]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        localStorage.setItem(STORAGE_KEY, next);
        applyTheme(next);
      });
    });

    const sidebar = document.getElementById('lhSidebar');
    const toggleBtn = document.getElementById('lhSidebarToggle');
    if (sidebar && toggleBtn) {
      toggleBtn.addEventListener('click', function () {
        sidebar.classList.toggle('open');
      });
    }

    document.querySelectorAll('[data-demo-email]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const emailInput = document.getElementById('email');
        const passInput = document.getElementById('password');
        if (emailInput && passInput) {
          emailInput.value = btn.getAttribute('data-demo-email') || '';
          passInput.value = btn.getAttribute('data-demo-password') || '';
        }
      });
    });

    const materialType = document.getElementById('materialType');
    if (materialType) {
      function syncMaterialFields() {
        const isLink = materialType.value === 'link';
        const fileGroup = document.getElementById('materialFileGroup');
        const linkGroup = document.getElementById('materialLinkGroup');
        if (fileGroup) fileGroup.style.display = isLink ? 'none' : 'block';
        if (linkGroup) linkGroup.style.display = isLink ? 'block' : 'none';
      }
      materialType.addEventListener('change', syncMaterialFields);
      syncMaterialFields();
    }
  });
})();
