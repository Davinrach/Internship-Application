<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link href="https://unpkg.com/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .page-header h2 {
        margin: 0;
        font-size: 1.4rem;
        font-weight: 600;
    }
    /* Alert Reminder */
    .reminder-banner {
        background: linear-gradient(135deg, rgba(239,68,68,0.12), rgba(239,68,68,0.05));
        border: 1px solid rgba(239,68,68,0.3);
        border-left: 4px solid var(--danger);
        border-radius: 10px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        color: var(--danger);
        font-weight: 500;
    }
    .reminder-banner i { font-size: 1.2rem; }
    .success-banner {
        background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(16,185,129,0.05));
        border: 1px solid rgba(16,185,129,0.3);
        border-left: 4px solid var(--success);
        border-radius: 10px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        color: var(--success);
        font-weight: 500;
    }
    /* Month Nav */
    .month-nav {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .month-nav input[type="month"] {
        padding: 8px 12px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        background: var(--bg-card);
        color: var(--text-primary);
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        cursor: pointer;
    }
    /* Logbook Table */
    .logbook-table {
        width: 100%;
        border-collapse: collapse;
        background: var(--bg-card);
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }
    .logbook-table thead th {
        background: rgba(99,102,241,0.08);
        padding: 14px 18px;
        text-align: left;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-secondary);
        font-weight: 600;
        border-bottom: 1px solid var(--border-color);
    }
    .logbook-table tbody td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.9rem;
        color: var(--text-primary);
        vertical-align: middle;
    }
    .logbook-table tbody tr:last-child td { border-bottom: none; }
    .logbook-table tbody tr:hover { background: rgba(99,102,241,0.04); }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-pending  { background: rgba(245,158,11,0.15); color: #f59e0b; }
    .badge-approved { background: rgba(16,185,129,0.15); color: #10b981; }
    .badge-rejected { background: rgba(239,68,68,0.15);  color: #ef4444; }

    /* Form Modal Overlay */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }
    .modal-overlay.open { display: flex; }
    .modal-box {
        background: var(--bg-card);
        border-radius: 16px;
        padding: 32px;
        width: 100%;
        max-width: 700px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        animation: fadeInUp 0.25s ease;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .modal-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 24px 0;
        color: var(--text-primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--text-secondary);
        margin-bottom: 6px;
    }
    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        background: var(--bg-main);
        color: var(--text-primary);
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        box-sizing: border-box;
        transition: border-color 0.2s;
    }
    .form-input:focus { outline: none; border-color: var(--accent-color); }
    .form-group { margin-bottom: 18px; }

    /* Quill in form */
    .quill-wrap .ql-toolbar.ql-snow {
        border: 1px solid var(--border-color) !important;
        border-bottom: none !important;
        border-radius: 8px 8px 0 0;
        background: rgba(0,0,0,0.04);
    }
    .quill-wrap .ql-container.ql-snow {
        border: 1px solid var(--border-color) !important;
        border-radius: 0 0 8px 8px;
        min-height: 120px;
    }
    .quill-wrap .ql-editor { color: var(--text-primary); font-family: 'Poppins', sans-serif; min-height: 120px; }
    .ql-snow .ql-stroke { stroke: var(--text-secondary) !important; }
    .ql-snow .ql-fill { fill: var(--text-secondary) !important; }
    .ql-snow .ql-picker { color: var(--text-secondary) !important; }
    .ql-editor.ql-blank::before { color: var(--text-secondary) !important; font-style: normal !important; }

    /* Feedback box */
    .feedback-box {
        background: rgba(16,185,129,0.07);
        border: 1px solid rgba(16,185,129,0.2);
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 0.88rem;
        color: var(--text-secondary);
        line-height: 1.6;
    }
    .feedback-box.rejected {
        background: rgba(239,68,68,0.07);
        border-color: rgba(239,68,68,0.2);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }
    .empty-state i { font-size: 3rem; display: block; margin-bottom: 12px; }
</style>

<div class="page-header">
    <h2><i class="fi fi-rr-notebook" style="margin-right:8px;"></i> Logbook Harian</h2>
    <div style="display:flex; gap:10px; align-items:center;">
        <!-- Month Filter -->
        <form method="GET" action="">
            <input type="month" name="bulan" value="<?= esc($currentMonth) ?>" onchange="this.form.submit()">
        </form>
        <button class="btn btn-primary" onclick="openModal()">
            <i class="fi fi-rr-plus"></i> Isi Logbook
        </button>
    </div>
</div>

<!-- Reminder jika belum isi logbook hari ini -->
<?php if (!$todayFilled): ?>
<div class="reminder-banner">
    <i class="fi fi-rr-bell-ring"></i>
    <span>Anda belum mengisi logbook untuk hari ini (<strong><?= date('d F Y') ?></strong>). Jangan lupa isi sekarang!</span>
</div>
<?php else: ?>
<div class="success-banner">
    <i class="fi fi-rr-check-circle"></i>
    <span>Logbook hari ini sudah diisi. Status: 
        <strong><?= ucfirst($todayFilled['status']) ?></strong>
    </span>
</div>
<?php endif; ?>

<!-- Flash messages -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="success-banner"><i class="fi fi-rr-check"></i><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="reminder-banner"><i class="fi fi-rr-exclamation"></i><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- Logbook Table -->
<?php if (!empty($logbooks)): ?>
<div style="overflow-x:auto;">
    <table class="logbook-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Detail Kegiatan</th>
                <th>Catatan/Kendala</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logbooks as $lb): ?>
            <tr>
                <td style="white-space:nowrap; font-weight:500;">
                    <?= date('D, d M Y', strtotime($lb['tanggal'])) ?>
                </td>
                <td style="max-width:300px;">
                    <div style="max-height:60px; overflow:hidden; font-size:0.85rem;">
                        <?= strip_tags($lb['detail_kegiatan']) ?>
                    </div>
                </td>
                <td style="max-width:200px;">
                    <div style="max-height:50px; overflow:hidden; font-size:0.85rem; color:var(--text-secondary);">
                        <?= $lb['catatan_kendala'] ? strip_tags($lb['catatan_kendala']) : '<em style="color:var(--border-color)">-</em>' ?>
                    </div>
                </td>
                <td>
                    <?php
                        $badgeClass = match($lb['status']) {
                            'approved' => 'badge-approved',
                            'rejected' => 'badge-rejected',
                            default    => 'badge-pending'
                        };
                        $icon = match($lb['status']) {
                            'approved' => 'fi-rr-check-circle',
                            'rejected' => 'fi-rr-cross-circle',
                            default    => 'fi-rr-clock'
                        };
                    ?>
                    <span class="badge <?= $badgeClass ?>">
                        <i class="fi <?= $icon ?>"></i>
                        <?= ucfirst($lb['status']) ?>
                    </span>
                    <?php if ($lb['feedback_pembimbing']): ?>
                        <div class="feedback-box <?= $lb['status'] === 'rejected' ? 'rejected' : '' ?>" style="margin-top:6px; font-size:0.78rem;">
                            <strong>Feedback:</strong> <?= esc($lb['feedback_pembimbing']) ?>
                        </div>
                    <?php endif; ?>
                </td>
                <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <a href="<?= base_url('mmo-internship/logbook/detail/'.$lb['id']) ?>" class="btn" style="padding:6px 12px; font-size:0.8rem;">
                            <i class="fi fi-rr-eye"></i>
                        </a>
                        <?php if ($lb['status'] === 'pending'): ?>
                        <button class="btn" style="padding:6px 12px; font-size:0.8rem; color:var(--accent-color);"
                            onclick="editLogbook(<?= htmlspecialchars(json_encode($lb)) ?>)">
                            <i class="fi fi-rr-edit"></i>
                        </button>
                        <form action="<?= base_url('mmo-internship/logbook/delete/'.$lb['id']) ?>" method="post" onsubmit="return confirm('Hapus logbook ini?')">
                            <button type="submit" class="btn" style="padding:6px 12px; font-size:0.8rem; color:var(--danger);">
                                <i class="fi fi-rr-trash"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
<div class="empty-state">
    <i class="fi fi-rr-notebook"></i>
    <p>Belum ada logbook untuk bulan ini.</p>
    <button class="btn btn-primary" onclick="openModal()"><i class="fi fi-rr-plus"></i> Isi Logbook Sekarang</button>
</div>
<?php endif; ?>

<!-- ===== MODAL FORM ===== -->
<div class="modal-overlay" id="logbookModal">
    <div class="modal-box">
        <div class="modal-title">
            <span id="modal-title-text"><i class="fi fi-rr-notebook" style="margin-right:8px;"></i> Isi Logbook Harian</span>
            <button onclick="closeModal()" style="background:none;border:none;cursor:pointer;font-size:1.2rem;color:var(--text-secondary);">
                <i class="fi fi-rr-cross"></i>
            </button>
        </div>
        <form action="<?= base_url('mmo-internship/logbook/store') ?>" method="post" id="logbook-form" enctype="multipart/form-data">
            <input type="hidden" name="id" id="logbook_id">
            <input type="hidden" name="detail_kegiatan"  id="detail_hidden">
            <input type="hidden" name="catatan_kendala"  id="catatan_hidden">

            <div class="form-group">
                <label class="form-label">Tanggal <span style="color:var(--danger)">*</span></label>
                <input type="date" name="tanggal" id="logbook_tanggal" class="form-input" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Detail Kegiatan <span style="color:var(--danger)">*</span></label>
                <div class="quill-wrap">
                    <div id="editor-detail"></div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Catatan / Kendala <span style="color:var(--text-secondary); font-weight:400;">(opsional)</span></label>
                <div class="quill-wrap">
                    <div id="editor-catatan"></div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Lampiran Media <span style="color:var(--text-secondary); font-weight:400;">(Opsional: Gambar/PDF)</span></label>
                <input type="file" name="lampiran" class="form-input" accept="image/*,.pdf">
                <div id="edit_lampiran_info" style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 5px; display: none;">
                    *Kosongkan jika tidak ingin mengganti file lama.
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:8px;">
                <button type="button" onclick="closeModal()" style="background:none;border:none;cursor:pointer;font-weight:600;font-size:0.9rem;color:var(--text-secondary);padding:8px 16px;font-family:'Poppins',sans-serif;">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fi fi-rr-check"></i> Simpan Logbook
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/quill@1.3.7/dist/quill.js"></script>
<script>
    const toolbarOptions = [
        ['bold', 'italic', 'underline'],
        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
        ['link', 'clean']
    ];

    const quillDetail = new Quill('#editor-detail', {
        theme: 'snow',
        placeholder: 'Tuliskan kegiatan yang Anda kerjakan hari ini...',
        modules: { toolbar: toolbarOptions }
    });

    const quillCatatan = new Quill('#editor-catatan', {
        theme: 'snow',
        placeholder: 'Tuliskan kendala atau catatan tambahan (jika ada)...',
        modules: { toolbar: toolbarOptions }
    });

    function openModal() {
        document.getElementById('logbookModal').classList.add('open');
        document.getElementById('modal-title-text').innerHTML = '<i class="fi fi-rr-notebook" style="margin-right:8px;"></i> Isi Logbook Harian';
        document.getElementById('logbook_id').value = '';
        document.getElementById('logbook_tanggal').value = '<?= date('Y-m-d') ?>';
        document.getElementById('edit_lampiran_info').style.display = 'none';
        quillDetail.setContents([]);
        quillCatatan.setContents([]);
    }

    function closeModal() {
        document.getElementById('logbookModal').classList.remove('open');
    }

    function editLogbook(lb) {
        document.getElementById('logbookModal').classList.add('open');
        document.getElementById('modal-title-text').innerHTML = '<i class="fi fi-rr-edit" style="margin-right:8px;"></i> Edit Logbook';
        document.getElementById('logbook_id').value = lb.id;
        document.getElementById('logbook_tanggal').value = lb.tanggal;
        document.getElementById('edit_lampiran_info').style.display = 'block';
        quillDetail.clipboard.dangerouslyPasteHTML(lb.detail_kegiatan || '');
        quillCatatan.clipboard.dangerouslyPasteHTML(lb.catatan_kendala || '');
    }

    document.getElementById('logbook-form').onsubmit = function() {
        document.getElementById('detail_hidden').value  = quillDetail.root.innerHTML;
        document.getElementById('catatan_hidden').value = quillCatatan.root.innerHTML;
        return true;
    };

    // Tutup modal jika klik backdrop
    document.getElementById('logbookModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>

<?= $this->endSection() ?>
