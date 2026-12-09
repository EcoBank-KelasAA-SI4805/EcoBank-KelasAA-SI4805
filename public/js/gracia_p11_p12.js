/**
 * Custom confirm modal untuk modul Katalog Reward & Penarikan.
 */
(function () {
    function injectModal() {
        if (document.getElementById('gracia-overlay')) return;
        const html = `
<div id="gracia-overlay" class="gracia-overlay" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="gracia-modal-title">
  <div class="gracia-modal">
    <div class="gracia-modal-icon">
      <span>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
      </span>
    </div>
    <div class="gracia-modal-body">
      <h3 id="gracia-modal-title">Konfirmasi Hapus</h3>
      <p id="gracia-modal-msg"></p>
      <div class="gracia-modal-actions">
        <button type="button" class="gracia-btn-cancel" id="gracia-btn-cancel">Batal</button>
        <button type="button" class="gracia-btn-confirm" id="gracia-btn-confirm">Ya, Hapus</button>
      </div>
    </div>
  </div>
</div>`;
        document.body.insertAdjacentHTML('beforeend', html);
    }

    function showModal(message, onConfirm) {
        const overlay = document.getElementById('gracia-overlay');
        const msgEl = document.getElementById('gracia-modal-msg');
        const btnOk = document.getElementById('gracia-btn-confirm');
        const btnNo = document.getElementById('gracia-btn-cancel');

        msgEl.textContent = message;
        overlay.style.display = 'flex';

        const newOk = btnOk.cloneNode(true);
        const newNo = btnNo.cloneNode(true);
        btnOk.parentNode.replaceChild(newOk, btnOk);
        btnNo.parentNode.replaceChild(newNo, btnNo);

        function close() {
            overlay.style.display = 'none';
        }

        newOk.addEventListener('click', function () {
            close();
            onConfirm();
        });
        newNo.addEventListener('click', close);

        overlay.addEventListener('click', function handler(e) {
            if (e.target === overlay) {
                close();
                overlay.removeEventListener('click', handler);
            }
        });

        document.addEventListener('keydown', function handler(e) {
            if (e.key === 'Escape') {
                close();
                document.removeEventListener('keydown', handler);
            }
        });
    }

    function bindForms() {
        document.querySelectorAll('form[data-gracia-confirm]').forEach(function (form) {
            if (form._graciaBound) return;
            form._graciaBound = true;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const msg = form.getAttribute('data-gracia-confirm') || 'Yakin ingin menghapus data ini?';
                showModal(msg, function () {
                    form.submit();
                });
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        injectModal();
        bindForms();
    });
})();
