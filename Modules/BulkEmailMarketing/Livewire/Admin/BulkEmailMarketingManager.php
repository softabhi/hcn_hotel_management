<?php

namespace Modules\BulkEmailMarketing\Livewire\Admin;

use App\Services\AuditService;
use App\Services\ModuleManagerService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\BulkEmailMarketing\Models\MarketingEmailCampaign;
use Modules\BulkEmailMarketing\Models\MarketingEmailTemplate;
use Modules\BulkEmailMarketing\Services\BulkEmailMarketingService;

#[Layout('layouts.admin')]
#[Title('Bulk Email Marketing & Occasion Studio | HCN Control Centre')]
class BulkEmailMarketingManager extends Component
{
    use WithFileUploads;

    public string $activeTab = 'composer'; // composer | templates | history

    // Campaign Composer
    public ?int $selectedTemplateId = null;

    public string $campaignTitle = 'Festive Sanctuary Greeting & Direct Privilege';

    public string $audienceSource = 'all_customers'; // all_customers | custom_csv | both

    public $csvUpload = null;

    public string $inlineCsvText = '';

    public string $campaignSubject = '';

    public string $campaignHeadline = '';

    public string $campaignOfferBadge = '';

    public string $campaignCouponCode = '';

    public string $campaignBodyHtml = '';

    public string $campaignCtaLabel = 'Reserve Direct Stay';

    public string $campaignCtaUrl = '';

    // Template Editor
    public ?int $editingTemplateId = null;

    public string $tplName = '';

    public string $tplCategory = 'festive';

    public string $tplSubject = '';

    public string $tplPreheader = '';

    public string $tplHeadline = '';

    public string $tplOfferBadge = '';

    public string $tplCouponCode = '';

    public string $tplBodyHtml = '';

    public string $tplCtaLabel = 'Book Direct Stay';

    public string $tplCtaUrl = '';

    // Inspect Campaign Recipients
    public ?int $inspectCampaignId = null;

    public ?string $flashMessage = null;

    public function mount(ModuleManagerService $modules, BulkEmailMarketingService $service): void
    {
        $user = auth()->user();
        abort_unless(
            $user && ($user->isAdminOnly() || $user->hasPermission('marketing.bulk_email') || $user->hasPermission('seo.manage')),
            403
        );
        abort_unless($modules->isActive(ModuleManagerService::MODULE_BULK_EMAIL, $user->organization_id), 404);

        $service->ensureDefaultTemplates($user->organization_id);

        $firstTpl = MarketingEmailTemplate::query()
            ->where(fn ($q) => $q->whereNull('organization_id')->orWhere('organization_id', $user->organization_id))
            ->orderBy('id')
            ->first();

        if ($firstTpl) {
            $this->applyTemplateToComposer($firstTpl->id);
            $this->editTemplate($firstTpl->id);
        }
    }

    public function switchTab(string $tab): void
    {
        if (in_array($tab, ['composer', 'templates', 'history'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function applyTemplateToComposer(int $templateId): void
    {
        $tpl = MarketingEmailTemplate::query()->find($templateId);
        if (! $tpl) {
            return;
        }

        $this->selectedTemplateId = $tpl->id;
        $this->campaignTitle = $tpl->name.' — '.now()->format('d M Y');
        $this->campaignSubject = (string) $tpl->subject;
        $this->campaignHeadline = (string) ($tpl->headline ?: $tpl->name);
        $this->campaignOfferBadge = (string) ($tpl->offer_badge ?? '');
        $this->campaignCouponCode = (string) ($tpl->coupon_code ?? '');
        $this->campaignBodyHtml = (string) $tpl->body_html;
        $this->campaignCtaLabel = (string) ($tpl->cta_label ?: 'Reserve Direct Stay');
        $this->campaignCtaUrl = (string) ($tpl->cta_url ?: url('/book'));
    }

    public function editTemplate(int $templateId): void
    {
        $tpl = MarketingEmailTemplate::query()->findOrFail($templateId);
        $this->editingTemplateId = $tpl->id;
        $this->tplName = (string) $tpl->name;
        $this->tplCategory = (string) $tpl->occasion_category;
        $this->tplSubject = (string) $tpl->subject;
        $this->tplPreheader = (string) ($tpl->preheader ?? '');
        $this->tplHeadline = (string) ($tpl->headline ?? '');
        $this->tplOfferBadge = (string) ($tpl->offer_badge ?? '');
        $this->tplCouponCode = (string) ($tpl->coupon_code ?? '');
        $this->tplBodyHtml = (string) $tpl->body_html;
        $this->tplCtaLabel = (string) ($tpl->cta_label ?? 'Book Direct Stay');
        $this->tplCtaUrl = (string) ($tpl->cta_url ?? url('/book'));
    }

    public function resetNewTemplate(): void
    {
        $this->editingTemplateId = null;
        $this->tplName = '';
        $this->tplCategory = 'festive';
        $this->tplSubject = 'Special Occasion Greetings from {{brand_name}}, {{name}}';
        $this->tplPreheader = '';
        $this->tplHeadline = 'Warm Wishes & Exclusive Stay Privilege for {{name}}';
        $this->tplOfferBadge = 'SPECIAL OFFER';
        $this->tplCouponCode = 'WELCOME10';
        $this->tplBodyHtml = '<p>Dear <strong>{{name}}</strong>,</p><p>Warm greetings from <strong>{{brand_name}}</strong>! Enjoy our curated privilege on your next Kolkata stay.</p>';
        $this->tplCtaLabel = 'Reserve Direct Stay';
        $this->tplCtaUrl = url('/book');
    }

    public function saveTemplate(AuditService $audit): void
    {
        $this->validate([
            'tplName' => ['required', 'string', 'max:160'],
            'tplCategory' => ['required', 'in:festive,special_offer,corporate,loyalty,general'],
            'tplSubject' => ['required', 'string', 'max:220'],
            'tplHeadline' => ['nullable', 'string', 'max:220'],
            'tplBodyHtml' => ['required', 'string', 'min:10'],
        ]);

        $user = auth()->user();
        $data = [
            'organization_id' => $user->organization_id,
            'name' => trim($this->tplName),
            'occasion_category' => $this->tplCategory,
            'subject' => trim($this->tplSubject),
            'preheader' => trim($this->tplPreheader) ?: null,
            'headline' => trim($this->tplHeadline) ?: trim($this->tplName),
            'offer_badge' => trim($this->tplOfferBadge) ?: null,
            'coupon_code' => trim($this->tplCouponCode) ?: null,
            'body_html' => $this->tplBodyHtml,
            'cta_label' => trim($this->tplCtaLabel) ?: null,
            'cta_url' => trim($this->tplCtaUrl) ?: null,
            'is_active' => true,
        ];

        if ($this->editingTemplateId) {
            $tpl = MarketingEmailTemplate::query()->findOrFail($this->editingTemplateId);
            $tpl->update($data);
        } else {
            $data['slug'] = Str::slug($this->tplName).'-'.strtolower(Str::random(4));
            $tpl = MarketingEmailTemplate::query()->create($data);
            $this->editingTemplateId = $tpl->id;
        }

        $audit->record(
            action: 'marketing.template_saved',
            actor: $user,
            organizationId: $user->organization_id,
            auditable: $tpl,
            after: ['name' => $tpl->name]
        );
        $this->flashMessage = "Occasion & marketing email template '{$tpl->name}' saved.";
    }

    public function deleteTemplate(int $templateId): void
    {
        abort_unless(auth()->user()->isAdminOnly(), 403);
        MarketingEmailTemplate::query()->whereKey($templateId)->delete();
        if ($this->editingTemplateId === $templateId) {
            $this->resetNewTemplate();
        }
        $this->flashMessage = 'Marketing email template deleted.';
    }

    public function triggerBulkCampaign(BulkEmailMarketingService $service, AuditService $audit): void
    {
        $this->validate([
            'campaignTitle' => ['required', 'string', 'max:180'],
            'audienceSource' => ['required', 'in:all_customers,custom_csv,both'],
            'campaignSubject' => ['required', 'string', 'max:220'],
            'campaignHeadline' => ['required', 'string', 'max:220'],
            'campaignBodyHtml' => ['required', 'string', 'min:10'],
            'csvUpload' => ['nullable', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $csvContent = trim($this->inlineCsvText);
        $csvFilename = null;
        if ($this->csvUpload) {
            $csvContent = (string) file_get_contents($this->csvUpload->getRealPath());
            $csvFilename = $this->csvUpload->getClientOriginalName();
        }

        if ($this->audienceSource === 'custom_csv' && $csvContent === '') {
            $this->addError('csvUpload', 'Please upload a CSV contact file or paste CSV rows (`email,name`) when targeting Custom CSV.');

            return;
        }

        $user = auth()->user();
        $campaign = $service->launchCampaign([
            'organization_id' => $user->organization_id,
            'template_id' => $this->selectedTemplateId,
            'title' => $this->campaignTitle,
            'audience_source' => $this->audienceSource,
            'subject' => $this->campaignSubject,
            'headline' => $this->campaignHeadline,
            'offer_badge' => $this->campaignOfferBadge,
            'coupon_code' => $this->campaignCouponCode,
            'body_html' => $this->campaignBodyHtml,
            'cta_label' => $this->campaignCtaLabel,
            'cta_url' => $this->campaignCtaUrl ?: url('/book'),
            'csv_content' => $csvContent,
            'csv_filename' => $csvFilename,
        ], $user);

        $this->csvUpload = null;
        $this->inspectCampaignId = $campaign->id;
        $this->activeTab = 'history';

        $audit->record(
            action: 'marketing.bulk_campaign_sent',
            actor: $user,
            organizationId: $user->organization_id,
            auditable: $campaign,
            after: [
                'campaign_code' => $campaign->campaign_code,
                'total_recipients' => $campaign->total_recipients,
                'sent_count' => $campaign->sent_count,
            ]
        );

        $this->flashMessage = "Campaign {$campaign->campaign_code} triggered — {$campaign->sent_count} of {$campaign->total_recipients} emails delivered!";
    }

    public function deleteCampaign(int $campaignId): void
    {
        abort_unless(auth()->user()->isAdminOnly(), 403);
        $campaign = MarketingEmailCampaign::query()->findOrFail($campaignId);
        $campaign->recipients()->delete();
        $campaign->delete();
        if ($this->inspectCampaignId === $campaignId) {
            $this->inspectCampaignId = null;
        }
        $this->flashMessage = 'Campaign log deleted.';
    }

    public function render(BulkEmailMarketingService $service)
    {
        $user = auth()->user();
        $templates = MarketingEmailTemplate::query()
            ->where(fn ($q) => $q->whereNull('organization_id')->orWhere('organization_id', $user->organization_id))
            ->orderBy('id')
            ->get();

        $campaigns = MarketingEmailCampaign::query()
            ->with(['template:id,name', 'creator:id,name'])
            ->where(fn ($q) => $q->whereNull('organization_id')->orWhere('organization_id', $user->organization_id))
            ->latest('id')
            ->limit(40)
            ->get();

        $inspectedCampaign = $this->inspectCampaignId
            ? MarketingEmailCampaign::query()->with('recipients')->find($this->inspectCampaignId)
            : $campaigns->first()?->load('recipients');

        $crmPreviewCount = $service->resolveAudience('all_customers', $user->organization_id)->count();

        return view('bulk-email::admin.bulk-email-manager', [
            'templates' => $templates,
            'campaigns' => $campaigns,
            'inspectedCampaign' => $inspectedCampaign,
            'crmPreviewCount' => $crmPreviewCount,
            'isAdminOnly' => $user->isAdminOnly(),
        ]);
    }
}
