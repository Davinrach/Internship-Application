<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        $data = [
            'title'        => 'Profil Saya',
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole(session()->get('role_id') ?? 1),
            'user'         => $user
        ];

        return view('profile/index', $data);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        $rules = [
            'full_name' => 'required',
            'email'     => 'required|valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Periksa kembali input Anda.');
        }

        $data = [
            'full_name'     => $this->request->getPost('full_name'),
            'email'         => $this->request->getPost('email'),
            'phone_number'  => $this->request->getPost('phone_number'),
        ];

        // Specific fields based on role
        if ($user['role_id'] == 3) {
            $data['school_origin'] = $this->request->getPost('school_origin');
        } else {
            $data['position'] = $this->request->getPost('position');
        }

        // Handle Avatar Upload
        $avatar = $this->request->getFile('avatar');
        if ($avatar && $avatar->isValid() && !$avatar->hasMoved()) {
            $newName = $avatar->getRandomName();
            $avatar->move(FCPATH . 'uploads/avatars', $newName);
            
            // Delete old avatar if exists
            if (!empty($user['avatar']) && file_exists(FCPATH . 'uploads/avatars/' . $user['avatar'])) {
                unlink(FCPATH . 'uploads/avatars/' . $user['avatar']);
            }
            
            $data['avatar'] = $newName;
        }

        $this->userModel->update($userId, $data);

        // Update session data
        session()->set([
            'full_name' => $data['full_name'],
            'email'     => $data['email'],
            'avatar'    => isset($data['avatar']) ? $data['avatar'] : $user['avatar']
        ]);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword()
    {
        $userId = session()->get('user_id');
        
        $rules = [
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Password gagal diubah. Pastikan panjang minimal 6 karakter dan konfirmasi sesuai.');
        }

        $newPassword = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        $this->userModel->update($userId, ['password' => $newPassword]);

        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }
}
