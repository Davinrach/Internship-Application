<?php
namespace App\Repositories;
use App\Models\MenuGroupModel;
use App\Models\MenuModel;
use App\Models\RoleMenuModel;

class MenuRepository
{
    protected $menuGroupModel;
    protected $menuModel;
    protected $roleMenuModel;

    public function __construct()
    {
        $this->menuGroupModel = new MenuGroupModel();
        $this->menuModel = new MenuModel();
        $this->roleMenuModel = new RoleMenuModel();
    }

    /**
     * Mengambil struktur menu (beserta grupnya) yang boleh diakses oleh Role tertentu
     * Ini digunakan untuk merender Sidebar (Dynamic Menu)
     */
    public function getSidebarMenuByRole($roleId)
    {
        $groups = $this->menuGroupModel->orderBy('order_no', 'ASC')->findAll();
        
        $sidebar = [];
        foreach ($groups as $group) {
            $menus = $this->menuModel->select('menus.*')
                        ->join('role_menus', 'role_menus.menu_id = menus.id')
                        ->where('role_menus.role_id', $roleId)
                        ->where('menus.menu_group_id', $group['id'])
                        ->where('menus.is_active', true)
                        ->orderBy('menus.order_no', 'ASC')
                        ->findAll();
                        
            if (!empty($menus)) {
                $sidebar[] = [
                    'group' => $group,
                    'menus' => $menus
                ];
            }
        }
        
        return $sidebar;
    }
}
