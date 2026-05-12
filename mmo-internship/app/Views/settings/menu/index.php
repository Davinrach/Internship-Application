<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Header with Title and Breadcrumb -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="margin: 0; color: var(--text-primary); font-size: 1.5rem; font-weight: 700;">Daftar Menu Utama Navbar</h2>
    <div style="font-size: 0.85rem; color: var(--text-secondary);">
        <span>Home</span> <i class="fi fi-rr-angle-small-right" style="margin: 0 5px;"></i> 
        <span style="color: var(--text-primary); font-weight: 500;">Daftar Menu Utama Navbar</span>
    </div>
</div>

<div class="card" style="border-radius: 12px; border: 1px solid var(--border-color); padding: 0; overflow: hidden; background: var(--bg-card);">
    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: rgba(16,185,129,0.3); margin: 20px;"><i class="fi fi-rr-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <!-- Card Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 25px 30px; border-bottom: 1px solid var(--border-color);">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div style="color: var(--accent-color); font-size: 1.5rem; display: flex;"><i class="fi fi-rr-layer-group"></i></div>
            <h3 style="margin: 0; color: var(--text-primary); font-size: 1.2rem; font-weight: 600;">Daftar Menu Utama</h3>
        </div>
        <button class="btn btn-primary" onclick="openModal('modal-add')" style="border-radius: 8px; font-weight: 500; padding: 10px 20px;"><i class="fi fi-rr-plus"></i> Tambah Menu</button>
    </div>

    <!-- Table -->
    <div style="overflow-x: auto; padding: 20px 30px 30px 30px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; color: var(--text-primary);">
            <thead>
                <tr>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center; width: 80px;">Urutan</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500;">Label</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500;">URL</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Grup Menu</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center;">Icon</th>
                    <th style="padding: 15px; color: var(--text-secondary); font-weight: 500; text-align: center; width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($menus as $menu): ?>
                <tr>
                    <td style="padding: 20px 15px; text-align: center; font-weight: 500;"><?= esc($menu['order_no']) ?></td>
                    <td style="padding: 20px 15px; font-weight: 600;"><?= esc($menu['title']) ?></td>
                    <td style="padding: 20px 15px; color: var(--text-secondary);"><?= esc($menu['url']) ?></td>
                    <td style="padding: 20px 15px; text-align: center;">
                        <span style="padding: 6px 16px; background: rgba(99, 102, 241, 0.05); border: 1px solid rgba(99, 102, 241, 0.2); color: var(--accent-color); border-radius: 20px; font-size: 0.85rem; font-weight: 500;">
                            <?= esc($menu['group_name'] ?? 'Tanpa Grup') ?>
                        </span>
                    </td>
                    <td style="padding: 20px 15px; text-align: center; font-size: 1.2rem; color: var(--text-secondary);">
                        <?php if(!empty($menu['icon'])): ?>
                            <i class="<?= esc($menu['icon']) ?>"></i>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td style="padding: 20px 15px; text-align: center;">
                        <div style="display: flex; gap: 15px; justify-content: center; align-items: center;">
                            <button onclick="editModal('<?= $menu['id'] ?>', '<?= esc($menu['title']) ?>', '<?= esc($menu['url']) ?>', '<?= esc($menu['icon']) ?>', '<?= esc($menu['order_no']) ?>', '<?= $menu['menu_group_id'] ?>')" style="background: transparent; border: none; color: #f97316; cursor: pointer; font-size: 1.1rem; padding: 0; transition: transform 0.2s;"><i class="fi fi-rr-pencil"></i></button>
                            
                            <form action="<?= base_url('mmo-internship/menu/delete/'.$menu['id']) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus menu ini?')" style="margin: 0; padding: 0;">
                                <button type="submit" style="background: transparent; border: none; color: #ef4444; cursor: pointer; font-size: 1.1rem; padding: 0; transition: transform 0.2s;"><i class="fi fi-rr-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($menus)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                        <i class="fi fi-rr-box-open" style="font-size: 2.5rem; display: block; margin-bottom: 15px; color: var(--border-color);"></i>
                        Belum ada data Menu.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Styles (Reused & Adjusted) -->
<style>
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center; backdrop-filter: blur(5px); }
.modal-content { background-color: var(--bg-card); padding: 30px; border-radius: 16px; width: 450px; border: 1px solid var(--border-color); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
table tbody tr:hover { background-color: rgba(0,0,0,0.02); }
</style>

<!-- Modal Add -->
<div id="modal-add" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0; font-weight: 600; margin-bottom: 20px;">Tambah Menu Baru</h3>
        <form action="<?= base_url('mmo-internship/menu/store') ?>" method="post">
            <div class="form-group">
                <label style="font-weight: 500; font-size: 0.9rem;">Grup Menu</label>
                <select name="menu_group_id" class="form-control" required style="cursor: pointer;">
                    <option value="">-- Pilih Grup Menu --</option>
                    <?php foreach($menuGroups as $group): ?>
                        <option value="<?= $group['id'] ?>"><?= esc($group['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label style="font-weight: 500; font-size: 0.9rem;">Label / Judul Menu</label>
                <input type="text" name="title" class="form-control" required placeholder="Contoh: Dashboard">
            </div>
            <div class="form-group">
                <label style="font-weight: 500; font-size: 0.9rem;">URL</label>
                <input type="text" name="url" class="form-control" required placeholder="Contoh: /mmo-internship/dashboard">
            </div>
            <div class="form-group">
                <label style="display: flex; justify-content: space-between; align-items: center; font-weight: 500; font-size: 0.9rem;">
                    Icon (Optional)
                    <a href="https://www.flaticon.com/icon-fonts-most-downloaded" target="_blank" style="font-size: 0.8rem; color: var(--accent-color); text-decoration: none; padding: 3px 10px; background: rgba(99, 102, 241, 0.1); border-radius: 6px;"><i class="fi fi-rr-search"></i> Cari Icon</a>
                </label>
                <input type="text" name="icon" class="form-control" placeholder="Contoh: fi fi-rr-apps">
            </div>
            <div class="form-group">
                <label style="font-weight: 500; font-size: 0.9rem;">No. Urut</label>
                <input type="number" name="order_no" class="form-control" required value="1">
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 25px;">
                <button type="button" class="btn" onclick="closeModal('modal-add')" style="padding: 10px 20px; font-weight: 500;">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-weight: 500; border-radius: 8px;">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modal-edit" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0; font-weight: 600; margin-bottom: 20px;">Edit Menu</h3>
        <form id="form-edit" method="post">
            <div class="form-group">
                <label style="font-weight: 500; font-size: 0.9rem;">Grup Menu</label>
                <select name="menu_group_id" id="edit-group" class="form-control" required style="cursor: pointer;">
                    <option value="">-- Pilih Grup Menu --</option>
                    <?php foreach($menuGroups as $group): ?>
                        <option value="<?= $group['id'] ?>"><?= esc($group['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label style="font-weight: 500; font-size: 0.9rem;">Label / Judul Menu</label>
                <input type="text" name="title" id="edit-title" class="form-control" required>
            </div>
            <div class="form-group">
                <label style="font-weight: 500; font-size: 0.9rem;">URL</label>
                <input type="text" name="url" id="edit-url" class="form-control" required>
            </div>
            <div class="form-group">
                <label style="display: flex; justify-content: space-between; align-items: center; font-weight: 500; font-size: 0.9rem;">
                    Icon (Optional)
                    <a href="https://www.flaticon.com/icon-fonts-most-downloaded" target="_blank" style="font-size: 0.8rem; color: var(--accent-color); text-decoration: none; padding: 3px 10px; background: rgba(99, 102, 241, 0.1); border-radius: 6px;"><i class="fi fi-rr-search"></i> Cari Icon</a>
                </label>
                <input type="text" name="icon" id="edit-icon" class="form-control">
            </div>
            <div class="form-group">
                <label style="font-weight: 500; font-size: 0.9rem;">No. Urut</label>
                <input type="number" name="order_no" id="edit-order" class="form-control" required>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 25px;">
                <button type="button" class="btn" onclick="closeModal('modal-edit')" style="padding: 10px 20px; font-weight: 500;">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-weight: 500; border-radius: 8px;">Update Menu</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editModal(id, title, url, icon, order_no, group_id) {
    document.getElementById('edit-title').value = title;
    document.getElementById('edit-url').value = url;
    document.getElementById('edit-icon').value = icon;
    document.getElementById('edit-order').value = order_no;
    document.getElementById('edit-group').value = group_id;
    document.getElementById('form-edit').action = '<?= base_url('mmo-internship/menu/update/') ?>' + id;
    openModal('modal-edit');
}
</script>
<?= $this->endSection() ?>
