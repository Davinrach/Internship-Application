<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:28px; flex-wrap:wrap; gap:12px; }
    .page-header h2 { margin:0; font-size:1.4rem; font-weight:600; }

    .filter-bar { display:flex; gap:12px; align-items:center; margin-bottom:24px; flex-wrap:wrap; }
    .filter-bar input[type="month"], .filter-bar select {
        padding: 8px 12px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        background: var(--bg-card);
        color: var(--text-primary);
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        cursor: pointer;
    }

    .logbook-table { width:100%; border-collapse:collapse; background:var(--bg-card); border-radius:14px; overflow:hidden; border:1px solid var(--border-color); box-shadow:0 2px 12px rgba(0,0,0,0.06); }
    .logbook-table thead th { background:rgba(99,102,241,0.08); padding:14px 18px; text-align:left; font-size:0.8rem; text-transform:uppercase; letter-spacing:1px; color:var(--text-secondary); font-weight:600; border-bottom:1px solid var(--border-color); }
    .logbook-table tbody td { padding:14px 18px; border-bottom:1px solid var(--border-color); font-size:0.9rem; color:var(--text-primary); vertical-align:middle; }
    .logbook-table tbody tr:last-child td { border-bottom:none; }
    .logbook-table tbody tr:hover { background:rgba(99,102,241,0.04); }

    .badge { display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; }
    .badge-pending  { background:rgba(245,158,11,0.15); color:#f59e0b; }
    .badge-approved { background:rgba(16,185,129,0.15); color:#10b981; }
    .badge-rejected { background:rgba(239,68,68,0.15);  color:#ef4444; }

    /* Review Modal */
    .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center; }
    .modal-overlay.open { display:flex; }
    .modal-box { background:var(--bg-card); border-radius:16px; padding:32px; width:100%; max-width:600px; max-height:90vh; overflow-y:auto; box-shadow:0 20px 60px rgba(0,0,0,0.4); animation:fadeInUp 0.25s ease; }
    @keyframes fadeInUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
    .modal-title { font-size:1.1rem; font-weight:600; margin:0 0 20px 0; color:var(--text-primary); display:flex; justify-content:space-between; align-items:center; }
    .form-label { display:block; font-size:0.85rem; font-weight:500; color:var(--text-secondary); margin-bottom:6px; }
    .form-input { width:100%; padding:10px 14px; border:1px solid var(--border-color); border-radius:8px; background:var(--bg-main); color:var(--text-primary); font-family:'Poppins',sans-serif; font-size:0.9rem; box-sizing:border-box; transition:border-color 0.2s; resize:vertical; }
    .form-input:focus { outline:none; border-color:var(--accent-color); }
    .form-group { margin-bottom:16px; }

    .preview-box { background:var(--bg-main); border:1px solid var(--border-color); border-radius:8px; padding:14px; font-size:0.88rem; line-height:1.7; color:var(--text-primary); max-height:160px; overflow-y:auto; margin-top:4px; }

    .stats-row { display:grid; grid-template-columns:repeat(auto-fit,minmax(130px,1fr)); gap:12px; margin-bottom:24px; }
    .stat-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:12px; padding:16px; text-align:center; }
    .stat-card .num { font-size:1.8rem; font-weight:700; }
    .stat-card .lbl { font-size:0.75rem; color:var(--text-secondary); margin-top:2px; }

    .alert-success { background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.3); border-left:4px solid var(--success); border-radius:10px; padding:12px 18px; color:var(--success); font-weight:500; margin-bottom:20px; }
    .alert-error   { background:rgba(239,68,68,0.1);  border:1px solid rgba(239,68,68,0.3);  border-left:4px solid var(--danger);  border-radius:10px; padding:12px 18px; color:var(--danger);  font-weight:500; margin-bottom:20px; }
    .empty-state { text-align:center; padding:60px 20px; color:var(--text-secondary); }
    .empty-state i { font-size:3rem; display:block; margin-bottom:12px; }
</style>

<div class="page-header">
    <h2><i class="fi fi-rr-notebook" style="margin-right:8px;"></i> Logbook Peserta</h2>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-success"><i class="fi fi-rr-check"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-error"><i class="fi fi-rr-exclamation"></i> <?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- Stats -->
<?php
    $totalAll      = count($logbooks);
    $totalPending  = count(array_filter($logbooks, fn($l) => $l['status'] === 'pending'));
    $totalApproved = count(array_filter($logbooks, fn($l) => $l['status'] === 'approved'));
    $totalRejected = count(array_filter($logbooks, fn($l) => $l['status'] === 'rejected'));
?>
<div class="stats-row">
    <div class="stat-card">
        <div class="num"><?= $totalAll ?></div>
        <div class="lbl">Total Logbook</div>
    </div>
    <div class="stat-card">
        <div class="num" style="color:#f59e0b;"><?= $totalPending ?></div>
        <div class="lbl">Menunggu Review</div>
    </div>
    <div class="stat-card">
        <div class="num" style="color:#10b981;"><?= $totalApproved ?></div>
        <div class="lbl">Disetujui</div>
    </div>
    <div class="stat-card">
        <div class="num" style="color:#ef4444;"><?= $totalRejected ?></div>
        <div class="lbl">Ditolak/Revisi</div>
    </div>
</div>

<!-- Filter -->
<form method="GET" action="" class="filter-bar">
    <input type="month" name="bulan" value="<?= esc($currentMonth) ?>" onchange="this.form.submit()">
    <select name="status" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="pending"  <?= $filterStatus === 'pending'  ? 'selected' : '' ?>>Pending</option>
        <option value="approved" <?= $filterStatus === 'approved' ? 'selected' : '' ?>>Approved</option>
        <option value="rejected" <?= $filterStatus === 'rejected' ? 'selected' : '' ?>>Rejected</option>
    </select>
</form>

<!-- Table -->
<?php if (!empty($logbooks)): ?>
<div style="overflow-x:auto;">
    <table class="logbook-table">
        <thead>
            <tr>
                <th>Peserta</th>
                <th>Tanggal</th>
                <th>Detail Kegiatan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logbooks as $lb): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:50%;background:rgba(99,102,241,0.15);color:var(--accent-color);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem;">
                            <?= strtoupper(substr($lb['full_name'], 0, 2)) ?>
                        </div>
                        <span style="font-weight:500;"><?= esc($lb['full_name']) ?></span>
                    </div>
                </td>
                <td style="white-space:nowrap;font-weight:500;">
                    <?= date('D, d M Y', strtotime($lb['tanggal'])) ?>
                </td>
                <td style="max-width:280px;">
                    <div style="max-height:55px;overflow:hidden;font-size:0.85rem;">
                        <?= strip_tags($lb['detail_kegiatan']) ?>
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
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="<?= base_url('mmo-internship/logbook/detail/'.$lb['id']) ?>" class="btn" style="padding:6px 12px; font-size:0.8rem;">
                            <i class="fi fi-rr-eye"></i>
                        </a>
                        <button class="btn btn-primary" style="padding:6px 12px; font-size:0.8rem;"
                            onclick='openReview(<?= htmlspecialchars(json_encode($lb)) ?>)'>
                            <i class="fi fi-rr-comment-alt"></i> Review
                        </button>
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
    <p>Tidak ada logbook untuk filter yang dipilih.</p>
</div>
<?php endif; ?>

<!-- Review Modal -->
<div class="modal-overlay" id="reviewModal">
    <div class="modal-box">
        <div class="modal-title">
            <span><i class="fi fi-rr-comment-alt" style="margin-right:8px;"></i> Review Logbook</span>
            <button onclick="closeReview()" style="background:none;border:none;cursor:pointer;font-size:1.2rem;color:var(--text-secondary);">
                <i class="fi fi-rr-cross"></i>
            </button>
        </div>

        <!-- Preview -->
        <div id="preview-name" style="font-weight:600;margin-bottom:4px;"></div>
        <div id="preview-date" style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:16px;"></div>

        <div class="form-group">
            <label class="form-label">Detail Kegiatan</label>
            <div class="preview-box" id="preview-detail"></div>
        </div>
        <div class="form-group" id="preview-catatan-group">
            <label class="form-label">Catatan / Kendala</label>
            <div class="preview-box" id="preview-catatan"></div>
        </div>

        <form id="review-form" method="post" action="">
            <div class="form-group">
                <label class="form-label">Feedback untuk Peserta <span style="color:var(--text-secondary);font-weight:400;">(opsional)</span></label>
                <textarea name="feedback_pembimbing" id="review-feedback" class="form-input" rows="3" placeholder="Tulis feedback atau catatan untuk peserta..."></textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
                <button type="button" onclick="closeReview()" style="background:none;border:none;cursor:pointer;font-weight:600;font-size:0.9rem;color:var(--text-secondary);padding:8px 16px;font-family:'Poppins',sans-serif;">Batal</button>
                <button type="submit" name="action" value="rejected" class="btn" style="color:var(--danger);border-color:var(--danger);">
                    <i class="fi fi-rr-cross-circle"></i> Tolak / Revisi
                </button>
                <button type="submit" name="action" value="approved" class="btn btn-primary">
                    <i class="fi fi-rr-check-circle"></i> Setujui
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openReview(lb) {
        document.getElementById('reviewModal').classList.add('open');
        document.getElementById('review-form').action = '<?= base_url('mmo-internship/logbook/review/') ?>' + lb.id;
        document.getElementById('preview-name').textContent = lb.full_name;
        document.getElementById('preview-date').textContent = new Date(lb.tanggal).toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
        document.getElementById('preview-detail').innerHTML = lb.detail_kegiatan || '-';
        const catatan = lb.catatan_kendala;
        if (catatan && catatan.trim() !== '<p><br></p>') {
            document.getElementById('preview-catatan').innerHTML = catatan;
            document.getElementById('preview-catatan-group').style.display = 'block';
        } else {
            document.getElementById('preview-catatan-group').style.display = 'none';
        }
        document.getElementById('review-feedback').value = lb.feedback_pembimbing || '';
    }
    function closeReview() {
        document.getElementById('reviewModal').classList.remove('open');
    }
    document.getElementById('reviewModal').addEventListener('click', function(e) {
        if (e.target === this) closeReview();
    });
</script>

<?= $this->endSection() ?>
