<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .profile-container {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 25px;
    }
    @media (max-width: 768px) {
        .profile-container { grid-template-columns: 1fr; }
    }
    
    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    
    .avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: var(--accent-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin: 0 auto 20px auto;
        overflow: hidden;
        border: 4px solid var(--bg-main);
        box-shadow: 0 4px 10px rgba(99,102,241,0.2);
    }
    
    .avatar-large img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-size: 0.85rem; font-weight: 500; color: var(--text-secondary); margin-bottom: 8px; }
    .form-input { 
        width: 100%; 
        padding: 12px 15px; 
        border: 1px solid var(--border-color); 
        border-radius: 10px; 
        background: var(--bg-main); 
        color: var(--text-primary); 
        font-family: 'Poppins', sans-serif; 
        font-size: 0.95rem;
        transition: border-color 0.3s;
    }
    .form-input:focus { border-color: var(--accent-color); outline: none; }
    
    .badge-role {
        display: inline-block;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-top: 10px;
    }
    .role-3 { background: rgba(16,185,129,0.15); color: #10b981; } /* Peserta */
    .role-2 { background: rgba(59,130,246,0.15); color: #3b82f6; } /* Pembimbing */
    .role-1 { background: rgba(99,102,241,0.15); color: var(--accent-color); } /* Admin */
</style>

<div class="page-header" style="margin-bottom: 24px;">
    <h2 style="margin:0; font-size:1.5rem; font-weight:700;"><i class="fi fi-rr-user" style="margin-right:8px;"></i> Profil Saya</h2>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div style="background:rgba(16,185,129,0.1); border-left:4px solid var(--success); padding:15px; color:var(--success); border-radius:8px; margin-bottom:24px;">
        <i class="fi fi-rr-check-circle" style="margin-right:8px;"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div style="background:rgba(239,68,68,0.1); border-left:4px solid var(--danger); padding:15px; color:var(--danger); border-radius:8px; margin-bottom:24px;">
        <i class="fi fi-rr-cross-circle" style="margin-right:8px;"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="profile-container">
    
    <!-- Bagian Foto & Info Singkat -->
    <div class="card" style="text-align: center; height: fit-content;">
        <div class="avatar-large">
            <?php if (!empty($user['avatar'])): ?>
                <img src="<?= base_url('uploads/avatars/' . $user['avatar']) ?>" alt="Avatar">
            <?php else: ?>
                <?= strtoupper(substr($user['full_name'], 0, 2)) ?>
            <?php endif; ?>
        </div>
        
        <h3 style="margin:0; font-size:1.2rem; color:var(--text-primary);"><?= esc($user['full_name']) ?></h3>
        <p style="margin:5px 0 0 0; font-size:0.9rem; color:var(--text-secondary);">@<?= esc($user['username']) ?></p>
        
        <?php 
            $roleClass = 'role-' . $user['role_id'];
            $roleText = ($user['role_id'] == 1) ? 'Administrator' : (($user['role_id'] == 2) ? 'Pembimbing' : 'Peserta Magang');
        ?>
        <div class="badge-role <?= $roleClass ?>"><?= $roleText ?></div>
        
        <hr style="border:0; border-top:1px solid var(--border-color); margin: 25px 0;">
        
        <div style="text-align: left;">
            <div style="margin-bottom:10px; font-size:0.9rem;">
                <i class="fi fi-rr-envelope" style="color:var(--text-secondary); margin-right:8px; width:20px; display:inline-block;"></i> 
                <?= esc($user['email']) ?>
            </div>
            <?php if (!empty($user['phone_number'])): ?>
            <div style="margin-bottom:10px; font-size:0.9rem;">
                <i class="fi fi-rr-smartphone" style="color:var(--text-secondary); margin-right:8px; width:20px; display:inline-block;"></i> 
                <?= esc($user['phone_number']) ?>
            </div>
            <?php endif; ?>
            
            <?php if ($user['role_id'] == 3 && !empty($user['school_origin'])): ?>
            <div style="margin-bottom:10px; font-size:0.9rem;">
                <i class="fi fi-rr-graduation-cap" style="color:var(--text-secondary); margin-right:8px; width:20px; display:inline-block;"></i> 
                <?= esc($user['school_origin']) ?>
            </div>
            <?php elseif ($user['role_id'] != 3 && !empty($user['position'])): ?>
            <div style="margin-bottom:10px; font-size:0.9rem;">
                <i class="fi fi-rr-briefcase" style="color:var(--text-secondary); margin-right:8px; width:20px; display:inline-block;"></i> 
                <?= esc($user['position']) ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Bagian Form Edit -->
    <div>
        <div class="card" style="margin-bottom: 25px;">
            <h3 style="margin:0 0 20px 0; font-size:1.1rem; border-bottom:1px solid var(--border-color); padding-bottom:10px;">
                <i class="fi fi-rr-edit" style="margin-right:8px;"></i> Edit Informasi Diri
            </h3>
            
            <form action="<?= base_url('mmo-internship/profile/update') ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="full_name" class="form-input" value="<?= esc($user['full_name']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-input" value="<?= esc($user['email']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="text" name="phone_number" class="form-input" value="<?= esc($user['phone_number']) ?>" placeholder="Contoh: 08123456789">
                </div>
                
                <?php if ($user['role_id'] == 3): ?>
                <div class="form-group">
                    <label class="form-label">Asal Sekolah / Universitas</label>
                    <input type="text" name="school_origin" class="form-input" value="<?= esc($user['school_origin']) ?>" placeholder="Contoh: SMKN 1 Jakarta">
                </div>
                <?php else: ?>
                <div class="form-group">
                    <label class="form-label">Jabatan / Divisi</label>
                    <input type="text" name="position" class="form-input" value="<?= esc($user['position']) ?>" placeholder="Contoh: Lead Programmer">
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label class="form-label">Foto Profil (Opsional)</label>
                    <input type="file" name="avatar" class="form-input" accept="image/png, image/jpeg, image/jpg">
                    <small style="color:var(--text-secondary); display:block; margin-top:5px;">Abaikan jika tidak ingin mengubah foto profil.</small>
                </div>
                
                <div style="text-align: right; margin-top: 25px;">
                    <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
        
        <!-- Ganti Password -->
        <div class="card">
            <h3 style="margin:0 0 20px 0; font-size:1.1rem; border-bottom:1px solid var(--border-color); padding-bottom:10px; color:var(--danger);">
                <i class="fi fi-rr-lock" style="margin-right:8px;"></i> Keamanan & Password
            </h3>
            
            <form action="<?= base_url('mmo-internship/profile/update-password') ?>" method="post">
                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-input" required minlength="6" placeholder="Minimal 6 karakter">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="confirm_password" class="form-input" required minlength="6" placeholder="Ketik ulang password baru">
                </div>
                
                <div style="text-align: right; margin-top: 25px;">
                    <button type="submit" class="btn" style="background:var(--danger); color:white; padding: 10px 24px; border:none; border-radius:8px; cursor:pointer; font-weight:600; font-family:'Poppins';">Ubah Password</button>
                </div>
            </form>
        </div>
    </div>
    
</div>

<?= $this->endSection() ?>
