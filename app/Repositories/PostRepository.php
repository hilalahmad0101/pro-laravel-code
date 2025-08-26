<?php

namespace App\Repositories;

use App\Models\Post;

class PostRepository
{

    public function getPosts($data = [], $perPage = 10)
    {
        return Post::latest()->paginate($perPage);
    }

    public function getPost($id)
    {
        return Post::findOrFail($id);
    }

    public function createPost($data)
    {
        return Post::create($data);
    }

    public function updatePost($id, $data)
    {
        $post = Post::findOrFail($id);
        $post->update($data);
        return $post;
    }

    public function deletePost($id)
    {
        return Post::destroy($id);
    }
}
