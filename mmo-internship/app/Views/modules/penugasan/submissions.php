<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin: 0; color: var(--text-primary); font-size: 1.5rem; font-weight: 700;">Detail Pengumpulan</h2>
        <p style="margin: 5px 0 0 0; color: var(--text-secondary); font-size: 0.9rem;">
            Tugas: <span style="font-weight: 600; color: var(--accent-color);"><?= esc($assignment['title']) ?></span>
        </p>
    </div>
    <a href="<?= base_url('mmo-internship/penugasan') ?>" class="btn" style="padding: 10px 20px; border-radius: 8px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="fi fi-rr-arrow-left"></i> Kembali
    </a>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3); margin-bottom: 20px; border-radius: 8px; padding: 15px;"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<!-- Submissions Table -->
<div class="card" style="border-radius: 12px; border: 1px solid var(--border-color); padding: 0; overflow: hidden; background: var(--bg-card);">
    <div style="overflow-x: auto; padding: 10px 25px 25px 25px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-primary);">
            <thead>
                <tr>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500;">Peserta Magang</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500;">Waktu Kumpul</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500;">Link Submission</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Nilai</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($submissions as $sub): ?>
                <tr style="border-bottom: 1px dashed var(--border-color);">
                    <td style="padding: 18px 15px;">
                        <div style="font-weight: 600; font-size: 1rem;"><?= esc($sub['full_name']) ?></div>
                    </td>
                    <td style="padding: 18px 15px;">
                        <div style="font-size: 0.9rem; color: var(--text-secondary);">
                            <?= date('d M Y, H:i', strtotime($sub['created_at'])) ?>
                        </div>
                    </td>
                    <td style="padding: 18px 15px;">
                        <a href="<?= esc($sub['submission_link']) ?>" target="_blank" style="color: var(--accent-color); font-weight: 500; text-decoration: none;">
                            <i class="fi fi-rr-link"></i> Link Pekerjaan
                        </a>
                    </td>
                    <td style="padding: 18px 15px; text-align: center;">
                        <?php if($sub['score']): ?>
                            <span style="background: rgba(16, 185, 129, 0.1); color: var(--success); padding: 5px 12px; border-radius: 20px; font-weight: 700; font-size: 0.9rem;">
                                <?= $sub['score'] ?>
                            </span>
                        <?php else: ?>
                            <span style="color: var(--text-secondary); font-size: 0.8rem;">Belum Dinilai</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 18px 15px; text-align: center;">
                        <button onclick="openReviewModal('<?= $sub['id'] ?>', '<?= esc($sub['full_name']) ?>', '<?= $sub['score'] ?>', '<?= esc($sub['feedback']) ?>')" class="btn" style="background: var(--accent-color); color: white; padding: 6px 15px; border-radius: 6px; font-size: 0.85rem; font-weight: 600;">
                            Beri Nilai
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($submissions)): ?>
                    <tr><td colspan="5" style="text-align: center; padding: 40px; color: var(--text-secondary);">Belum ada peserta yang mengumpulkan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Review -->
<div id="modal-review" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: var(--bg-card); padding: 30px; border-radius: 16px; width: 450px; border: 1px solid var(--border-color);">
        <h3 style="margin: 0 0 5px 0; font-weight: 700; color: var(--text-primary);">Beri Penilaian</h3>
        <p id="review-intern-name" style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 25px;">Peserta: -</p>
        
        <form id="form-review" action="" method="post">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 600; color: var(--text-primary);">Nilai (0-100)</label>
                <input type="number" name="score" id="score_input" min="0" max="100" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 600; color: var(--text-primary);">Feedback / Catatan</label>
                <textarea name="feedback" id="feedback_input" rows="3" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: inherit;"></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="closeModal('modal-review')" style="padding: 10px 20px;">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 25px;">Simpan Penilaian</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openReviewModal(id, name, score, feedback) {
        document.getElementById('form-review').action = '<?= base_url('mmo-internship/penugasan/review') ?>/' + id;
        document.getElementById('review-intern-name').textContent = 'Peserta: ' + name;
        document.getElementById('score_input').value = score || '';
        document.getElementById('feedback_input').value = feedback || '';
        document.getElementById('modal-review').style.display = 'flex';
    }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }
</script>
<?= $this->endSection() ?>
