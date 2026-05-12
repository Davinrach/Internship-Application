<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0; color: var(--text-primary);"><i class="fi fi-rr-shield-check" style="color: var(--accent-color);"></i> Set Hak Akses: <span style="color: var(--success);"><?= esc($role['name']) ?></span></h3>
        <a href="<?= base_url('mmo-internship/role') ?>" class="btn" style="text-decoration: none;"><i class="fi fi-rr-arrow-left"></i> Kembali</a>
    </div>

    <form action="<?= base_url('mmo-internship/role/save-permission/'.$role['id']) ?>" method="post">
        <?php foreach($menuGroups as $group): ?>
        <div style="margin-bottom: 30px; background: rgba(0,0,0,0.05); padding: 20px; border-radius: 16px; border: 1px solid var(--border-color);">
            <h4 style="border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-top: 0; margin-bottom: 20px; color: var(--text-primary); font-size: 1.1rem;">
                <i class="fi fi-rr-folder" style="color: var(--accent-color); margin-right: 8px;"></i> <?= esc($group['name']) ?>
            </h4>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px;">
                <?php foreach($group['menus'] as $menu): ?>
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 15px 20px; background: var(--bg-card); border-radius: 12px; border: 1px solid var(--border-color); transition: all 0.2s; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                    <input type="checkbox" name="menu_id[]" value="<?= $menu['id'] ?>" <?= in_array($menu['id'], $assignedMenuIds) ? 'checked' : '' ?> style="width: 20px; height: 20px; accent-color: var(--accent-color); cursor: pointer;">
                    <span style="font-weight: 500; display: flex; align-items: center;"><i class="<?= esc($menu['icon']) ?>" style="margin-right: 10px; color: var(--text-secondary); font-size: 1.1rem;"></i> <?= esc($menu['title']) ?></span>
                </label>
                <?php endforeach; ?>
                
                <?php if(empty($group['menus'])): ?>
                    <div style="color: var(--text-secondary); font-size: 0.95rem; padding: 10px; font-style: italic;">Belum ada menu di grup ini.</div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <div style="margin-top: 40px; text-align: right; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <button type="submit" class="btn btn-primary" style="padding: 14px 35px; font-size: 1.05rem;"><i class="fi fi-rr-disk"></i> Simpan Hak Akses</button>
        </div>
    </form>
</div>

<style>
/* Efek hover untuk checkbox card */
label:hover {
    border-color: var(--accent-color) !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(99, 102, 241, 0.1) !important;
}
</style>
<?= $this->endSection() ?>
