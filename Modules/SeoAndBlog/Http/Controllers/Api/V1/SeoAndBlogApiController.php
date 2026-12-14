<?php

namespace Modules\SeoAndBlog\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ModuleManagerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\SeoAndBlog\Models\BlogCategory;
use Modules\SeoAndBlog\Models\BlogPost;
use Modules\SeoAndBlog\Services\SeoAndBlogService;

class SeoAndBlogApiController extends Controller
{
    private function ensureActive(ModuleManagerService $modules): ?JsonResponse
    {
        if (! $modules->isActive(ModuleManagerService::MODULE_SEO_BLOG)) {
            return response()->json([
                'ok' => false,
                'module_active' => false,
                'message' => 'SEO & Blog module is currently disabled or uninstalled.',
            ], 404);
        }

        return null;
    }

    public function index(Request $request, ModuleManagerService $modules, SeoAndBlogService $service): JsonResponse
    {
        if ($resp = $this->ensureActive($modules)) {
            return $resp;
        }

        $categories = BlogCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'name', 'description']);

        $posts = $service->publicPostsPayload(
            $request->string('category')->toString() ?: null,
            $request->string('search')->toString() ?: null,
            (int) $request->integer('limit', 24)
        );

        return response()->json([
            'ok' => true,
            'success' => true,
            'module_active' => true,
            'categories' => $categories,
            'posts' => $posts,
            'data' => [
                'module_active' => true,
                'categories' => $categories,
                'posts' => $posts,
            ],
        ]);
    }

    public function show(string $slug, ModuleManagerService $modules, SeoAndBlogService $service): JsonResponse
    {
        if ($resp = $this->ensureActive($modules)) {
            return $resp;
        }

        $detail = $service->publicPostDetail($slug, true);
        if (! $detail) {
            return response()->json(['ok' => false, 'success' => false, 'message' => 'Blog story not found.'], 404);
        }

        return response()->json([
            'ok' => true,
            'success' => true,
            'post' => $detail,
            'data' => [
                'post' => $detail,
            ],
        ]);
    }

    public function submitComment(Request $request, string $slug, ModuleManagerService $modules, SeoAndBlogService $service): JsonResponse
    {
        if ($resp = $this->ensureActive($modules)) {
            return $resp;
        }

        $post = BlogPost::query()->where('slug', $slug)->where('status', 'published')->first();
        if (! $post || ! $post->allow_comments) {
            return response()->json(['ok' => false, 'success' => false, 'message' => 'Comments are closed for this story.'], 403);
        }

        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'author_email' => ['nullable', 'email', 'max:160'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'comment_body' => ['required', 'string', 'min:3', 'max:1500'],
        ]);

        $comment = $service->submitComment($post, $validated, $request->user());
        $commentPayload = [
            'id' => $comment->id,
            'author_name' => $comment->author_name,
            'rating' => (int) $comment->rating,
            'comment_body' => $comment->comment_body,
            'admin_reply' => $comment->admin_reply,
            'created_human' => 'Just now',
            'status' => $comment->status,
        ];

        return response()->json([
            'ok' => true,
            'success' => true,
            'message' => $comment->status === 'approved'
                ? 'Comment published!'
                : 'Comment submitted for moderation.',
            'comment' => $commentPayload,
            'data' => [
                'comment' => $commentPayload,
            ],
        ], 201);
    }

    public function like(string $slug, ModuleManagerService $modules, SeoAndBlogService $service): JsonResponse
    {
        if ($resp = $this->ensureActive($modules)) {
            return $resp;
        }

        $count = $service->likePost($slug);
        if ($count === null) {
            return response()->json(['ok' => false, 'success' => false, 'message' => 'Blog story not found.'], 404);
        }

        return response()->json([
            'ok' => true,
            'success' => true,
            'likes_count' => $count,
            'data' => [
                'likes_count' => $count,
            ],
        ]);
    }
}
