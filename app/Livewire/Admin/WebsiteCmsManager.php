<?php

namespace App\Livewire\Admin;

use App\Models\ContactEnquiry;
use App\Models\Property;
use App\Models\Review;
use App\Services\AuditService;
use App\Services\CmsContentService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Website Content CMS Studio | HCN Control Centre')]
class WebsiteCmsManager extends Component
{
    public string $activeTab = 'hero_brand';

    public array $globalBar = [];

    public array $homeHero = [];

    public string $marqueeLines = '';

    public array $homeStats = [];

    public array $homePillars = [];

    public array $homeExperiences = [];

    public array $homeCraft = [];

    public array $aboutPage = [];

    public array $faqs = [];

    public array $policies = [];

    public string $activePolicyKey = 'cancellation';

    // Quick add FAQ fields
    public string $newFaqCategory = 'Booking & Inventory';

    public string $newFaqQuestion = '';

    public string $newFaqAnswer = '';

    // Review management reply cache keyed by review ID
    public array $reviewReplies = [];

    // Enquiry status filter
    public string $enquiryStatusFilter = 'all';

    // New verified review form
    public ?int $newReviewPropertyId = null;

    public string $newReviewName = '';

    public string $newReviewOrigin = 'Kolkata';

    public int $newReviewRating = 5;

    public string $newReviewCategory = 'Family Suite';

    public string $newReviewTitle = '';

    public string $newReviewComment = '';

    public ?string $flashMessage = null;

    public function mount(CmsContentService $cms): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('cms.manage', $user->current_property_id), 403);

        $this->loadFromCms($cms, $user->organization_id);
        $this->newReviewPropertyId = Property::query()
            ->where('organization_id', $user->organization_id)
            ->value('id');
    }

    public function switchTab(string $tab): void
    {
        $allowed = ['hero_brand', 'sections_story', 'faqs_policies', 'reviews_enquiries'];
        if (in_array($tab, $allowed, true)) {
            $this->activeTab = $tab;
        }
    }

    public function saveGlobalAndHero(CmsContentService $cms, AuditService $audit): void
    {
        $user = $this->authorizeCms();

        $this->validate([
            'globalBar.announcement_badge' => ['required', 'string', 'max:60'],
            'globalBar.announcement_text' => ['required', 'string', 'max:260'],
            'globalBar.reserve_button_label' => ['required', 'string', 'max:40'],
            'homeHero.eyebrow' => ['required', 'string', 'max:120'],
            'homeHero.headline_prefix' => ['required', 'string', 'max:120'],
            'homeHero.headline_gradient' => ['required', 'string', 'max:120'],
            'homeHero.headline_suffix' => ['required', 'string', 'max:120'],
            'homeHero.subtitle' => ['required', 'string', 'max:700'],
            'homeHero.promo_code' => ['required', 'string', 'max:40'],
        ]);

        // Clean marquee items
        $marqueeItems = collect(preg_split('/\r\n|\r|\n/', $this->marqueeLines))
            ->map(fn ($line) => trim((string) $line))
            ->filter()
            ->values()
            ->all();

        $this->homeHero['trust_badges'] = collect($this->homeHero['trust_badges'] ?? [])
            ->map(fn ($b) => trim((string) $b))
            ->filter()
            ->values()
            ->all();

        $stats = collect($this->homeStats)->map(function (array $row) {
            return [
                'value' => is_numeric($row['value'] ?? null) ? (float) $row['value'] : 0,
                'decimals' => (int) ($row['decimals'] ?? 0),
                'suffix' => trim((string) ($row['suffix'] ?? '')),
                'label' => trim((string) ($row['label'] ?? 'Stat')),
                'note' => trim((string) ($row['note'] ?? '')),
                'accent' => trim((string) ($row['accent'] ?? 'emerald')),
            ];
        })->values()->all();

        $cms->saveSection('global_bar', $this->globalBar, $user->organization_id, $user->id);
        $cms->saveSection('home_hero', $this->homeHero, $user->organization_id, $user->id);
        if (! empty($marqueeItems)) {
            $cms->saveSection('home_marquee', $marqueeItems, $user->organization_id, $user->id);
        }
        if (! empty($stats)) {
            $cms->saveSection('home_stats', $stats, $user->organization_id, $user->id);
        }

        $audit->record('cms.hero_brand_saved', $user, $user->organization_id, null, null, null, [
            'headline_gradient' => $this->homeHero['headline_gradient'],
            'promo_code' => $this->homeHero['promo_code'],
        ]);

        $this->flashMessage = 'Global navigation bar, homepage hero, marquee ribbon & live KPI stats saved.';
    }

    public function saveSectionsAndStory(CmsContentService $cms, AuditService $audit): void
    {
        $user = $this->authorizeCms();

        $pillars = collect($this->homePillars)
            ->filter(fn ($p) => trim((string) ($p['title'] ?? '')) !== '')
            ->values()
            ->all();
        $experiences = collect($this->homeExperiences)
            ->filter(fn ($e) => trim((string) ($e['title'] ?? '')) !== '')
            ->values()
            ->all();

        $cms->saveSection('home_pillars', $pillars, $user->organization_id, $user->id);
        $cms->saveSection('home_experiences', $experiences, $user->organization_id, $user->id);
        $cms->saveSection('home_craft', $this->homeCraft, $user->organization_id, $user->id);
        $cms->saveSection('about_page', $this->aboutPage, $user->organization_id, $user->id);

        $audit->record('cms.sections_story_saved', $user, $user->organization_id, null, null, null, [
            'pillars_count' => count($pillars),
            'experiences_count' => count($experiences),
        ]);

        $this->flashMessage = 'Homepage pillars, experiences, comparison matrix & Heritage story updated live.';
    }

    public function addPillar(): void
    {
        $next = str_pad((string) (count($this->homePillars) + 1), 2, '0', STR_PAD_LEFT);
        $this->homePillars[] = [
            'number' => $next,
            'tag' => 'Signature Standard',
            'title' => 'New Hospitality Highlight',
            'description' => 'Describe what makes HCN Kolkata properties special.',
            'accent' => 'emerald',
        ];
    }

    public function removePillar(int $index): void
    {
        unset($this->homePillars[$index]);
        $this->homePillars = array_values($this->homePillars);
    }

    public function addComparisonRow(): void
    {
        $this->homeCraft['comparison_rows'][] = [
            'feature' => 'New Amenity Comparison',
            'private_suites' => 'Included in Private Suite',
            'capsule_pods' => 'Included in Capsule Pod',
        ];
    }

    public function removeComparisonRow(int $index): void
    {
        unset($this->homeCraft['comparison_rows'][$index]);
        $this->homeCraft['comparison_rows'] = array_values($this->homeCraft['comparison_rows']);
    }

    public function saveFaqsAndPolicies(CmsContentService $cms, AuditService $audit): void
    {
        $user = $this->authorizeCms();

        $cleanFaqs = collect($this->faqs)
            ->filter(fn ($f) => trim((string) ($f['q'] ?? '')) !== '' && trim((string) ($f['a'] ?? '')) !== '')
            ->values()
            ->all();

        // Normalize policy paragraphs textareas if edited as strings
        $normalizedPolicies = [];
        foreach ($this->policies as $type => $doc) {
            $paras = $doc['paragraphs'] ?? [];
            if (is_string($paras)) {
                $paras = collect(preg_split('/\r\n\r\n|\n\n/', $paras))
                    ->map(fn ($p) => trim((string) $p))
                    ->filter()
                    ->values()
                    ->all();
            }
            $normalizedPolicies[$type] = [
                'subtitle' => trim((string) ($doc['subtitle'] ?? '')),
                'paragraphs' => array_values(array_filter(array_map('trim', (array) $paras))),
            ];
        }

        $cms->saveSection('faqs', $cleanFaqs, $user->organization_id, $user->id);
        $cms->saveSection('policies', $normalizedPolicies, $user->organization_id, $user->id);
        $this->faqs = $cleanFaqs;
        $this->policies = $normalizedPolicies;

        $audit->record('cms.faqs_policies_saved', $user, $user->organization_id, null, null, null, [
            'faq_count' => count($cleanFaqs),
        ]);

        $this->flashMessage = 'Public FAQs & policy documents saved across frontend and FAQ JSON-LD schema.';
    }

    public function addFaq(CmsContentService $cms, AuditService $audit): void
    {
        $user = $this->authorizeCms();
        $this->validate([
            'newFaqCategory' => ['required', 'string', 'max:80'],
            'newFaqQuestion' => ['required', 'string', 'max:260'],
            'newFaqAnswer' => ['required', 'string', 'max:1500'],
        ]);

        $this->faqs[] = [
            'category' => trim($this->newFaqCategory),
            'q' => trim($this->newFaqQuestion),
            'a' => trim($this->newFaqAnswer),
        ];

        $cms->saveSection('faqs', $this->faqs, $user->organization_id, $user->id);
        $audit->record('cms.faq_added', $user, $user->organization_id, null, null, null, [
            'question' => $this->newFaqQuestion,
        ]);

        $this->newFaqQuestion = '';
        $this->newFaqAnswer = '';
        $this->flashMessage = 'New FAQ published immediately to /faq and homepage accordion.';
    }

    public function removeFaq(int $index, CmsContentService $cms): void
    {
        $user = $this->authorizeCms();
        unset($this->faqs[$index]);
        $this->faqs = array_values($this->faqs);
        $cms->saveSection('faqs', $this->faqs, $user->organization_id, $user->id);
        $this->flashMessage = 'FAQ entry removed and published.';
    }

    public function toggleReviewPublish(int $reviewId, AuditService $audit): void
    {
        $user = $this->authorizeCms();
        $review = Review::query()->where('organization_id', $user->organization_id)->findOrFail($reviewId);
        $review->update(['is_published' => ! $review->is_published]);
        $audit->record('cms.review_visibility_toggled', $user, $user->organization_id, $review->property_id, $review, null, [
            'is_published' => $review->is_published,
        ]);
        $this->flashMessage = "Updated publication status for {$review->reviewer_name}'s review.";
    }

    public function saveReviewReply(int $reviewId, AuditService $audit): void
    {
        $user = $this->authorizeCms();
        $review = Review::query()->where('organization_id', $user->organization_id)->findOrFail($reviewId);
        $reply = trim((string) ($this->reviewReplies[$reviewId] ?? ''));
        $review->update(['management_reply' => $reply !== '' ? $reply : null]);
        $audit->record('cms.review_replied', $user, $user->organization_id, $review->property_id, $review);
        $this->flashMessage = "Management reply saved for {$review->reviewer_name}.";
    }

    public function createCuratedReview(AuditService $audit): void
    {
        $user = $this->authorizeCms();
        $this->validate([
            'newReviewPropertyId' => ['required', 'integer', 'exists:properties,id'],
            'newReviewName' => ['required', 'string', 'max:120'],
            'newReviewOrigin' => ['nullable', 'string', 'max:120'],
            'newReviewRating' => ['required', 'integer', 'min:1', 'max:5'],
            'newReviewCategory' => ['nullable', 'string', 'max:60'],
            'newReviewTitle' => ['nullable', 'string', 'max:160'],
            'newReviewComment' => ['required', 'string', 'max:1200'],
        ]);

        $prop = Property::query()->where('organization_id', $user->organization_id)->findOrFail($this->newReviewPropertyId);
        $review = Review::query()->create([
            'organization_id' => $user->organization_id,
            'property_id' => $prop->id,
            'reviewer_name' => trim($this->newReviewName),
            'reviewer_origin' => trim($this->newReviewOrigin) ?: 'Kolkata',
            'rating' => $this->newReviewRating,
            'stay_category' => trim($this->newReviewCategory) ?: 'Direct Guest',
            'title' => trim($this->newReviewTitle) ?: null,
            'comment' => trim($this->newReviewComment),
            'is_verified' => true,
            'is_published' => true,
        ]);

        $audit->record('cms.review_created', $user, $user->organization_id, $prop->id, $review);
        $this->newReviewName = '';
        $this->newReviewTitle = '';
        $this->newReviewComment = '';
        $this->flashMessage = 'Published verified guest review to website showcase.';
    }

    public function updateEnquiryStatus(int $enquiryId, string $status, AuditService $audit): void
    {
        $user = $this->authorizeCms();
        validator(['status' => $status], ['status' => ['required', Rule::in(['new', 'in_progress', 'resolved', 'archived'])]])->validate();

        $enquiry = ContactEnquiry::query()->where('organization_id', $user->organization_id)->findOrFail($enquiryId);
        $enquiry->update(['status' => $status]);
        $audit->record('cms.enquiry_status_updated', $user, $user->organization_id, $enquiry->property_id, $enquiry, null, [
            'status' => $status,
        ]);
        $this->flashMessage = "Enquiry from {$enquiry->name} marked as {$status}.";
    }

    public function resetSectionDefaults(string $sectionKey, CmsContentService $cms, AuditService $audit): void
    {
        $user = $this->authorizeCms();
        $defaults = $cms->defaults();
        if (! array_key_exists($sectionKey, $defaults)) {
            return;
        }
        $cms->saveSection($sectionKey, $defaults[$sectionKey], $user->organization_id, $user->id);
        $this->loadFromCms($cms, $user->organization_id);
        $audit->record('cms.section_reset', $user, $user->organization_id, null, null, null, ['section_key' => $sectionKey]);
        $this->flashMessage = "Section '{$sectionKey}' restored to curated defaults.";
    }

    public function render()
    {
        $user = auth()->user();

        $reviews = Review::query()
            ->with('property')
            ->where('organization_id', $user->organization_id)
            ->latest('id')
            ->limit(150)
            ->get();

        foreach ($reviews as $rv) {
            if (! array_key_exists($rv->id, $this->reviewReplies)) {
                $this->reviewReplies[$rv->id] = (string) ($rv->management_reply ?? '');
            }
        }

        $enquiriesQuery = ContactEnquiry::query()
            ->with('property')
            ->where('organization_id', $user->organization_id)
            ->latest('id');

        if ($this->enquiryStatusFilter !== 'all') {
            $enquiriesQuery->where('status', $this->enquiryStatusFilter);
        }

        return view('livewire.admin.website-cms-manager', [
            'properties' => Property::query()->where('organization_id', $user->organization_id)->orderBy('id')->get(),
            'reviews' => $reviews,
            'enquiries' => $enquiriesQuery->limit(150)->get(),
        ]);
    }

    private function authorizeCms()
    {
        $user = auth()->user();
        abort_unless($user && $user->hasPermission('cms.manage', $user->current_property_id), 403);

        return $user;
    }

    private function loadFromCms(CmsContentService $cms, int $organizationId): void
    {
        $all = $cms->getAll($organizationId);
        $this->globalBar = $all['global_bar'] ?? [];
        $this->homeHero = $all['home_hero'] ?? [];
        $this->marqueeLines = implode("\n", $all['home_marquee'] ?? []);
        $this->homeStats = $all['home_stats'] ?? [];
        $this->homePillars = $all['home_pillars'] ?? [];
        $this->homeExperiences = $all['home_experiences'] ?? [];
        $this->homeCraft = $all['home_craft'] ?? [];
        $this->aboutPage = $all['about_page'] ?? [];
        $this->faqs = $all['faqs'] ?? [];
        $this->policies = $all['policies'] ?? [];
    }
}