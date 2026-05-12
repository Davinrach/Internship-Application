<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Pengumuman Terbaru -->
<?php if ($latestAnnouncement): ?>
<div style="background: var(--bg-card); border-radius: 16px; padding: 20px 24px; margin-bottom: 25px; border-left: 6px solid <?= ($latestAnnouncement['type'] == 'danger') ? '#ef4444' : (($latestAnnouncement['type'] == 'warning') ? '#f59e0b' : 'var(--accent-color)') ?>; box-shadow: 0 4px 15px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div style="flex: 1;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; background: rgba(255,255,255,0.1); padding: 3px 10px; border-radius: 20px; color: var(--text-secondary);">Pengumuman Baru</span>
                <span style="font-size: 0.8rem; color: var(--text-secondary);"><?= date('d M Y, H:i', strtotime($latestAnnouncement['created_at'])) ?></span>
            </div>
            <h3 style="margin: 0 0 10px 0; font-size: 1.15rem; font-weight: 700; color: var(--text-primary);"><?= esc($latestAnnouncement['title']) ?></h3>
            
            <?php if (!empty($latestAnnouncement['event_date'])): ?>
                <div style="font-size: 0.82rem; color: var(--accent-color); font-weight: 700; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;">
                    <i class="fi fi-rr-calendar"></i> Jadwal: <?= date('d M Y, H:i', strtotime($latestAnnouncement['event_date'])) ?>
                </div>
            <?php endif; ?>

            <div style="font-size: 0.92rem; color: var(--text-secondary); line-height: 1.6; max-height: 50px; overflow: hidden; text-overflow: ellipsis;">
                <?= strip_tags($latestAnnouncement['content']) ?>
            </div>
            <a href="<?= base_url('mmo-internship/pengumuman') ?>" style="display: inline-block; margin-top: 12px; font-size: 0.85rem; font-weight: 600; color: var(--accent-color); text-decoration: none;">
                Baca Selengkapnya &rarr;
            </a>
        </div>
        <div style="opacity: 0.1; position: absolute; right: -10px; bottom: -10px; font-size: 5rem;">
            <i class="fi fi-rr-megaphone"></i>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Grid Kartu Statistik -->
<!-- Grid Kartu Statistik -->
<div class="grid-cards">
    <?php if ($roleId == 3): ?>
        <div class="card">
            <div class="card-title"><i class="fi fi-rr-check-circle" style="color: var(--success);"></i> Total Kehadiran</div>
            <div class="card-value" style="color: var(--success);"><?= $stats['hadir'] ?></div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">Hari Hadir Aktif</div>
        </div>
        <div class="card">
            <div class="card-title"><i class="fi fi-rr-envelope-open" style="color: var(--warning);"></i> Izin / Sakit</div>
            <div class="card-value" style="color: var(--warning);"><?= $stats['izin_sakit'] ?></div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">Hari Tidak Masuk</div>
        </div>
        <div class="card">
            <div class="card-title"><i class="fi fi-rr-clip-check" style="color: var(--accent-color);"></i> Tugas Selesai</div>
            <div class="card-value" style="color: var(--accent-color);"><?= $stats['tugas_selesai'] ?></div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">Tugas Disetujui</div>
        </div>
        <div class="card">
            <div class="card-title"><i class="fi fi-rr-time-past" style="color: var(--danger);"></i> Tugas Tertunda</div>
            <div class="card-value" style="color: var(--danger);"><?= $stats['tugas_pending'] ?></div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">Perlu Diperhatikan</div>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-title"><i class="fi fi-rr-users"></i> Total Peserta</div>
            <div class="card-value"><?= $stats['total_peserta'] ?></div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">Peserta Magang Aktif</div>
        </div>
        <div class="card">
            <div class="card-title"><i class="fi fi-rr-check-circle" style="color: var(--success);"></i> Hadir Hari Ini</div>
            <div class="card-value" style="color: var(--success);"><?= $stats['hadir_hari_ini'] ?></div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">Dari <?= $stats['total_peserta'] ?> peserta</div>
        </div>
        <div class="card">
            <div class="card-title"><i class="fi fi-rr-clipboard-list" style="color: var(--accent-color);"></i> Tugas Aktif</div>
            <div class="card-value" style="color: var(--accent-color);"><?= $stats['tugas_aktif'] ?></div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">Tugas berjalan saat ini</div>
        </div>
        <div class="card">
            <div class="card-title"><i class="fi fi-rr-time-past" style="color: var(--danger);"></i> Belum Absen</div>
            <div class="card-value" style="color: var(--danger);"><?= $stats['belum_absen'] ?></div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">Perlu dikonfirmasi</div>
        </div>
    <?php endif; ?>
</div>

<!-- Grid List Info -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;">
    
    <!-- Kolom Absensi -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0;"><?= $roleId == 3 ? 'Riwayat Absen Anda' : 'Absensi Hari Ini' ?></h3>
            <a href="<?= base_url('mmo-internship/absensi') ?>" style="color: var(--accent-color); text-decoration: none; font-size: 0.9rem;">Lihat semua &rarr;</a>
        </div>
        
        <?php if (empty($recentAbsensi)): ?>
            <div style="text-align: center; color: var(--text-secondary); padding: 20px;">
                Belum ada data absensi.
            </div>
        <?php else: ?>
            <?php foreach ($recentAbsensi as $absen): ?>
                <div style="display: flex; justify-content: space-between; margin-bottom: 20px; align-items: center;">
                    <div style="display: flex; gap: 15px; align-items: center;">
                        <div class="avatar" style="width: 40px; height: 40px; font-size: 0.9rem; background-color: rgba(255,255,255,0.1); color: white; overflow: hidden;">
                            <?php if ($roleId != 3 && !empty($absen['avatar'])): ?>
                                <img src="<?= base_url('uploads/avatars/' . $absen['avatar']) ?>" alt="Ava" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <?= strtoupper(substr($roleId == 3 ? session()->get('full_name') : $absen['full_name'], 0, 2)) ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div style="font-weight: 500;">
                                <?= $roleId == 3 ? date('d M Y', strtotime($absen['date'])) : esc($absen['full_name']) ?>
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 4px;">
                                <?= $absen['check_in'] ?? '-' ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($absen['status'] == 'hadir'): ?>
                        <div style="background-color: rgba(16, 185, 129, 0.15); color: var(--success); padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; border: 1px solid rgba(16, 185, 129, 0.3);">Hadir</div>
                    <?php else: ?>
                        <div style="background-color: rgba(245, 158, 11, 0.15); color: var(--warning); padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; border: 1px solid rgba(245, 158, 11, 0.3);"><?= ucfirst($absen['status']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Kolom Tugas Terbaru -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0;">Tugas Terbaru</h3>
            <a href="<?= base_url('mmo-internship/penugasan') ?>" style="color: var(--accent-color); text-decoration: none; font-size: 0.9rem;">Lihat semua &rarr;</a>
        </div>
        
        <?php if (empty($activeTasks)): ?>
            <div style="text-align: center; color: var(--text-secondary); padding: 20px;">
                Belum ada tugas aktif.
            </div>
        <?php else: ?>
            <?php foreach ($activeTasks as $task): ?>
                <?php 
                    $color = 'var(--accent-color)';
                    if (strtotime($task['due_date']) < time()) {
                        $color = 'var(--danger)';
                    }
                ?>
                <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between;">
                        <div style="font-weight: 600; color: <?= $color ?>;">&bull; <?= esc($task['title']) ?></div>
                        <?php if ($roleId != 3): ?>
                            <div style="font-size: 0.75rem; background: rgba(255,255,255,0.1); padding: 3px 8px; border-radius: 10px;">
                                <?= $task['submitted_count'] ?>/<?= $totalPeserta ?> submit
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 8px; margin-left: 12px;">Deadline: <?= date('d M Y', strtotime($task['due_date'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
