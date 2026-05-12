<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .rapor-header {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 30px;
        display: flex;
        gap: 25px;
        align-items: center;
        margin-bottom: 25px;
    }
    @media (max-width: 768px) { .rapor-header { flex-direction: column; text-align: center; } }
    
    .intern-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--accent-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        flex-shrink: 0;
        overflow: hidden;
    }
    .intern-avatar img { width: 100%; height: 100%; object-fit: cover; }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }
    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .wa-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #25D366;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        margin-top: 10px;
        transition: opacity 0.2s;
    }
    .wa-btn:hover { opacity: 0.8; }
</style>

<div style="margin-bottom: 20px;">
    <a href="<?= base_url('mmo-internship/peserta') ?>" style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem;">
        &larr; Kembali ke Direktori
    </a>
</div>

<!-- Header Biodata -->
<div class="rapor-header">
    <div class="intern-avatar">
        <?php if (!empty($peserta['avatar'])): ?>
            <img src="<?= base_url('uploads/avatars/' . $peserta['avatar']) ?>" alt="Avatar">
        <?php else: ?>
            <?= strtoupper(substr($peserta['full_name'], 0, 2)) ?>
        <?php endif; ?>
    </div>
    <div style="flex: 1;">
        <h2 style="margin: 0 0 5px 0; font-size: 1.8rem;"><?= esc($peserta['full_name']) ?></h2>
        <div style="display: flex; gap: 20px; color: var(--text-secondary); font-size: 0.9rem; flex-wrap: wrap;">
            <span><i class="fi fi-rr-envelope"></i> <?= esc($peserta['email']) ?></span>
            <span><i class="fi fi-rr-graduation-cap"></i> <?= !empty($peserta['school_origin']) ? esc($peserta['school_origin']) : 'Asal Kampus/Sekolah belum diisi' ?></span>
        </div>
        
        <?php if (!empty($peserta['phone_number'])): ?>
            <?php 
                $waNumber = $peserta['phone_number'];
                if (substr($waNumber, 0, 1) === '0') $waNumber = '62' . substr($waNumber, 1);
            ?>
            <a href="https://wa.me/<?= $waNumber ?>" target="_blank" class="wa-btn">
                <i class="fi fi-brands-whatsapp"></i> Chat WhatsApp
            </a>
        <?php endif; ?>
    </div>
</div>

<h3 style="margin: 0 0 15px 0; font-size: 1.2rem;">Statistik Kehadiran</h3>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: #10b981;"><i class="fi fi-rr-check-circle"></i></div>
        <div><div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['hadir'] ?></div><div style="font-size: 0.85rem; color: var(--text-secondary);">Hadir</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245,158,11,0.1); color: #f59e0b;"><i class="fi fi-rr-clock"></i></div>
        <div><div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['telat'] ?></div><div style="font-size: 0.85rem; color: var(--text-secondary);">Terlambat</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(59,130,246,0.1); color: #3b82f6;"><i class="fi fi-rr-envelope-open"></i></div>
        <div><div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['izin'] ?></div><div style="font-size: 0.85rem; color: var(--text-secondary);">Izin</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239,68,68,0.1); color: #ef4444;"><i class="fi fi-rr-hospital"></i></div>
        <div><div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['sakit'] ?></div><div style="font-size: 0.85rem; color: var(--text-secondary);">Sakit</div></div>
    </div>
</div>

<h3 style="margin: 0 0 15px 0; font-size: 1.2rem;">Performa Penugasan & Logbook</h3>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: #10b981;"><i class="fi fi-rr-clip-check"></i></div>
        <div><div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['tugas_selesai'] ?></div><div style="font-size: 0.85rem; color: var(--text-secondary);">Tugas Selesai (Approved)</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245,158,11,0.1); color: #f59e0b;"><i class="fi fi-rr-refresh"></i></div>
        <div><div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['tugas_pending'] ?></div><div style="font-size: 0.85rem; color: var(--text-secondary);">Tugas Pending</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239,68,68,0.1); color: #ef4444;"><i class="fi fi-rr-edit-alt"></i></div>
        <div><div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['tugas_revisi'] ?></div><div style="font-size: 0.85rem; color: var(--text-secondary);">Perlu Revisi</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(99,102,241,0.1); color: var(--accent-color);"><i class="fi fi-rr-book-alt"></i></div>
        <div><div style="font-size: 1.5rem; font-weight: 700;"><?= $stats['logbook_total'] ?></div><div style="font-size: 0.85rem; color: var(--text-secondary);">Total Logbook Diisi</div></div>
    </div>
</div>

<!-- Preview Logbook Terbaru -->
<h3 style="margin: 0 0 15px 0; font-size: 1.2rem;">3 Logbook Terakhir</h3>
<div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px;">
    <?php if (empty($logbooks)): ?>
        <p style="color: var(--text-secondary); text-align: center;">Belum ada logbook yang diisi.</p>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 2px solid var(--border-color); text-align: left;">
                <th style="padding: 10px; width: 15%;">Tanggal</th>
                <th style="padding: 10px; width: 35%;">Kegiatan</th>
                <th style="padding: 10px; width: 35%;">Catatan/Kendala</th>
                <th style="padding: 10px; width: 15%;">Status</th>
            </tr>
            <?php foreach ($logbooks as $lb): ?>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 10px;"><?= date('d M Y', strtotime($lb['tanggal'])) ?></td>
                    <td style="padding: 10px;"><?= esc(strip_tags($lb['detail_kegiatan'])) ?></td>
                    <td style="padding: 10px;"><?= esc(strip_tags($lb['catatan_kendala'] ?? '-')) ?></td>
                    <td style="padding: 10px;">
                        <?php if ($lb['status'] == 'approved'): ?>
                            <span style="color: #10b981; font-weight: 600;"><i class="fi fi-rr-check-circle"></i> Approved</span>
                        <?php elseif ($lb['status'] == 'rejected'): ?>
                            <span style="color: #ef4444; font-weight: 600;"><i class="fi fi-rr-cross-circle"></i> Rejected</span>
                        <?php else: ?>
                            <span style="color: #f59e0b; font-weight: 600;"><i class="fi fi-rr-time-fast"></i> Pending</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
