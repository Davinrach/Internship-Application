<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3);"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0; color: var(--text-primary);"><i class="fi fi-rr-folder" style="color: var(--accent-color);"></i> Manajemen Menu Grup</h3>
        <button class="btn btn-primary" onclick="openModal('modal-add')"><i class="fi fi-rr-plus"></i> Tambah Grup</button>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-primary);">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color);">
                    <th style="padding: 15px; color: var(--text-secondary); width: 100px;">No. Urut</th>
                    <th style="padding: 15px; color: var(--text-secondary);">Nama Grup</th>
                    <th style="padding: 15px; color: var(--text-secondary); width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($menuGroups as $group): ?>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; text-align: center; font-weight: bold;"><?= esc($group['order_no']) ?></td>
                    <td style="padding: 15px; font-weight: 500; font-size: 1.05rem;"><?= esc($group['name']) ?></td>
                    <td style="padding: 15px; text-align: center; display: flex; gap: 10px; justify-content: center;">
                        <button class="btn" onclick="editModal('<?= $group['id'] ?>', '<?= esc($group['name']) ?>', '<?= esc($group['order_no']) ?>')" style="padding: 8px 12px; font-size: 0.8rem; background: rgba(99, 102, 241, 0.15); color: var(--accent-color); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 6px;"><i class="fi fi-rr-edit"></i> Edit</button>
                        <form action="<?= base_url('mmo-internship/menu-grup/delete/'.$group['id']) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus grup ini?')">
                            <button type="submit" class="btn" style="padding: 8px 12px; font-size: 0.8rem; background: rgba(239, 68, 68, 0.15); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 6px;"><i class="fi fi-rr-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($menuGroups)): ?>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 30px; color: var(--text-secondary);">
                        <i class="fi fi-rr-folder" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                        Belum ada data Menu Grup.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Styles -->
<style>
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px); }
.modal-content { background-color: var(--bg-card); padding: 30px; border-radius: 20px; width: 400px; border: 1px solid var(--border-color); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
</style>

<!-- Modal Add -->
<div id="modal-add" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0;">Tambah Menu Grup</h3>
        <form action="<?= base_url('mmo-internship/menu-grup/store') ?>" method="post">
            <div class="form-group">
                <label>Nama Grup</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>No. Urut</label>
                <input type="number" name="order_no" class="form-control" required>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 15px;">
                <button type="button" class="btn" onclick="closeModal('modal-add')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modal-edit" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0;">Edit Menu Grup</h3>
        <form id="form-edit" method="post">
            <div class="form-group">
                <label>Nama Grup</label>
                <input type="text" name="name" id="edit-name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>No. Urut</label>
                <input type="number" name="order_no" id="edit-order" class="form-control" required>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 15px;">
                <button type="button" class="btn" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editModal(id, name, order_no) {
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-order').value = order_no;
    document.getElementById('form-edit').action = '<?= base_url('mmo-internship/menu-grup/update/') ?>' + id;
    openModal('modal-edit');
}
</script>
<?= $this->endSection() ?>
