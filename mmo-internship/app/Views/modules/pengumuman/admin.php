<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link href="https://unpkg.com/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<style>
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .page-header h2 { margin: 0; font-size: 1.4rem; font-weight: 600; }

    .form-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 24px; margin-bottom: 28px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 0.85rem; font-weight: 500; color: var(--text-secondary); margin-bottom: 6px; }
    .form-input { width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-main); color: var(--text-primary); font-family: 'Poppins', sans-serif; font-size: 0.9rem; }
    
    .quill-wrap .ql-toolbar.ql-snow { border: 1px solid var(--border-color) !important; border-bottom: none !important; border-radius: 8px 8px 0 0; }
    .quill-wrap .ql-container.ql-snow { border: 1px solid var(--border-color) !important; border-radius: 0 0 8px 8px; min-height: 150px; }
    .quill-wrap .ql-editor { color: var(--text-primary); font-family: 'Poppins', sans-serif; min-height: 150px; }

    .announcement-item {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .announcement-info h4 { margin: 0 0 4px 0; font-size: 1rem; font-weight: 600; }
    .announcement-info p { margin: 0; font-size: 0.8rem; color: var(--text-secondary); }

    .badge-type { padding: 4px 10px; border-radius: 10px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; margin-right: 10px; }
    .badge-primary { background: rgba(99,102,241,0.15); color: var(--accent-color); }
    .badge-warning { background: rgba(245,158,11,0.15); color: #f59e0b; }
    .badge-danger  { background: rgba(239,68,68,0.15);  color: #ef4444; }
    .badge-success { background: rgba(16,185,129,0.15); color: #10b981; }
</style>

<div class="page-header">
    <h2><i class="fi fi-rr-megaphone" style="margin-right:8px;"></i> Manajemen Pengumuman</h2>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div style="background:rgba(16,185,129,0.1); border-left:4px solid var(--success); padding:12px; color:var(--success); border-radius:8px; margin-bottom:20px;">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="form-card">
    <h3 style="margin:0 0 16px 0; font-size:1.1rem;">Buat Pengumuman Baru</h3>
    <form action="<?= base_url('mmo-internship/pengumuman/store') ?>" method="post" id="announcement-form">
        <input type="hidden" name="content" id="content_hidden">
        
        <div class="form-group">
            <label class="form-label">Judul Pengumuman</label>
            <input type="text" name="title" class="form-input" placeholder="Contoh: Jadwal Meeting Evaluasi" required>
        </div>

        <div class="form-group">
            <label class="form-label">Tipe Pengumuman</label>
            <select name="type" class="form-input">
                <option value="primary">Info Biasa (Biru)</option>
                <option value="success">Berita Bagus (Hijau)</option>
                <option value="warning">Peringatan (Kuning)</option>
                <option value="danger">Penting/Darurat (Merah)</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Tanggal Jadwal / Acara <span style="color:var(--text-secondary); font-weight:400;">(Opsional)</span></label>
            <input type="datetime-local" name="event_date" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Isi Pengumuman</label>
            <div class="quill-wrap">
                <div id="editor-announcement"></div>
            </div>
        </div>

        <div style="text-align:right;">
            <button type="submit" class="btn btn-primary">
                <i class="fi fi-rr-paper-plane"></i> Terbitkan & Kirim Email
            </button>
        </div>
    </form>
</div>

<h3 style="margin-bottom:16px; font-size:1.1rem;">Riwayat Pengumuman</h3>
<?php if (empty($announcements)): ?>
    <p style="color:var(--text-secondary); text-align:center;">Belum ada pengumuman.</p>
<?php else: ?>
    <?php foreach ($announcements as $ann): ?>
        <div class="announcement-item">
            <div class="announcement-info">
                <div style="display:flex; align-items:center;">
                    <span class="badge-type badge-<?= esc($ann['type']) ?>"><?= esc($ann['type']) ?></span>
                    <h4><?= esc($ann['title']) ?></h4>
                </div>
                <p>Diposting pada: <?= date('d M Y, H:i', strtotime($ann['created_at'])) ?></p>
            </div>
            <form action="<?= base_url('mmo-internship/pengumuman/delete/'.$ann['id']) ?>" method="post" onsubmit="return confirm('Hapus pengumuman ini?')">
                <button type="submit" class="btn" style="color:var(--danger); border:none; background:none; font-size:1.1rem;">
                    <i class="fi fi-rr-trash"></i>
                </button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<script src="https://unpkg.com/quill@1.3.7/dist/quill.js"></script>
<script>
    const quill = new Quill('#editor-announcement', {
        theme: 'snow',
        placeholder: 'Tulis isi pengumuman di sini...',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    document.getElementById('announcement-form').onsubmit = function() {
        document.getElementById('content_hidden').value = quill.root.innerHTML;
        return true;
    };
</script>

<?= $this->endSection() ?>
