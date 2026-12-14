<?php

namespace Modules\SeoAndBlog\Livewire\PublicSite;

use App\Services\ModuleManagerService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\SeoAndBlog\Models\BlogPost;
use Modules\SeoAndBlog\Services\SeoAndBlogService;

#[Layout('layouts.public')]
class BlogShowPage extends Component
{
    public string $slug = '';

    public string $commentName = '';

    public string $commentEmail = '';

    public int $commentRating = 5;

    public string $commentBody = '';

    public ?string $commentFeedback = null;

    public bool $liked = false;

    public function mount(string $slug, ModuleManagerService $modules): void
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_SEO_BLOG), 404);
        $this->slug = $slug;

        $post = BlogPost::query()->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $post->increment('views_count');

        if (auth()->check()) {
            $this->commentName = (string) auth()->user()->name;
            $this->commentEmail = (string) auth()->user()->email;
        }
    }

    public function toggleLike(SeoAndBlogService $service): void
    {
        if ($this->liked) {
            return;
        }
        $service->likePost($this->slug);
        $this->liked = true;
    }

    public function postComment(SeoAndBlogService $service): void
    {
        $this->validate([
            'commentName' => ['required', 'string', 'max:120'],
            'commentEmail' => ['nullable', 'email', 'max:160'],
            'commentRating' => ['required', 'integer', 'min:1', 'max:5'],
            'commentBody' => ['required', 'string', 'min:5', 'max:1500'],
        ]);

        $post = BlogPost::query()->where('slug', $this->slug)->where('status', 'published')->firstOrFail();
        abort_unless($post->allow_comments, 403);

        $comment = $service->submitComment($post, [
            'author_name' => $this->commentName,
            'author_email' => $this->commentEmail,
            'rating' => $this->commentRating,
            'comment_body' => $this->commentBody,
        ], auth()->user());

        $this->commentBody = '';
        $this->commentFeedback = $comment->status === 'approved'
            ? 'Thank you! Your comment is now live on the article and mobile app.'
            : 'Thank you! Your comment has been submitted for editorial review.';
    }

    public function render(SeoAndBlogService $service, ModuleManagerService $modules)
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_SEO_BLOG), 404);
        $post = $service->publicPostDetail($this->slug, false);
        abort_unless($post !== null, 404);

        return view('seo-blog::public.blog-show', [
            'post' => $post,
        ])->title($post['meta_title']);
    }
}
