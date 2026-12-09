/* FOODORDER Interactive UI Helpers */
(function () {
  'use strict';

  function getStoredTheme() {
    try {
      return localStorage.getItem('color-scheme');
    } catch (_) {
      return null;
    }
  }

  function setStoredTheme(val) {
    try {
      if (val === 'light' || val === 'dark') {
        localStorage.setItem('color-scheme', val);
      } else {
        localStorage.removeItem('color-scheme');
      }
    } catch (_) {
      // Ignore storage failure in restricted modes
    }
  }

  function resolveEffectiveTheme() {
    var meta = document.querySelector('meta[name="color-scheme"]');
    var content = meta ? meta.getAttribute('content') : 'light dark';
    if (content === 'light' || content === 'dark') {
      return content;
    }
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function syncThemeButton() {
    var btn = document.getElementById('theme-toggle');
    if (!btn) {
      return;
    }
    var current = resolveEffectiveTheme();
    var isDark = current === 'dark';
    btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    var labelEl = btn.querySelector('[data-theme-label]');
    if (labelEl) {
      labelEl.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
    }
    btn.title = isDark ? 'Aktifkan Tema Terang' : 'Aktifkan Tema Gelap';
  }

  function initThemeToggle() {
    var btn = document.getElementById('theme-toggle');
    if (!btn) {
      return;
    }
    syncThemeButton();
    btn.addEventListener('click', function () {
      var meta = document.querySelector('meta[name="color-scheme"]');
      var next = resolveEffectiveTheme() === 'dark' ? 'light' : 'dark';
      var systemPrefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      var systemTheme = systemPrefersDark ? 'dark' : 'light';

      if (meta) {
        meta.setAttribute('content', next);
      }
      if (next === systemTheme && !getStoredTheme()) {
        setStoredTheme(null);
      } else {
        setStoredTheme(next);
      }
      syncThemeButton();
      window.dispatchEvent(new CustomEvent('foodorder:themechange', { detail: { theme: next } }));
    });
  }

  function initPasswordToggles() {
    document.querySelectorAll('[data-pwd-toggle]').forEach(function (btn) {
      var targetId = btn.getAttribute('data-pwd-toggle');
      var input = targetId ? document.getElementById(targetId) : null;
      if (!input) {
        return;
      }
      btn.addEventListener('click', function () {
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        btn.textContent = show ? 'Sembunyi' : 'Lihat';
      });
    });
  }

  function initQtySteppers() {
    document.querySelectorAll('[data-qty-stepper]').forEach(function (box) {
      var input = box.querySelector('input[type="number"]');
      var dec = box.querySelector('[data-qty-dec]');
      var inc = box.querySelector('[data-qty-inc]');
      if (!input || !dec || !inc) {
        return;
      }
      var min = parseInt(input.getAttribute('min') || '1', 10);
      var max = parseInt(input.getAttribute('max') || '20', 10);
      dec.addEventListener('click', function () {
        var cur = parseInt(input.value || '1', 10);
        input.value = String(Math.max(min, cur - 1));
        input.dispatchEvent(new Event('change', { bubbles: true }));
      });
      inc.addEventListener('click', function () {
        var cur = parseInt(input.value || '1', 10);
        input.value = String(Math.min(max, cur + 1));
        input.dispatchEvent(new Event('change', { bubbles: true }));
      });
    });
  }

  function initConfirmDialog() {
    var dialog = document.getElementById('fo-confirm-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') {
      return;
    }
    var titleEl = document.getElementById('fo-confirm-title');
    var bodyEl = document.getElementById('fo-confirm-body');
    var okBtn = document.getElementById('fo-confirm-ok');
    var cancelBtn = document.getElementById('fo-confirm-cancel');
    var activeForm = null;

    document.addEventListener('submit', function (ev) {
      var form = ev.target;
      if (!(form instanceof HTMLFormElement)) {
        return;
      }
      var msg = form.getAttribute('data-confirm');
      if (!msg || form.dataset.confirmed === 'yes') {
        return;
      }
      ev.preventDefault();
      activeForm = form;
      if (titleEl) {
        titleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
      }
      if (bodyEl) {
        bodyEl.textContent = msg;
      }
      dialog.showModal();
    });

    if (cancelBtn) {
      cancelBtn.addEventListener('click', function () {
        activeForm = null;
        dialog.close();
      });
    }
    if (okBtn) {
      okBtn.addEventListener('click', function () {
        var target = activeForm;
        activeForm = null;
        dialog.close();
        if (target) {
          target.dataset.confirmed = 'yes';
          target.submit();
        }
      });
    }
  }

  function initCheckoutServiceToggle() {
    var form = document.getElementById('checkout-form');
    if (!form) {
      return;
    }
    var radios = form.querySelectorAll('input[name="order_type"]');
    var addrWrap = document.getElementById('wrap-delivery-address');
    var addrInput = document.getElementById('delivery_address');
    var tableWrap = document.getElementById('wrap-table-number');
    var tableInput = document.getElementById('table_number');
    var feeEl = document.getElementById('checkout-delivery-fee');
    var totalEl = document.getElementById('checkout-grand-total');
    var subtotal = parseInt(form.getAttribute('data-subtotal') || '0', 10);
    var deliveryFee = parseInt(form.getAttribute('data-delivery-fee') || '10000', 10);
    var serviceFee = parseInt(form.getAttribute('data-service-fee') || '2500', 10);

    function formatRp(num) {
      return 'Rp ' + num.toLocaleString('id-ID');
    }

    function updateMode() {
      var checked = form.querySelector('input[name="order_type"]:checked');
      var type = checked ? checked.value : 'delivery';
      var isDelivery = type === 'delivery';
      var isDineIn = type === 'dine_in';

      if (addrWrap && addrInput) {
        addrWrap.hidden = !isDelivery;
        addrInput.required = isDelivery;
      }
      if (tableWrap && tableInput) {
        tableWrap.hidden = !isDineIn;
        tableInput.required = isDineIn;
      }
      var curDelivery = isDelivery ? deliveryFee : 0;
      if (feeEl) {
        feeEl.textContent = formatRp(curDelivery);
      }
      if (totalEl) {
        totalEl.textContent = formatRp(subtotal + curDelivery + serviceFee);
      }
    }

    radios.forEach(function (r) {
      r.addEventListener('change', updateMode);
    });
    updateMode();
  }

  function initPaymentPanel() {
    var form = document.getElementById('payment-confirm-form');
    if (!form) {
      return;
    }
    var methodRadios = form.querySelectorAll('input[name="payment_method"]');
    var panels = form.querySelectorAll('[data-pay-panel]');
    var channelInput = document.getElementById('pay_channel_name');
    var accountInput = document.getElementById('pay_account_number');
    var vaSelect = document.getElementById('va_bank_select');
    var walletSelect = document.getElementById('wallet_provider_select');
    var walletPhone = document.getElementById('wallet_phone_input');
    var vaDisplay = document.getElementById('va_number_preview');
    var vaMapRaw = form.getAttribute('data-va-map');
    var vaMap = {};
    try {
      vaMap = vaMapRaw ? JSON.parse(vaMapRaw) : {};
    } catch (_) {
      vaMap = {};
    }

    function syncPayState() {
      var checked = form.querySelector('input[name="payment_method"]:checked');
      var m = checked ? checked.value : 'qris';

      panels.forEach(function (p) {
        p.hidden = p.getAttribute('data-pay-panel') !== m;
      });

      if (m === 'qris') {
        if (channelInput) channelInput.value = 'QRIS FoodOrder';
        if (accountInput) accountInput.value = 'QRIS';
      } else if (m === 'bank_va') {
        var bank = vaSelect ? vaSelect.value : 'BCA';
        var vaNum = vaMap[bank] || '';
        if (vaDisplay) vaDisplay.textContent = vaNum;
        if (channelInput) channelInput.value = bank;
        if (accountInput) accountInput.value = vaNum;
      } else if (m === 'e_wallet') {
        var prov = walletSelect ? walletSelect.value : 'GoPay';
        if (channelInput) channelInput.value = prov;
        if (accountInput) accountInput.value = walletPhone ? walletPhone.value : '';
      } else {
        if (channelInput) channelInput.value = 'Bayar di Tempat (COD)';
        if (accountInput) accountInput.value = 'CASH';
      }

      if (walletPhone) {
        walletPhone.required = (m === 'e_wallet');
      }
    }

    methodRadios.forEach(function (r) {
      r.addEventListener('change', syncPayState);
    });
    if (vaSelect) vaSelect.addEventListener('change', syncPayState);
    if (walletSelect) walletSelect.addEventListener('change', syncPayState);
    if (walletPhone) walletPhone.addEventListener('input', syncPayState);
    syncPayState();
  }

  function initCountdownTimers() {
    document.querySelectorAll('[data-countdown-iso]').forEach(function (el) {
      var iso = el.getAttribute('data-countdown-iso');
      if (!iso) return;
      var targetMs = Date.parse(iso);
      if (isNaN(targetMs)) return;

      function tick() {
        var diff = Math.max(0, Math.floor((targetMs - Date.now()) / 1000));
        var mins = Math.floor(diff / 60);
        var secs = diff % 60;
        el.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        if (diff <= 0) {
          el.textContent = '00:00 (Kedaluwarsa)';
        }
      }
      tick();
      window.setInterval(tick, 1000);
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initThemeToggle();
    initPasswordToggles();
    initQtySteppers();
    initConfirmDialog();
    initCheckoutServiceToggle();
    initPaymentPanel();
    initCountdownTimers();
  });
})();
