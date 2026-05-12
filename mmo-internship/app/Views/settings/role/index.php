<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3);"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0; color: var(--text-primary);"><i class="fi fi-rr-key" style="color: var(--accent-color);"></i> Manajemen Role</h3>
        <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fi fi-rr-plus"></i> Tambah Role</button>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-primary);">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color);">
                    <th style="padding: 15px; color: var(--text-secondary); width: 80px;">ID</th>
                    <th style="padding: 15px; color: var(--text-secondary);">Nama Role</th>
                    <th style="padding: 15px; color: var(--text-secondary);">Deskripsi</th>
                    <th style="padding: 15px; color: var(--text-secondary); width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($roles as $role): ?>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; font-weight: bold;"><?= esc($role['id']) ?></td>
                    <td style="padding: 15px; font-weight: 500; font-size: 1.05rem;"><?= esc($role['name']) ?></td>
                    <td style="padding: 15px; color: var(--text-secondary);"><?= esc($role['description'] ?? '-') ?></td>
                    <td style="padding: 15px; text-align: center; display: flex; gap: 10px; justify-content: center;">
                        <a href="<?= base_url('mmo-internship/role/permission/'.$role['id']) ?>" class="btn" style="padding: 8px 12px; font-size: 0.8rem; background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 6px; text-decoration: none;"><i class="fi fi-rr-shield-check"></i> Hak Akses</a>
                        <button class="btn" onclick="editModal('<?= $role['id'] ?>', '<?= esc($role['name']) ?>', '<?= esc($role['description']) ?>')" style="padding: 8px 12px; font-size: 0.8rem; background: rgba(99, 102, 241, 0.15); color: var(--accent-color); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 6px;"><i class="fi fi-rr-edit"></i> Edit</button>
                        <form action="<?= base_url('mmo-internship/role/delete/'.$role['id']) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                            <button type="submit" class="btn" style="padding: 8px 12px; font-size: 0.8rem; background: rgba(239, 68, 68, 0.15); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 6px;"><i class="fi fi-rr-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($roles)): ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px; color: var(--text-secondary);">
                        <i class="fi fi-rr-key" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                        Belum ada data Role.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px); }
.modal-content { background-color: var(--bg-card); padding: 30px; border-radius: 20px; width: 400px; border: 1px solid var(--border-color); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
</style>

<!-- Modal Add -->
<div id="modal-add" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0;">Tambah Role</h3>
        <form action="<?= base_url('mmo-internship/role/store') ?>" method="post">
            <div class="form-group">
                <label>Nama Role</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <input type="text" name="description" class="form-control" required>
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
        <h3 style="margin-top:0;">Edit Role</h3>
        <form id="form-edit" method="post">
            <div class="form-group">
                <label>Nama Role</label>
                <input type="text" name="name" id="edit-name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <input type="text" name="description" id="edit-description" class="form-control" required>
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
function editModal(id, name, description) {
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-description').value = description;
    document.getElementById('form-edit').action = '<?= base_url('mmo-internship/role/update/') ?>' + id;
    openModal('modal-edit');
}
</script>
<?= $this->endSection() ?>
