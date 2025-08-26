<?php

namespace App\Http\Controllers;

use App\DTOs\PostDTO;
use App\Http\Requests\PostCreateRequest;
use App\Http\Resources\PostResource;
use App\Services\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(
        public PostService $postService
    ) {}


    public function list()
    {
        try {
            $posts = $this->postService->getPosts();
            return PostResource::collection($posts);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    // create a post using dto
    public function store(PostCreateRequest $request)
    {
        try {
            $postDto = PostDTO::fromArray($request->validated());
            $post = $this->postService->createPost($postDto);
            return new PostResource($post);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    // get a single post
    public function show($id)
    {
        try {
            $post = $this->postService->getPost($id);
            return new PostResource($post);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    // update post
    public function update(PostCreateRequest $request, $id)
    {
        try {
            $postDto = PostDTO::fromArray($request->validated());
            $post = $this->postService->updatePost($id, $postDto);
            return new PostResource($post);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }


    // delete post
    public function destroy($id)
    {
        try {
            $this->postService->deletePost($id);
            return response()->json([
                'success' => true,
                'message' => 'Post deleted successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
