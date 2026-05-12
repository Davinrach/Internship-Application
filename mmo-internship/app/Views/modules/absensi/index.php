<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="margin: 0; color: var(--text-primary); font-size: 1.5rem; font-weight: 700;">Kehadiran & Absensi</h2>
    <div style="font-size: 0.85rem; color: var(--text-secondary);">
        <span>Home</span> <i class="fi fi-rr-angle-small-right" style="margin: 0 5px;"></i> 
        <span style="color: var(--text-primary); font-weight: 500;">Absensi</span>
    </div>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3); margin-bottom: 20px; border-radius: 8px; padding: 15px;"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
    <div class="alert" style="background: rgba(239, 68, 68, 0.1); color: var(--danger); border-color: rgba(239,68,68,0.3); margin-bottom: 20px; border-radius: 8px; padding: 15px;"><i class="fi fi-rr-exclamation"></i> <?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- Top Action Card -->
<div class="card" style="border-radius: 12px; border: 1px solid var(--border-color); padding: 30px; background: var(--bg-card); display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h3 style="margin: 0 0 5px 0; color: var(--text-primary); font-size: 1.2rem;">Panel Absensi Harian</h3>
        <p style="margin: 0; color: var(--text-secondary); font-size: 0.95rem;">
            <i class="fi fi-rr-calendar"></i> <?= date('l, d F Y') ?> &nbsp; | &nbsp; <i class="fi fi-rr-clock"></i> <span id="realtime-clock" style="font-weight: 600; color: var(--accent-color);">--:--:--</span>
        </p>
    </div>
    
    <div style="display: flex; gap: 15px;">
        <?php 
            $hasCheckedInToday = false;
            $todayAttendance = null;
            
            foreach($attendances as $att) {
                if ($att['date'] === $today) {
                    $hasCheckedInToday = true;
                    $todayAttendance = $att;
                    break;
                }
            }
        ?>

        <?php if(!$hasCheckedInToday): ?>
            <!-- Tombol Check In (Memicu Modal Upload Foto) -->
            <button onclick="openModal('modal-checkin')" class="btn" style="background: var(--accent-color); color: white; padding: 12px 25px; border-radius: 8px; font-weight: 600; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
                <i class="fi fi-rr-camera"></i> Absen Masuk
            </button>
            <!-- Tombol Izin/Sakit -->
            <button onclick="openModal('modal-izin')" class="btn" style="background: rgba(245, 158, 11, 0.1); color: var(--warning); border: 1px solid rgba(245, 158, 11, 0.3); padding: 12px 25px; border-radius: 8px; font-weight: 600; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
                <i class="fi fi-rr-envelope-open"></i> Izin / Sakit
            </button>
        <?php elseif(empty($todayAttendance['check_out'])): ?>
            <!-- Tombol Check Out -->
            <form action="<?= base_url('mmo-internship/absensi/check-out/'.$todayAttendance['id']) ?>" method="post" style="margin: 0;">
                <button type="submit" class="btn" style="background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.3); padding: 12px 25px; border-radius: 8px; font-weight: 600; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fi fi-rr-sign-out-alt"></i> Absen Keluar
                </button>
            </form>
        <?php else: ?>
            <div style="background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16,185,129,0.3); padding: 12px 25px; border-radius: 8px; font-weight: 600; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
                <i class="fi fi-rr-badge-check"></i> Selesai Hari Ini
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Check In with Photo -->
<div id="modal-checkin" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: var(--bg-card); padding: 30px; border-radius: 16px; width: 400px; border: 1px solid var(--border-color);">
        <h3 style="margin: 0 0 20px 0; font-weight: 600;">Unggah Foto Lapangan</h3>
        <form action="<?= base_url('mmo-internship/absensi/check-in') ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="latitude" id="lat-input">
            <input type="hidden" name="longitude" id="lng-input">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-size: 0.9rem; color: var(--text-secondary);">Silakan ambil/unggah foto di lokasi magang:</label>
                <input type="file" name="image_proof" accept="image/*" required style="width: 100%; padding: 10px; border: 1px dashed var(--border-color); border-radius: 8px; background: rgba(0,0,0,0.02);">
            </div>

            <div id="geo-status" style="font-size: 0.8rem; color: var(--warning); margin-bottom: 20px;">
                <i class="fi fi-rr-marker"></i> Mencoba mengambil lokasi Anda...
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="closeModal('modal-checkin')" style="padding: 10px 20px;">Batal</button>
                <button type="submit" class="btn btn-primary" id="btn-submit-absensi" disabled style="padding: 10px 20px;">Kirim Absensi</button>
            </div>
        </form>
    </div>
</div>
<!-- Modal Izin / Sakit -->
<div id="modal-izin" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: var(--bg-card); padding: 30px; border-radius: 16px; width: 400px; border: 1px solid var(--border-color);">
        <h3 style="margin: 0 0 20px 0; font-weight: 600;">Pengajuan Izin / Sakit</h3>
        <form action="<?= base_url('mmo-internship/absensi/check-in') ?>" method="post" enctype="multipart/form-data">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 500;">Status Ketidakhadiran</label>
                <select name="status" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-main); color: var(--text-primary);">
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 500;">Alasan / Keterangan</label>
                <textarea name="notes" rows="3" required placeholder="Tuliskan alasan dengan jelas..." style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-main); color: var(--text-primary); resize: none;"></textarea>
            </div>
            
            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; font-weight: 500;">Bukti / Surat Dokter (Opsional)</label>
                <input type="file" name="image_proof" accept="image/*,application/pdf" style="width: 100%; padding: 10px; border: 1px dashed var(--border-color); border-radius: 8px; background: rgba(0,0,0,0.02);">
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="closeModal('modal-izin')" style="padding: 10px 20px;">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Ajukan Izin</button>
            </div>
        </form>
    </div>
</div>
<!-- History Table -->
<div class="card" style="border-radius: 12px; border: 1px solid var(--border-color); padding: 0; overflow: hidden; background: var(--bg-card);">
    <div style="padding: 20px 25px; border-bottom: 1px solid var(--border-color); background: rgba(0,0,0,0.01);">
        <h3 style="margin: 0; color: var(--text-primary); font-size: 1.1rem; font-weight: 600;"><i class="fi fi-rr-time-past" style="color: var(--accent-color); margin-right: 8px;"></i> Riwayat Absensi Saya</h3>
    </div>
    
    <div style="overflow-x: auto; padding: 10px 25px 25px 25px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-primary);">
            <thead>
                <tr>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500;">Tanggal</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Foto</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Masuk</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Keluar</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Status ACC</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($attendances as $att): ?>
                <tr style="border-bottom: 1px dashed var(--border-color);">
                    <td style="padding: 18px 15px; font-weight: 500;"><?= date('d M Y', strtotime($att['date'])) ?></td>
                    <td style="padding: 18px 15px; text-align: center;">
                        <?php if($att['image_proof']): ?>
                            <a href="<?= base_url('uploads/absensi/'.$att['image_proof']) ?>" target="_blank">
                                <img src="<?= base_url('uploads/absensi/'.$att['image_proof']) ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);">
                            </a>
                        <?php else: ?>
                            <span style="color: #ccc;">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 18px 15px; text-align: center;">
                        <?php if($att['status'] == 'izin' || $att['status'] == 'sakit'): ?>
                            <span style="background: rgba(245, 158, 11, 0.1); color: var(--warning); padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                                <?= ucfirst($att['status']) ?>
                            </span>
                        <?php else: ?>
                            <span style="background: rgba(16, 185, 129, 0.1); color: var(--success); padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                                <?= esc($att['check_in']) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 18px 15px; text-align: center;">
                        <?php if($att['check_out']): ?>
                            <span style="background: rgba(245, 158, 11, 0.1); color: var(--warning); padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                                <?= esc($att['check_out']) ?>
                            </span>
                        <?php else: ?>
                            <span style="color: var(--text-secondary);">-</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 18px 15px; text-align: center;">
                        <?php $isApproved = in_array($att['is_approved'], [true, 1, 't', 'true', '1'], true); ?>
                        <?php if($isApproved): ?>
                            <span style="background: rgba(16, 185, 129, 0.1); color: var(--success); padding: 6px 15px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fi fi-rr-check-double"></i> Approved
                            </span>
                        <?php else: ?>
                            <span style="background: rgba(245, 158, 11, 0.1); color: var(--warning); padding: 6px 15px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fi fi-rr-time-check"></i> Pending
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
        if (id === 'modal-checkin') {
            getLocation();
        }
    }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }

    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        const el = document.getElementById('realtime-clock');
        if(el) el.textContent = timeString;
    }
    setInterval(updateClock, 1000);
    updateClock();

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    document.getElementById('lat-input').value = position.coords.latitude;
                    document.getElementById('lng-input').value = position.coords.longitude;
                    document.getElementById('geo-status').innerHTML = '<i class="fi fi-rr-marker" style="color: var(--success);"></i> Lokasi terdeteksi!';
                    document.getElementById('btn-submit-absensi').disabled = false;
                },
                (error) => {
                    document.getElementById('geo-status').innerHTML = '<i class="fi fi-rr-exclamation" style="color: var(--danger);"></i> Gagal mengambil lokasi. Pastikan izin GPS aktif.';
                    document.getElementById('btn-submit-absensi').disabled = false; // Tetap izinkan jika GPS mati (opsional)
                }
            );
        } else {
            document.getElementById('geo-status').textContent = "Geolocation tidak didukung browser ini.";
        }
    }
</script>
<?= $this->endSection() ?>
