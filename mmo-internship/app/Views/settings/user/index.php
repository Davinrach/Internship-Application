<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3);"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0; color: var(--text-primary);"><i class="fi fi-rr-user-add" style="color: var(--accent-color);"></i> Manajemen User</h3>
        <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fi fi-rr-plus"></i> Tambah User</button>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-primary);">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color);">
                    <th style="padding: 15px; color: var(--text-secondary);">Username</th>
                    <th style="padding: 15px; color: var(--text-secondary);">Nama Lengkap</th>
                    <th style="padding: 15px; color: var(--text-secondary);">Email</th>
                    <th style="padding: 15px; color: var(--text-secondary);">Role</th>
                    <th style="padding: 15px; color: var(--text-secondary); width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; font-weight: 500; font-size: 1.05rem;"><?= esc($user['username']) ?></td>
                    <td style="padding: 15px;"><?= esc($user['full_name']) ?></td>
                    <td style="padding: 15px;"><?= esc($user['email'] ?? '-') ?></td>
                    <td style="padding: 15px;">
                        <span style="background: rgba(16, 185, 129, 0.15); color: var(--success); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">
                            <?= esc($user['role_name'] ?? 'Unknown') ?>
                        </span>
                    </td>
                    <td style="padding: 15px; text-align: center; display: flex; gap: 10px; justify-content: center;">
                        <button class="btn" onclick="editModal('<?= $user['id'] ?>', '<?= esc($user['username']) ?>', '<?= esc($user['full_name']) ?>', '<?= esc($user['email']) ?>', '<?= esc($user['role_id']) ?>')" style="padding: 8px 12px; font-size: 0.8rem; background: rgba(99, 102, 241, 0.15); color: var(--accent-color); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 6px;"><i class="fi fi-rr-edit"></i> Edit</button>
                        <form action="<?= base_url('mmo-internship/user/delete/'.$user['id']) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            <button type="submit" class="btn" style="padding: 8px 12px; font-size: 0.8rem; background: rgba(239, 68, 68, 0.15); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 6px;"><i class="fi fi-rr-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($users)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-secondary);">
                        <i class="fi fi-rr-users" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                        Belum ada data User.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px); }
.modal-content { background-color: var(--bg-card); padding: 30px; border-radius: 20px; width: 500px; border: 1px solid var(--border-color); box-shadow: 0 15px 30px rgba(0,0,0,0.2); max-height: 90vh; overflow-y: auto;}
</style>

<!-- Modal Add -->
<div id="modal-add" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0;">Tambah User</h3>
        <form action="<?= base_url('mmo-internship/user/store') ?>" method="post">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Pilih Role</label>
                <select name="role_id" class="form-control" required>
                    <?php foreach($roles as $r): ?>
                        <option value="<?= $r['id'] ?>"><?= esc($r['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="closeModal('modal-add')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modal-edit" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0;">Edit User</h3>
        <form id="form-edit" method="post">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="full_name" id="edit-fullname" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" id="edit-username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="edit-email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="form-group">
                <label>Pilih Role</label>
                <select name="role_id" id="edit-role" class="form-control" required>
                    <?php foreach($roles as $r): ?>
                        <option value="<?= $r['id'] ?>"><?= esc($r['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editModal(id, username, fullname, email, role) {
    document.getElementById('edit-username').value = username;
    document.getElementById('edit-fullname').value = fullname;
    document.getElementById('edit-email').value = email;
    document.getElementById('edit-role').value = role;
    document.getElementById('form-edit').action = '<?= base_url('mmo-internship/user/update/') ?>' + id;
    openModal('modal-edit');
}
</script>
<?= $this->endSection() ?>
