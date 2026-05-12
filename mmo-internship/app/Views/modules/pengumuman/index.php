<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .announcement-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border-left: 5px solid var(--accent-color);
    }
    .announcement-card.warning { border-left-color: #f59e0b; }
    .announcement-card.danger  { border-left-color: #ef4444; }
    .announcement-card.success { border-left-color: #10b981; }

    .announcement-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .announcement-title {
        font-size: 1.1rem;
        font-weight: 700;
        margin: 0;
        color: var(--text-primary);
    }
    .announcement-date {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }
    .announcement-content {
        font-size: 0.95rem;
        line-height: 1.6;
        color: var(--text-secondary);
    }
    .announcement-content img {
        max-width: 100%;
        border-radius: 8px;
        margin: 10px 0;
    }
</style>

<div class="page-header" style="margin-bottom: 24px;">
    <h2><i class="fi fi-rr-megaphone" style="margin-right:8px;"></i> Semua Pengumuman</h2>
</div>

<?php if (empty($announcements)): ?>
    <div style="text-align:center; padding:60px; color:var(--text-secondary);">
        <i class="fi fi-rr-inbox" style="font-size:3rem;"></i>
        <p>Belum ada pengumuman saat ini.</p>
    </div>
<?php else: ?>
    <?php foreach ($announcements as $ann): ?>
        <div class="announcement-card <?= esc($ann['type']) ?>">
            <div class="announcement-header">
                <h3 class="announcement-title"><?= esc($ann['title']) ?></h3>
                <span class="announcement-date">
                    <i class="fi fi-rr-clock" style="margin-right:4px;"></i>
                    <?= date('d M Y, H:i', strtotime($ann['created_at'])) ?>
                </span>
            </div>
            <?php if (!empty($ann['event_date'])): ?>
                <div style="background: rgba(99,102,241,0.08); padding: 8px 15px; border-radius: 8px; margin-bottom: 12px; display: inline-flex; align-items: center; gap: 8px; color: var(--accent-color); font-weight: 600; font-size: 0.85rem;">
                    <i class="fi fi-rr-calendar"></i>
                    Jadwal Acara: <?= date('d F Y, H:i', strtotime($ann['event_date'])) ?>
                </div>
            <?php endif; ?>
            <div class="announcement-content">
                <?= $ann['content'] ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>
