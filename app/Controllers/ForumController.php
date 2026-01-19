<?php

namespace App\Controllers;

use App\Models\PostModel;

class ForumController extends BaseController
{
    public function index()
    {
        $postModel = new PostModel();

        $posts = $postModel
            ->select('posts.*, users.username')
            ->join('users', 'users.id = posts.user_id')
            ->orderBy('posts.created_at', 'DESC')
            ->paginate(5); 

        $pager = $postModel->pager;

        return view('forum/index', [
            'posts' => $posts,
            'pager' => $pager,
        ]);
    }

    public function show($id)
    {
        $postModel = new PostModel();

        $post = $postModel
            ->select('posts.*, users.email, users.username')
            ->join('users', 'users.id = posts.user_id')
            ->where('posts.id', $id)
            ->first();

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Post not found'
            );
        }

        return view('forum/post', [
            'post' => $post
        ]);
    }

    public function create()
    {
        return view('forum/create');
    }

    public function store()
    {

        $data = $this->request->getPost();

        if (empty($data['title']) || empty($data['content'])) {
            return redirect()->back()->with('error', 'All fields are required');
        }

        $postModel = new PostModel();

        $postModel->insert([
            'title'   => $data['title'],
            'content' => $data['content'],
            'user_id' => session()->get('user_id'),
        ]);

        return redirect()->to('/forum');
    }
    public function edit($id)
    {
        $postModel = new PostModel();
        $post = $postModel->find($id);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Post not found'
            );
        }

        return view('forum/edit', [
            'post' => $post
        ]);
    }

    public function update($id)
    {
        $data = $this->request->getPost();

        if (empty($data['title']) || empty($data['content'])) {
            return redirect()->back()->with('error', 'All fields are required');
        }

        $postModel = new PostModel();
        $postModel->update($id, [
            'title'   => $data['title'],
            'content' => $data['content'],
        ]);

        return redirect()->to('/forum/post/' . $id);
    }

    public function delete($id)
    {
        $postModel = new PostModel();
        $postModel->delete($id);

        return redirect()->to('/forum');
    }
    public function restore($id)
    {
        $postModel = new PostModel();

        // ambil termasuk yang terhapus
        $post = $postModel->withDeleted()->find($id);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Post not found'
            );
        }

        $postModel->update($id, [
            'deleted_at' => null
        ]);

        return redirect()->to('/forum')->with('success', 'Post restored');
    }
}
