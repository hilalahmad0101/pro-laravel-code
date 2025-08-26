<?php

namespace App\Services;

use App\DTOs\PostDTO;
use App\Repositories\PostRepository;

class PostService
{

    public function __construct(
        public PostRepository $postRepository
    ) {}

    public function getPosts()
    {
        return $this->postRepository->getPosts();
    }

    public function getPost(int $id)
    {
        return $this->postRepository->getPost($id);
    }

    public function createPost(PostDTO $data)
    {
        return $this->postRepository->createPost($data->toArray());
    }

    public function updatePost(int $id, PostDTO $data)
    {
        return $this->postRepository->updatePost($id, $data->toArray());
    }


    public function deletePost(int $id)
    {
        return $this->postRepository->deletePost($id);
    }
}
