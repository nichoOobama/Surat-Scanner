(() => {
    'use strict';

    const STATUS_STYLES = {
        'Baru Masuk': 'bg-warning-container text-on-warning-container',
        'Didisposisikan': 'bg-info-container text-on-info-container',
        'Selesai': 'bg-success-container text-on-success-container',
    };

    const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    const initialMails = [
        {
            id: 1,
            noSurat: '007/UND/I/2027',
            tanggal: '2027-01-01',
            pengirim: 'Dinas Komunikasi dan Informatika',
            perihal: 'Undangan Rapat Koordinasi Tahunan',
            status: 'Baru Masuk',
            disposisi: 'Kepala Bagian Umum',
            catatan: 'Rapat dijadwalkan pukul 09.00 WIB di Ruang Rapat Utama.',
        },
        {
            id: 2,
            noSurat: '006/DIS/XII/2026',
            tanggal: '2026-12-30',
            pengirim: 'Sekretariat Daerah',
            perihal: 'Disposisi Laporan Keuangan Triwulan IV',
            status: 'Didisposisikan',
            disposisi: 'Kepala Bidang Keuangan',
            catatan: 'Mohon ditindaklanjuti paling lambat 5 Januari 2027.',
        },
        {
            id: 3,
            noSurat: '005/INV/XII/2026',
            tanggal: '2026-12-29',
            pengirim: 'PT Mitra Teknologi Nusantara',
            perihal: 'Penawaran Pembaruan Lisensi Perangkat Lunak',
            status: 'Baru Masuk',
            disposisi: 'Kepala Bidang Teknologi Informasi',
            catatan: 'Termasuk rincian harga dan masa berlaku lisensi.',
        },
        {
            id: 4,
            noSurat: '004/KEP/XII/2026',
            tanggal: '2026-12-27',
            pengirim: 'Badan Kepegawaian Daerah',
            perihal: 'Permohonan Data Kepegawaian',
            status: 'Didisposisikan',
            disposisi: 'Kepala Subbagian Umum',
            catatan: 'Data dibutuhkan untuk pemutakhiran sistem kepegawaian.',
        },
        {
            id: 5,
            noSurat: '003/LAP/XII/2026',
            tanggal: '2026-12-22',
            pengirim: 'Inspektorat Daerah',
            perihal: 'Laporan Hasil Pemeriksaan Internal',
            status: 'Selesai',
            disposisi: 'Kepala Bagian Umum',
            catatan: 'Sudah ditindaklanjuti dan diarsipkan.',
        },
        {
            id: 6,
            noSurat: '002/UND/XII/2026',
            tanggal: '2026-12-18',
            pengirim: 'Dinas Pendidikan',
            perihal: 'Undangan Sosialisasi Program Kerja',
            status: 'Selesai',
            disposisi: 'Kepala Subbagian Umum',
            catatan: 'Surat telah dijawab dan kegiatan telah diikuti.',
        },
    ];

    let mails = initialMails.map((mail) => ({ ...mail }));
    let nextId = Math.max(0, ...mails.map((mail) => mail.id)) + 1;
    let editingId = null;
    let detailId = null;
    let deletingId = null;
    let toastTimer = null;

    const els = {
        addButton: document.getElementById('btn-add-mail'),
        searchInput: document.getElementById('search-input'),
        statusFilter: document.getElementById('status-filter'),
        resetFilter: document.getElementById('btn-reset-filter'),
        tableBody: document.getElementById('mail-table-body'),
        tableWrap: document.querySelector('[data-component-id="table-interactive"]'),
        emptyState: document.getElementById('empty-state'),
        statTotal: document.getElementById('stat-total'),
        statPending: document.getElementById('stat-pending'),
        statDone: document.getElementById('stat-done'),
        countBadge: document.querySelector('#table-count-badge [data-design-text-token="label-sm"]'),
        showingSummary: document.getElementById('showing-summary'),
        toastBanner: document.getElementById('toast-banner'),
        toastMessage: document.getElementById('toast-message'),

        formModal: document.getElementById('mail-form-modal'),
        form: document.getElementById('mail-form'),
        formTitle: document.getElementById('form-modal-title'),
        formDesc: document.getElementById('form-modal-desc'),
        formSubmitLabel: document.querySelector('#btn-submit-form [data-design-text-token="label-lg"]'),
        closeFormModal: document.getElementById('btn-close-form-modal'),
        cancelForm: document.getElementById('btn-cancel-form'),
        fieldId: document.getElementById('field-id'),
        fieldNoSurat: document.getElementById('field-no-surat'),
        fieldTanggal: document.getElementById('field-tanggal'),
        fieldPengirim: document.getElementById('field-pengirim'),
        fieldPerihal: document.getElementById('field-perihal'),
        fieldStatus: document.getElementById('field-status'),
        fieldDisposisi: document.getElementById('field-disposisi'),
        fieldCatatan: document.getElementById('field-catatan'),

        detailModal: document.getElementById('mail-detail-modal'),
        detailNoSurat: document.getElementById('detail-no-surat'),
        detailTanggal: document.getElementById('detail-tanggal'),
        detailBadge: document.getElementById('detail-status-badge'),
        detailPengirim: document.getElementById('detail-pengirim'),
        detailPerihal: document.getElementById('detail-perihal'),
        detailDisposisi: document.getElementById('detail-disposisi'),
        detailCatatan: document.getElementById('detail-catatan'),
        closeDetailModal: document.getElementById('btn-close-detail-modal'),
        detailClose: document.getElementById('btn-detail-close'),
        detailEdit: document.getElementById('btn-detail-edit'),

        deleteModal: document.getElementById('delete-confirm-modal'),
        deleteTargetLabel: document.getElementById('delete-target-label'),
        cancelDelete: document.getElementById('btn-cancel-delete'),
        confirmDelete: document.getElementById('btn-confirm-delete'),
    };

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[char]));
    }

    function formatDate(iso) {
        if (!iso) return '-';
        const parts = String(iso).split('-');
        if (parts.length !== 3) return iso;
        const [year, month, day] = parts.map(Number);
        if (!year || !month || !day || month < 1 || month > 12) return iso;
        return `${String(day).padStart(2, '0')} ${BULAN[month - 1]} ${year}`;
    }

    function badgeClass(status) {
        const variant = STATUS_STYLES[status] || 'bg-light-surface-container text-light-on-surface';
        return `inline-flex items-center justify-center px-2.5 py-1 rounded-full font-label text-label-sm ${variant}`;
    }

    function renderRow(mail) {
        const safeNoSurat = escapeHtml(mail.noSurat);
        return `
            <tr data-row-id="${mail.id}" class="hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                <td class="px-gutter-lg py-3.5 font-mono text-mono-md text-light-primary whitespace-nowrap tabular-nums">${safeNoSurat}</td>
                <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface whitespace-nowrap tabular-nums">${escapeHtml(formatDate(mail.tanggal))}</td>
                <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface">${escapeHtml(mail.pengirim)}</td>
                <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface max-w-xs">${escapeHtml(mail.perihal)}</td>
                <td class="px-gutter-md py-3.5">
                    <span class="${badgeClass(mail.status)}">${escapeHtml(mail.status)}</span>
                </td>
                <td class="px-gutter-lg py-3.5">
                    <div class="flex items-center justify-end gap-1">
                        <button type="button" data-action="detail" data-id="${mail.id}" title="Lihat detail" aria-label="Lihat detail surat ${safeNoSurat}" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                        </button>
                        <button type="button" data-action="edit" data-id="${mail.id}" title="Edit surat" aria-label="Edit surat ${safeNoSurat}" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">edit</span>
                        </button>
                        <button type="button" data-action="delete" data-id="${mail.id}" title="Hapus surat" aria-label="Hapus surat ${safeNoSurat}" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-error-container hover:text-light-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-error transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">delete</span>
                        </button>
                    </div>
                </td>
            </tr>`;
    }

    function getFilteredMails() {
        const query = els.searchInput.value.trim().toLowerCase();
        const status = els.statusFilter.value;

        return mails
            .filter((mail) => status === 'ALL' || mail.status === status)
            .filter((mail) => {
                if (!query) return true;
                const haystack = [mail.noSurat, mail.pengirim, mail.perihal, mail.disposisi, mail.catatan];
                return haystack.some((value) => String(value || '').toLowerCase().includes(query));
            })
            .sort((a, b) => {
                const byDate = String(b.tanggal).localeCompare(String(a.tanggal));
                return byDate !== 0 ? byDate : b.id - a.id;
            });
    }

    function render() {
        const filtered = getFilteredMails();
        const total = mails.length;
        const pending = mails.filter((mail) => mail.status === 'Baru Masuk' || mail.status === 'Didisposisikan').length;
        const done = mails.filter((mail) => mail.status === 'Selesai').length;

        els.statTotal.textContent = String(total);
        els.statPending.textContent = String(pending);
        els.statDone.textContent = String(done);
        els.countBadge.textContent = String(filtered.length);
        els.showingSummary.textContent = `Menampilkan ${filtered.length} dari ${total} surat masuk`;

        els.tableBody.innerHTML = filtered.map(renderRow).join('');

        const isEmpty = filtered.length === 0;
        els.emptyState.hidden = !isEmpty;
        if (els.tableWrap) {
            els.tableWrap.hidden = isEmpty;
        }
    }

    function showToast(message) {
        els.toastMessage.textContent = message;
        els.toastBanner.hidden = false;
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            els.toastBanner.hidden = true;
        }, 2500);
    }

    function openFormModal(mail = null) {
        editingId = mail ? mail.id : null;
        els.form.reset();
        [els.fieldNoSurat, els.fieldTanggal, els.fieldPengirim, els.fieldPerihal].forEach((field) => {
            field.setCustomValidity('');
        });

        if (mail) {
            els.formTitle.textContent = 'Edit Surat Masuk';
            els.formDesc.textContent = 'Perbarui rincian surat masuk di bawah ini.';
            els.formSubmitLabel.textContent = 'Simpan Perubahan';
            els.fieldId.value = String(mail.id);
            els.fieldNoSurat.value = mail.noSurat;
            els.fieldTanggal.value = mail.tanggal;
            els.fieldPengirim.value = mail.pengirim;
            els.fieldPerihal.value = mail.perihal;
            els.fieldStatus.value = mail.status;
            els.fieldDisposisi.value = mail.disposisi || '';
            els.fieldCatatan.value = mail.catatan || '';
        } else {
            els.formTitle.textContent = 'Tambah Surat Masuk';
            els.formDesc.textContent = 'Isi rincian surat masuk di bawah ini dengan lengkap.';
            els.formSubmitLabel.textContent = 'Simpan Surat';
            els.fieldId.value = '';
        }

        if (!els.formModal.open) {
            els.formModal.showModal();
        }
        els.fieldNoSurat.focus();
    }

    function handleFormSubmit(event) {
        event.preventDefault();

        const requiredFields = [els.fieldNoSurat, els.fieldTanggal, els.fieldPengirim, els.fieldPerihal];
        let valid = true;

        requiredFields.forEach((field) => {
            field.setCustomValidity('');
            if (!field.value.trim()) {
                field.setCustomValidity('Kolom ini wajib diisi.');
                valid = false;
            }
        });

        if (!valid || !els.form.checkValidity()) {
            els.form.reportValidity();
            return;
        }

        const payload = {
            noSurat: els.fieldNoSurat.value.trim(),
            tanggal: els.fieldTanggal.value,
            pengirim: els.fieldPengirim.value.trim(),
            perihal: els.fieldPerihal.value.trim(),
            status: els.fieldStatus.value,
            disposisi: els.fieldDisposisi.value.trim(),
            catatan: els.fieldCatatan.value.trim(),
        };

        if (editingId !== null) {
            const existing = mails.find((mail) => mail.id === editingId);
            if (existing) {
                Object.assign(existing, payload);
            }
            showToast('Perubahan surat masuk berhasil disimpan.');
        } else {
            mails.push({ id: nextId++, ...payload });
            showToast('Surat masuk berhasil ditambahkan.');
        }

        editingId = null;
        els.formModal.close();
        render();
    }

    function applyDetailBadge(status) {
        els.detailBadge.className = badgeClass(status);
        const label = els.detailBadge.querySelector('[data-design-text-token="label-sm"]');
        if (label) {
            label.textContent = status;
        }
    }

    function openDetailModal(mail) {
        detailId = mail.id;
        els.detailNoSurat.textContent = mail.noSurat;
        els.detailTanggal.textContent = formatDate(mail.tanggal);
        els.detailPengirim.textContent = mail.pengirim;
        els.detailPerihal.textContent = mail.perihal;
        els.detailDisposisi.textContent = mail.disposisi || '-';
        els.detailCatatan.textContent = mail.catatan || '-';
        applyDetailBadge(mail.status);

        if (!els.detailModal.open) {
            els.detailModal.showModal();
        }
    }

    function openDeleteModal(mail) {
        deletingId = mail.id;
        els.deleteTargetLabel.textContent = mail.noSurat;

        if (!els.deleteModal.open) {
            els.deleteModal.showModal();
        }
    }

    function handleConfirmDelete() {
        if (deletingId === null) return;

        const target = mails.find((mail) => mail.id === deletingId);
        mails = mails.filter((mail) => mail.id !== deletingId);
        deletingId = null;
        els.deleteModal.close();
        render();
        showToast(target ? `Surat ${target.noSurat} berhasil dihapus.` : 'Surat masuk berhasil dihapus.');
    }

    function bindEvents() {
        els.addButton.addEventListener('click', () => openFormModal());

        els.searchInput.addEventListener('input', render);
        els.statusFilter.addEventListener('change', render);
        els.resetFilter.addEventListener('click', () => {
            els.searchInput.value = '';
            els.statusFilter.value = 'ALL';
            render();
            els.searchInput.focus();
        });

        els.tableBody.addEventListener('click', (event) => {
            const button = event.target.closest('button[data-action]');
            if (!button) return;

            const mail = mails.find((item) => item.id === Number(button.dataset.id));
            if (!mail) return;

            const action = button.dataset.action;
            if (action === 'detail') {
                openDetailModal(mail);
            } else if (action === 'edit') {
                openFormModal(mail);
            } else if (action === 'delete') {
                openDeleteModal(mail);
            }
        });

        [els.fieldNoSurat, els.fieldTanggal, els.fieldPengirim, els.fieldPerihal].forEach((field) => {
            field.addEventListener('input', () => field.setCustomValidity(''));
            field.addEventListener('change', () => field.setCustomValidity(''));
        });

        els.form.addEventListener('submit', handleFormSubmit);
        els.closeFormModal.addEventListener('click', () => els.formModal.close());
        els.cancelForm.addEventListener('click', () => els.formModal.close());

        els.closeDetailModal.addEventListener('click', () => els.detailModal.close());
        els.detailClose.addEventListener('click', () => els.detailModal.close());
        els.detailEdit.addEventListener('click', () => {
            const mail = mails.find((item) => item.id === detailId);
            els.detailModal.close();
            if (mail) {
                openFormModal(mail);
            }
        });

        els.cancelDelete.addEventListener('click', () => els.deleteModal.close());
        els.confirmDelete.addEventListener('click', handleConfirmDelete);

        [els.formModal, els.detailModal, els.deleteModal].forEach((dialog) => {
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        });

        els.formModal.addEventListener('close', () => {
            editingId = null;
        });
        els.detailModal.addEventListener('close', () => {
            detailId = null;
        });
        els.deleteModal.addEventListener('close', () => {
            deletingId = null;
        });
    }

    bindEvents();
    render();
})();
