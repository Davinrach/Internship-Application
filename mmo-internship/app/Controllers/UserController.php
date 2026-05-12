<?php

namespace App\Controllers;

use App\Repositories\UserRepository;

class UserController extends BaseController
{
    protected $userRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository();
    }

    public function index()
    {
        $menuRepo = new \App\Repositories\MenuRepository();
        $roleModel = new \App\Models\RoleModel();
        $roleId = session()->get('role_id') ?? 1;

        $data = [
            'title'        => 'Manajemen User - MagangKu',
            'sidebarMenus' => $menuRepo->getSidebarMenuByRole($roleId),
            'users'        => $this->userRepo->findAll(),
            'roles'        => $roleModel->findAll(),
        ];

        return view('settings/user/index', $data);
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
        $this->userRepo->create([
            'id' => $this->generateUUID(),
            'role_id' => $this->request->getPost('role_id'),
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
        ]);
        return redirect()->to('/mmo-internship/user')->with('success', 'Data User berhasil ditambahkan');
    }

    public function update($id)
    {
        $data = [
            'role_id' => $this->request->getPost('role_id'),
            'username' => $this->request->getPost('username'),
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
        ];
        
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password;
        }

        $this->userRepo->update($id, $data);
        return redirect()->to('/mmo-internship/user')->with('success', 'Data User berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->userRepo->delete($id);
        return redirect()->to('/mmo-internship/user')->with('success', 'Data User berhasil dihapus');
    }
}
