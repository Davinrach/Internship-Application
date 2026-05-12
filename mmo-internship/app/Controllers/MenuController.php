<?php

namespace App\Controllers;

use App\Repositories\MenuRepository;
use App\Models\MenuModel;
use App\Models\MenuGroupModel;

class MenuController extends BaseController
{
    protected $menuRepo;
    protected $menuModel;
    protected $menuGroupModel;

    public function __construct()
    {
        $this->menuRepo = new MenuRepository();
        $this->menuModel = new MenuModel();
        $this->menuGroupModel = new MenuGroupModel();
    }

    public function index()
    {
        $roleId = session()->get('role_id') ?? 1;

        $menus = $this->menuModel->select('menus.*, menu_groups.name as group_name')
                                 ->join('menu_groups', 'menu_groups.id = menus.menu_group_id', 'left')
                                 ->orderBy('menu_groups.order_no', 'ASC')
                                 ->orderBy('menus.order_no', 'ASC')
                                 ->findAll();

        $data = [
            'title'        => 'Daftar Menu Utama Navbar',
            'sidebarMenus' => $this->menuRepo->getSidebarMenuByRole($roleId),
            'menus'        => $menus,
            'menuGroups'   => $this->menuGroupModel->orderBy('order_no', 'ASC')->findAll(),
        ];

        return view('settings/menu/index', $data);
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
        $this->menuModel->insert([
            'id'            => $this->generateUUID(),
            'menu_group_id' => $this->request->getPost('menu_group_id'),
            'title'         => $this->request->getPost('title'),
            'url'           => $this->request->getPost('url'),
            'icon'          => $this->request->getPost('icon') ?: null,
            'order_no'      => $this->request->getPost('order_no') ?: 1,
            'is_active'     => true,
            'created_at'    => date('Y-m-d H:i:s')
        ]);
        return redirect()->to('/mmo-internship/menu')->with('success', 'Data Menu berhasil ditambahkan');
    }

    public function update($id)
    {
        $this->menuModel->update($id, [
            'menu_group_id' => $this->request->getPost('menu_group_id'),
            'title'         => $this->request->getPost('title'),
            'url'           => $this->request->getPost('url'),
            'icon'          => $this->request->getPost('icon') ?: null,
            'order_no'      => $this->request->getPost('order_no') ?: 1,
        ]);
        return redirect()->to('/mmo-internship/menu')->with('success', 'Data Menu berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->menuModel->delete($id);
        return redirect()->to('/mmo-internship/menu')->with('success', 'Data Menu berhasil dihapus');
    }

    // Mengembalikan data JSON untuk Sidebar sesuai format backend-aire
    public function getSidebar()
    {
        // Ambil role_id dari session (jika menggunakan token JWT, bisa diambil dari token)
        $roleId = session()->get('role_id') ?? 1;
        
        // Menggunakan Repository yang sudah kita buat sebelumnya
        $sidebarData = $this->menuRepo->getSidebarMenuByRole($roleId);

        $formattedData = [];
        foreach ($sidebarData as $group) {
            $groupData = $group['group'];
            $formattedGroup = [
                'id_menu_group' => $groupData['id'],
                'name'          => $groupData['name'],
                'icon'          => $groupData['icon'] ?? 'folder',
                'created_at'    => $groupData['created_at'] ?? date('Y-m-d H:i:s'),
                'updated_at'    => $groupData['updated_at'] ?? date('Y-m-d H:i:s'),
                'sort'          => (string) $groupData['order_no'],
                'menus'         => []
            ];

            foreach ($group['menus'] as $menu) {
                $formattedGroup['menus'][] = [
                    'id_menu'       => $menu['id'],
                    'name'          => $menu['title'],
                    'icon'          => $menu['icon'] ?? 'fi fi-rr-apps',
                    'url'           => $menu['url'],
                    'id_menu_group' => $menu['menu_group_id'],
                    'created_at'    => $menu['created_at'] ?? date('Y-m-d H:i:s'),
                    'updated_at'    => $menu['updated_at'] ?? date('Y-m-d H:i:s'),
                    'sort'          => (string) $menu['order_no'],
                    'is_crud'       => "1"
                ];
            }

            $formattedData[] = $formattedGroup;
        }

        return $this->response->setJSON([
            'status' => 200,
            'data'   => $formattedData
        ]);
    }
}
