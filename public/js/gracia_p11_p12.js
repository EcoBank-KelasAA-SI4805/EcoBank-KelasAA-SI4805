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

    function bindBulkSelection() {
        const checkAll = document.getElementById('bulk-check-all');
        const checkboxes = Array.from(document.querySelectorAll('.bulk-row-check'));
        const countEl = document.getElementById('bulk-selected-count');
        const barEl = document.getElementById('bulk-bar');

        if (!checkboxes.length || !barEl) return;

        function refreshState() {
            const selected = checkboxes.filter(function (cb) { return cb.checked; }).length;
            if (countEl) countEl.textContent = selected + ' pengajuan dipilih';
            barEl.style.display = selected > 0 ? 'flex' : 'none';
            if (checkAll) {
                checkAll.checked = selected > 0 && selected === checkboxes.length;
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                checkboxes.forEach(function (cb) { cb.checked = checkAll.checked; });
                refreshState();
            });
        }

        checkboxes.forEach(function (cb) {
            cb.addEventListener('change', refreshState);
        });

        refreshState();
    }

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    function bindSaldoSimulator() {
        document.querySelectorAll('[data-saldo-simulator]').forEach(function (box) {
            const saldoAwal = parseFloat(box.getAttribute('data-saldo-awal') || '0');
            const form = box.closest('form');
            if (!form) return;

            const jumlahInput = form.querySelector('input[name="jumlah"]');
            const metodeSelect = form.querySelector('select[name="metode_penarikan_id"]');
            const outNominal = box.querySelector('[data-sim-nominal]');
            const outSisa = box.querySelector('[data-sim-sisa]');
            const outWarn = box.querySelector('[data-sim-warn]');
            if (!jumlahInput || !outNominal || !outSisa) return;

            function refreshSim() {
                const nominal = Math.max(0, parseFloat(jumlahInput.value || '0') || 0);
                const sisa = saldoAwal - nominal;
                let minTarik = 0;

                if (metodeSelect && metodeSelect.selectedOptions.length > 0) {
                    minTarik = parseFloat(metodeSelect.selectedOptions[0].getAttribute('data-minimal') || '0') || 0;
                }

                outNominal.textContent = formatRupiah(nominal);
                outSisa.textContent = formatRupiah(Math.max(0, sisa));
                outSisa.style.color = sisa < 0 ? '#dc2626' : '#16865b';

                if (!outWarn) return;
                if (nominal > saldoAwal) {
                    outWarn.textContent = 'Nominal melebihi saldo tersedia (' + formatRupiah(saldoAwal) + ').';
                    outWarn.style.display = 'block';
                } else if (nominal > 0 && minTarik > 0 && nominal < minTarik) {
                    outWarn.textContent = 'Nominal masih di bawah minimal metode (' + formatRupiah(minTarik) + ').';
                    outWarn.style.display = 'block';
                } else {
                    outWarn.textContent = '';
                    outWarn.style.display = 'none';
                }
            }

            jumlahInput.addEventListener('input', refreshSim);
            if (metodeSelect) metodeSelect.addEventListener('change', refreshSim);
            refreshSim();
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        injectModal();
        bindForms();
        bindBulkSelection();
        bindSaldoSimulator();
    });
})();
