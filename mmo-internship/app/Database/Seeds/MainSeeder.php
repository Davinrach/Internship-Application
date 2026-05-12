<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    private function generateUUID() {
        return sprintf( '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ),
            mt_rand( 0, 0xffff ),
            mt_rand( 0, 0x0fff ) | 0x4000,
            mt_rand( 0, 0x3fff ) | 0x8000,
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff )
        );
    }

    public function run()
    {
        // 1. Tambah Data Roles
        $roles = [
            ['name' => 'Admin', 'description' => 'Administrator Sistem'],
            ['name' => 'Pembimbing', 'description' => 'Pembimbing Magang'],
            ['name' => 'Peserta Magang', 'description' => 'Peserta Magang'],
        ];
        $this->db->table('roles')->insertBatch($roles);

        // 2. Tambah Data User (Admin)
        $adminId = $this->generateUUID();
        $this->db->table('users')->insert([
            'id'         => $adminId,
            'role_id'    => 1, 
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'full_name'  => 'Admin MagangKu',
            'email'      => 'admin@magangku.com',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // 3. Tambah Data Menu Groups
        $groupUtamaId   = $this->generateUUID();
        $groupLainnyaId = $this->generateUUID();
        $groupSettingId = $this->generateUUID();
        
        $menuGroups = [
            ['id' => $groupUtamaId, 'name' => 'Menu Utama', 'icon' => null, 'order_no' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => $groupSettingId, 'name' => 'Setting', 'icon' => null, 'order_no' => 2, 'created_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('menu_groups')->insertBatch($menuGroups);

        // 4. Tambah Data Menus
        $menus = [
            // --- MENU UTAMA ---
            ['id' => $this->generateUUID(), 'menu_group_id' => $groupUtamaId, 'title' => 'Dashboard', 'url' => 'mmo-internship/dashboard', 'icon' => 'fi fi-rr-apps', 'order_no' => 1, 'is_active' => true, 'created_at' => date('Y-m-d H:i:s')],
            
            // --- SETTING ---
            ['id' => $this->generateUUID(), 'menu_group_id' => $groupSettingId, 'title' => 'Role', 'url' => 'mmo-internship/role', 'icon' => 'fi fi-rr-key', 'order_no' => 1, 'is_active' => true, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => $this->generateUUID(), 'menu_group_id' => $groupSettingId, 'title' => 'User', 'url' => 'mmo-internship/user', 'icon' => 'fi fi-rr-user-add', 'order_no' => 2, 'is_active' => true, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => $this->generateUUID(), 'menu_group_id' => $groupSettingId, 'title' => 'Menu Grup', 'url' => 'mmo-internship/menu-grup', 'icon' => 'fi fi-rr-folder', 'order_no' => 3, 'is_active' => true, 'created_at' => date('Y-m-d H:i:s')],
            ['id' => $this->generateUUID(), 'menu_group_id' => $groupSettingId, 'title' => 'Menu', 'url' => 'mmo-internship/menu', 'icon' => 'fi fi-rr-menu-burger', 'order_no' => 4, 'is_active' => true, 'created_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('menus')->insertBatch($menus);

        // 5. Berikan Hak Akses Menu ke Admin
        $roleMenus = [];
        foreach ($menus as $menu) {
            $roleMenus[] = [
                'role_id'    => 1,
                'menu_id'    => $menu['id'],
                'created_at' => date('Y-m-d H:i:s'),
            ];
        }
        $this->db->table('role_menus')->insertBatch($roleMenus);
    }
}
