<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .export-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 30px;
        max-width: 600px;
        margin: 0 auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }
    
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-weight: 500; margin-bottom: 8px; color: var(--text-secondary); font-size: 0.9rem; }
    .form-input, .form-select {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        background: var(--bg-main);
        color: var(--text-primary);
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
    }
    .form-input:focus, .form-select:focus { border-color: var(--accent-color); outline: none; }
    
    .btn-export {
        background: var(--accent-color);
        color: white;
        border: none;
        padding: 15px;
        width: 100%;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-export:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(99,102,241,0.3);
    }
    
    .info-box {
        background: rgba(59,130,246,0.1);
        border-left: 4px solid #3b82f6;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 25px;
        font-size: 0.85rem;
        color: #3b82f6;
        line-height: 1.5;
    }
</style>

<div class="page-header" style="margin-bottom: 30px; text-align: center;">
    <h2 style="margin:0; font-size:1.8rem; font-weight:700;"><i class="fi fi-rr-document" style="color: var(--accent-color); margin-right:8px;"></i> Pusat Ekspor Laporan</h2>
    <p style="color:var(--text-secondary); margin-top:5px; font-size:0.95rem;">Unduh data absensi dan logbook ke dalam format CSV (Excel).</p>
</div>

<?php if(session()->getFlashdata('error')): ?>
    <div style="max-width:600px; margin: 0 auto 20px auto; background:rgba(239,68,68,0.1); color:var(--danger); padding:15px; border-radius:8px; border-left:4px solid var(--danger);">
        <i class="fi fi-rr-exclamation"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="export-card">
    <div class="info-box">
        <i class="fi fi-rr-info"></i> File CSV yang diunduh dapat langsung dibuka menggunakan Microsoft Excel atau Google Sheets. Data akan secara otomatis dipisahkan ke dalam kolom-kolom yang rapi.
    </div>

    <form action="<?= base_url('mmo-internship/laporan/export') ?>" method="post">
        
        <?php if ($roleId == 1 || $roleId == 2): ?>
        <div class="form-group">
            <label class="form-label">Pilih Peserta Magang</label>
            <select name="user_id" class="form-select" required>
                <option value="">-- Pilih Peserta --</option>
                <?php foreach ($peserta as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= esc($p['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>

        <div class="form-group">
            <label class="form-label">Jenis Data yang Diekspor</label>
            <select name="tipe_data" class="form-select" required>
                <option value="absensi">Data Kehadiran / Absensi</option>
                <option value="logbook">Data Logbook Harian</option>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label class="form-label">Dari Tanggal (Opsional)</label>
                <input type="date" name="start_date" class="form-input">
            </div>
            <div class="form-group">
                <label class="form-label">Sampai Tanggal (Opsional)</label>
                <input type="date" name="end_date" class="form-input">
            </div>
        </div>
        
        <p style="font-size: 0.8rem; color: var(--text-secondary); margin-top: -5px; margin-bottom: 25px;">*Kosongkan tanggal jika ingin mengunduh seluruh data.</p>

        <button type="submit" class="btn-export">
            <i class="fi fi-rr-download"></i> Unduh Laporan (CSV)
        </button>
    </form>
</div>

<?= $this->endSection() ?>
