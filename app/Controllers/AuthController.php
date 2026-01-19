<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session   = session();
    }

    // GET /login
    public function login()
    {
        return view('auth/login');
    }

    // POST /login
    public function loginPost()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Invalid credentials');
        }

        $this->session->set([
            'user_id'  => $user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
            'logged_in'=> true,
        ]);

        return redirect()->to('/forum');
    }

    // GET /register
    public function register()
    {
        return view('auth/register');
    }

    // POST /register
    public function registerPost()
    {
        $data = $this->request->getPost();

        if (!isset($data['username'], $data['email'], $data['password'])) {
            return redirect()->back()->with('error', 'Missing required fields');
        }

        // email unik
        if ($this->userModel->where('email', $data['email'])->first()) {
            return redirect()->back()->with('error', 'Email already registered');
        }

        $this->userModel->insert([
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role'     => 'user',
        ]);

        return redirect()->to('/login')->with('success', 'Account created, please login');
    }

    // GET /logout
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/login');
    }
}
