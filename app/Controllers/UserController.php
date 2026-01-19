<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // GET /user
    public function index()
    {
        $users = $this->userModel
            ->select('id, username, email, role, created_at')
            ->findAll();

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Fetched all users',
            'data' => $users
        ]);
    }

    // GET /user/{id}
    public function show($id)
    {
        $user = $this->userModel
            ->select('id, username, email, role, created_at')
            ->find($id);

        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 404,
                'message' => 'User not found'
            ]);
        }

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Fetched user by id',
            'data' => $user
        ]);
    }

    // POST /user
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!isset($data['username'], $data['email'], $data['password'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 400,
                'message' => 'Missing required fields'
            ]);
        }

        $id = $this->userModel->insert([
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role'     => 'user'
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status' => 201,
            'message' => 'User successfully created',
            'data' => $this->userModel
                ->select('id, username, email, role')
                ->find($id)
        ]);
    }
}
