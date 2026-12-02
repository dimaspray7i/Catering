// Admin CMS helpers (no dependencies).
(function () {
    'use strict';

    var MAX_UPLOAD = 5 * 1024 * 1024; // must match AdminRequest::imageRules (5 MB)

    // Sidebar toggle on mobile
    var sidebar = document.getElementById('sidebar');
    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-sidebar-toggle]')) {
            sidebar.classList.toggle('is-open');
        } else if (sidebar && sidebar.classList.contains('is-open') && !e.target.closest('#sidebar')) {
            sidebar.classList.remove('is-open');
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('is-open')) { sidebar.classList.remove('is-open'); }
    });

    // Dismissible alerts
    document.querySelectorAll('.alert').forEach(function (alert) {
        var close = document.createElement('button');
        close.type = 'button';
        close.className = 'alert__close';
        close.setAttribute('aria-label', 'Tutup pesan');
        close.innerHTML = '&times;';
        close.addEventListener('click', function () { alert.remove(); });
        alert.appendChild(close);
    });

    // Confirmation dialog for destructive forms (falls back to window.confirm)
    var dialog = null;
    function buildDialog() {
        dialog = document.createElement('dialog');
        dialog.className = 'confirm-dialog';
        dialog.innerHTML =
            '<form method="dialog">' +
            '<div class="confirm-dialog__body"><span class="confirm-dialog__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></span>' +
            '<div><h2>Konfirmasi penghapusan</h2><p data-message></p></div></div>' +
            '<div class="confirm-dialog__foot"><button value="cancel" class="btn btn--light">Batal</button>' +
            '<button value="ok" class="btn btn--danger-solid">Ya, hapus</button></div></form>';
        document.body.appendChild(dialog);
    }
    document.addEventListener('submit', function (e) {
        var form = e.target;
        var message = form.getAttribute('data-confirm');
        if (!message || form.dataset.confirmed === '1') { return; }
        e.preventDefault();
        if (typeof HTMLDialogElement !== 'function') {
            if (window.confirm(message)) { form.dataset.confirmed = '1'; form.submit(); }
            return;
        }
        if (!dialog) { buildDialog(); }
        dialog.querySelector('[data-message]').textContent = message;
        dialog.returnValue = '';
        dialog.onclose = function () {
            if (dialog.returnValue === 'ok') { form.dataset.confirmed = '1'; form.submit(); }
        };
        dialog.showModal();
        dialog.querySelector('.btn--light').focus();
    });

    // Loading state on save buttons (prevents double submit)
    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) { return; }
        var button = e.target.querySelector('.form-actions .btn--primary, button[type="submit"].btn--primary');
        if (button) {
            button.classList.add('is-loading');
            button.setAttribute('aria-busy', 'true');
        }
    });
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('.is-loading').forEach(function (b) { b.classList.remove('is-loading'); b.removeAttribute('aria-busy'); });
    });

    // Image upload: live preview, file info and size check before upload
    function formatSize(bytes) { return bytes > 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.round(bytes / 1024) + ' KB'; }
    document.addEventListener('change', function (e) {
        var input = e.target;
        if (input.type !== 'file' || !input.files) { return; }
        var wrap = input.closest('.image-field');
        if (!wrap) { return; }
        var info = wrap.querySelector('.upload-info');
        if (!info) {
            info = document.createElement('div');
            info.className = 'upload-info';
            info.setAttribute('role', 'status');
            input.insertAdjacentElement('afterend', info);
        }
        var file = input.files[0];
        if (!file) { info.textContent = ''; return; }

        if (file.size > MAX_UPLOAD || !/^image\/(jpeg|png|webp)$/.test(file.type)) {
            info.classList.add('is-error');
            info.textContent = file.size > MAX_UPLOAD
                ? 'Ukuran file ' + formatSize(file.size) + ' melebihi batas 5 MB. Pilih foto yang lebih kecil.'
                : 'Format file tidak didukung. Gunakan JPG, PNG, atau WebP.';
            input.value = '';
            return;
        }
        info.classList.remove('is-error');
        info.textContent = file.name + ' · ' + formatSize(file.size) + ' — siap diunggah, akan dikompres otomatis saat disimpan.';

        var preview = wrap.querySelector('.image-field__preview');
        if (!preview) {
            preview = document.createElement('div');
            preview.className = 'image-field__preview';
            wrap.insertBefore(preview, input);
        }
        var img = preview.querySelector('img') || preview.appendChild(document.createElement('img'));
        img.alt = 'Pratinjau';
        img.src = URL.createObjectURL(file);
    });
})();
