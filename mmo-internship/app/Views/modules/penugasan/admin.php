<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin: 0; color: var(--text-primary); font-size: 1.5rem; font-weight: 700;">Manajemen Penugasan</h2>
        <p style="margin: 5px 0 0 0; color: var(--text-secondary); font-size: 0.9rem;">Terbitkan tugas baru dan pantau progres pengumpulan peserta.</p>
    </div>
    <button onclick="openModal('modal-add-assignment')" class="btn btn-primary" style="padding: 10px 20px; border-radius: 8px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="fi fi-rr-plus"></i> Terbitkan Tugas Baru
    </button>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3); margin-bottom: 20px; border-radius: 8px; padding: 15px;"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<!-- Assignments Table -->
<div class="card" style="border-radius: 12px; border: 1px solid var(--border-color); padding: 0; overflow: hidden; background: var(--bg-card);">
    <div style="overflow-x: auto; padding: 10px 25px 25px 25px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-primary);">
            <thead>
                <tr>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500;">Judul Tugas</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500;">Tenggat Waktu</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($assignments as $as): ?>
                <tr style="border-bottom: 1px dashed var(--border-color);">
                    <td style="padding: 18px 15px;">
                        <div style="font-weight: 600; font-size: 1rem;"><?= esc($as['title']) ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary); max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= esc($as['description']) ?>
                        </div>
                    </td>
                    <td style="padding: 18px 15px;">
                        <span style="font-size: 0.9rem; color: var(--text-primary); font-weight: 500;">
                            <i class="fi fi-rr-clock-three" style="margin-right: 5px; color: var(--danger);"></i>
                            <?= date('d M Y, H:i', strtotime($as['due_date'])) ?>
                        </span>
                    </td>
                    <td style="padding: 18px 15px; text-align: center;">
                        <a href="<?= base_url('mmo-internship/penugasan/view-submissions/'.$as['id']) ?>" class="btn" style="background: rgba(124, 58, 237, 0.1); color: var(--accent-color); padding: 8px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fi fi-rr-eye"></i> Lihat Pengumpulan
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($assignments)): ?>
                    <tr><td colspan="3" style="text-align: center; padding: 40px; color: var(--text-secondary);">Belum ada tugas yang diterbitkan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add Assignment -->
<div id="modal-add-assignment" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: var(--bg-card); padding: 30px; border-radius: 16px; width: 500px; border: 1px solid var(--border-color);">
        <h3 style="margin: 0 0 20px 0; font-weight: 700; color: var(--text-primary);">Terbitkan Tugas Baru</h3>
        
        <form action="<?= base_url('mmo-internship/penugasan/store') ?>" method="post">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 600; color: var(--text-primary);">Judul Tugas</label>
                <input type="text" name="title" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 600; color: var(--text-primary);">Deskripsi / Instruksi</label>
                <textarea name="description" rows="4" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: inherit;"></textarea>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 600; color: var(--text-primary);">Tenggat Waktu (Deadline)</label>
                <input type="datetime-local" name="due_date" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px;">
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="closeModal('modal-add-assignment')" style="padding: 10px 20px;">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 25px;">Terbitkan Sekarang</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).style.display = 'flex'; }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }
</script>
<?= $this->endSection() ?>
