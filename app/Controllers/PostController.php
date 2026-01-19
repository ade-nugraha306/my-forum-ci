<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\UserModel;

class PostController extends BaseController
{
    protected $postModel;
    protected $userModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->userModel = new UserModel();
    }

    // GET /post
    public function index()
    {
        $posts = $this->postModel
            ->select('posts.*, users.email')
            ->join('users', 'users.id = posts.user_id')
            ->findAll();

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Fetched all posts',
            'data' => $posts
        ]);
    }

    // GET /post/{id}
    public function show($id)
    {
        $post = $this->postModel
            ->select('posts.*, users.email')
            ->join('users', 'users.id = posts.user_id')
            ->find($id);

        if (!$post) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 404,
                'message' => 'Post not found'
            ]);
        }

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Fetched post by id',
            'data' => $post
        ]);
    }

    // POST /post
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!isset($data['title'], $data['content'], $data['user_id'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 400,
                'message' => 'Missing required fields'
            ]);
        }

        // pastikan user ada
        if (!$this->userModel->find($data['user_id'])) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 404,
                'message' => 'User not found'
            ]);
        }

        $id = $this->postModel->insert([
            'title'   => $data['title'],
            'content' => $data['content'],
            'user_id' => $data['user_id']
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status' => 201,
            'message' => 'Post successfully created',
            'data' => $this->postModel->find($id)
        ]);
    }
}
