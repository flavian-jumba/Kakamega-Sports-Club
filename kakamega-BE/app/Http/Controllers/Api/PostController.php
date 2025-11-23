<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Post::with('author');

        if ($request->has('published')) {
            $query->whereNotNull('published_at')
                  ->where('published_at', '<=', now());
        }

        if ($request->has('author_id')) {
            $query->where('author_id', $request->author_id);
        }

        $posts = $query->orderBy('published_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author_id' => 'required|exists:users,id',
            'image' => 'nullable|string',
            'tags' => 'nullable|array',
            'published_at' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $post = Post::create($validator->validated());
        $post->load('author');

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data' => $post
        ], 201);
    }

    public function show(Post $post): JsonResponse
    {
        $post->load('author');
        
        return response()->json([
            'success' => true,
            'data' => $post
        ]);
    }

    public function update(Request $request, Post $post): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'author_id' => 'sometimes|exists:users,id',
            'image' => 'nullable|string',
            'tags' => 'nullable|array',
            'published_at' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $post->update($validator->validated());
        $post->load('author');

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
            'data' => $post
        ]);
    }

    public function destroy(Post $post): JsonResponse
    {
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully'
        ]);
    }

    public function publish(Post $post): JsonResponse
    {
        if ($post->published_at) {
            return response()->json([
                'success' => false,
                'message' => 'Post is already published'
            ], 422);
        }

        $post->update(['published_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Post published successfully',
            'data' => $post
        ]);
    }
}
