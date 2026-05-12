<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .calendar-container {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        margin-top: 20px;
    }
    .calendar-day {
        min-height: 100px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 10px;
        position: relative;
    }
    .day-number { font-weight: 700; font-size: 1.1rem; color: var(--text-secondary); }
    .att-dot { height: 8px; width: 8px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    .status-hadir { background: var(--success); }
    .status-pending { background: var(--warning); }
</style>

<!-- Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin: 0; color: var(--text-primary); font-size: 1.5rem; font-weight: 700;">Monitoring Absensi Peserta</h2>
        <p style="margin: 5px 0 0 0; color: var(--text-secondary); font-size: 0.9rem;">Kelola dan setujui kehadiran seluruh peserta magang.</p>
    </div>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3); margin-bottom: 20px; border-radius: 8px; padding: 15px;"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<!-- Tab Navigation -->
<div style="display: flex; gap: 10px; margin-bottom: 25px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
    <button onclick="switchTab('list')" class="tab-btn active" id="tab-list" style="padding: 10px 20px; border: none; background: none; color: var(--accent-color); font-weight: 600; cursor: pointer; border-bottom: 2px solid var(--accent-color);">
        <i class="fi fi-rr-list"></i> Daftar Tunggu ACC
    </button>
    <button onclick="switchTab('calendar')" class="tab-btn" id="tab-calendar" style="padding: 10px 20px; border: none; background: none; color: var(--text-secondary); font-weight: 500; cursor: pointer;">
        <i class="fi fi-rr-calendar"></i> Kalender Monitoring
    </button>
</div>

<!-- Tab Content: List -->
<div id="content-list">
    <div class="card" style="border-radius: 12px; border: 1px solid var(--border-color); padding: 0; overflow: hidden; background: var(--bg-card);">
        <div style="overflow-x: auto; padding: 20px;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 15px; color: var(--text-secondary);">Nama Peserta</th>
                        <th style="padding: 15px; color: var(--text-secondary); text-align: center;">Tanggal</th>
                        <th style="padding: 15px; color: var(--text-secondary); text-align: center;">Foto Bukti</th>
                        <th style="padding: 15px; color: var(--text-secondary); text-align: center;">Jam Masuk</th>
                        <th style="padding: 15px; color: var(--text-secondary); text-align: center;">Status</th>
                        <th style="padding: 15px; color: var(--text-secondary); text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($attendances as $att): ?>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 15px;">
                            <div style="font-weight: 600; color: var(--text-primary);"><?= esc($att['intern_name']) ?></div>
                        </td>
                        <td style="padding: 15px; text-align: center; color: var(--text-secondary); font-size: 0.9rem;">
                            <?= date('d/m/Y', strtotime($att['date'])) ?>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <?php if($att['image_proof']): ?>
                                <a href="<?= base_url('uploads/absensi/'.$att['image_proof']) ?>" target="_blank">
                                    <img src="<?= base_url('uploads/absensi/'.$att['image_proof']) ?>" style="width: 45px; height: 45px; object-fit: cover; border-radius: 8px; border: 2px solid #eee;">
                                </a>
                            <?php else: ?>
                                <span style="color: #ccc;">No Photo</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px; text-align: center; font-weight: 500;"><?= esc($att['check_in']) ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <?php $isApproved = in_array($att['is_approved'], [true, 1, 't', 'true', '1'], true); ?>
                            <?php if($isApproved): ?>
                                <span style="color: var(--success); font-weight: 600; font-size: 0.8rem; text-transform: uppercase;"><i class="fi fi-rr-check-circle"></i> Approved</span>
                            <?php else: ?>
                                <span style="color: var(--warning); font-weight: 600; font-size: 0.8rem; text-transform: uppercase;"><i class="fi fi-rr-time-check"></i> Pending</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <?php if(!$isApproved): ?>
                                <form action="<?= base_url('mmo-internship/absensi/approve/'.$att['id']) ?>" method="post" style="margin: 0;">
                                    <button type="submit" class="btn" style="background: var(--accent-color); color: white; border: none; padding: 6px 15px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; cursor: pointer;">
                                        Setujui (ACC)
                                    </button>
                                </form>
                            <?php else: ?>
                                <button disabled style="background: #f3f4f6; color: #9ca3af; border: 1px solid #e5e7eb; padding: 6px 15px; border-radius: 6px; font-size: 0.8rem; font-weight: 600;">Selesai</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tab Content: Calendar -->
<div id="content-calendar" style="display: none;">
    <div class="card" style="padding: 25px; border-radius: 12px; border: 1px solid var(--border-color); background: var(--bg-card);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; font-size: 1.2rem;"><?= date('F Y') ?></h3>
            <div style="display: flex; gap: 10px;">
                <button class="btn" style="padding: 5px 10px;"><i class="fi fi-rr-angle-left"></i></button>
                <button class="btn" style="padding: 5px 10px;"><i class="fi fi-rr-angle-right"></i></button>
            </div>
        </div>
        
        <div class="calendar-container">
            <?php 
                $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                foreach($days as $d) echo "<div style='text-align:center; font-weight:600; color:var(--text-secondary); padding-bottom:10px;'>$d</div>";
                
                $startOfMonth = date('Y-m-01');
                $daysInMonth = date('t');
                $startDayOfWeek = date('w', strtotime($startOfMonth));

                for($i=0; $i<$startDayOfWeek; $i++) echo "<div></div>";

                for($day=1; $day<=$daysInMonth; $day++): 
                    $currentDate = date('Y-m-').sprintf('%02d', $day);
                    $dayAttendances = array_filter($attendances, function($a) use ($currentDate) { return $a['date'] === $currentDate; });
            ?>
                <div class="calendar-day">
                    <div class="day-number"><?= $day ?></div>
                    <div style="margin-top: 10px;">
                        <?php foreach($dayAttendances as $da): ?>
                            <?php $daApproved = in_array($da['is_approved'], [true, 1, 't', 'true', '1'], true); ?>
                            <div title="<?= esc($da['intern_name']) ?>" class="att-dot <?= $daApproved ? 'status-hadir' : 'status-pending' ?>"></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
        
        <div style="margin-top: 30px; display: flex; gap: 20px; font-size: 0.85rem;">
            <div style="display: flex; align-items: center; gap: 5px;"><div class="att-dot status-hadir"></div> Hadir (ACC)</div>
            <div style="display: flex; align-items: center; gap: 5px;"><div class="att-dot status-pending"></div> Menunggu ACC</div>
        </div>
    </div>
</div>

<script>
    function switchTab(tab) {
        const list = document.getElementById('content-list');
        const calendar = document.getElementById('content-calendar');
        const btnList = document.getElementById('tab-list');
        const btnCalendar = document.getElementById('tab-calendar');

        if (tab === 'list') {
            list.style.display = 'block';
            calendar.style.display = 'none';
            btnList.style.borderBottom = '2px solid var(--accent-color)';
            btnList.style.color = 'var(--accent-color)';
            btnCalendar.style.borderBottom = 'none';
            btnCalendar.style.color = 'var(--text-secondary)';
        } else {
            list.style.display = 'none';
            calendar.style.display = 'block';
            btnCalendar.style.borderBottom = '2px solid var(--accent-color)';
            btnCalendar.style.color = 'var(--accent-color)';
            btnList.style.borderBottom = 'none';
            btnList.style.color = 'var(--text-secondary)';
        }
    }
</script>
<?= $this->endSection() ?>
