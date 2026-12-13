// JavaScript lokal Restoran Cipta Nuansa (tanpa API eksternal)
document.addEventListener('DOMContentLoaded', function () {
  // Tombol Salin nomor rekening
  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy');
      function done() {
        var old = btn.textContent;
        btn.textContent = 'Tersalin';
        setTimeout(function () { btn.textContent = old; }, 1600);
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done).catch(function () { fallback(); });
      } else { fallback(); }
      function fallback() {
        var ta = document.createElement('textarea');
        ta.value = text; document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); done(); } catch (e) {}
        document.body.removeChild(ta);
      }
    });
  });

  // Dropzone upload: tampilkan nama file terpilih
  document.querySelectorAll('input[type="file"][data-dropzone]').forEach(function (input) {
    input.addEventListener('change', function () {
      var label = document.querySelector('[data-dropzone-label="' + input.id + '"]');
      if (label && input.files.length) label.textContent = 'File terpilih: ' + input.files[0].name;
    });
  });

  // Tampilkan/sembunyikan password
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.getAttribute('data-toggle-password'));
      if (input) input.type = input.type === 'password' ? 'text' : 'password';
    });
  });

  // Konfirmasi tindakan dengan modal bertema Cipta Nuansa
  var confirmModalEl = document.getElementById('confirmModal');
  var confirmTitle = document.getElementById('confirmModalTitle');
  var confirmMessage = document.getElementById('confirmModalMessage');
  var confirmIcon = document.getElementById('confirmModalIcon');
  var confirmButton = document.getElementById('confirmModalButton');
  var pendingConfirmForm = null;
  var confirmModal = confirmModalEl && window.bootstrap ? new bootstrap.Modal(confirmModalEl) : null;

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (form.dataset.confirmed === 'true') return;
      e.preventDefault();

      if (!confirmModal) {
        if (window.confirm(form.getAttribute('data-confirm'))) {
          form.dataset.confirmed = 'true';
          form.requestSubmit();
        }
        return;
      }

      pendingConfirmForm = form;
      var variant = form.getAttribute('data-confirm-variant') || 'default';
      confirmTitle.textContent = form.getAttribute('data-confirm-title') || 'Apakah Anda yakin?';
      confirmMessage.textContent = form.getAttribute('data-confirm') || 'Tindakan ini akan dilanjutkan.';
      confirmButton.textContent = form.getAttribute('data-confirm-button') || 'Ya, Lanjutkan';
      confirmButton.disabled = false;
      confirmButton.className = 'btn flex-fill ' + (variant === 'danger' ? 'btn-confirm-danger' : variant === 'success' ? 'btn-confirm-success' : 'btn-brown');
      confirmIcon.className = 'confirm-icon' + (variant === 'danger' ? ' is-danger' : variant === 'success' ? ' is-success' : '');
      confirmIcon.textContent = variant === 'success' ? '✓' : variant === 'danger' ? '!' : '?';
      confirmModal.show();
    });
  });

  if (confirmButton) {
    confirmButton.addEventListener('click', function () {
      if (!pendingConfirmForm) return;
      var form = pendingConfirmForm;
      pendingConfirmForm = null;
      form.dataset.confirmed = 'true';
      confirmButton.disabled = true;
      confirmButton.textContent = 'Memproses...';
      confirmModal.hide();
      form.requestSubmit();
    });
  }

  if (confirmModalEl) {
    confirmModalEl.addEventListener('hidden.bs.modal', function () {
      pendingConfirmForm = null;
    });
  }

  // Sidebar admin mobile
  var toggle = document.querySelector('[data-sidebar-toggle]');
  var sidebar = document.querySelector('.admin-sidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', function () { sidebar.classList.toggle('open'); });
  }
});
