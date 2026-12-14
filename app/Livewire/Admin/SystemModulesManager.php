<?php

namespace App\Livewire\Admin;

use App\Models\Property;
use App\Services\AuditService;
use App\Services\ModuleManagerService;
use Illuminate\Contracts\View\View;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Platform Modules & Package Installer | HCN Control Centre')]
class SystemModulesManager extends Component
{
    use WithFileUploads;

    public mixed $moduleArchive = null;

    public bool $activateAfterUpload = true;

    /** @var array<string, mixed> */
    public array $cardArchives = [];

    /** @var array<string, bool> */
    public array $cardActivateOnInstall = [
        ModuleManagerService::MODULE_DINING_ACTIVITIES => true,
        ModuleManagerService::MODULE_GOOGLE_REVIEWS => true,
    ];

    public ?string $expandedUploaderKey = null;

    public string $gmbApiKey = '';

    public string $gmbOrgPlaceId = '';

    /** @var array<int|string, string> */
    public array $gmbPropertyPlaceIds = [];

    public int $gmbMinRating = 4;

    public int $gmbMaxReviews = 12;

    public string $gmbWriteReviewUrl = '';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(ModuleManagerService $modules): void
    {
        $user = auth()->user();
        abort_unless(
            $user && ($user->hasGlobalPropertyScope() || $user->hasPermission('notifications.view', $user->current_property_id)),
            403
        );

        $modules->ensureDefaultModuleRecords($user->organization_id);
        foreach ($modules->definitions() as $key => $meta) {
            if (! array_key_exists($key, $this->cardActivateOnInstall)) {
                $this->cardActivateOnInstall[$key] = true;
            }
        }
        $this->loadGmbForm($modules);
    }

    private function loadGmbForm(ModuleManagerService $modules): void
    {
        $cfg = $modules->getConfig(ModuleManagerService::MODULE_GOOGLE_REVIEWS, auth()->user()?->organization_id);
        $this->gmbApiKey = (string) ($cfg['api_key'] ?? '');
        $this->gmbOrgPlaceId = (string) ($cfg['organization_place_id'] ?? '');
        $this->gmbPropertyPlaceIds = is_array($cfg['property_place_ids'] ?? null) ? $cfg['property_place_ids'] : [];
        $this->gmbMinRating = max(1, min(5, (int) ($cfg['min_rating'] ?? 4)));
        $this->gmbMaxReviews = max(1, min(30, (int) ($cfg['max_reviews'] ?? 12)));
        $this->gmbWriteReviewUrl = (string) ($cfg['google_write_review_url'] ?? 'https://search.google.com/local/writereview');
    }

    public function toggleCardUploader(string $key): void
    {
        $this->expandedUploaderKey = $this->expandedUploaderKey === $key ? null : $key;
        $this->errorMessage = null;
    }

    public function uploadAndInstallArchive(ModuleManagerService $modules, AuditService $audit): void
    {
        $this->errorMessage = null;

        if (! $this->moduleArchive) {
            $this->errorMessage = 'Please choose a module .zip package file first.';

            return;
        }

        $this->validate([
            'moduleArchive' => ['required', 'file', 'mimes:zip', 'max:51200'],
        ]);

        $user = auth()->user();

        try {
            $archivePath = $this->resolveUploadedArchivePath($this->moduleArchive);
            $originalName = method_exists($this->moduleArchive, 'getClientOriginalName')
                ? $this->moduleArchive->getClientOriginalName()
                : null;

            $mod = $modules->installFromArchive(
                $archivePath,
                $this->activateAfterUpload,
                $user->organization_id,
                null,
                $originalName
            );

            $audit->record('module.installed_from_package', $user, $user->organization_id, null, $mod);
            $this->moduleArchive = null;
            $this->expandedUploaderKey = null;
            $this->loadGmbForm($modules);

            $folder = $modules->moduleRelativeFolder($mod->module_key);
            $this->flashMessage = $mod->is_enabled
                ? "{$mod->name} (v{$mod->version}) installed into {$folder} and activated across Web, Guest Portal, and Flutter App."
                : "{$mod->name} (v{$mod->version}) installed into {$folder} (currently disabled — click Enable anytime).";
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function installModuleFromCardFile(string $key, ModuleManagerService $modules, AuditService $audit): void
    {
        $this->errorMessage = null;

        $uploadedFile = $this->cardArchives[$key] ?? null;
        if (! $uploadedFile) {
            $pkgFile = $modules->packageArchiveFilename($key);
            $this->errorMessage = "Please choose the module .zip file (e.g. module-packages/{$pkgFile}) to install '{$key}'.";

            return;
        }

        $this->validate([
            "cardArchives.{$key}" => ['required', 'file', 'mimes:zip', 'max:51200'],
        ]);

        $user = auth()->user();
        $activate = (bool) ($this->cardActivateOnInstall[$key] ?? true);

        try {
            $archivePath = $this->resolveUploadedArchivePath($uploadedFile);
            $originalName = method_exists($uploadedFile, 'getClientOriginalName')
                ? $uploadedFile->getClientOriginalName()
                : null;

            $mod = $modules->installFromArchive(
                $archivePath,
                $activate,
                $user->organization_id,
                $key,
                $originalName
            );

            unset($this->cardArchives[$key]);
            $this->expandedUploaderKey = null;
            $audit->record('module.installed_from_package', $user, $user->organization_id, null, $mod);
            $this->loadGmbForm($modules);

            $folder = $modules->moduleRelativeFolder($mod->module_key);
            $this->flashMessage = $mod->is_enabled
                ? "{$mod->name} (v{$mod->version}) installed into {$folder} from package file and activated across Web, Guest Portal, and Flutter App."
                : "{$mod->name} (v{$mod->version}) installed into {$folder} from package file (currently disabled — click Enable anytime).";
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function installModule(string $key, ModuleManagerService $modules, AuditService $audit): void
    {
        $user = auth()->user();
        $mod = $modules->installModule($key, true, $user->organization_id);
        $audit->record('module.installed', $user, $user->organization_id, null, $mod);
        $this->errorMessage = null;
        $this->flashMessage = "{$mod->name} installed and enabled across Web, Guest Portal, and Flutter App.";
    }

    public function uninstallModule(string $key, ModuleManagerService $modules, AuditService $audit): void
    {
        $user = auth()->user();
        $pkgName = $modules->packageArchiveFilename($key);
        $mod = $modules->uninstallModule($key, $user->organization_id, true);
        if ($mod) {
            $audit->record('module.uninstalled', $user, $user->organization_id, null, $mod);
        }
        $this->expandedUploaderKey = null;
        $this->errorMessage = null;
        $this->flashMessage = ($mod?->name ?? $key)." uninstalled and hidden everywhere (database records preserved safely). Choose 'module-packages/{$pkgName}' anytime to reinstall & activate.";
    }

    public function toggleEnable(string $key, ModuleManagerService $modules, AuditService $audit): void
    {
        $user = auth()->user();
        $current = $modules->findModule($key, $user->organization_id);
        if (! $current || ! $current->is_installed || ! $modules->isDirectoryPresent($key)) {
            $this->installModule($key, $modules, $audit);

            return;
        }

        $nextState = ! $current->is_enabled;
        $mod = $modules->setEnabled($key, $nextState, $user->organization_id);
        $audit->record($nextState ? 'module.enabled' : 'module.disabled', $user, $user->organization_id, null, $mod);
        $this->errorMessage = null;
        $this->flashMessage = $nextState
            ? "{$mod->name} enabled — now live on Front Website, Guest Portal & Flutter App."
            : "{$mod->name} disabled — safely hidden across Front Website, Guest Portal & Flutter App.";
    }

    public function saveGoogleReviewsConfig(ModuleManagerService $modules, bool $silent = false): void
    {
        $user = auth()->user();
        $cleanPropPlaces = [];
        foreach ($this->gmbPropertyPlaceIds as $pid => $val) {
            $trimmed = trim((string) $val);
            if ($trimmed !== '') {
                $cleanPropPlaces[(int) $pid] = $trimmed;
            }
        }

        $trimmedKey = trim($this->gmbApiKey);
        $existingCfg = $modules->getConfig(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $user->organization_id);
        $keyValid = $trimmedKey === '' || (bool) preg_match('/^AIza[0-9A-Za-z\-_]{25,60}$/', $trimmedKey);

        $modules->updateConfig(ModuleManagerService::MODULE_GOOGLE_REVIEWS, array_merge($existingCfg, [
            'api_key' => $trimmedKey,
            'organization_place_id' => trim($this->gmbOrgPlaceId),
            'property_place_ids' => $cleanPropPlaces,
            'min_rating' => max(1, min(5, $this->gmbMinRating)),
            'max_reviews' => max(1, min(30, $this->gmbMaxReviews)),
            'google_write_review_url' => trim($this->gmbWriteReviewUrl) ?: 'https://search.google.com/local/writereview',
            'last_sync_status' => ! $keyValid ? 'error' : ($trimmedKey === '' ? 'unconfigured' : ($existingCfg['last_sync_status'] ?? 'pending')),
            'last_sync_error' => ! $keyValid ? 'Invalid Google Places API Key format (must start with AIza...).' : ($trimmedKey === '' ? null : ($existingCfg['last_sync_error'] ?? null)),
        ]), $user->organization_id);

        if (! $keyValid) {
            $mod = $modules->findModule(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $user->organization_id);
            $mod?->update(['last_synced_at' => null]);
            if (! $silent) {
                $this->flashMessage = null;
                $this->errorMessage = 'Saved config, but the Google Places API Key format is invalid (must begin with "AIza..."). Live sync will not run until a valid key is provided.';
            }

            return;
        }

        if (! $silent) {
            $this->errorMessage = null;
            $this->flashMessage = 'Google My Business Place IDs and Places API configuration saved.';
        }
    }

    public function syncGoogleReviewsNow(ModuleManagerService $modules): void
    {
        $this->saveGoogleReviewsConfig($modules, true);
        $gmb = $modules->googleReviewsService();
        if (! $gmb) {
            $this->flashMessage = null;
            $this->errorMessage = 'Google My Business Live Reviews module is not installed. Please install its .zip package first.';

            return;
        }

        $res = $gmb->syncLiveReviews(auth()->user()?->organization_id, false);
        if (! empty($res['ok'])) {
            $this->errorMessage = null;
            $this->flashMessage = $res['message'];
        } else {
            $this->flashMessage = null;
            $this->errorMessage = $res['message'] ?? 'Google Places API sync failed. Verify your API key and Place ID.';
        }
    }

    public function clearSandboxGoogleReviews(ModuleManagerService $modules): void
    {
        $orgId = auth()->user()?->organization_id;
        if (class_exists(\Modules\GoogleBusinessReviews\Models\GoogleBusinessReview::class)) {
            $deleted = \Modules\GoogleBusinessReviews\Models\GoogleBusinessReview::query()
                ->where('organization_id', $orgId)
                ->where('source_mode', '!=', 'live_google_api')
                ->delete();
            $this->errorMessage = null;
            $this->flashMessage = "Cleared {$deleted} non-live preview review(s). Only verified Google API reviews remain.";
        }
    }

    public function toggleReviewVisibility(int $reviewId, ModuleManagerService $modules): void
    {
        $gmb = $modules->googleReviewsService();
        if (! $gmb) {
            return;
        }

        $rev = $gmb->toggleReviewVisibility($reviewId);
        if ($rev) {
            $this->flashMessage = "Google review visibility updated for {$rev->author_name}.";
        }
    }

    public function render(ModuleManagerService $modules): View
    {
        $orgId = auth()->user()?->organization_id;
        $moduleRecords = $modules->ensureDefaultModuleRecords($orgId);
        $properties = Property::query()->where('organization_id', $orgId)->orderBy('id')->get();

        $gmbInstalled = $modules->isInstalled(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId);
        $gmbService = $gmbInstalled ? $modules->googleReviewsService() : null;
        $gmbReviews = $gmbService ? $gmbService->adminReviewsForOrganization($orgId, 25) : collect();

        $defs = $modules->definitions();
        $moduleMeta = [];
        foreach ($moduleRecords as $mod) {
            $def = $defs[$mod->module_key] ?? [];
            $moduleMeta[$mod->module_key] = [
                'folder' => $modules->moduleRelativeFolder($mod->module_key),
                'directory_present' => $modules->isDirectoryPresent($mod->module_key),
                'package_file' => $modules->packageArchiveFilename($mod->module_key),
                'package_exists' => $modules->findPackageArchivePath($mod->module_key) !== null,
                'admin_route' => $def['admin_route'] ?? null,
                'admin_console_label' => $def['admin_console_label'] ?? 'Open Module Console →',
            ];
        }

        $gmbConfig = $modules->getConfig(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId);
        $gmbModRecord = $moduleRecords->firstWhere('module_key', ModuleManagerService::MODULE_GOOGLE_REVIEWS);

        return view('livewire.admin.system-modules-manager', [
            'modules' => $moduleRecords,
            'moduleMeta' => $moduleMeta,
            'properties' => $properties,
            'gmbInstalled' => $gmbInstalled,
            'gmbReviews' => $gmbReviews,
            'gmbActive' => $modules->isActive(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId),
            'gmbSyncStatus' => (string) ($gmbConfig['last_sync_status'] ?? (trim((string) ($gmbConfig['api_key'] ?? '')) === '' ? 'unconfigured' : 'pending')),
            'gmbSyncError' => $gmbConfig['last_sync_error'] ?? null,
            'gmbLastSyncedAt' => $gmbModRecord?->last_synced_at,
        ]);
    }

    private function resolveUploadedArchivePath(mixed $uploadedFile): string
    {
        if (is_object($uploadedFile)) {
            if (method_exists($uploadedFile, 'getRealPath')) {
                $realPath = $uploadedFile->getRealPath();
                if (is_string($realPath) && $realPath !== '' && is_file($realPath)) {
                    return $realPath;
                }
            }
            if (method_exists($uploadedFile, 'path')) {
                $path = $uploadedFile->path();
                if (is_string($path) && $path !== '' && is_file($path)) {
                    return $path;
                }
            }
        }

        throw new InvalidArgumentException('Uploaded module archive file could not be read from temporary storage.');
    }
}
