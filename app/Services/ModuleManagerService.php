<?php

namespace App\Services;

use App\Livewire\Admin\ModuleUninstalledNotice;
use App\Models\Organization;
use App\Models\PlatformModule;
use App\Support\ModuleAutoloader;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class ModuleManagerService
{
    public const MODULE_DINING_ACTIVITIES = 'dining_and_activities';

    public const MODULE_GOOGLE_REVIEWS = 'google_business_reviews';

    public const MODULE_PARKING_GATEPASS = 'parking_and_gatepass';

    public const MODULE_HRMS_PAYROLL = 'hrms_and_payroll';

    public const MODULE_INDIAN_PAYMENTS = 'indian_payment_gateways';

    public const MODULE_SMS_WHATSAPP = 'sms_and_whatsapp';

    public const MODULE_SEO_BLOG = 'seo_and_blog';

    public const MODULE_BULK_EMAIL = 'bulk_email_marketing';

    /** @var array<string, bool> */
    private array $bootedProviders = [];

    public function modulesBasePath(): string
    {
        return base_path('Modules');
    }

    public function packagesBasePath(): string
    {
        return base_path('module-packages');
    }

    /**
     * Built-in catalog metadata merged with any discovered manifests in Modules/ and module-packages/.
     *
     * @return array<string, array<string, mixed>>
     */
    public function definitions(): array
    {
        $catalog = [
            self::MODULE_DINING_ACTIVITIES => [
                'key' => self::MODULE_DINING_ACTIVITIES,
                'directory' => 'DiningAndActivities',
                'name' => 'Restaurant, Room/Poolside Ordering & Activities',
                'tagline' => 'Full restaurant POS, hostel meals, table booking, swimming pool & in-stay delivery',
                'description' => 'Enables standalone restaurant table reservations, hostel café meal pre-booking, checked-in guest multi-zone ordering (Room, Pod, Swimming Pool side, Activity zones with Room Folio posting), Swimming Pool & property activity slot bookings, and separate detailed F&B/Activity reports across Web, Guest Portal, and Flutter App.',
                'version' => '2.4.0',
                'namespace' => 'Modules\\DiningAndActivities\\',
                'provider' => 'Modules\\DiningAndActivities\\Providers\\DiningAndActivitiesServiceProvider',
                'service' => 'Modules\\DiningAndActivities\\Services\\DiningAndActivitiesService',
                'seeder' => 'Modules\\DiningAndActivities\\Database\\Seeders\\DiningAndActivitiesSeeder',
                'admin_route' => 'admin.dining-activities',
                'admin_console_label' => 'Open Dining & Pool Console →',
                'default_config' => [
                    'enable_table_booking' => true,
                    'enable_room_delivery' => true,
                    'enable_poolside_delivery' => true,
                    'enable_hostel_meals' => true,
                    'enable_activities_booking' => true,
                    'allow_folio_posting' => true,
                ],
            ],
            self::MODULE_GOOGLE_REVIEWS => [
                'key' => self::MODULE_GOOGLE_REVIEWS,
                'directory' => 'GoogleBusinessReviews',
                'name' => 'Google My Business Live Reviews',
                'tagline' => 'Real-time Google Places / GBP review sync across Web & Flutter App',
                'description' => 'Connects via Google Places API (New v1) or Google Business Profile OAuth to fetch, cache, moderate, and showcase verified Google Business star ratings and owner responses on the Front Website and Flutter App.',
                'version' => '1.5.0',
                'namespace' => 'Modules\\GoogleBusinessReviews\\',
                'provider' => 'Modules\\GoogleBusinessReviews\\Providers\\GoogleBusinessReviewsServiceProvider',
                'service' => 'Modules\\GoogleBusinessReviews\\Services\\GoogleBusinessReviewService',
                'seeder' => 'Modules\\GoogleBusinessReviews\\Database\\Seeders\\GoogleBusinessReviewsSeeder',
                'default_config' => [
                    'api_key' => env('GOOGLE_PLACES_API_KEY', ''),
                    'gbp_access_token' => '',
                    'organization_place_id' => env('GOOGLE_PLACE_ID', ''),
                    'property_place_ids' => [],
                    'min_rating' => 4,
                    'max_reviews' => 12,
                    'google_write_review_url' => 'https://search.google.com/local/writereview',
                ],
            ],
            self::MODULE_PARKING_GATEPASS => [
                'key' => self::MODULE_PARKING_GATEPASS,
                'directory' => 'ParkingAndGatepass',
                'name' => 'Smart Parking, Valet & Security Gatepass',
                'tagline' => 'Parking bays, EV slots, valet key tags, Room Folio posting & printable security gatepasses',
                'description' => 'Manages property parking slots, resident & visitor vehicle check-in/out with automatic Room Folio charge posting, valet key tags, and printable security gatepasses (Guest Luggage, Visitor Entry, Returnable/Non-Returnable Material, Staff & VIP Movement) synced with the Flutter App.',
                'version' => '1.2.0',
                'namespace' => 'Modules\\ParkingAndGatepass\\',
                'provider' => 'Modules\\ParkingAndGatepass\\Providers\\ParkingAndGatepassServiceProvider',
                'service' => 'Modules\\ParkingAndGatepass\\Services\\ParkingAndGatepassService',
                'seeder' => 'Modules\\ParkingAndGatepass\\Database\\Seeders\\ParkingAndGatepassSeeder',
                'admin_route' => 'admin.parking-gatepass',
                'admin_console_label' => 'Open Parking & Gatepass →',
                'default_config' => [
                    'complimentary_for_resident_guests' => true,
                    'enable_valet_service' => true,
                    'enable_ev_charging_bays' => true,
                    'allow_guest_app_pre_registration' => true,
                ],
            ],
            self::MODULE_HRMS_PAYROLL => [
                'key' => self::MODULE_HRMS_PAYROLL,
                'directory' => 'HrmsAndPayroll',
                'name' => 'Hospitality HRMS, Attendance, Leave & Payroll',
                'tagline' => 'Employee master, shift attendance punches, leave approvals, payroll & printable payslips',
                'description' => 'Full-featured Hospitality Human Resource Management System with multi-property staff directory, shift roster & daily attendance register, leave request workflow, automated monthly salary/PF/ESI/PT calculation, and printable payslips.',
                'version' => '1.3.0',
                'namespace' => 'Modules\\HrmsAndPayroll\\',
                'provider' => 'Modules\\HrmsAndPayroll\\Providers\\HrmsAndPayrollServiceProvider',
                'service' => 'Modules\\HrmsAndPayroll\\Services\\HrmsAndPayrollService',
                'seeder' => 'Modules\\HrmsAndPayroll\\Database\\Seeders\\HrmsAndPayrollSeeder',
                'admin_route' => 'admin.hrms',
                'admin_console_label' => 'Open HRMS & Payroll →',
                'default_config' => [
                    'standard_monthly_days' => 30,
                    'overtime_hourly_multiplier' => 1.5,
                    'enable_pf_esi_compliance' => true,
                ],
            ],
            self::MODULE_INDIAN_PAYMENTS => [
                'key' => self::MODULE_INDIAN_PAYMENTS,
                'directory' => 'IndianPaymentGateways',
                'name' => 'Indian Payment Gateways & Dynamic UPI Suite',
                'tagline' => 'Razorpay, PhonePe, Paytm, Cashfree, PayU, CCAvenue, Easebuzz & Zero-MDR Dynamic UPI QR',
                'description' => 'Complete Indian hospitality payment hub supporting UPI Intent (GPay, PhonePe, Paytm, BHIM), Dynamic UPI QR, RuPay Credit on UPI, Cards, 60+ Indian NetBanking banks, Wallets & EMI. Configure API keys, toggle Sandbox/Live, and accept verified payments on Website & Flutter App.',
                'version' => '1.4.0',
                'namespace' => 'Modules\\IndianPaymentGateways\\',
                'provider' => 'Modules\\IndianPaymentGateways\\Providers\\IndianPaymentGatewaysServiceProvider',
                'service' => 'Modules\\IndianPaymentGateways\\Services\\IndianPaymentGatewayService',
                'seeder' => 'Modules\\IndianPaymentGateways\\Database\\Seeders\\IndianPaymentGatewaysSeeder',
                'admin_route' => 'admin.payment-gateways',
                'admin_console_label' => 'Configure Payment Gateways →',
                'default_config' => [
                    'default_gateway' => 'razorpay',
                    'enable_upi_intent' => true,
                    'enable_dynamic_qr' => true,
                    'auto_capture_to_folio' => true,
                ],
            ],
            self::MODULE_SMS_WHATSAPP => [
                'key' => self::MODULE_SMS_WHATSAPP,
                'directory' => 'SmsAndWhatsapp',
                'name' => 'Multi-Provider SMS & WhatsApp Automation Hub',
                'tagline' => 'MSG91, Fast2SMS, Textlocal, Kaleyra, 2Factor, Meta Cloud, Interakt, WATI, AiSensy, Gupshup & Twilio',
                'description' => 'Connects booking confirmations, OTPs, payment receipts, and check-in alerts to 15 Indian DLT SMS and Official WhatsApp BSP providers. Configure API keys and enable directly from Settings or the dedicated console.',
                'version' => '1.3.0',
                'namespace' => 'Modules\\SmsAndWhatsapp\\',
                'provider' => 'Modules\\SmsAndWhatsapp\\Providers\\SmsAndWhatsappServiceProvider',
                'service' => 'Modules\\SmsAndWhatsapp\\Services\\SmsAndWhatsappService',
                'seeder' => 'Modules\\SmsAndWhatsapp\\Database\\Seeders\\SmsAndWhatsappSeeder',
                'admin_route' => 'admin.sms-whatsapp',
                'admin_console_label' => 'Open SMS & WhatsApp Hub →',
                'default_config' => [
                    'auto_send_booking_sms' => true,
                    'auto_send_booking_whatsapp' => true,
                    'india_country_code' => '91',
                ],
            ],
            self::MODULE_SEO_BLOG => [
                'key' => self::MODULE_SEO_BLOG,
                'directory' => 'SeoAndBlog',
                'name' => 'Advanced SEO, PageSpeed, Keyword Rank & Blog Suite',
                'tagline' => 'Dedicated SEO & Digital Marketing dashboard, Blog publishing with comments, PageSpeed & Keyword Rank tracker',
                'description' => 'Extracts all technical SEO, meta tags, OpenGraph, JSON-LD, 301 redirects, Sitemap/Robots, live Page Speed & Core Web Vitals analyzer, Keyword Ranking tracker, and Editorial Blog Posts (with guest comments & ratings synced to Website & Flutter App) into an isolated plug-and-play module.',
                'version' => '2.0.0',
                'namespace' => 'Modules\\SeoAndBlog\\',
                'provider' => 'Modules\\SeoAndBlog\\Providers\\SeoAndBlogServiceProvider',
                'service' => 'Modules\\SeoAndBlog\\Services\\SeoAndBlogService',
                'seeder' => 'Modules\\SeoAndBlog\\Database\\Seeders\\SeoAndBlogSeeder',
                'admin_route' => 'admin.seo-marketing',
                'admin_console_label' => 'Open SEO & Blog Studio →',
                'default_config' => [
                    'enable_public_blog' => true,
                    'enable_blog_comments' => true,
                    'auto_approve_comments' => true,
                    'google_pagespeed_api_key' => env('GOOGLE_PAGESPEED_API_KEY', ''),
                ],
            ],
            self::MODULE_BULK_EMAIL => [
                'key' => self::MODULE_BULK_EMAIL,
                'directory' => 'BulkEmailMarketing',
                'name' => 'Bulk Email Marketing, Occasion Greetings & CSV Mailer',
                'tagline' => 'Festive & promotional email templates, CRM customer broadcasts & custom CSV upload mailer',
                'description' => 'Empowers the SEO, Digital Marketing, and Admin teams to design rich occasion/offer email templates and trigger bulk campaigns to all existing Guest CRM customers or custom uploaded CSV contact lists with full delivery tracking.',
                'version' => '1.4.0',
                'namespace' => 'Modules\\BulkEmailMarketing\\',
                'provider' => 'Modules\\BulkEmailMarketing\\Providers\\BulkEmailMarketingServiceProvider',
                'service' => 'Modules\\BulkEmailMarketing\\Services\\BulkEmailMarketingService',
                'seeder' => 'Modules\\BulkEmailMarketing\\Database\\Seeders\\BulkEmailMarketingSeeder',
                'admin_route' => 'admin.bulk-email',
                'admin_console_label' => 'Open Bulk Email Studio →',
                'default_config' => [
                    'default_reply_to' => 'concierge@hcnguesthouse.com',
                    'batch_limit_per_run' => 500,
                ],
            ],
        ];

        $modulesBase = $this->modulesBasePath();
        if (is_dir($modulesBase)) {
            foreach (glob($modulesBase.DIRECTORY_SEPARATOR.'*'.DIRECTORY_SEPARATOR.'module.json') ?: [] as $manifestFile) {
                $decoded = json_decode((string) file_get_contents($manifestFile), true);
                if (is_array($decoded) && ! empty($decoded['key'])) {
                    $key = (string) $decoded['key'];
                    $decoded['directory'] = $decoded['directory'] ?? basename(dirname($manifestFile));
                    $catalog[$key] = array_replace_recursive($catalog[$key] ?? ['default_config' => []], $decoded);
                }
            }
        }

        return $catalog;
    }

    public function registerPresentModules(Application $app): void
    {
        ModuleAutoloader::register();

        $modulesBase = $this->modulesBasePath();
        if (! is_dir($modulesBase)) {
            return;
        }

        foreach (glob($modulesBase.DIRECTORY_SEPARATOR.'*'.DIRECTORY_SEPARATOR.'module.json') ?: [] as $manifestFile) {
            $decoded = json_decode((string) file_get_contents($manifestFile), true);
            $provider = is_array($decoded) ? ($decoded['provider'] ?? null) : null;
            if (is_string($provider) && $provider !== '' && empty($this->bootedProviders[$provider]) && class_exists($provider)) {
                $app->register($provider);
                $this->bootedProviders[$provider] = true;
            }
        }
    }

    public function registerFallbackRoutesIfMissing(): void
    {
        $routesChanged = false;

        if (! $this->isDirectoryPresent(self::MODULE_DINING_ACTIVITIES)) {
            Route::middleware('web')
                ->get('/experiences', fn () => redirect()->route('home'))
                ->name('experiences');

            Route::middleware(['web', 'auth', 'property.scope'])
                ->get('/admin/dining-activities', ModuleUninstalledNotice::class)
                ->name('admin.dining-activities');

            Route::prefix('api/v1')->middleware('api')->group(function (): void {
                Route::any('/experiences/{any}', fn () => response()->json([
                    'success' => false,
                    'message' => 'Dining & Activities module is not installed or currently disabled.',
                ], 403))->where('any', '.*');

                Route::get('/guest/experiences', fn () => response()->json([
                    'success' => false,
                    'message' => 'Dining & Activities module is not installed or currently disabled.',
                ], 403));
            });
            $routesChanged = true;
        }

        if (! $this->isDirectoryPresent(self::MODULE_GOOGLE_REVIEWS)) {
            Route::prefix('api/v1')->middleware('api')->group(function (): void {
                Route::get('/google-reviews', fn () => response()->json([
                    'success' => false,
                    'message' => 'Google Business Reviews module is not installed or currently disabled.',
                ], 403));
            });
            $routesChanged = true;
        }

        if (! $this->isDirectoryPresent(self::MODULE_PARKING_GATEPASS)) {
            Route::middleware(['web', 'auth', 'property.scope'])
                ->get('/admin/parking-gatepass', ModuleUninstalledNotice::class)
                ->name('admin.parking-gatepass');

            Route::prefix('api/v1')->middleware('api')->group(function (): void {
                Route::any('/parking-gatepass/{any}', fn () => response()->json([
                    'success' => false,
                    'message' => 'Smart Parking & Gatepass module is not installed or currently disabled.',
                ], 403))->where('any', '.*');
            });
            $routesChanged = true;
        }

        if (! $this->isDirectoryPresent(self::MODULE_HRMS_PAYROLL)) {
            Route::middleware(['web', 'auth', 'property.scope'])
                ->get('/admin/hrms', ModuleUninstalledNotice::class)
                ->name('admin.hrms');

            Route::prefix('api/v1')->middleware('api')->group(function (): void {
                Route::any('/hrms/{any}', fn () => response()->json([
                    'success' => false,
                    'message' => 'HRMS & Payroll module is not installed or currently disabled.',
                ], 403))->where('any', '.*');
            });
            $routesChanged = true;
        }

        if (! $this->isDirectoryPresent(self::MODULE_INDIAN_PAYMENTS)) {
            Route::middleware(['web', 'auth', 'property.scope'])
                ->get('/admin/payment-gateways', ModuleUninstalledNotice::class)
                ->name('admin.payment-gateways');

            Route::prefix('api/v1')->middleware('api')->group(function (): void {
                Route::any('/payments/{any}', fn () => response()->json([
                    'success' => false,
                    'message' => 'Indian Payment Gateways module is not installed or currently disabled.',
                ], 403))->where('any', '.*');
            });
            $routesChanged = true;
        }

        if (! $this->isDirectoryPresent(self::MODULE_SMS_WHATSAPP)) {
            Route::middleware(['web', 'auth', 'property.scope'])
                ->get('/admin/sms-whatsapp', ModuleUninstalledNotice::class)
                ->name('admin.sms-whatsapp');

            Route::prefix('api/v1')->middleware('api')->group(function (): void {
                Route::any('/messaging/{any}', fn () => response()->json([
                    'success' => false,
                    'message' => 'SMS & WhatsApp Automation module is not installed or currently disabled.',
                ], 403))->where('any', '.*');
            });
            $routesChanged = true;
        }

        if (! $this->isDirectoryPresent(self::MODULE_SEO_BLOG)) {
            Route::middleware(['web', 'auth', 'property.scope'])
                ->get('/admin/seo-marketing', ModuleUninstalledNotice::class)
                ->name('admin.seo-marketing');

            Route::middleware('web')->group(function (): void {
                Route::get('/journal', fn () => abort(404))->name('blog.index');
                Route::get('/journal/{slug}', fn () => abort(404))->name('blog.show');
            });

            Route::prefix('api/v1')->middleware('api')->group(function (): void {
                Route::any('/blog/{any?}', fn () => response()->json([
                    'success' => false,
                    'message' => 'SEO & Blog module is not installed or currently disabled.',
                ], 403))->where('any', '.*');
            });
            $routesChanged = true;
        }

        if (! $this->isDirectoryPresent(self::MODULE_BULK_EMAIL)) {
            Route::middleware(['web', 'auth', 'property.scope'])
                ->get('/admin/bulk-email', ModuleUninstalledNotice::class)
                ->name('admin.bulk-email');

            $routesChanged = true;
        }

        app('router')->getRoutes()->refreshNameLookups();
        app('router')->getRoutes()->refreshActionLookups();
    }

    public function moduleDirectoryName(string $moduleKey): string
    {
        $defs = $this->definitions();

        return (string) ($defs[$moduleKey]['directory'] ?? Str::studly($moduleKey));
    }

    public function moduleRelativeFolder(string $moduleKey): string
    {
        return 'Modules/'.$this->moduleDirectoryName($moduleKey);
    }

    public function moduleDirectoryPath(string $moduleKey): string
    {
        return $this->modulesBasePath().DIRECTORY_SEPARATOR.$this->moduleDirectoryName($moduleKey);
    }

    public function isDirectoryPresent(string $moduleKey): bool
    {
        $dir = $this->moduleDirectoryPath($moduleKey);

        return is_dir($dir) && is_file($dir.DIRECTORY_SEPARATOR.'module.json');
    }

    public function packageArchiveFilename(string $moduleKey): string
    {
        $defs = $this->definitions();
        $version = (string) ($defs[$moduleKey]['version'] ?? '1.0.0');

        return "{$moduleKey}-v{$version}.zip";
    }

    public function findPackageArchivePath(string $moduleKey): ?string
    {
        $pkgDir = $this->packagesBasePath();
        if (! is_dir($pkgDir)) {
            return null;
        }

        $exact = $pkgDir.DIRECTORY_SEPARATOR.$this->packageArchiveFilename($moduleKey);
        if (is_file($exact)) {
            return $exact;
        }

        $matches = glob($pkgDir.DIRECTORY_SEPARATOR.$moduleKey.'*.zip') ?: [];

        return $matches[0] ?? null;
    }

    /**
     * Build (or refresh) the installable .zip package inside module-packages/ from Modules/{Directory}.
     */
    public function buildPackageArchive(string $moduleKey, bool $forceRebuild = false): ?string
    {
        $existing = $this->findPackageArchivePath($moduleKey);
        if ($existing && ! $forceRebuild) {
            return $existing;
        }

        $sourceDir = $this->moduleDirectoryPath($moduleKey);
        if (! is_dir($sourceDir) || ! is_file($sourceDir.DIRECTORY_SEPARATOR.'module.json')) {
            return $existing;
        }

        $pkgDir = $this->packagesBasePath();
        if (! is_dir($pkgDir)) {
            File::makeDirectory($pkgDir, 0775, true, true);
        }

        $targetZip = $pkgDir.DIRECTORY_SEPARATOR.$this->packageArchiveFilename($moduleKey);
        if (is_file($targetZip)) {
            @chmod($targetZip, 0666);
            @unlink($targetZip);
        }

        $zip = new ZipArchive;
        if ($zip->open($targetZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new InvalidArgumentException("Unable to create module archive at {$targetZip}.");
        }

        $dirName = $this->moduleDirectoryName($moduleKey);
        $sourceReal = realpath($sourceDir) ?: $sourceDir;

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($sourceReal, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $itemPath = $item->getRealPath();
            $relativeInsideModule = str_replace('\\', '/', substr($itemPath, strlen($sourceReal) + 1));
            $zipEntryName = $dirName.'/'.$relativeInsideModule;

            if ($item->isDir()) {
                $zip->addEmptyDir($zipEntryName);
            } else {
                $zip->addFile($itemPath, $zipEntryName);
            }
        }

        $zip->close();

        return $targetZip;
    }

    /**
     * Validate and extract an uploaded .zip module archive into Modules/{Directory}, run migrations & seeders, and optionally activate.
     */
    public function installFromArchive(
        string $zipFilePath,
        bool $activateImmediately = true,
        ?int $organizationId = null,
        ?string $expectedModuleKey = null,
        ?string $originalFilename = null
    ): PlatformModule {
        if (! is_file($zipFilePath)) {
            throw new InvalidArgumentException('Uploaded module package file could not be read.');
        }

        $zip = new ZipArchive;
        if ($zip->open($zipFilePath) !== true) {
            throw new InvalidArgumentException('Invalid ZIP archive. Please upload a valid .zip module package.');
        }

        if ($zip->numFiles === 0) {
            $zip->close();
            throw new InvalidArgumentException('Uploaded ZIP archive is empty.');
        }

        $disallowedExtensions = ['phar', 'exe', 'bat', 'cmd', 'com', 'dll', 'sh', 'vbs', 'ps1'];
        $manifestIndex = null;
        $manifestPrefix = '';

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entryName = str_replace('\\', '/', (string) $zip->getNameIndex($i));

            if (
                $entryName === ''
                || str_starts_with($entryName, '/')
                || str_contains($entryName, '../')
                || str_contains($entryName, '..\\')
                || preg_match('/^[A-Za-z]:/', $entryName)
            ) {
                $zip->close();
                throw new InvalidArgumentException("Unsafe path '{$entryName}' detected inside module archive.");
            }

            $ext = strtolower(pathinfo($entryName, PATHINFO_EXTENSION));
            if ($ext !== '' && in_array($ext, $disallowedExtensions, true)) {
                $zip->close();
                throw new InvalidArgumentException("Executable file type '.{$ext}' is not permitted inside a module package.");
            }

            if ($entryName === 'module.json') {
                $manifestIndex = $i;
                $manifestPrefix = '';
            } elseif ($manifestIndex === null && preg_match('#^([^/]+)/module\.json$#', $entryName, $m)) {
                $manifestIndex = $i;
                $manifestPrefix = $m[1].'/';
            }
        }

        if ($manifestIndex === null) {
            $zip->close();
            throw new InvalidArgumentException('Missing module.json manifest inside the uploaded .zip package.');
        }

        $rawManifest = (string) $zip->getFromIndex($manifestIndex);
        $manifest = json_decode($rawManifest, true);
        if (! is_array($manifest)) {
            $zip->close();
            throw new InvalidArgumentException('Malformed module.json manifest inside the uploaded .zip package.');
        }

        $moduleKey = trim((string) ($manifest['key'] ?? ''));
        $directory = trim((string) ($manifest['directory'] ?? Str::studly($moduleKey)));
        $name = trim((string) ($manifest['name'] ?? ''));
        $version = trim((string) ($manifest['version'] ?? '1.0.0'));
        $provider = trim((string) ($manifest['provider'] ?? ''));

        if ($moduleKey === '' || ! preg_match('/^[a-z0-9_]+$/', $moduleKey)) {
            $zip->close();
            throw new InvalidArgumentException('Manifest key must be a valid snake_case module identifier.');
        }

        if ($directory === '' || ! preg_match('/^[A-Za-z0-9]+$/', $directory)) {
            $zip->close();
            throw new InvalidArgumentException('Manifest directory must be a valid alphanumeric folder name.');
        }

        if ($name === '') {
            $zip->close();
            throw new InvalidArgumentException('Manifest name is required in module.json.');
        }

        if ($expectedModuleKey !== null && $moduleKey !== $expectedModuleKey) {
            $zip->close();
            throw new InvalidArgumentException(
                "Selected package is for '{$name}' ({$moduleKey}), which does not match '{$expectedModuleKey}'. Please choose the matching module .zip file."
            );
        }

        $modulesRoot = $this->modulesBasePath();
        if (! is_dir($modulesRoot)) {
            File::makeDirectory($modulesRoot, 0775, true, true);
        }

        $stagingDir = storage_path('app/private/module-staging-'.Str::random(10));
        File::makeDirectory($stagingDir, 0775, true, true);

        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = str_replace('\\', '/', (string) $zip->getNameIndex($i));
                if (str_starts_with($entryName, '__MACOSX/')) {
                    continue;
                }

                $relativePath = $manifestPrefix !== '' && str_starts_with($entryName, $manifestPrefix)
                    ? substr($entryName, strlen($manifestPrefix))
                    : $entryName;

                if ($relativePath === '' || $relativePath === '/') {
                    continue;
                }

                $destPath = $stagingDir.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

                if (str_ends_with($entryName, '/')) {
                    if (! is_dir($destPath)) {
                        File::makeDirectory($destPath, 0775, true, true);
                    }

                    continue;
                }

                $parentDir = dirname($destPath);
                if (! is_dir($parentDir)) {
                    File::makeDirectory($parentDir, 0775, true, true);
                }

                $stream = $zip->getStream($zip->getNameIndex($i));
                if ($stream === false) {
                    throw new InvalidArgumentException("Unable to extract '{$entryName}' from archive.");
                }
                $contents = stream_get_contents($stream);
                fclose($stream);
                file_put_contents($destPath, $contents === false ? '' : $contents);
            }
            $zip->close();

            if (! is_file($stagingDir.DIRECTORY_SEPARATOR.'module.json')) {
                throw new InvalidArgumentException('Extracted module archive did not produce a valid root module.json.');
            }

            $targetDir = $modulesRoot.DIRECTORY_SEPARATOR.$directory;
            if (is_dir($targetDir)) {
                $this->forceDeleteDirectory($targetDir);
            }

            File::copyDirectory($stagingDir, $targetDir);
        } finally {
            if (is_dir($stagingDir)) {
                $this->forceDeleteDirectory($stagingDir);
            }
        }

        // Save canonical package copy inside module-packages/
        $pkgDir = $this->packagesBasePath();
        if (! is_dir($pkgDir)) {
            File::makeDirectory($pkgDir, 0775, true, true);
        }
        $canonicalZip = $pkgDir.DIRECTORY_SEPARATOR."{$moduleKey}-v{$version}.zip";
        if (realpath($zipFilePath) !== realpath($canonicalZip)) {
            @copy($zipFilePath, $canonicalZip);
        }

        // Autoload & boot provider + run migrations & initial starter data if needed
        ModuleAutoloader::register();
        if ($provider !== '' && empty($this->bootedProviders[$provider]) && class_exists($provider)) {
            app()->register($provider);
            $this->bootedProviders[$provider] = true;
            app('router')->getRoutes()->refreshNameLookups();
            app('router')->getRoutes()->refreshActionLookups();
        }

        $migrationsPath = "Modules/{$directory}/Database/Migrations";
        if (is_dir(base_path($migrationsPath))) {
            Artisan::call('migrate', [
                '--path' => $migrationsPath,
                '--force' => true,
            ]);
        }

        $this->ensureDefaultModuleRecords($organizationId);
        $orgId = $organizationId ?: Organization::query()->value('id');

        $existingMod = $this->findModule($moduleKey, $orgId);
        $mergedConfig = array_merge(
            $manifest['default_config'] ?? [],
            $existingMod?->config_json ?? [],
            [
                'module_folder' => "Modules/{$directory}",
                'installed_package_file' => $originalFilename ?: basename($canonicalZip),
                'installed_via' => 'package_upload',
            ]
        );

        $module = PlatformModule::query()->updateOrCreate(
            [
                'organization_id' => $orgId,
                'module_key' => $moduleKey,
            ],
            [
                'name' => $name,
                'tagline' => $manifest['tagline'] ?? null,
                'description' => $manifest['description'] ?? null,
                'version' => $version,
                'is_installed' => true,
                'is_enabled' => $activateImmediately,
                'installed_at' => now(),
                'config_json' => $mergedConfig,
            ]
        );

        $seederClass = trim((string) ($manifest['seeder'] ?? ''));
        if ($seederClass !== '' && class_exists($seederClass)) {
            app($seederClass)->run($orgId);
        }

        return $module->fresh();
    }

    public function ensureDefaultModuleRecords(?int $organizationId = null): Collection
    {
        if (! Schema::hasTable('platform_modules')) {
            return collect();
        }

        $orgId = $organizationId ?: Organization::query()->value('id');
        if (! $orgId) {
            return collect();
        }

        foreach ($this->definitions() as $key => $meta) {
            PlatformModule::query()->firstOrCreate(
                [
                    'organization_id' => $orgId,
                    'module_key' => $key,
                ],
                [
                    'name' => $meta['name'],
                    'tagline' => $meta['tagline'] ?? null,
                    'description' => $meta['description'] ?? null,
                    'version' => $meta['version'] ?? '1.0.0',
                    'is_installed' => false,
                    'is_enabled' => false,
                    'config_json' => array_merge($meta['default_config'] ?? [], [
                        'module_folder' => 'Modules/'.($meta['directory'] ?? Str::studly($key)),
                    ]),
                ]
            );
        }

        return PlatformModule::query()
            ->where('organization_id', $orgId)
            ->orderBy('id')
            ->get();
    }

    public function isInstalled(string $moduleKey, ?int $organizationId = null): bool
    {
        $mod = $this->findModule($moduleKey, $organizationId);

        return (bool) ($mod?->is_installed && $this->isDirectoryPresent($moduleKey));
    }

    public function isActive(string $moduleKey, ?int $organizationId = null): bool
    {
        $mod = $this->findModule($moduleKey, $organizationId);

        return (bool) ($mod && $mod->is_installed && $mod->is_enabled && $this->isDirectoryPresent($moduleKey));
    }

    public function findModule(string $moduleKey, ?int $organizationId = null): ?PlatformModule
    {
        if (! Schema::hasTable('platform_modules')) {
            return null;
        }

        $query = PlatformModule::query()->where('module_key', $moduleKey);
        if ($organizationId) {
            $query->where('organization_id', $organizationId);
        }

        return $query->first();
    }

    public function installModule(string $moduleKey, bool $enableImmediately = true, ?int $organizationId = null): PlatformModule
    {
        if (! $this->isDirectoryPresent($moduleKey)) {
            $archivePath = $this->findPackageArchivePath($moduleKey);
            if ($archivePath) {
                return $this->installFromArchive($archivePath, $enableImmediately, $organizationId, $moduleKey, basename($archivePath));
            }
        }

        $this->ensureDefaultModuleRecords($organizationId);
        $orgId = $organizationId ?: Organization::query()->value('id');
        $defs = $this->definitions();
        $meta = $defs[$moduleKey] ?? [
            'directory' => Str::studly($moduleKey),
            'name' => ucfirst(str_replace('_', ' ', $moduleKey)),
            'tagline' => null,
            'description' => null,
            'version' => '1.0.0',
            'default_config' => [],
        ];

        $provider = (string) ($meta['provider'] ?? '');
        if ($provider !== '' && empty($this->bootedProviders[$provider]) && class_exists($provider)) {
            app()->register($provider);
            $this->bootedProviders[$provider] = true;
        }

        $directory = (string) ($meta['directory'] ?? Str::studly($moduleKey));
        $migrationsPath = "Modules/{$directory}/Database/Migrations";
        if (is_dir(base_path($migrationsPath))) {
            Artisan::call('migrate', [
                '--path' => $migrationsPath,
                '--force' => true,
            ]);
        }

        $module = PlatformModule::query()->updateOrCreate(
            [
                'organization_id' => $orgId,
                'module_key' => $moduleKey,
            ],
            [
                'name' => $meta['name'],
                'tagline' => $meta['tagline'] ?? null,
                'description' => $meta['description'] ?? null,
                'version' => $meta['version'] ?? '1.0.0',
                'is_installed' => true,
                'is_enabled' => $enableImmediately,
                'installed_at' => now(),
            ]
        );

        if ($module->config_json === null) {
            $module->update([
                'config_json' => array_merge($meta['default_config'] ?? [], [
                    'module_folder' => "Modules/{$directory}",
                ]),
            ]);
        }

        $this->buildPackageArchive($moduleKey, true);

        return $module->fresh();
    }

    public function uninstallModule(string $moduleKey, ?int $organizationId = null, bool $removeDirectory = true): ?PlatformModule
    {
        $module = $this->findModule($moduleKey, $organizationId);
        if (! $module) {
            return null;
        }

        // Always preserve a ready-to-install .zip package in module-packages/ before removing runtime folder
        if ($this->isDirectoryPresent($moduleKey)) {
            $this->buildPackageArchive($moduleKey, true);
        }

        $module->update([
            'is_installed' => false,
            'is_enabled' => false,
        ]);

        if ($removeDirectory && $this->isDirectoryPresent($moduleKey)) {
            $this->forceDeleteDirectory($this->moduleDirectoryPath($moduleKey));
        }

        return $module->fresh();
    }

    public function setEnabled(string $moduleKey, bool $enabled, ?int $organizationId = null): ?PlatformModule
    {
        $module = $this->findModule($moduleKey, $organizationId);
        if (! $module) {
            if ($enabled) {
                return $this->installModule($moduleKey, true, $organizationId);
            }

            return null;
        }

        if ($enabled && (! $module->is_installed || ! $this->isDirectoryPresent($moduleKey))) {
            return $this->installModule($moduleKey, true, $organizationId);
        }

        $module->update([
            'is_enabled' => ($module->is_installed && $this->isDirectoryPresent($moduleKey)) ? $enabled : false,
        ]);

        return $module->fresh();
    }

    public function setModuleState(string $moduleKey, bool $enabled, ?int $organizationId = null): ?PlatformModule
    {
        return $this->setEnabled($moduleKey, $enabled, $organizationId);
    }

    public function getConfig(string $moduleKey, ?int $organizationId = null): array
    {
        $defs = $this->definitions();
        $defaults = $defs[$moduleKey]['default_config'] ?? [];
        $mod = $this->findModule($moduleKey, $organizationId);

        return array_merge($defaults, $mod?->config_json ?? []);
    }

    public function updateConfig(string $moduleKey, array $patch, ?int $organizationId = null): ?PlatformModule
    {
        $this->ensureDefaultModuleRecords($organizationId);
        $module = $this->findModule($moduleKey, $organizationId);
        if (! $module) {
            return null;
        }

        $merged = array_merge($module->config_json ?? [], $patch);
        $module->update(['config_json' => $merged]);

        return $module->fresh();
    }

    public function publicBootstrapFlags(?int $organizationId = null): array
    {
        return [
            self::MODULE_DINING_ACTIVITIES => $this->isActive(self::MODULE_DINING_ACTIVITIES, $organizationId),
            self::MODULE_GOOGLE_REVIEWS => $this->isActive(self::MODULE_GOOGLE_REVIEWS, $organizationId),
            self::MODULE_PARKING_GATEPASS => $this->isActive(self::MODULE_PARKING_GATEPASS, $organizationId),
            self::MODULE_HRMS_PAYROLL => $this->isActive(self::MODULE_HRMS_PAYROLL, $organizationId),
            self::MODULE_INDIAN_PAYMENTS => $this->isActive(self::MODULE_INDIAN_PAYMENTS, $organizationId),
            self::MODULE_SMS_WHATSAPP => $this->isActive(self::MODULE_SMS_WHATSAPP, $organizationId),
            self::MODULE_SEO_BLOG => $this->isActive(self::MODULE_SEO_BLOG, $organizationId),
            self::MODULE_BULK_EMAIL => $this->isActive(self::MODULE_BULK_EMAIL, $organizationId),
        ];
    }

    /**
     * Detailed installation & activation metadata exposed to Flutter and web clients.
     *
     * @return array<string, array{key: string, name: string, version: string, is_installed: bool, is_enabled: bool, is_active: bool}>
     */
    public function publicModulesMetadata(?int $organizationId = null): array
    {
        $defs = $this->definitions();
        $meta = [];

        foreach ($defs as $key => $def) {
            $row = $this->findModule($key, $organizationId);
            $dirPresent = $this->isDirectoryPresent($key);
            $installed = (bool) ($row?->is_installed ?? false) && $dirPresent;
            $enabled = $installed && (bool) ($row?->is_enabled ?? false);

            $meta[$key] = [
                'key' => $key,
                'name' => (string) ($row?->name ?? $def['name'] ?? $key),
                'version' => (string) ($row?->version ?? $def['version'] ?? '1.0.0'),
                'is_installed' => $installed,
                'is_enabled' => $enabled,
                'is_active' => $installed && $enabled,
            ];
        }

        return $meta;
    }

    public function diningService(): ?object
    {
        $class = 'Modules\\DiningAndActivities\\Services\\DiningAndActivitiesService';

        return class_exists($class) ? app($class) : null;
    }

    public function googleReviewsService(): ?object
    {
        $class = 'Modules\\GoogleBusinessReviews\\Services\\GoogleBusinessReviewService';

        return class_exists($class) ? app($class) : null;
    }

    public function parkingGatepassService(): ?object
    {
        $class = 'Modules\\ParkingAndGatepass\\Services\\ParkingAndGatepassService';

        return class_exists($class) ? app($class) : null;
    }

    public function hrmsService(): ?object
    {
        $class = 'Modules\\HrmsAndPayroll\\Services\\HrmsAndPayrollService';

        return class_exists($class) ? app($class) : null;
    }

    public function indianPaymentsService(): ?object
    {
        $class = 'Modules\\IndianPaymentGateways\\Services\\IndianPaymentGatewayService';

        return class_exists($class) ? app($class) : null;
    }

    public function smsWhatsappService(): ?object
    {
        $class = 'Modules\\SmsAndWhatsapp\\Services\\SmsAndWhatsappService';

        return class_exists($class) ? app($class) : null;
    }

    public function seoBlogService(): ?object
    {
        $class = 'Modules\\SeoAndBlog\\Services\\SeoAndBlogService';

        return class_exists($class) ? app($class) : null;
    }

    public function bulkEmailService(): ?object
    {
        $class = 'Modules\\BulkEmailMarketing\\Services\\BulkEmailMarketingService';

        return class_exists($class) ? app($class) : null;
    }

    private function forceDeleteDirectory(string $directory): void
    {
        if (! is_dir($directory)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            $path = $item->getRealPath();
            @chmod($path, 0777);
            if ($item->isDir()) {
                @rmdir($path);
            } else {
                @unlink($path);
            }
        }

        @chmod($directory, 0777);
        @rmdir($directory);
    }
}
