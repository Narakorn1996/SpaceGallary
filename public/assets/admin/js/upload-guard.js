/**
 * Shared client-side per-file upload size validation for Back Office image inputs.
 * Note: Server-side validation in MediaStorageService remains mandatory.
 */
(function () {
  function fmtMiB(bytes) {
    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
  }

  function getFeedbackEl(input) {
    var id = input.id ? input.id + '-size-warning' : '';
    var el = id ? document.getElementById(id) : input.parentElement?.querySelector('.sg-upload-warning');
    if (!el) {
      el = document.createElement('div');
      if (id) el.id = id;
      el.className = 'sg-upload-warning';
      el.setAttribute('role', 'alert');
      el.setAttribute('aria-live', 'polite');
      el.style.cssText = 'display:none;color:#8E2B26;background:#FDF2F2;border:1px solid #F5C2C2;border-radius:4px;padding:6px 10px;font-size:12px;margin-top:6px;line-height:1.45;';
      input.insertAdjacentElement('afterend', el);
    }
    return el;
  }

  function validateInput(input) {
    var maxBytes = parseInt(input.dataset.maxBytes || '0', 10);
    if (!maxBytes || maxBytes <= 0) return true;
    var limitMb = Math.round(maxBytes / (1024 * 1024));
    var files = input.files ? Array.prototype.slice.call(input.files) : [];
    var warn = getFeedbackEl(input);

    var bad = files.filter(function (f) { return f.size > maxBytes; });
    if (bad.length > 0) {
      input.dataset.uploadBlocked = '1';
      var details = bad.map(function (f) {
        return f.name + ' (' + fmtMiB(f.size) + ')';
      }).join(', ');
      warn.textContent = 'ไฟล์ภาพต้องมีขนาดไม่เกิน ' + limitMb + ' MB ต่อไฟล์ — ไฟล์ที่เกินขนาด: ' + details;
      warn.style.display = 'block';
      return false;
    }

    input.dataset.uploadBlocked = '0';
    warn.textContent = '';
    warn.style.display = 'none';
    return true;
  }

  function getLastMessage(input) {
    var warn = getFeedbackEl(input);
    return warn ? String(warn.textContent || '').trim() : '';
  }

  window.SG_UPLOAD_GUARD = {
    validateInput: validateInput,
    getLastMessage: getLastMessage
  };

  function init() {
    var inputs = document.querySelectorAll('input[type="file"][data-max-bytes]');
    var boundForms = new WeakSet();

    Array.prototype.forEach.call(inputs, function (input) {
      input.addEventListener('change', function () {
        validateInput(input);
      });

      var form = input.form || (input.getAttribute('form') ? document.getElementById(input.getAttribute('form')) : input.closest('form'));
      if (form && !boundForms.has(form)) {
        boundForms.add(form);
        form.addEventListener('submit', function (e) {
          var formId = form.id || '';
          var candidates = [];
          Array.prototype.forEach.call(inputs, function (inp) {
            if (inp.form === form || (formId && inp.getAttribute('form') === formId) || form.contains(inp)) {
              candidates.push(inp);
            }
          });
          var allValid = true;
          candidates.forEach(function (inp) {
            if (!validateInput(inp)) allValid = false;
          });
          if (!allValid) {
            e.preventDefault();
            e.stopPropagation();
          }
        });
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
