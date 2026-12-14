<?php

namespace Modules\SeoAndBlog\Livewire\Admin;

use App\Models\Property;
use App\Models\SeoPage;
use App\Models\SeoRedirect;
use App\Services\AuditService;
use App\Services\CmsContentService;
use App\Services\ModuleManagerService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\SeoAndBlog\Models\BlogCategory;
use Modules\SeoAndBlog\Models\BlogComment;
use Modules\SeoAndBlog\Models\BlogPost;
use Modules\SeoAndBlog\Models\SeoKeywordTracker;
use Modules\SeoAndBlog\Models\SeoPageAudit;
use Modules\SeoAndBlog\Services\SeoAndBlogService;

#[Layout('layouts.admin')]
#[Title('SEO & Digital Marketing Command Suite | HCN Control Centre')]
class SeoAndMarketingDashboard extends Component
{
    use WithFileUploads;

    public string $activeTab = 'overview'; // overview | blog | comments | pagespeed | keywords | technical

    // Blog Category quick create
    public string $newCategoryName = '';

    public string $newCategoryDescription = '';

    // Blog Post Editor
    public ?int $editingPostId = null;

    public ?int $postCategoryId = null;

    public ?int $postPropertyId = null;

    public string $postTitle = '';

    public string $postSlug = '';

    public string $postAuthorName = 'HCN Editorial Desk';

    public string $postExcerpt = '';

    public string $postBodyHtml = '';

    public string $postThumbnailImage = '';

    public $postThumbnailUpload = null;

    public string $postFeaturedImage = '/images/hospitality/mukundapur-suite.svg';

    public $postFeaturedUpload = null;

    public string $postFeaturedAlt = '';

    public $inlineImageUpload = null;

    public string $inlineImageUrlInput = '';

    public string $inlineImageCaption = '';

    public string $inlineImageAlt = '';

    public array $postInlineImages = [];

    public $postGalleryUploads = [];

    public array $postExistingGallery = [];

    public string $postTagsCsv = 'Kolkata, Hospitality, Direct Stay';

    public string $postFocusKeyword = '';

    public string $postMetaTitle = '';

    public string $postMetaDescription = '';

    public string $postStatus = 'published';

    public bool $postIsFeatured = true;

    public bool $postAllowComments = true;

    // Comment Reply
    public array $replyDrafts = [];

    // PageSpeed Analyzer
    public string $auditUrlInput = '/';

    public string $auditDevice = 'mobile';

    public ?int $selectedAuditId = null;

    // Keyword Tracker
    public string $newKeyword = '';

    public string $newKeywordTargetUrl = '/';

    public string $newKeywordMarket = 'Kolkata, IN';

    public int $newKeywordVolume = 1200;

    // Technical SEO (SeoPage + Global + Redirects)
    public ?int $editingSeoPageId = null;

    public string $seoMetaTitle = '';

    public string $seoMetaDescription = '';

    public string $seoFocusKeyword = '';

    public string $seoRobots = 'index, follow';

    public array $seoGlobal = [];

    public string $redirectSource = '';

    public string $redirectTarget = '/properties';

    public int $redirectCode = 301;

    public ?string $flashMessage = null;

    public function mount(ModuleManagerService $modules, CmsContentService $cms): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->isAdminOnly() || $user->hasPermission('seo.manage')), 403);
        abort_unless($modules->isActive(ModuleManagerService::MODULE_SEO_BLOG, $user->organization_id), 404);

        $this->seoGlobal = $cms->getSection('seo_global', $user->organization_id);

        $firstCat = BlogCategory::query()->orderBy('sort_order')->first();
        $this->postCategoryId = $firstCat?->id;

        $firstAudit = SeoPageAudit::query()->latest('id')->first();
        $this->selectedAuditId = $firstAudit?->id;

        $firstSeoPage = SeoPage::query()->orderByDesc('sitemap_priority')->first();
        if ($firstSeoPage) {
            $this->selectSeoPage($firstSeoPage->id);
        }
    }

    public function switchTab(string $tab): void
    {
        if (in_array($tab, ['overview', 'blog', 'comments', 'pagespeed', 'keywords', 'technical'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function createCategory(): void
    {
        $this->validate([
            'newCategoryName' => ['required', 'string', 'max:120'],
        ]);

        $user = auth()->user();
        $cat = BlogCategory::query()->create([
            'organization_id' => $user->organization_id,
            'slug' => Str::slug($this->newCategoryName).'-'.strtolower(Str::random(3)),
            'name' => trim($this->newCategoryName),
            'description' => trim($this->newCategoryDescription) ?: null,
            'sort_order' => BlogCategory::query()->count() + 1,
            'is_active' => true,
        ]);

        $this->postCategoryId = $cat->id;
        $this->newCategoryName = '';
        $this->newCategoryDescription = '';
        $this->flashMessage = "Blog category '{$cat->name}' created.";
    }

    public function resetPostEditor(): void
    {
        $this->editingPostId = null;
        $this->postTitle = '';
        $this->postSlug = '';
        $this->postExcerpt = '';
        $this->postBodyHtml = '';
        $this->postThumbnailImage = '';
        $this->postThumbnailUpload = null;
        $this->postFeaturedImage = '/images/hospitality/mukundapur-suite.svg';
        $this->postFeaturedUpload = null;
        $this->postFeaturedAlt = '';
        $this->inlineImageUpload = null;
        $this->inlineImageUrlInput = '';
        $this->inlineImageCaption = '';
        $this->inlineImageAlt = '';
        $this->postInlineImages = [];
        $this->postGalleryUploads = [];
        $this->postExistingGallery = [];
        $this->postTagsCsv = 'Kolkata, Suites, Travel Guide';
        $this->postFocusKeyword = '';
        $this->postMetaTitle = '';
        $this->postMetaDescription = '';
        $this->postStatus = 'published';
        $this->postIsFeatured = true;
        $this->postAllowComments = true;
        $this->dispatch('hcn-editor-load-html', html: '');
    }

    public function editPost(int $postId): void
    {
        $post = BlogPost::query()->findOrFail($postId);
        $this->editingPostId = $post->id;
        $this->postCategoryId = $post->category_id;
        $this->postPropertyId = $post->property_id;
        $this->postTitle = (string) $post->title;
        $this->postSlug = (string) $post->slug;
        $this->postAuthorName = (string) ($post->author_name ?: 'HCN Editorial Desk');
        $this->postExcerpt = (string) ($post->excerpt ?? '');
        $this->postBodyHtml = (string) $post->body_html;
        $this->postThumbnailImage = (string) ($post->thumbnail_image ?? '');
        $this->postThumbnailUpload = null;
        $rawFeat = (string) ($post->featured_image ?: '/images/hospitality/mukundapur-suite.svg');
        $this->postFeaturedImage = $rawFeat === '/images/hospitality/mukundapur-sanctuary.svg'
            ? '/images/hospitality/mukundapur-suite.svg'
            : $rawFeat;
        $this->postFeaturedAlt = (string) ($post->featured_image_alt ?? '');
        $this->postInlineImages = is_array($post->inline_images_json) ? $post->inline_images_json : [];
        $this->postExistingGallery = is_array($post->gallery_images_json) ? $post->gallery_images_json : [];
        $this->postTagsCsv = implode(', ', $post->tags_json ?? []);
        $this->postFocusKeyword = (string) ($post->focus_keyword ?? '');
        $this->postMetaTitle = (string) ($post->meta_title ?? '');
        $this->postMetaDescription = (string) ($post->meta_description ?? '');
        $this->postStatus = (string) $post->status;
        $this->postIsFeatured = (bool) $post->is_featured;
        $this->postAllowComments = (bool) $post->allow_comments;
        $this->activeTab = 'blog';
        $this->dispatch('hcn-editor-load-html', html: $this->postBodyHtml);
    }

    public function insertInlineImageBetweenParagraphs(): void
    {
        $this->validate([
            'inlineImageUpload' => ['nullable', 'image', 'max:4096'],
            'inlineImageUrlInput' => ['nullable', 'string', 'max:255'],
            'inlineImageCaption' => ['nullable', 'string', 'max:220'],
            'inlineImageAlt' => ['nullable', 'string', 'max:180'],
        ]);

        $resolvedUrl = trim($this->inlineImageUrlInput);
        if ($this->inlineImageUpload) {
            $stored = $this->inlineImageUpload->store('blog/inline', 'public');
            $resolvedUrl = '/storage/'.$stored;
        }

        if ($resolvedUrl === '') {
            $this->addError('inlineImageUrlInput', 'Upload an image file or provide an image URL/path to insert into the article.');

            return;
        }

        $alt = e(trim($this->inlineImageAlt) ?: ($this->postTitle !== '' ? $this->postTitle : 'Article editorial photo'));
        $caption = trim($this->inlineImageCaption);
        $captionHtml = $caption !== '' ? '<figcaption>'.e($caption).'</figcaption>' : '';
        $figureHtml = '<figure><img src="'.e($resolvedUrl).'" alt="'.$alt.'" />'.$captionHtml.'</figure>';

        if (! in_array($resolvedUrl, $this->postInlineImages, true)) {
            $this->postInlineImages[] = $resolvedUrl;
        }

        // Also update server-side postBodyHtml immediately (inserting between paragraphs if multiple <p> exist)
        if (str_contains($this->postBodyHtml, '</p>')) {
            $pos = strpos($this->postBodyHtml, '</p>');
            if ($pos !== false) {
                $insertPos = $pos + 4;
                $this->postBodyHtml = substr($this->postBodyHtml, 0, $insertPos)."\n".$figureHtml."\n".substr($this->postBodyHtml, $insertPos);
            }
        } else {
            $this->postBodyHtml = trim($this->postBodyHtml."\n".$figureHtml);
        }

        $this->inlineImageUpload = null;
        $this->inlineImageUrlInput = '';
        $this->inlineImageCaption = '';
        $this->inlineImageAlt = '';

        $this->dispatch('hcn-editor-insert-html', html: $figureHtml, fullHtml: $this->postBodyHtml);
        $this->flashMessage = 'Inline image inserted between article paragraphs — ready on Website & Flutter App.';
    }

    public function savePost(SeoAndBlogService $service, AuditService $audit): void
    {
        $this->validate([
            'postTitle' => ['required', 'string', 'max:220'],
            'postBodyHtml' => ['required', 'string', 'min:15'],
            'postStatus' => ['required', 'in:draft,published,archived'],
            'postThumbnailUpload' => ['nullable', 'image', 'max:4096'],
            'postFeaturedUpload' => ['nullable', 'image', 'max:4096'],
            'postGalleryUploads.*' => ['nullable', 'image', 'max:4096'],
        ]);

        $user = auth()->user();
        $featuredPath = trim($this->postFeaturedImage);
        if ($this->postFeaturedUpload) {
            $stored = $this->postFeaturedUpload->store('blog', 'public');
            $featuredPath = '/storage/'.$stored;
        }

        $thumbnailPath = trim($this->postThumbnailImage);
        if ($this->postThumbnailUpload) {
            $storedThumb = $this->postThumbnailUpload->store('blog/thumbnails', 'public');
            $thumbnailPath = '/storage/'.$storedThumb;
        }

        $gallery = $this->postExistingGallery;
        if (! empty($this->postGalleryUploads)) {
            foreach ($this->postGalleryUploads as $gFile) {
                $storedGallery = $gFile->store('blog/gallery', 'public');
                $gallery[] = '/storage/'.$storedGallery;
            }
        }

        $baseSlug = Str::slug($this->postSlug !== '' ? $this->postSlug : $this->postTitle);
        if ($baseSlug === '') {
            $baseSlug = 'journal-story-'.strtolower(Str::random(5));
        }

        $slugExists = BlogPost::query()
            ->where('slug', $baseSlug)
            ->when($this->editingPostId, fn ($q) => $q->where('id', '!=', $this->editingPostId))
            ->exists();
        if ($slugExists) {
            $baseSlug .= '-'.strtolower(Str::random(4));
        }

        $tags = array_values(array_filter(array_map('trim', explode(',', $this->postTagsCsv)), fn ($t) => $t !== ''));

        $seoAnalysis = $service->analyzePostSeoScore([
            'title' => $this->postTitle,
            'meta_title' => $this->postMetaTitle ?: $this->postTitle,
            'meta_description' => $this->postMetaDescription ?: $this->postExcerpt,
            'excerpt' => $this->postExcerpt,
            'focus_keyword' => $this->postFocusKeyword,
            'body_html' => $this->postBodyHtml,
            'featured_image' => $featuredPath,
            'featured_image_alt' => $this->postFeaturedAlt ?: $this->postTitle,
        ]);

        $extractedInline = collect($service->extractContentBlocks($this->postBodyHtml))
            ->where('type', 'image')
            ->pluck('raw_path')
            ->filter()
            ->values()
            ->all();
        $mergedInline = array_values(array_unique(array_merge($this->postInlineImages, $extractedInline)));

        $payload = [
            'organization_id' => $user->organization_id,
            'property_id' => $this->postPropertyId ?: null,
            'category_id' => $this->postCategoryId ?: null,
            'author_id' => $user->id,
            'author_name' => trim($this->postAuthorName) ?: $user->name,
            'slug' => $baseSlug,
            'title' => trim($this->postTitle),
            'excerpt' => trim($this->postExcerpt) ?: Str::limit(strip_tags($this->postBodyHtml), 160),
            'body_html' => $this->postBodyHtml,
            'thumbnail_image' => $thumbnailPath !== '' ? $thumbnailPath : ($featuredPath ?: '/images/hospitality/hero-sanctuary.svg'),
            'featured_image' => $featuredPath ?: '/images/hospitality/hero-sanctuary.svg',
            'featured_image_alt' => trim($this->postFeaturedAlt) ?: trim($this->postTitle),
            'inline_images_json' => $mergedInline,
            'gallery_images_json' => array_values($gallery),
            'tags_json' => $tags,
            'focus_keyword' => trim($this->postFocusKeyword) ?: null,
            'meta_title' => trim($this->postMetaTitle) ?: trim($this->postTitle),
            'meta_description' => trim($this->postMetaDescription) ?: Str::limit(strip_tags($this->postExcerpt ?: $this->postBodyHtml), 155),
            'seo_score' => $seoAnalysis['score'],
            'reading_minutes' => $service->estimateReadingMinutes($this->postBodyHtml),
            'status' => $this->postStatus,
            'is_featured' => $this->postIsFeatured,
            'allow_comments' => $this->postAllowComments,
        ];

        if ($this->editingPostId) {
            $post = BlogPost::query()->findOrFail($this->editingPostId);
            if ($this->postStatus === 'published' && ! $post->published_at) {
                $payload['published_at'] = now();
            }
            $post->update($payload);
        } else {
            $payload['published_at'] = $this->postStatus === 'published' ? now() : null;
            $post = BlogPost::query()->create($payload);
            $this->editingPostId = $post->id;
        }

        $this->postThumbnailUpload = null;
        $this->postFeaturedUpload = null;
        $this->postGalleryUploads = [];
        $this->postExistingGallery = $post->gallery_images_json ?? [];
        $this->postInlineImages = $post->inline_images_json ?? [];
        $this->postThumbnailImage = (string) ($post->thumbnail_image ?? '');
        $this->postFeaturedImage = (string) $post->featured_image;
        $this->postSlug = (string) $post->slug;

        $user = auth()->user();
        $audit->record(
            action: 'seo.blog_post_saved',
            actor: $user,
            organizationId: $user?->organization_id,
            propertyId: $post->property_id,
            auditable: $post,
            after: ['slug' => $post->slug, 'seo_score' => $post->seo_score]
        );
        $this->flashMessage = "Blog post '{$post->title}' saved (SEO Score: {$post->seo_score}/100) — live on Website & Flutter App.";
    }

    public function deletePost(int $postId): void
    {
        abort_unless(auth()->user()->isAdminOnly(), 403);
        $post = BlogPost::query()->findOrFail($postId);
        $post->comments()->delete();
        $post->delete();
        if ($this->editingPostId === $postId) {
            $this->resetPostEditor();
        }
        $this->flashMessage = 'Blog post deleted.';
    }

    public function setCommentStatus(int $commentId, string $status): void
    {
        if (! in_array($status, ['approved', 'pending', 'spam'], true)) {
            return;
        }
        BlogComment::query()->whereKey($commentId)->update(['status' => $status]);
        $this->flashMessage = "Comment status updated to {$status}.";
    }

    public function saveCommentReply(int $commentId): void
    {
        $reply = trim((string) ($this->replyDrafts[$commentId] ?? ''));
        if ($reply === '') {
            return;
        }

        BlogComment::query()->whereKey($commentId)->update([
            'admin_reply' => $reply,
            'replied_at' => now(),
            'status' => 'approved',
        ]);
        $this->replyDrafts[$commentId] = '';
        $this->flashMessage = 'Official reply published on comment.';
    }

    public function deleteComment(int $commentId): void
    {
        abort_unless(auth()->user()->isAdminOnly(), 403);
        BlogComment::query()->whereKey($commentId)->delete();
        $this->flashMessage = 'Comment deleted.';
    }

    public function runPageAudit(SeoAndBlogService $service): void
    {
        $this->validate([
            'auditUrlInput' => ['required', 'string', 'max:255'],
            'auditDevice' => ['required', 'in:mobile,desktop'],
        ]);

        $audit = $service->runPageSpeedAudit($this->auditUrlInput, $this->auditDevice, auth()->user()->organization_id);
        $this->selectedAuditId = $audit->id;
        $this->flashMessage = "PageSpeed & Core Web Vitals audit completed for {$audit->audited_url} ({$audit->device_strategy}): Performance {$audit->performance_score}/100 · SEO {$audit->seo_score}/100.";
    }

    public function addKeyword(SeoAndBlogService $service): void
    {
        $this->validate([
            'newKeyword' => ['required', 'string', 'max:160'],
            'newKeywordTargetUrl' => ['required', 'string', 'max:255'],
            'newKeywordMarket' => ['required', 'string', 'max:100'],
            'newKeywordVolume' => ['required', 'integer', 'min:10', 'max:1000000'],
        ]);

        $tracker = SeoKeywordTracker::query()->create([
            'organization_id' => auth()->user()->organization_id,
            'keyword' => trim($this->newKeyword),
            'target_url' => trim($this->newKeywordTargetUrl),
            'location_market' => trim($this->newKeywordMarket),
            'search_volume_estimate' => $this->newKeywordVolume,
            'current_rank' => 9,
            'previous_rank' => 11,
            'best_rank' => 9,
        ]);

        $service->refreshKeywordRanking($tracker);

        $this->newKeyword = '';
        $this->flashMessage = "Keyword '{$tracker->keyword}' added & analyzed.";
    }

    public function refreshKeyword(int $trackerId, SeoAndBlogService $service): void
    {
        $tracker = SeoKeywordTracker::query()->findOrFail($trackerId);
        $service->refreshKeywordRanking($tracker);
        $this->flashMessage = "Keyword '{$tracker->keyword}' ranking & on-page density refreshed.";
    }

    public function refreshAllKeywords(SeoAndBlogService $service): void
    {
        foreach (SeoKeywordTracker::query()->get() as $tracker) {
            $service->refreshKeywordRanking($tracker);
        }
        $this->flashMessage = 'All tracked keywords refreshed.';
    }

    public function deleteKeyword(int $trackerId): void
    {
        SeoKeywordTracker::query()->whereKey($trackerId)->delete();
        $this->flashMessage = 'Tracked keyword removed.';
    }

    public function selectSeoPage(int $seoPageId): void
    {
        $page = SeoPage::query()->findOrFail($seoPageId);
        $this->editingSeoPageId = $page->id;
        $this->seoMetaTitle = (string) ($page->meta_title ?? '');
        $this->seoMetaDescription = (string) ($page->meta_description ?? '');
        $this->seoFocusKeyword = (string) ($page->focus_keyword ?? '');
        $this->seoRobots = (string) ($page->robots ?: 'index, follow');
    }

    public function saveQuickSeoPage(): void
    {
        if (! $this->editingSeoPageId) {
            return;
        }
        $page = SeoPage::query()->findOrFail($this->editingSeoPageId);
        $page->update([
            'meta_title' => trim($this->seoMetaTitle),
            'og_title' => trim($this->seoMetaTitle),
            'meta_description' => trim($this->seoMetaDescription),
            'og_description' => trim($this->seoMetaDescription),
            'focus_keyword' => trim($this->seoFocusKeyword),
            'robots' => trim($this->seoRobots) ?: 'index, follow',
        ]);
        $this->flashMessage = "Page SEO metadata updated for {$page->page_label}.";
    }

    public function saveGlobalSeo(CmsContentService $cms): void
    {
        $cms->saveSection('seo_global', $this->seoGlobal, auth()->user()->organization_id, auth()->id());
        $this->flashMessage = 'Global Search Console, Analytics, Header/Footer Tag Scripts & Robots directives saved.';
    }

    public function createRedirect(): void
    {
        $this->validate([
            'redirectSource' => ['required', 'string', 'max:190'],
            'redirectTarget' => ['required', 'string', 'max:255'],
            'redirectCode' => ['required', 'in:301,302'],
        ]);

        $src = '/'.ltrim(trim($this->redirectSource), '/');
        SeoRedirect::query()->updateOrCreate(
            ['source_path' => $src],
            [
                'organization_id' => auth()->user()->organization_id,
                'target_url' => trim($this->redirectTarget),
                'status_code' => $this->redirectCode,
                'is_active' => true,
            ]
        );
        $this->redirectSource = '';
        $this->flashMessage = "SEO Redirect {$src} → {$this->redirectTarget} active.";
    }

    public function render(SeoAndBlogService $service, ModuleManagerService $modules)
    {
        $user = auth()->user();
        $categories = BlogCategory::query()->orderBy('sort_order')->get();
        $posts = BlogPost::query()
            ->with(['category:id,name', 'property:id,name,code'])
            ->withCount('comments')
            ->latest('id')
            ->get();

        $comments = BlogComment::query()
            ->with('post:id,title,slug')
            ->latest('id')
            ->limit(60)
            ->get();

        $audits = SeoPageAudit::query()->latest('id')->limit(20)->get();
        $selectedAudit = $this->selectedAuditId ? $audits->firstWhere('id', $this->selectedAuditId) : $audits->first();

        $keywords = SeoKeywordTracker::query()->orderBy('current_rank')->get();
        $seoPages = SeoPage::query()->orderByDesc('sitemap_priority')->get();
        $redirects = SeoRedirect::query()->latest('id')->limit(25)->get();

        $livePostScore = $service->analyzePostSeoScore([
            'title' => $this->postTitle,
            'meta_title' => $this->postMetaTitle ?: $this->postTitle,
            'meta_description' => $this->postMetaDescription ?: $this->postExcerpt,
            'excerpt' => $this->postExcerpt,
            'focus_keyword' => $this->postFocusKeyword,
            'body_html' => $this->postBodyHtml,
            'featured_image' => $this->postFeaturedImage,
            'featured_image_alt' => $this->postFeaturedAlt ?: $this->postTitle,
        ]);

        return view('seo-blog::admin.seo-marketing-dashboard', [
            'categories' => $categories,
            'properties' => Property::query()->orderBy('name')->get(['id', 'name', 'code']),
            'posts' => $posts,
            'comments' => $comments,
            'audits' => $audits,
            'selectedAudit' => $selectedAudit,
            'keywords' => $keywords,
            'seoPages' => $seoPages,
            'redirects' => $redirects,
            'livePostScore' => $livePostScore,
            'utmRows' => $service->utmAttributionSummary($user->organization_id),
            'bulkEmailActive' => $modules->isActive(ModuleManagerService::MODULE_BULK_EMAIL, $user->organization_id),
            'isAdminOnly' => $user->isAdminOnly(),
        ]);
    }
}
