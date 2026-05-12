<?php

namespace App\Controllers;

use App\Models\MenuGroupModel;

class MenuGroupController extends BaseController
{
    protected $menuGroupModel;

    public function __construct()
    {
        $this->menuGroupModel = new MenuGroupModel();
    }

    public function index()
    {
        // Panggil Dynamic Sidebar
        $menuRepo = new \App\Repositories\MenuRepository();
        $roleId = session()->get('role_id') ?? 1;

        $data = [
            'title'        => 'Manajemen Menu Grup - MagangKu',
            'sidebarMenus' => $menuRepo->getSidebarMenuByRole($roleId),
            'menuGroups'   => $this->menuGroupModel->orderBy('order_no', 'ASC')->findAll(),
        ];

        return view('settings/menu_group/index', $data);
    }

    private function generateUUID() {
        return sprintf( '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ),
            mt_rand( 0, 0x0fff ) | 0x4000, mt_rand( 0, 0x3fff ) | 0x8000,
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff )
        );
    }

    public function store()
    {
        $this->menuGroupModel->insert([
            'id'         => $this->generateUUID(),
            'name'       => $this->request->getPost('name'),
            'order_no'   => $this->request->getPost('order_no') ?: 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        return redirect()->to('/mmo-internship/menu-grup')->with('success', 'Data Menu Grup berhasil ditambahkan');
    }

    public function update($id)
    {
        $this->menuGroupModel->update($id, [
            'name'     => $this->request->getPost('name'),
            'order_no' => $this->request->getPost('order_no') ?: 1,
        ]);
        return redirect()->to('/mmo-internship/menu-grup')->with('success', 'Data Menu Grup berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->menuGroupModel->delete($id);
        return redirect()->to('/mmo-internship/menu-grup')->with('success', 'Data Menu Grup berhasil dihapus');
    }
}
