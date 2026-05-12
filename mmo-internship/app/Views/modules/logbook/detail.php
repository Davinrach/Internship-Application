<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .back-btn { display:inline-flex; align-items:center; gap:8px; color:var(--text-secondary); text-decoration:none; font-size:0.9rem; margin-bottom:24px; transition:color 0.2s; }
    .back-btn:hover { color:var(--text-primary); }

    .detail-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:32px; box-shadow:0 4px 20px rgba(0,0,0,0.06); margin-bottom:24px; }
    .detail-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
    .detail-title { font-size:1.1rem; font-weight:700; margin:0; }
    .detail-meta { font-size:0.85rem; color:var(--text-secondary); margin-top:4px; }

    .badge { display:inline-flex; align-items:center; gap:5px; padding:6px 14px; border-radius:20px; font-size:0.8rem; font-weight:600; }
    .badge-pending  { background:rgba(245,158,11,0.15); color:#f59e0b; }
    .badge-approved { background:rgba(16,185,129,0.15); color:#10b981; }
    .badge-rejected { background:rgba(239,68,68,0.15);  color:#ef4444; }

    .section-label { font-size:0.78rem; text-transform:uppercase; letter-spacing:1.2px; color:var(--text-secondary); font-weight:600; margin-bottom:10px; }
    .content-box { background:var(--bg-main); border:1px solid var(--border-color); border-radius:10px; padding:16px 20px; line-height:1.8; font-size:0.92rem; color:var(--text-primary); }
    .content-box img { max-width:100%; border-radius:6px; }

    .feedback-card {
        border-radius: 12px;
        padding: 20px;
        margin-top: 8px;
    }
    .feedback-card.approved { background:rgba(16,185,129,0.08); border:1px solid rgba(16,185,129,0.25); }
    .feedback-card.rejected { background:rgba(239,68,68,0.08);  border:1px solid rgba(239,68,68,0.25); }
    .feedback-card.pending  { background:rgba(245,158,11,0.08); border:1px solid rgba(245,158,11,0.25); }

    .review-form-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:28px; box-shadow:0 4px 20px rgba(0,0,0,0.06); }
    .form-label { display:block; font-size:0.85rem; font-weight:500; color:var(--text-secondary); margin-bottom:6px; }
    .form-input { width:100%; padding:10px 14px; border:1px solid var(--border-color); border-radius:8px; background:var(--bg-main); color:var(--text-primary); font-family:'Poppins',sans-serif; font-size:0.9rem; box-sizing:border-box; resize:vertical; }
    .form-input:focus { outline:none; border-color:var(--accent-color); }
    .form-group { margin-bottom:16px; }
</style>

<a href="<?= base_url('mmo-internship/logbook') ?>" class="back-btn">
    <i class="fi fi-rr-arrow-left"></i> Kembali ke Logbook
</a>

<?php
    $statusClass = match($logbook['status']) { 'approved' => 'badge-approved', 'rejected' => 'badge-rejected', default => 'badge-pending' };
    $statusIcon  = match($logbook['status']) { 'approved' => 'fi-rr-check-circle', 'rejected' => 'fi-rr-cross-circle', default => 'fi-rr-clock' };
?>

<!-- Main Detail -->
<div class="detail-card">
    <div class="detail-header">
        <div>
            <h2 class="detail-title">
                <i class="fi fi-rr-notebook" style="margin-right:8px; color:var(--accent-color);"></i>
                Logbook – <?= date('d F Y', strtotime($logbook['tanggal'])) ?>
            </h2>
            <div class="detail-meta">
                <?php if(isset($logbook['full_name'])): ?>
                    Peserta: <strong><?= esc($logbook['full_name']) ?></strong> &nbsp;·&nbsp;
                <?php endif; ?>
                Disubmit: <?= date('d M Y, H:i', strtotime($logbook['created_at'])) ?>
                <?php if ($logbook['updated_at'] !== $logbook['created_at']): ?>
                    &nbsp;·&nbsp; Diedit: <?= date('d M Y, H:i', strtotime($logbook['updated_at'])) ?>
                <?php endif; ?>
            </div>
        </div>
        <span class="badge <?= $statusClass ?>">
            <i class="fi <?= $statusIcon ?>"></i> <?= ucfirst($logbook['status']) ?>
        </span>
    </div>

    <!-- Detail Kegiatan -->
    <div class="section-label">Detail Kegiatan</div>
    <div class="content-box"><?= $logbook['detail_kegiatan'] ?></div>

    <!-- Catatan Kendala -->
    <?php if ($logbook['catatan_kendala'] && strip_tags($logbook['catatan_kendala']) !== ''): ?>
    <div class="section-label" style="margin-top:20px;">Catatan / Kendala</div>
    <div class="content-box"><?= $logbook['catatan_kendala'] ?></div>
    <?php endif; ?>

    <!-- Lampiran Media -->
    <?php if ($logbook['lampiran']): ?>
    <div class="section-label" style="margin-top:20px;">Lampiran Media</div>
    <div class="content-box" style="background: rgba(99,102,241,0.03);">
        <?php 
            $ext = pathinfo($logbook['lampiran'], PATHINFO_EXTENSION);
            $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        ?>
        <?php if ($isImage): ?>
            <div style="margin-bottom:10px;">
                <img src="<?= base_url('uploads/logbooks/'.$logbook['lampiran']) ?>" alt="Lampiran" style="max-width:100%; border-radius:8px; border:1px solid var(--border-color);">
            </div>
        <?php endif; ?>
        <a href="<?= base_url('uploads/logbooks/'.$logbook['lampiran']) ?>" target="_blank" class="btn" style="font-size:0.85rem; padding:8px 16px;">
            <i class="fi fi-rr-download"></i> Lihat / Download Lampiran (<?= strtoupper($ext) ?>)
        </a>
    </div>
    <?php endif; ?>

    <!-- Feedback -->
    <?php if ($logbook['status'] !== 'pending'): ?>
    <div style="margin-top:24px;">
        <div class="section-label">Hasil Review Pembimbing</div>
        <div class="feedback-card <?= $logbook['status'] ?>">
            <div style="font-weight:600; margin-bottom:8px; color:<?= $logbook['status'] === 'approved' ? '#10b981' : '#ef4444' ?>;">
                <i class="fi <?= $statusIcon ?>"></i>
                <?= $logbook['status'] === 'approved' ? 'Logbook Disetujui' : 'Logbook Ditolak / Diminta Revisi' ?>
            </div>
            <?php if ($logbook['feedback_pembimbing']): ?>
                <div style="font-size:0.9rem; color:var(--text-secondary); line-height:1.6;">
                    <?= nl2br(esc($logbook['feedback_pembimbing'])) ?>
                </div>
            <?php else: ?>
                <div style="font-size:0.85rem; color:var(--text-secondary); font-style:italic;">Tidak ada catatan feedback.</div>
            <?php endif; ?>
            <?php if ($logbook['reviewed_at']): ?>
                <div style="font-size:0.78rem; color:var(--text-secondary); margin-top:10px;">
                    Direview pada: <?= date('d M Y, H:i', strtotime($logbook['reviewed_at'])) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php elseif ($logbook['status'] === 'pending'): ?>
    <div style="margin-top:24px;">
        <div class="feedback-card pending">
            <i class="fi fi-rr-clock" style="color:#f59e0b;"></i>
            <span style="color:#f59e0b; font-weight:500; margin-left:6px;">Menunggu review dari pembimbing...</span>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Form Review (hanya untuk Admin/Pembimbing) -->
<?php if ($roleId != 3 && $logbook['status'] === 'pending'): ?>
<div class="review-form-card">
    <h3 style="margin:0 0 20px 0; font-size:1rem; font-weight:600;">
        <i class="fi fi-rr-comment-alt" style="margin-right:8px; color:var(--accent-color);"></i>
        Berikan Review
    </h3>
    <form action="<?= base_url('mmo-internship/logbook/review/'.$logbook['id']) ?>" method="post">
        <div class="form-group">
            <label class="form-label">Feedback untuk Peserta <span style="color:var(--text-secondary);font-weight:400;">(opsional)</span></label>
            <textarea name="feedback_pembimbing" class="form-input" rows="4" placeholder="Tulis feedback atau catatan untuk peserta..."></textarea>
        </div>
        <div style="display:flex; gap:10px; justify-content:flex-end;">
            <button type="submit" name="action" value="rejected" class="btn" style="color:var(--danger); border-color:var(--danger);">
                <i class="fi fi-rr-cross-circle"></i> Tolak / Minta Revisi
            </button>
            <button type="submit" name="action" value="approved" class="btn btn-primary">
                <i class="fi fi-rr-check-circle"></i> Setujui Logbook
            </button>
        </div>
    </form>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
