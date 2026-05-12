<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\MenuModel;
use App\Models\RoleMenuModel;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $roleId = session()->get('role_id');
        if (!$roleId) {
            return redirect()->to('/auth/login');
        }

        // Ambil path lengkap dari URL
        $path = $request->getUri()->getPath(); // contoh: mmo-internship/dashboard
        
        // Ijinkan akses root '/' atau jika mengandung auth/login
        if (empty($path) || $path == '/' || strpos($path, 'auth') !== false) {
            return;
        }

        $menuModel = new MenuModel();
        $roleMenuModel = new RoleMenuModel();

        // Cari data menu berdasarkan URL (gunakan like agar lebih fleksibel)
        $menu = $menuModel->like('url', $path, 'both')->first();
        
        if ($menu) {
            // Cek apakah ada record di role_menus yang cocok
            $hasAccess = $roleMenuModel->where('role_id', $roleId)
                                       ->where('menu_id', $menu['id'])
                                       ->first();
                                       
            if (!$hasAccess) {
                // Jika tidak punya akses, tendang kembali ke dashboard
                return redirect()->to('/mmo-internship/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kosongkan
    }
}
