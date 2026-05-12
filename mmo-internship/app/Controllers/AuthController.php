<?php
namespace App\Controllers;
use App\Repositories\UserRepository;

class AuthController extends BaseController
{
    protected $userRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/mmo-internship/dashboard');
        }
        return view('auth/login');
    }

    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userRepo->findByUsername($username);

        // Verifikasi password
        if ($user && password_verify($password, $user['password'])) {
            // Set session
            session()->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'full_name' => $user['full_name'],
                'role_id'   => $user['role_id'],
                'email'     => $user['email'],
                'avatar'    => $user['avatar'] ?? null,
                'isLoggedIn'=> true
            ]);
            return redirect()->to('/mmo-internship/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau Password salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login');
    }
}
