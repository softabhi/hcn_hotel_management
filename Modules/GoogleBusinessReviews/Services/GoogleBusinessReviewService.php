<?php

namespace Modules\GoogleBusinessReviews\Services;

use App\Models\Organization;
use App\Models\Property;
use App\Services\ModuleManagerService;
use Illuminate\Support\Facades\Http;
use Modules\GoogleBusinessReviews\Models\GoogleBusinessReview;

class GoogleBusinessReviewService
{
    public function __construct(private readonly ModuleManagerService $modules) {}

    public function syncLiveReviews(?int $organizationId = null, bool $allowSandboxFallback = false): array
    {
        $orgId = $organizationId ?: Organization::query()->value('id');
        if (! $orgId) {
            return ['ok' => false, 'synced_count' => 0, 'mode' => 'none', 'message' => 'No organization found.'];
        }

        $config = $this->modules->getConfig(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId);
        $apiKey = trim((string) ($config['api_key'] ?? env('GOOGLE_PLACES_API_KEY', '')));
        $minRating = max(1, (int) ($config['min_rating'] ?? 4));
        $maxReviews = max(1, (int) ($config['max_reviews'] ?? 12));
        $module = $this->modules->findModule(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId);

        $placeTargets = $this->resolvePlaceTargets($orgId, $config);

        // When no API key is entered at all
        if ($apiKey === '') {
            if ($allowSandboxFallback) {
                $synced = $this->syncSandboxPreviewReviews($orgId);
                $this->recordSyncDiagnostics($orgId, 'sandbox_preview', null);

                return [
                    'ok' => true,
                    'synced_count' => $synced,
                    'mode' => 'synced_sandbox',
                    'message' => "Loaded {$synced} preview Google Business reviews (enter a live Google Places API Key anytime).",
                ];
            }

            $module?->update(['last_synced_at' => null]);
            $this->recordSyncDiagnostics($orgId, 'unconfigured', 'Google Places API Key is empty.');

            return [
                'ok' => false,
                'synced_count' => 0,
                'mode' => 'unconfigured',
                'message' => 'Google Sync Failed: Google Places API Key is missing. Enter a valid Google Cloud API Key (AIzaSy...) and Place ID.',
            ];
        }

        // Strict format validation so invalid keys never pretend to sync
        if (! preg_match('/^AIza[0-9A-Za-z\-_]{25,60}$/', $apiKey)) {
            GoogleBusinessReview::query()
                ->where('organization_id', $orgId)
                ->where('source_mode', 'synced_sandbox')
                ->delete();
            $module?->update(['last_synced_at' => null]);
            $errMsg = 'Invalid Google Places API Key format. Valid Google Cloud keys begin with "AIza" (approx. 39 characters).';
            $this->recordSyncDiagnostics($orgId, 'error', $errMsg);

            return [
                'ok' => false,
                'synced_count' => 0,
                'mode' => 'invalid_api_key',
                'message' => "Google Sync Failed: {$errMsg}",
            ];
        }

        if (empty($placeTargets)) {
            $module?->update(['last_synced_at' => null]);
            $errMsg = 'No Google Place ID configured. Enter at least one valid Place ID (e.g. ChIJ...) for your property or organization.';
            $this->recordSyncDiagnostics($orgId, 'error', $errMsg);

            return [
                'ok' => false,
                'synced_count' => 0,
                'mode' => 'missing_place_id',
                'message' => "Google Sync Failed: {$errMsg}",
            ];
        }

        $synced = 0;
        $validTargetCount = 0;
        $errors = [];

        foreach ($placeTargets as $target) {
            $result = $this->fetchFromGooglePlacesApi($orgId, $target, $apiKey, $minRating, $maxReviews);
            if (! empty($result['ok'])) {
                $validTargetCount++;
                $synced += (int) $result['synced'];
            }
            if (! empty($result['error'])) {
                $errors[] = $result['error'];
            }
        }

        // Remove any seeded sandbox demo reviews once a live API key is configured
        GoogleBusinessReview::query()
            ->where('organization_id', $orgId)
            ->where('source_mode', 'synced_sandbox')
            ->delete();

        if ($validTargetCount === 0) {
            $module?->update(['last_synced_at' => null]);
            $combinedError = implode(' | ', $errors) ?: 'Google Places API rejected the request or returned an invalid status.';
            $this->recordSyncDiagnostics($orgId, 'error', $combinedError);

            return [
                'ok' => false,
                'synced_count' => 0,
                'mode' => 'live_google_api_error',
                'message' => "Google Sync Failed: {$combinedError}",
            ];
        }

        $module?->update(['last_synced_at' => now()]);
        $partialWarning = ! empty($errors) ? ' (Note: '.implode(' | ', $errors).')' : '';
        $this->recordSyncDiagnostics($orgId, 'ok', ! empty($errors) ? implode(' | ', $errors) : null, $synced);

        if ($synced > 0) {
            return [
                'ok' => true,
                'synced_count' => $synced,
                'mode' => 'live_google_api',
                'message' => "Synced {$synced} live Google My Business review(s) from Google Places API.{$partialWarning}",
            ];
        }

        return [
            'ok' => true,
            'synced_count' => 0,
            'mode' => 'live_google_api_empty',
            'message' => "Connected to Google Places API, but 0 reviews matched your minimum {$minRating}★ filter for the configured Place ID.{$partialWarning}",
        ];
    }

    private function recordSyncDiagnostics(int $orgId, string $status, ?string $errorMessage, ?int $syncedCount = null): void
    {
        $config = $this->modules->getConfig(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId);
        $config['last_sync_status'] = $status;
        $config['last_sync_error'] = $errorMessage;
        $config['last_sync_checked_at'] = now()->toIso8601String();
        if ($syncedCount !== null) {
            $config['last_synced_count'] = $syncedCount;
        }
        $this->modules->updateConfig(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $config, $orgId);
    }

    private function resolvePlaceTargets(int $orgId, array $config): array
    {
        $targets = [];
        $propPlaceIds = is_array($config['property_place_ids'] ?? null) ? $config['property_place_ids'] : [];
        foreach ($propPlaceIds as $propId => $placeId) {
            $placeId = trim((string) $placeId);
            if ($placeId !== '') {
                $prop = Property::query()->find((int) $propId);
                $targets[] = [
                    'property_id' => $prop?->id,
                    'place_id' => $placeId,
                    'location_name' => $prop?->name ?? 'HCN Sanctuary Kolkata',
                ];
            }
        }

        $orgPlace = trim((string) ($config['organization_place_id'] ?? ''));
        if (empty($targets) && $orgPlace !== '') {
            $targets[] = [
                'property_id' => null,
                'place_id' => $orgPlace,
                'location_name' => Organization::query()->whereKey($orgId)->value('name') ?? 'HCN Hospitality Kolkata',
            ];
        }

        return $targets;
    }

    private function fetchFromGooglePlacesApi(int $orgId, array $target, string $apiKey, int $minRating, int $maxReviews): array
    {
        $placeId = trim((string) $target['place_id']);
        $synced = 0;

        if (strlen($placeId) < 10 || preg_match('/\s/', $placeId)) {
            return [
                'ok' => false,
                'synced' => 0,
                'error' => "Invalid Google Place ID \"{$placeId}\" for {$target['location_name']} (expected format like ChIJ...).",
            ];
        }

        try {
            $v1Resp = Http::timeout(12)
                ->withHeaders([
                    'X-Goog-Api-Key' => $apiKey,
                    'X-Goog-FieldMask' => 'id,displayName,rating,userRatingCount,googleMapsUri,reviews',
                ])
                ->get('https://places.googleapis.com/v1/places/'.urlencode($placeId));

            $v1Json = $v1Resp->json() ?: [];
            if ($v1Resp->successful() && empty($v1Json['error']) && ! empty($v1Json['id'])) {
                $locName = $v1Json['displayName']['text'] ?? $target['location_name'];
                $mapsUri = $v1Json['googleMapsUri'] ?? "https://www.google.com/maps/place/?q=place_id:{$placeId}";

                foreach (array_slice($v1Json['reviews'] ?? [], 0, $maxReviews) as $idx => $rev) {
                    $rating = (int) ($rev['rating'] ?? 5);
                    if ($rating < $minRating) {
                        continue;
                    }
                    $author = $rev['authorAttribution']['displayName'] ?? 'Google Guest';
                    $extId = (string) ($rev['name'] ?? sha1("{$placeId}|{$author}|{$idx}"));
                    $comment = trim((string) ($rev['text']['text'] ?? $rev['originalText']['text'] ?? 'Rated on Google Business Profile.'));

                    GoogleBusinessReview::query()->updateOrCreate(
                        ['google_review_id' => $extId],
                        [
                            'organization_id' => $orgId,
                            'property_id' => $target['property_id'],
                            'place_id' => $placeId,
                            'business_location_name' => $locName,
                            'author_name' => $author,
                            'author_photo_url' => $rev['authorAttribution']['photoUri'] ?? null,
                            'author_profile_url' => $rev['authorAttribution']['uri'] ?? null,
                            'rating' => max(1, min(5, $rating)),
                            'comment' => $comment,
                            'relative_time_description' => $rev['relativePublishTimeDescription'] ?? 'Recently on Google',
                            'google_maps_uri' => $mapsUri,
                            'source_mode' => 'live_google_api',
                            'is_visible' => true,
                            'reviewed_at' => isset($rev['publishTime']) ? now()->parse($rev['publishTime']) : now(),
                        ]
                    );
                    $synced++;
                }

                return ['ok' => true, 'synced' => $synced, 'error' => null];
            }

            $v1ErrorMessage = trim((string) data_get($v1Json, 'error.message', ''));

            // Fallback check against Google Maps Legacy Place Details endpoint (strictly checking JSON `status`!)
            $legacyResp = Http::timeout(12)->get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $placeId,
                'fields' => 'place_id,name,rating,user_ratings_total,url,reviews',
                'reviews_sort' => 'newest',
                'key' => $apiKey,
            ]);

            $legacyJson = $legacyResp->json() ?: [];
            $legacyStatus = strtoupper((string) ($legacyJson['status'] ?? ''));

            if ($legacyResp->successful() && in_array($legacyStatus, ['OK', 'ZERO_RESULTS'], true)) {
                $res = $legacyJson['result'] ?? [];
                $locName = $res['name'] ?? $target['location_name'];
                $mapsUri = $res['url'] ?? "https://www.google.com/maps/place/?q=place_id:{$placeId}";
                foreach (array_slice($res['reviews'] ?? [], 0, $maxReviews) as $rev) {
                    $rating = (int) ($rev['rating'] ?? 5);
                    if ($rating < $minRating) {
                        continue;
                    }
                    $author = $rev['author_name'] ?? 'Google Guest';
                    $ts = $rev['time'] ?? time();
                    $extId = 'legacy-'.sha1("{$placeId}|{$author}|{$ts}");

                    GoogleBusinessReview::query()->updateOrCreate(
                        ['google_review_id' => $extId],
                        [
                            'organization_id' => $orgId,
                            'property_id' => $target['property_id'],
                            'place_id' => $placeId,
                            'business_location_name' => $locName,
                            'author_name' => $author,
                            'author_photo_url' => $rev['profile_photo_url'] ?? null,
                            'author_profile_url' => $rev['author_url'] ?? null,
                            'rating' => max(1, min(5, $rating)),
                            'comment' => trim((string) ($rev['text'] ?? 'Verified Google review.')),
                            'relative_time_description' => $rev['relative_time_description'] ?? 'On Google',
                            'google_maps_uri' => $mapsUri,
                            'source_mode' => 'live_google_api',
                            'is_visible' => true,
                            'reviewed_at' => now()->setTimestamp((int) $ts),
                        ]
                    );
                    $synced++;
                }

                return ['ok' => true, 'synced' => $synced, 'error' => null];
            }

            $legacyErrorMessage = trim((string) ($legacyJson['error_message'] ?? ''));
            $detailedReason = $legacyErrorMessage !== ''
                ? "{$legacyStatus}: {$legacyErrorMessage}"
                : ($v1ErrorMessage !== '' ? $v1ErrorMessage : ($legacyStatus !== '' ? "Google status {$legacyStatus}" : "HTTP {$v1Resp->status()}"));

            return [
                'ok' => false,
                'synced' => 0,
                'error' => "{$target['location_name']} — {$detailedReason}",
            ];
        } catch (\Throwable $e) {
            return ['ok' => false, 'synced' => 0, 'error' => "{$target['location_name']} — {$e->getMessage()}"];
        }
    }

    public function syncSandboxPreviewReviews(int $orgId): int
    {
        $props = Property::query()->where('organization_id', $orgId)->get()->keyBy('code');
        $samples = [
            [
                'id' => 'gmb-hcn-muk-1',
                'prop_code' => 'HCN-MUK',
                'location' => 'HCN Guest House Mukundapur · Google Maps',
                'author' => 'Subhashis Chatterjee',
                'rating' => 5,
                'relative' => '2 days ago',
                'comment' => 'Exceptionally serene suites right beside Medica & RN Tagore. Ordered hot khichuri & darjeeling tea straight to Room 101 at midnight — warm, spotless hospitality.',
                'reply' => 'Thank you Subhashis da! Wishing your family radiant health — warm regards, HCN Mukundapur Concierge.',
                'days_ago' => 2,
            ],
            [
                'id' => 'gmb-hcn-slk-2',
                'prop_code' => 'HCN-SLK',
                'location' => 'HCN Urban Pods & Suites Salt Lake · Google Maps',
                'author' => 'Ananya Roychowdhury',
                'rating' => 5,
                'relative' => '5 days ago',
                'comment' => 'The rooftop plunge pool deck and hostel millet bowls in Sector V are unmatched. Acoustic pods give complete privacy while staying steps away from IT parks.',
                'reply' => 'So glad you loved the Sector V rooftop pool and hostel kitchen, Ananya!',
                'days_ago' => 5,
            ],
            [
                'id' => 'gmb-hcn-bly-3',
                'prop_code' => 'HCN-BLY',
                'location' => 'HCN Heritage Residency Ballygunge · Google Maps',
                'author' => 'Vikram & Meera Kapoor',
                'rating' => 5,
                'relative' => '1 week ago',
                'comment' => 'Reserved a courtyard restaurant table without even staying overnight, then booked swimming pool access with poolside mocktails. Truly luxury South Kolkata living.',
                'reply' => 'Our Ballygunge Courtyard welcomes you back anytime, Vikram & Meera!',
                'days_ago' => 7,
            ],
            [
                'id' => 'gmb-hcn-bly-4',
                'prop_code' => 'HCN-BLY',
                'location' => 'HCN Heritage Residency Ballygunge · Google Maps',
                'author' => 'Debashis Sen',
                'rating' => 5,
                'relative' => '2 weeks ago',
                'comment' => 'Booked direct through the HCN app and posted Daab Chingri dinner and spa session directly to our room folio. Zero friction at checkout with instant GST invoice.',
                'reply' => 'Thank you Debashis for loving the integrated folio billing and Calcutta Heritage Kitchen!',
                'days_ago' => 14,
            ],
            [
                'id' => 'gmb-hcn-muk-5',
                'prop_code' => 'HCN-MUK',
                'location' => 'HCN Guest House Mukundapur · Google Maps',
                'author' => 'Dr. Sohini Banerjee',
                'rating' => 5,
                'relative' => '3 weeks ago',
                'comment' => 'Quiet elevator access, sanitized rooms, and poolside lap pass between hospital rounds. Best managed boutique hospitality group in Kolkata.',
                'reply' => 'Grateful for your trust, Dr. Sohini!',
                'days_ago' => 21,
            ],
            [
                'id' => 'gmb-hcn-slk-6',
                'prop_code' => 'HCN-SLK',
                'location' => 'HCN Urban Pods & Suites Salt Lake · Google Maps',
                'author' => 'Rohan Kulkarni',
                'rating' => 4,
                'relative' => '1 month ago',
                'comment' => 'Super fast fiber internet, seamless Google sign-in, and pre-booked hostel meals saved me every morning before client standups in Sector V.',
                'reply' => 'See you on your next Kolkata sprint, Rohan!',
                'days_ago' => 28,
            ],
        ];

        $count = 0;
        foreach ($samples as $sample) {
            $prop = $props->get($sample['prop_code']);
            GoogleBusinessReview::query()->updateOrCreate(
                ['google_review_id' => $sample['id']],
                [
                    'organization_id' => $orgId,
                    'property_id' => $prop?->id,
                    'place_id' => 'preview-place-'.$sample['prop_code'],
                    'business_location_name' => $sample['location'],
                    'author_name' => $sample['author'],
                    'rating' => $sample['rating'],
                    'comment' => $sample['comment'],
                    'relative_time_description' => $sample['relative'],
                    'owner_reply' => $sample['reply'],
                    'owner_replied_at' => now()->subDays(max(0, $sample['days_ago'] - 1)),
                    'google_maps_uri' => 'https://maps.google.com/?q='.urlencode($sample['location']),
                    'source_mode' => 'synced_sandbox',
                    'is_visible' => true,
                    'reviewed_at' => now()->subDays($sample['days_ago']),
                ]
            );
            $count++;
        }

        return $count;
    }

    public function publicShowcaseData(?int $organizationId = null, ?int $propertyId = null, int $limit = 9): array
    {
        $orgId = $organizationId ?: Organization::query()->value('id');
        if (! $this->modules->isActive(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId)) {
            return [
                'enabled' => false,
                'summary' => null,
                'reviews' => [],
            ];
        }

        $baseQuery = GoogleBusinessReview::query()
            ->when($orgId, fn ($q) => $q->where('organization_id', $orgId))
            ->when($propertyId, fn ($q) => $q->where(fn ($sub) => $sub->whereNull('property_id')->orWhere('property_id', $propertyId)))
            ->where('is_visible', true);

        $mod = $this->modules->findModule(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId);
        $config = $this->modules->getConfig(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $orgId);
        $syncStatus = (string) ($config['last_sync_status'] ?? '');
        $configuredApiKey = trim((string) ($config['api_key'] ?? ''));

        // If an invalid API key is configured and failed sync, never pretend sandbox rows are live
        if ($syncStatus === 'error' || ($configuredApiKey !== '' && ! preg_match('/^AIza[0-9A-Za-z\-_]{25,60}$/', $configuredApiKey))) {
            $baseQuery->where('source_mode', 'live_google_api');
        } elseif ($configuredApiKey !== '') {
            $baseQuery->where('source_mode', 'live_google_api');
        }

        $all = (clone $baseQuery)->get();
        $reviews = (clone $baseQuery)
            ->orderByDesc('reviewed_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        $avgRating = $all->count() > 0 ? round((float) $all->avg('rating'), 1) : 0.0;
        $liveCount = $all->where('source_mode', 'live_google_api')->count();

        return [
            'enabled' => true,
            'summary' => [
                'average_rating' => $avgRating,
                'total_reviews' => $all->count(),
                'live_mode' => $syncStatus === 'error' ? 'api_error' : ($liveCount > 0 ? 'live_google_api' : 'unverified'),
                'last_synced_at' => $syncStatus === 'ok' ? $mod?->last_synced_at?->toIso8601String() : null,
                'last_sync_error' => $config['last_sync_error'] ?? null,
                'google_write_review_url' => $config['google_write_review_url'] ?? 'https://search.google.com/local/writereview',
            ],
            'reviews' => $reviews->map(fn (GoogleBusinessReview $r): array => [
                'id' => $r->id,
                'property_id' => $r->property_id,
                'business_location_name' => $r->business_location_name,
                'author_name' => $r->author_name,
                'author_photo_url' => $r->author_photo_url,
                'rating' => $r->rating,
                'comment' => $r->comment,
                'relative_time_description' => $r->relative_time_description ?? 'Recently on Google',
                'owner_reply' => $r->owner_reply,
                'google_maps_uri' => $r->google_maps_uri,
                'source_mode' => $r->source_mode,
            ])->all(),
        ];
    }

    public function adminReviewsForOrganization(?int $organizationId, int $limit = 25)
    {
        return GoogleBusinessReview::query()
            ->where('organization_id', $organizationId)
            ->orderByDesc('reviewed_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function toggleReviewVisibility(int $reviewId): ?GoogleBusinessReview
    {
        $rev = GoogleBusinessReview::query()->find($reviewId);
        if (! $rev) {
            return null;
        }

        $rev->update(['is_visible' => ! $rev->is_visible]);

        return $rev->fresh();
    }
}
