<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title'   => 'Welcome to the Forum',
                'content' => 'This is the first post in the forum.',
                'user_id' => 1, // admin
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title'   => 'Hello World',
                'content' => 'Just saying hello to everyone here.',
                'user_id' => 2, // user1
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('posts')->insertBatch($data);
    }
}
