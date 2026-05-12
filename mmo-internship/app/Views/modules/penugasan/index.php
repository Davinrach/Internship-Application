<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="margin: 0; color: var(--text-primary); font-size: 1.5rem; font-weight: 700;">Daftar Tugas Magang</h2>
    <div style="font-size: 0.85rem; color: var(--text-secondary);">
        <span>Home</span> <i class="fi fi-rr-angle-small-right" style="margin: 0 5px;"></i> 
        <span style="color: var(--text-primary); font-weight: 500;">Penugasan</span>
    </div>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3); margin-bottom: 20px; border-radius: 8px; padding: 15px;"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<!-- Assignments List -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
    <?php foreach($assignments as $as): ?>
    <div class="card" style="border-radius: 16px; border: 1px solid var(--border-color); padding: 25px; background: var(--bg-card); display: flex; flex-direction: column; transition: transform 0.2s;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
            <div style="background: rgba(124, 58, 237, 0.1); color: var(--accent-color); padding: 8px; border-radius: 10px;">
                <i class="fi fi-rs-task" style="font-size: 1.2rem;"></i>
            </div>
            <?php 
                $isLate = strtotime($as['due_date']) < time();
                $statusColor = $as['my_submission'] ? 'var(--success)' : ($isLate ? 'var(--danger)' : 'var(--warning)');
                $statusText = $as['my_submission'] ? 'Dikumpulkan' : ($isLate ? 'Terlambat' : 'Belum Selesai');
            ?>
            <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: <?= $statusColor ?>; background: <?= $statusColor ?>1A; padding: 4px 10px; border-radius: 20px;">
                <?= $statusText ?>
            </span>
        </div>

        <h3 style="margin: 0 0 10px 0; font-size: 1.15rem; color: var(--text-primary); font-weight: 600;"><?= esc($as['title']) ?></h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.5; margin-bottom: 20px; flex-grow: 1;">
            <?= nl2br(esc($as['description'])) ?>
        </p>

        <div style="border-top: 1px solid var(--border-color); padding-top: 15px; margin-top: auto;">
            <div style="display: flex; align-items: center; gap: 8px; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 15px;">
                <i class="fi fi-rr-calendar-clock"></i> Deadline: <span style="font-weight: 600;"><?= date('d M Y, H:i', strtotime($as['due_date'])) ?></span>
            </div>

            <?php if($as['my_submission']): ?>
                <div style="background: #f8fafc; padding: 12px; border-radius: 10px; margin-bottom: 15px; border: 1px solid #edf2f7;">
                    <div style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 5px;">Submission Anda:</div>
                    <a href="<?= esc($as['my_submission']['submission_link']) ?>" target="_blank" style="color: var(--accent-color); font-weight: 500; font-size: 0.85rem; word-break: break-all; text-decoration: none;">
                        <i class="fi fi-rr-link"></i> <?= esc($as['my_submission']['submission_link']) ?>
                    </a>
                    <?php if($as['my_submission']['score']): ?>
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.8rem; font-weight: 600; color: var(--success);">Nilai: <?= $as['my_submission']['score'] ?>/100</span>
                            <span style="font-size: 0.75rem; font-style: italic; color: var(--text-secondary);">"<?= esc($as['my_submission']['feedback']) ?>"</span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <button onclick="openSubmitModal('<?= $as['id'] ?>', '<?= esc($as['title']) ?>')" class="btn btn-primary" style="width: 100%; justify-content: center; border-radius: 10px; font-weight: 600;">
                <i class="fi fi-rr-paper-plane"></i> <?= $as['my_submission'] ? 'Update Jawaban' : 'Kirim Jawaban' ?>
            </button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Modal Submission -->
<div id="modal-submit" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: var(--bg-card); padding: 30px; border-radius: 16px; width: 450px; border: 1px solid var(--border-color);">
        <h3 id="modal-title" style="margin: 0 0 10px 0; font-weight: 700; color: var(--text-primary);">Kirim Tugas</h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 25px;">Masukkan link hasil pengerjaan tugas Anda (Google Drive / GitHub / URL lainnya).</p>
        
        <form action="<?= base_url('mmo-internship/penugasan/submit') ?>" method="post">
            <input type="hidden" name="assignment_id" id="assignment_id_input">
            
            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 600; color: var(--text-primary);">Link Submission</label>
                <input type="url" name="submission_link" placeholder="https://..." required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: rgba(0,0,0,0.02);">
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="closeModal('modal-submit')" style="padding: 10px 20px;">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 25px;">Kumpulkan Sekarang</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openSubmitModal(id, title) {
        document.getElementById('assignment_id_input').value = id;
        document.getElementById('modal-title').textContent = 'Kirim: ' + title;
        document.getElementById('modal-submit').style.display = 'flex';
    }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }
</script>
<?= $this->endSection() ?>
