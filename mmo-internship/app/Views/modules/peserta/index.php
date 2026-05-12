<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .directory-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }
    
    .intern-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    
    .intern-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(99,102,241,0.1);
        border-color: var(--accent-color);
    }
    
    .intern-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--accent-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 15px auto;
        overflow: hidden;
    }
    
    .intern-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .intern-name {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 5px 0;
        color: var(--text-primary);
    }
    
    .intern-school {
        font-size: 0.85rem;
        color: var(--text-secondary);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    
    .btn-view {
        display: inline-block;
        padding: 8px 16px;
        background: rgba(99,102,241,0.1);
        color: var(--accent-color);
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
    }
</style>

<div class="page-header" style="margin-bottom: 24px;">
    <h2 style="margin:0; font-size:1.5rem; font-weight:700;"><i class="fi fi-rr-users" style="margin-right:8px;"></i> Direktori Peserta Magang</h2>
    <p style="color:var(--text-secondary); margin-top:5px; font-size:0.9rem;">Pilih peserta untuk melihat detail dan rapor magangnya.</p>
</div>

<?php if (empty($peserta)): ?>
    <div style="text-align:center; padding:60px; color:var(--text-secondary); background:var(--bg-card); border-radius:16px;">
        <i class="fi fi-rr-sad-tear" style="font-size:3rem;"></i>
        <p>Belum ada peserta magang yang terdaftar.</p>
    </div>
<?php else: ?>
    <div class="directory-grid">
        <?php foreach ($peserta as $p): ?>
            <a href="<?= base_url('mmo-internship/peserta/detail/' . $p['id']) ?>" class="intern-card">
                <div class="intern-avatar">
                    <?php if (!empty($p['avatar'])): ?>
                        <img src="<?= base_url('uploads/avatars/' . $p['avatar']) ?>" alt="Avatar">
                    <?php else: ?>
                        <?= strtoupper(substr($p['full_name'], 0, 2)) ?>
                    <?php endif; ?>
                </div>
                
                <h3 class="intern-name"><?= esc($p['full_name']) ?></h3>
                
                <div class="intern-school">
                    <i class="fi fi-rr-graduation-cap"></i>
                    <?= !empty($p['school_origin']) ? esc($p['school_origin']) : 'Belum diisi' ?>
                </div>
                
                <div class="btn-view">Lihat Rapor &rarr;</div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
