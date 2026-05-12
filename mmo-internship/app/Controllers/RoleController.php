<?php

namespace App\Controllers;

use App\Models\RoleModel;

class RoleController extends BaseController
{
    protected $roleModel;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
    }

    public function index()
    {
        $menuRepo = new \App\Repositories\MenuRepository();
        $roleId = session()->get('role_id') ?? 1;

        $data = [
            'title'        => 'Manajemen Role - MagangKu',
            'sidebarMenus' => $menuRepo->getSidebarMenuByRole($roleId),
            'roles'        => $this->roleModel->findAll(),
        ];

        return view('settings/role/index', $data);
    }

    public function store()
    {
        $this->roleModel->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);
        return redirect()->to('/mmo-internship/role')->with('success', 'Data Role berhasil ditambahkan');
    }

    public function update($id)
    {
        $this->roleModel->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);
        return redirect()->to('/mmo-internship/role')->with('success', 'Data Role berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->roleModel->delete($id);
        return redirect()->to('/mmo-internship/role')->with('success', 'Data Role berhasil dihapus');
    }

    public function permission($id)
    {
        $menuRepo = new \App\Repositories\MenuRepository();
        $menuGroupModel = new \App\Models\MenuGroupModel();
        $menuModel = new \App\Models\MenuModel();
        $roleMenuModel = new \App\Models\RoleMenuModel();
        
        $roleIdSession = session()->get('role_id') ?? 1;

        $role = $this->roleModel->find($id);
        if (!$role) return redirect()->back()->with('error', 'Role tidak ditemukan');

        // Ambil semua menu groups beserta menunya
        $menuGroups = $menuGroupModel->orderBy('order_no', 'ASC')->findAll();
        foreach ($menuGroups as &$group) {
            $group['menus'] = $menuModel->where('menu_group_id', $group['id'])
                                        ->orderBy('order_no', 'ASC')
                                        ->findAll();
        }

        // Ambil menu_id yang sudah diassign ke role ini
        $roleMenus = $roleMenuModel->where('role_id', $id)->findAll();
        $assignedMenuIds = array_column($roleMenus, 'menu_id');

        $data = [
            'title'        => 'Set Hak Akses: ' . $role['name'] . ' - MagangKu',
            'sidebarMenus' => $menuRepo->getSidebarMenuByRole($roleIdSession),
            'role'         => $role,
            'menuGroups'   => $menuGroups,
            'assignedMenuIds' => $assignedMenuIds
        ];

        return view('settings/role/permission', $data);
    }

    public function savePermission($id)
    {
        $roleMenuModel = new \App\Models\RoleMenuModel();
        
        // Hapus semua permission lama untuk role ini
        $roleMenuModel->where('role_id', $id)->delete();

        // Ambil menu_ids dari form checkbox
        $menuIds = $this->request->getPost('menu_id');
        
        if (!empty($menuIds) && is_array($menuIds)) {
            $dataInsert = [];
            foreach ($menuIds as $menuId) {
                $dataInsert[] = [
                    'role_id' => $id,
                    'menu_id' => $menuId,
                    'created_at' => date('Y-m-d H:i:s')
                ];
            }
            $roleMenuModel->insertBatch($dataInsert);
        }

        return redirect()->to('/mmo-internship/role')->with('success', 'Hak Akses Role berhasil diperbarui');
    }
}
