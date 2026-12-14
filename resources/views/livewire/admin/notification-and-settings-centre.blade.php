<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">System Maintenance, OTA Version Manager, SMS/WhatsApp &amp; Gateways</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">System Settings, Updates &amp; Integration Centre</h1>
            <p class="mt-1 text-sm text-obsidian/70">Clear platform caches, inspect running version &amp; publish mobile app OTA updates, configure SMS/WhatsApp &amp; Indian Payment Gateways, and audit notification outbox logs.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 rounded-2xl border border-sandstone bg-alabaster p-1.5 text-xs font-semibold">
            @foreach([
                'all' => 'All Settings',
                'templates' => 'Email & Message Templates',
                'system' => 'Cache & App Version',
                'messaging' => 'SMS & WhatsApp (15)',
                'payments' => 'Indian Gateways (8)',
                'logs' => 'Outbox Logs',
            ] as $tabKey => $tabLabel)
                <button
                    type="button"
                    wire:click="$set('activeTab', '{{ $tabKey }}')"
                    class="rounded-xl px-3.5 py-2 transition {{ $activeTab === $tabKey ? 'bg-obsidian text-alabaster shadow-sm' : 'text-obsidian/70 hover:bg-linen hover:text-obsidian' }}"
                >
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">
            {{ $flashMessage }}
            @if($lastClickToChatUrl)
                <a href="{{ $lastClickToChatUrl }}" target="_blank" class="ml-3 font-bold underline">Open Generated WhatsApp Click-to-Chat Link ↗</a>
            @endif
        </div>
    @endif

    {{-- =====================================================================
         SECTION 1: SYSTEM CACHE CLEAR, RUNNING VERSION & UPDATEABLE APP VERSION
         ===================================================================== --}}
    @if(in_array($activeTab, ['all', 'system'], true))
        <div class="grid gap-6 lg:grid-cols-12">
            {{-- One-Click Cache Clear & Running Version Inspector --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-3xl border border-sandstone bg-alabaster p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass">Runtime Health &amp; Cache</p>
                            <h2 class="mt-1 font-serif text-xl font-semibold text-obsidian">System Cache &amp; Running Version</h2>
                        </div>
                        <span class="rounded-full bg-emerald-deep/15 px-3 py-1 font-mono text-[11px] font-bold text-emerald-deep">
                            OS v{{ $platformVersion }} (#{{ $platformBuild }})
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 rounded-2xl border border-sandstone/80 bg-linen/80 p-3.5 text-xs">
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-obsidian/55">Running Platform</span>
                            <strong class="font-mono text-sm text-obsidian">v{{ $platformVersion }} ({{ strtoupper($releaseChannel) }})</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-obsidian/55">Mobile App Target</span>
                            <strong class="font-mono text-sm text-emerald-deep">v{{ $latestAppVersion }} +{{ $latestBuildNumber }}</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-obsidian/55">PHP / Laravel</span>
                            <strong class="font-mono text-xs text-obsidian">PHP {{ PHP_VERSION }} · L{{ app()->version() }}</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-obsidian/55">Last Cache Clear</span>
                            <strong class="font-mono text-xs text-obsidian">
                                {{ !empty($versionMeta['last_cache_cleared_at']) ? \Carbon\Carbon::parse($versionMeta['last_cache_cleared_at'])->diffForHumans() : 'Ready' }}
                            </strong>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <button
                            type="button"
                            wire:click="checkRunningVersionUpdates"
                            class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-alabaster transition hover:bg-brass hover:text-obsidian"
                        >
                            ↻ Check Running Version &amp; Updates Now
                        </button>
                    </div>

                    @if($updateCheckResult)
                        <div class="mt-3 rounded-xl border border-emerald-deep/25 bg-emerald-deep/10 p-3 text-xs text-emerald-deep">
                            <div class="font-bold">
                                {{ $updateCheckResult['is_up_to_date'] ? '✓ Platform & App Target Synchronized' : '↑ Newer Target Published' }}
                            </div>
                            <p class="mt-1 text-[11px] text-obsidian/75">
                                Checked at {{ \Carbon\Carbon::parse($updateCheckResult['checked_at'])->format('d M Y H:i:s') }} · Min Supported App: v{{ $updateCheckResult['min_supported_version'] }} (+{{ $updateCheckResult['min_supported_build'] }})
                            </p>
                        </div>
                    @endif

                    <div class="mt-5 border-t border-sandstone/70 pt-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-obsidian/75">One-Click Cache Purge</p>
                        <p class="mt-0.5 text-[11px] text-obsidian/60">Safely clear compiled Blade views, route/config caches, and application cache keys without downtime.</p>
                        <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                            <button type="button" wire:click="clearSystemCache('all')" class="rounded-xl bg-emerald-deep px-3 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-obsidian">
                                Clear All Caches
                            </button>
                            <button type="button" wire:click="clearSystemCache('views')" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold text-obsidian hover:border-obsidian">
                                Clear Blade Views
                            </button>
                            <button type="button" wire:click="clearSystemCache('config_routes')" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold text-obsidian hover:border-obsidian">
                                Clear Config &amp; Routes
                            </button>
                            <button type="button" wire:click="clearSystemCache('application')" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold text-obsidian hover:border-obsidian">
                                Clear App Data Cache
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Updateable Mobile App & Platform Version Manager --}}
            <div class="lg:col-span-7">
                <div class="rounded-3xl border border-sandstone bg-alabaster p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">OTA &amp; Store Version Control</p>
                            <h2 class="mt-1 font-serif text-xl font-semibold text-obsidian">Updateable App &amp; Platform Version Manager</h2>
                            <p class="mt-1 text-xs text-obsidian/65">Synced live via <code class="rounded bg-linen px-1.5 py-0.5 font-mono">/api/v1/bootstrap</code> &amp; <code class="rounded bg-linen px-1.5 py-0.5 font-mono">/api/v1/system/version</code> to prompt or enforce Flutter App updates.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($forceUpdate)
                                <span class="rounded-full bg-amber-burnt/15 px-2.5 py-1 text-[10px] font-bold uppercase text-amber-burnt">Force Update ON</span>
                            @endif
                            @if($maintenanceMode)
                                <span class="rounded-full bg-rose-500/15 px-2.5 py-1 text-[10px] font-bold uppercase text-rose-700">Maintenance Mode</span>
                            @endif
                        </div>
                    </div>

                    <form wire:submit="saveAppVersionSettings" class="mt-5 space-y-4 text-xs">
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Running Platform Version</label>
                                <input type="text" wire:model="platformVersion" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Platform Build #</label>
                                <input type="number" wire:model="platformBuild" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Release Channel</label>
                                <select wire:model="releaseChannel" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <option value="stable">Stable Production</option>
                                    <option value="beta">Beta Preview</option>
                                    <option value="enterprise">Enterprise LTS</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-4">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Latest Flutter Version</label>
                                <input type="text" wire:model="latestAppVersion" placeholder="2.6.0" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono font-bold text-emerald-deep">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Latest Build #</label>
                                <input type="number" wire:model="latestBuildNumber" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Min Supported Ver.</label>
                                <input type="text" wire:model="minSupportedVersion" placeholder="2.0.0" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Min Build #</label>
                                <input type="number" wire:model="minSupportedBuild" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Google Play Store URL</label>
                                <input type="text" wire:model="androidStoreUrl" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Apple App Store URL</label>
                                <input type="text" wire:model="iosStoreUrl" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Direct APK Download URL</label>
                                <input type="text" wire:model="apkDirectDownloadUrl" placeholder="https://.../hcn-latest.apk" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">What's New / Release Notes (Shown in Flutter Update Sheet)</label>
                            <textarea wire:model="releaseNotes" rows="2" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs"></textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-sandstone/70 bg-linen/70 px-4 py-3">
                            <label class="inline-flex cursor-pointer items-center gap-2 font-semibold text-obsidian">
                                <input type="checkbox" wire:model="forceUpdate" class="h-4 w-4 rounded border-sandstone text-amber-burnt">
                                <span>Force Mandatory App Update when outdated</span>
                            </label>
                            <label class="inline-flex cursor-pointer items-center gap-2 font-semibold text-obsidian">
                                <input type="checkbox" wire:model="maintenanceMode" class="h-4 w-4 rounded border-sandstone text-rose-600">
                                <span>Enable App Maintenance Banner</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-alabaster transition hover:bg-emerald-deep">
                            Save &amp; Publish App Version Policy
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- =====================================================================
         SECTION 1B: EDITABLE EMAIL, WHATSAPP & SMS TEMPLATES STUDIO
         ===================================================================== --}}
    @if(in_array($activeTab, ['all', 'templates'], true))
        <div class="rounded-3xl border border-sandstone bg-alabaster p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sandstone/80 pb-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">Backend Editable Transactional Templates</p>
                    <h2 class="mt-1 font-serif text-2xl font-semibold text-obsidian">Email, WhatsApp &amp; SMS Templates Studio</h2>
                    <p class="mt-0.5 text-xs text-obsidian/65">Customize every system email subject &amp; body with dynamic guest/booking merge tags. Changes apply immediately across all dispatches.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    @foreach(['email' => 'Email Templates', 'whatsapp' => 'WhatsApp', 'sms' => 'SMS', 'all' => 'All Channels'] as $cKey => $cLabel)
                        <button type="button" wire:click="$set('templateChannelFilter', '{{ $cKey }}')" class="rounded-full px-3.5 py-1.5 font-semibold {{ $templateChannelFilter === $cKey ? 'bg-obsidian text-alabaster' : 'border border-sandstone bg-white text-obsidian' }}">
                            {{ $cLabel }}
                        </button>
                    @endforeach
                    <button type="button" wire:click="startNewTemplate('email')" class="rounded-full bg-emerald-deep px-4 py-1.5 font-bold text-white hover:bg-obsidian">
                        + New Email Template
                    </button>
                    @if(\Illuminate\Support\Facades\Route::has('admin.bulk-email'))
                        <a href="{{ route('admin.bulk-email') }}" wire:navigate class="rounded-full border border-brass/50 bg-brass/15 px-3.5 py-1.5 font-bold text-obsidian hover:bg-brass/25">
                            Bulk Email Campaign Module →
                        </a>
                    @endif
                </div>
            </div>

            <div class="mt-5 grid gap-6 lg:grid-cols-12">
                {{-- Left: Template List --}}
                <div class="space-y-2.5 lg:col-span-6" data-js-list data-page-size="6" data-pager-key="email-templates-studio">
                    @forelse($templates as $tpl)
                        <div class="rounded-2xl border {{ $editingTemplateId === $tpl->id ? 'border-aurora-indigo bg-indigo-50/40' : 'border-sandstone/80 bg-white' }} p-4 text-xs">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded bg-obsidian px-2 py-0.5 font-mono text-[9px] font-bold uppercase text-brass-light">{{ $tpl->channel }}</span>
                                        <span class="font-mono text-[11px] font-bold text-aurora-indigo">{{ $tpl->event_key }}</span>
                                    </div>
                                    <p class="mt-1 font-serif text-base font-bold text-obsidian">{{ $tpl->name }}</p>
                                    @if($tpl->subject)
                                        <p class="mt-0.5 text-[11px] font-semibold text-obsidian/75">Subject: {{ $tpl->subject }}</p>
                                    @endif
                                    <p class="mt-1 line-clamp-2 text-[11px] text-obsidian/65">{{ $tpl->body }}</p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" wire:click="toggleTemplateActive({{ $tpl->id }})" class="rounded-lg px-2.5 py-1 text-[10px] font-bold uppercase {{ $tpl->is_active ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-stone-warm text-obsidian/60' }}">
                                        {{ $tpl->is_active ? 'Active' : 'Paused' }}
                                    </button>
                                    <button type="button" wire:click="editTemplate({{ $tpl->id }})" class="rounded-lg border border-sandstone bg-linen px-2.5 py-1 font-semibold text-obsidian hover:border-obsidian">
                                        Edit
                                    </button>
                                    @if($isAdmin)
                                        <button type="button" wire:click="deleteTemplate({{ $tpl->id }})" wire:confirm="Delete template '{{ $tpl->name }}'?" class="rounded-lg bg-rose-50 px-2 py-1 font-semibold text-rose-700 hover:bg-rose-100">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="rounded-2xl border border-dashed border-sandstone bg-white/70 p-6 text-center text-xs text-obsidian/60">
                            No templates found for this channel filter. Click <strong>+ New Email Template</strong> to create one.
                        </p>
                    @endforelse
                </div>

                {{-- Right: Template Editor + Merge Variables + Live Preview --}}
                <div class="rounded-2xl border border-sandstone bg-white p-5 lg:col-span-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-serif text-lg font-bold text-obsidian">
                            {{ $editingTemplateId ? "Editing Template #{$editingTemplateId}" : 'Create / Customize Template' }}
                        </h3>
                        @if($editingTemplateId)
                            <button type="button" wire:click="startNewTemplate('email')" class="text-xs font-semibold text-aurora-indigo hover:underline">Reset / Create New</button>
                        @endif
                    </div>

                    <form wire:submit="saveTemplate" class="mt-3 space-y-3 text-xs">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Channel</label>
                                <select wire:model.live="tplChannel" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold text-obsidian">
                                    <option value="email">Email (HTML Branded Layout)</option>
                                    <option value="whatsapp">WhatsApp</option>
                                    <option value="sms">SMS</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Trigger Event Key</label>
                                <select wire:model="tplEventKey" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-obsidian">
                                    <option value="booking.enquiry_created">booking.enquiry_created</option>
                                    <option value="booking.confirmed">booking.confirmed</option>
                                    <option value="payment.received">payment.received</option>
                                    <option value="invoice.issued">invoice.issued</option>
                                    <option value="guest.checked_in">guest.checked_in</option>
                                    <option value="guest.checked_out">guest.checked_out</option>
                                    <option value="booking.cancelled">booking.cancelled</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Template Friendly Name *</label>
                            <input type="text" wire:model="tplName" required placeholder="e.g. Confirmed Reservation Email Voucher" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-semibold text-obsidian">
                        </div>

                        @if($tplChannel === 'email')
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Email Subject Line *</label>
                                <input type="text" wire:model.live="tplSubject" placeholder="Confirmed Stay &#123;&#123;booking_number&#125;&#125; at &#123;&#123;property_name&#125;&#125;" class="mt-1 w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-obsidian">
                            </div>
                        @endif

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/70">Message Body *</label>
                                <div class="flex flex-wrap gap-1">
                                    @foreach(['guest_name', 'booking_number', 'property_name', 'check_in', 'check_out', 'amount'] as $mTag)
                                        <button type="button" wire:click="appendMergeTagToBody('{{ $mTag }}')" class="rounded bg-aurora-indigo/10 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-aurora-indigo hover:bg-aurora-indigo hover:text-white">
                                            +&#123;&#123;{{ $mTag }}&#125;&#125;
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <textarea wire:model.live="tplBody" rows="4" required class="mt-1.5 w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs leading-relaxed text-obsidian"></textarea>
                        </div>

                        {{-- Live Interpolated Preview --}}
                        @if($tplBody !== '')
                            @php
                                $sampleVars = [
                                    '{{guest_name}}' => 'Dr. Indranil Mukherjee',
                                    '{{booking_number}}' => 'HCN-MUK-261115',
                                    '{{property_name}}' => 'HCN Guest House Mukundapur',
                                    '{{check_in}}' => now()->format('d M Y'),
                                    '{{check_out}}' => now()->addDays(2)->format('d M Y'),
                                    '{{amount}}' => '₹6,400.00',
                                ];
                                $previewSubj = strtr($tplSubject ?: '(No Subject)', $sampleVars);
                                $previewBody = strtr($tplBody, $sampleVars);
                            @endphp
                            <div class="rounded-xl border border-emerald-deep/25 bg-emerald-deep/[0.05] p-3 text-[11px]">
                                <span class="font-bold uppercase tracking-wider text-emerald-deep">Live Sample Preview:</span>
                                @if($tplChannel === 'email')
                                    <p class="mt-1 font-semibold text-obsidian">Subject: {{ $previewSubj }}</p>
                                @endif
                                <p class="mt-1 whitespace-pre-line text-obsidian/80">{{ $previewBody }}</p>
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-1">
                            <label class="inline-flex items-center gap-2 font-semibold text-obsidian">
                                <input type="checkbox" wire:model="tplIsActive" class="rounded text-emerald-deep">
                                <span>Template Active</span>
                            </label>
                            <button type="submit" class="rounded-xl bg-obsidian px-5 py-2.5 font-bold uppercase tracking-wider text-alabaster hover:bg-emerald-deep">
                                {{ $editingTemplateId ? 'Update Template' : 'Save New Template' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- =====================================================================
         SECTION 2: MODULAR SMS & WHATSAPP (15 PROVIDERS) + INDIAN PAYMENTS (8)
         ===================================================================== --}}
    @if(in_array($activeTab, ['all', 'messaging', 'payments'], true))
        <div class="grid gap-6 lg:grid-cols-2">
            @if(in_array($activeTab, ['all', 'messaging'], true))
                <div class="rounded-3xl border border-sandstone bg-alabaster p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-deep">Modular Messaging · 15 Providers</p>
                            <h2 class="mt-1 font-serif text-xl font-semibold text-obsidian">SMS &amp; WhatsApp Providers in Settings</h2>
                            <p class="mt-0.5 text-xs text-obsidian/65">MSG91, Fast2SMS, Textlocal, Kaleyra, 2Factor, Meta Cloud API, Interakt, WATI, AiSensy, Gupshup &amp; Twilio.</p>
                        </div>
                        @if($smsModuleActive && \Illuminate\Support\Facades\Route::has('admin.sms-whatsapp'))
                            <a href="{{ route('admin.sms-whatsapp') }}" wire:navigate class="rounded-xl bg-obsidian px-3.5 py-2 text-[11px] font-bold uppercase tracking-wider text-alabaster hover:bg-brass hover:text-obsidian">
                                Full API Setup →
                            </a>
                        @else
                            <a href="{{ route('admin.modules') }}" wire:navigate class="rounded-xl border border-sandstone bg-linen px-3 py-1.5 text-[11px] font-bold text-obsidian">
                                Enable Module →
                            </a>
                        @endif
                    </div>

                    @if($smsModuleActive && $smsProviders->isNotEmpty())
                        <div class="mt-4 space-y-2 text-xs" data-js-list data-page-size="6" data-pager-key="settings-sms-wa">
                            @foreach($smsProviders as $sp)
                                <div class="flex items-center justify-between gap-3 rounded-xl border border-sandstone/70 bg-linen/75 px-3.5 py-2.5">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="rounded bg-obsidian px-1.5 py-0.5 font-mono text-[9px] font-bold uppercase text-brass-light">{{ $sp->channel }}</span>
                                            <span class="font-semibold text-obsidian">{{ $sp->display_name }}</span>
                                            @if($sp->is_default)
                                                <span class="rounded bg-emerald-deep/15 px-1.5 py-0.5 text-[9px] font-bold uppercase text-emerald-deep">Default</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-[11px] text-obsidian/60">{{ $sp->subtitle }} · Mode: {{ strtoupper($sp->mode) }}</p>
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="quickToggleMessagingProvider({{ $sp->id }})"
                                        class="rounded-lg px-3 py-1 text-[11px] font-bold uppercase {{ $sp->is_enabled ? 'bg-emerald-deep text-alabaster' : 'border border-sandstone bg-white text-obsidian/65' }}"
                                    >
                                        {{ $sp->is_enabled ? 'Enabled' : 'Enable' }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-4 rounded-2xl border border-dashed border-sandstone bg-linen/60 p-4 text-xs text-obsidian/70">
                            The <strong>SMS &amp; WhatsApp Automation Hub</strong> module is currently disabled or uninstalled. Activate it in <a href="{{ route('admin.modules') }}" class="font-bold underline">Modules &amp; Package Installer</a> to configure 15 SMS &amp; WhatsApp gateways here.
                        </div>
                    @endif
                </div>
            @endif

            @if(in_array($activeTab, ['all', 'payments'], true))
                <div class="rounded-3xl border border-sandstone bg-alabaster p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass">Modular Checkout · 8 Gateways</p>
                            <h2 class="mt-1 font-serif text-xl font-semibold text-obsidian">Indian Payment Gateways &amp; UPI QR</h2>
                            <p class="mt-0.5 text-xs text-obsidian/65">Razorpay, PhonePe PG, Paytm PG, Cashfree, PayU, CCAvenue, Easebuzz &amp; 0%-MDR Dynamic UPI QR.</p>
                        </div>
                        @if($pgModuleActive && \Illuminate\Support\Facades\Route::has('admin.payment-gateways'))
                            <a href="{{ route('admin.payment-gateways') }}" wire:navigate class="rounded-xl bg-obsidian px-3.5 py-2 text-[11px] font-bold uppercase tracking-wider text-alabaster hover:bg-brass hover:text-obsidian">
                                Configure API Keys →
                            </a>
                        @else
                            <a href="{{ route('admin.modules') }}" wire:navigate class="rounded-xl border border-sandstone bg-linen px-3 py-1.5 text-[11px] font-bold text-obsidian">
                                Enable Module →
                            </a>
                        @endif
                    </div>

                    @if($pgModuleActive && $paymentGateways->isNotEmpty())
                        <div class="mt-4 space-y-2 text-xs" data-js-list data-page-size="6" data-pager-key="settings-indian-pg">
                            @foreach($paymentGateways as $gw)
                                <div class="flex items-center justify-between gap-3 rounded-xl border border-sandstone/70 bg-linen/75 px-3.5 py-2.5">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-obsidian">{{ $gw->display_name }}</span>
                                            <span class="rounded bg-obsidian/10 px-1.5 py-0.5 font-mono text-[9px] font-bold uppercase text-obsidian">{{ $gw->mode }}</span>
                                            @if($gw->is_default)
                                                <span class="rounded bg-emerald-deep/15 px-1.5 py-0.5 text-[9px] font-bold uppercase text-emerald-deep">Default</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-[11px] text-obsidian/60">{{ $gw->badge_label }}</p>
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="quickTogglePaymentGateway({{ $gw->id }})"
                                        class="rounded-lg px-3 py-1 text-[11px] font-bold uppercase {{ $gw->is_enabled ? 'bg-emerald-deep text-alabaster' : 'border border-sandstone bg-white text-obsidian/65' }}"
                                    >
                                        {{ $gw->is_enabled ? 'Active' : 'Enable' }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-4 rounded-2xl border border-dashed border-sandstone bg-linen/60 p-4 text-xs text-obsidian/70">
                            The <strong>Indian Payment Gateways &amp; UPI Suite</strong> module is currently disabled or uninstalled. Activate it in <a href="{{ route('admin.modules') }}" class="font-bold underline">Modules &amp; Package Installer</a>.
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    {{-- =====================================================================
         SECTION 3: GOOGLE OAUTH, ROUTING RULES & OUTBOX DELIVERY LOGS (ADMIN CRUD)
         ===================================================================== --}}
    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left Column: Live Google OAuth, Routing Rules & Send Test --}}
        <div class="space-y-6 lg:col-span-5">
            @php
                $googleOAuth = app(\App\Services\GoogleOAuthConfigService::class);
                $isGoogleLive = $googleOAuth->isLiveConfigured();
            @endphp
            <div class="rounded-2xl border border-indigo-500/25 bg-alabaster p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">Single Sign-On · Web &amp; App</p>
                        <h2 class="mt-0.5 font-serif text-lg font-semibold text-obsidian">Live Google OAuth 2.0</h2>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $isGoogleLive ? 'bg-emerald-deep/15 text-emerald-deep' : 'bg-amber-500/15 text-amber-800' }}">
                        {{ $isGoogleLive ? 'Live OAuth Active' : 'Sandbox Fallback' }}
                    </span>
                </div>
                <p class="mt-1.5 text-xs text-obsidian/65">
                    Enter your Google Cloud Console Web OAuth Client ID &amp; Secret to activate real Google Sign-In across Web Guest Login, Web Register, and the Flutter Mobile App.
                </p>

                <div class="mt-3 rounded-xl border border-sandstone bg-linen/80 p-3 text-[11px] text-obsidian/80">
                    <div class="font-semibold text-obsidian">Authorized Redirect URI (Google Console):</div>
                    <code class="mt-1 block break-all rounded bg-white px-2 py-1 font-mono text-[11px] text-indigo-800">{{ request()->getSchemeAndHttpHost() }}/auth/google/callback</code>
                    <div class="mt-2 font-semibold text-obsidian">Flutter Android Package: <code class="font-mono text-emerald-deep">com.hcnhospitality.hcn_hospitality_app</code></div>
                </div>

                <form wire:submit="saveGoogleOAuthConfig" class="mt-4 space-y-3 text-xs">
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-obsidian/70">Web OAuth Client ID</label>
                        <input type="text" wire:model="googleClientId" placeholder="xxxx.apps.googleusercontent.com" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-obsidian/70">Web OAuth Client Secret</label>
                        <input type="password" wire:model="googleClientSecret" placeholder="GOCSPX-..." class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-xs">
                    </div>
                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-obsidian/65">Android Client ID (Opt.)</label>
                            <input type="text" wire:model="googleAndroidClientId" placeholder="Android OAuth Client ID" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-obsidian/65">iOS Client ID (Opt.)</label>
                            <input type="text" wire:model="googleIosClientId" placeholder="iOS OAuth Client ID" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono text-[11px]">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-[11px] text-obsidian/75">
                        <input type="checkbox" wire:model="googleSandboxFallback" class="rounded border-sandstone text-emerald-deep">
                        <span>Allow Local Sandbox Picker when Client ID/Secret are empty (local/dev only)</span>
                    </label>
                    <button type="submit" class="btn-aurora w-full rounded-xl px-4 py-2.5 text-xs font-semibold uppercase tracking-wider">
                        Save &amp; Activate Google OAuth
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Send Test WhatsApp / SMS / Email Dispatch</h2>
                <p class="mt-1 text-xs text-obsidian/65">Runs synchronously through the outbox, template &amp; modular SMS/WhatsApp provider engine.</p>
                <form wire:submit="sendTest" class="mt-4 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <select wire:model="testChannel" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="whatsapp">WhatsApp (Provider / Sandbox)</option>
                            <option value="sms">SMS (DLT Provider / Sandbox)</option>
                            <option value="email">Email (SMTP / Log)</option>
                        </select>
                        <select wire:model="testEventKey" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="booking.confirmed">Booking Confirmed</option>
                            <option value="booking.enquiry_created">New Enquiry Alert</option>
                            <option value="payment.received">Payment Receipt</option>
                            <option value="guest.checked_in">Welcome Check-In</option>
                        </select>
                    </div>
                    <input type="text" wire:model="testRecipient" placeholder="+919830011223 or email@domain.com" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        Dispatch Test Notification
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Event Routing Rules</h2>
                <div class="mt-3 space-y-2.5 text-xs" data-js-list data-page-size="6" data-pager-key="notif-rules">
                    @foreach($rules as $rule)
                        <div class="rounded-xl border border-sandstone/80 bg-linen p-3.5">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-obsidian">{{ $rule->event_key }}</span>
                                <span class="font-mono text-[10px] text-obsidian/60">{{ $rule->property?->code ?? 'GLOBAL' }}</span>
                            </div>
                            <div class="mt-2.5 flex flex-wrap gap-1.5">
                                <button type="button" wire:click="toggleRuleFlag({{ $rule->id }}, 'notify_guest_email')" class="rounded-lg border px-2 py-1 text-[11px] {{ $rule->notify_guest_email ? 'border-emerald-deep bg-emerald-deep/10 font-semibold text-emerald-deep' : 'border-sandstone text-obsidian/55' }}">Guest Email</button>
                                <button type="button" wire:click="toggleRuleFlag({{ $rule->id }}, 'notify_guest_whatsapp')" class="rounded-lg border px-2 py-1 text-[11px] {{ $rule->notify_guest_whatsapp ? 'border-emerald-deep bg-emerald-deep/10 font-semibold text-emerald-deep' : 'border-sandstone text-obsidian/55' }}">Guest WA</button>
                                <button type="button" wire:click="toggleRuleFlag({{ $rule->id }}, 'notify_property_team_email')" class="rounded-lg border px-2 py-1 text-[11px] {{ $rule->notify_property_team_email ? 'border-emerald-deep bg-emerald-deep/10 font-semibold text-emerald-deep' : 'border-sandstone text-obsidian/55' }}">Team Email</button>
                                <button type="button" wire:click="toggleRuleFlag({{ $rule->id }}, 'notify_owner_whatsapp')" class="rounded-lg border px-2 py-1 text-[11px] {{ $rule->notify_owner_whatsapp ? 'border-emerald-deep bg-emerald-deep/10 font-semibold text-emerald-deep' : 'border-sandstone text-obsidian/55' }}">Owner WA</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Core Integration Drivers</h2>
                <div class="mt-3 space-y-2 text-xs" data-js-list data-page-size="6" data-pager-key="notif-providers">
                    @foreach($integrations as $cfg)
                        <div class="flex items-center justify-between rounded-xl bg-linen px-3.5 py-2.5">
                            <div>
                                <span class="font-mono font-bold uppercase text-obsidian">{{ str_replace('_', ' ', $cfg->provider_key) }}</span>
                                <span class="ml-2 text-[11px] text-obsidian/65">Mode: {{ strtoupper($cfg->mode) }}</span>
                            </div>
                            <button type="button" wire:click="toggleIntegrationMode({{ $cfg->id }})" class="rounded-lg border border-sandstone px-3 py-1 font-semibold hover:border-obsidian">
                                {{ $cfg->is_enabled ? 'Enabled (Live/Active)' : 'Sandbox Mode' }}
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Column: Delivery Logs with S.No. & Admin View / Edit / Delete --}}
        <div class="space-y-6 lg:col-span-7">
            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="flex items-center justify-between border-b border-sandstone px-5 py-4">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Outbox Delivery Logs ({{ $logs->count() }})</h2>
                    @if($isAdmin)
                        <span class="rounded-full bg-obsidian/10 px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase text-obsidian">Admin CRUD Enabled</span>
                    @endif
                </div>

                @if($editingLogId && $isAdmin)
                    <form wire:submit="saveEditedLog" class="border-b border-sandstone bg-linen/80 p-4 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold uppercase tracking-wider text-obsidian">Edit Notification Log #{{ $editingLogId }}</span>
                            <button type="button" wire:click="$set('editingLogId', null)" class="text-obsidian/60 hover:text-obsidian">Cancel ✕</button>
                        </div>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <input type="text" wire:model="editLogRecipient" placeholder="Recipient" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                            <select wire:model="editLogStatus" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                <option value="sent_sandbox">sent_sandbox</option>
                                <option value="sent_live">sent_live</option>
                                <option value="failed">failed</option>
                                <option value="skipped_no_consent">skipped_no_consent</option>
                            </select>
                        </div>
                        <textarea wire:model="editLogContent" rows="2" class="mt-2.5 w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                        <div class="mt-2.5 flex justify-end">
                            <button type="submit" class="rounded-xl bg-emerald-deep px-4 py-2 font-bold text-alabaster">Save Log Update</button>
                        </div>
                    </form>
                @endif

                <div class="divide-y divide-sandstone/70 text-xs" data-js-list data-page-size="10" data-pager-key="notif-logs">
                    @forelse($logs as $idx => $log)
                        <div class="p-4 hover:bg-stone-warm/30">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded bg-linen px-2 py-0.5 font-mono text-[10px] font-bold text-obsidian/70">#{{ $idx + 1 }}</span>
                                    <span class="rounded bg-obsidian px-2 py-0.5 font-mono text-[10px] font-semibold uppercase text-brass-light">{{ $log->channel }}</span>
                                    <span class="font-mono font-semibold text-obsidian">{{ $log->event_key }}</span>
                                    <span class="font-mono text-[11px] text-obsidian/65">→ {{ $log->recipient_address }}</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold uppercase {{ $log->status === 'failed' ? 'bg-amber-burnt/15 text-amber-burnt' : 'bg-emerald-deep/10 text-emerald-deep' }}">
                                        {{ str_replace('_', ' ', $log->status) }}
                                    </span>
                                    @if($log->status === 'failed')
                                        <button type="button" wire:click="retryDelivery({{ $log->id }})" class="rounded-lg bg-obsidian px-2.5 py-1 text-[10px] font-semibold text-alabaster">Retry</button>
                                    @endif
                                    @if($log->click_to_chat_url)
                                        <a href="{{ $log->click_to_chat_url }}" target="_blank" class="rounded-lg border border-emerald-deep/40 px-2.5 py-1 text-[10px] font-semibold text-emerald-deep">wa.me ↗</a>
                                    @endif
                                    @if($isAdmin)
                                        <button type="button" wire:click="viewLog({{ $log->id }})" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[10px] font-semibold text-obsidian hover:border-obsidian">View</button>
                                        <button type="button" wire:click="openEditLog({{ $log->id }})" class="rounded-lg border border-indigo-200 bg-indigo-50 px-2 py-1 text-[10px] font-semibold text-indigo-800 hover:bg-indigo-100">Edit</button>
                                        <button type="button" wire:click="deleteLog({{ $log->id }})" wire:confirm="Delete this delivery log permanently?" class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-[10px] font-semibold text-rose-700 hover:bg-rose-100">Delete</button>
                                    @endif
                                </div>
                            </div>
                            <p class="mt-2 line-clamp-2 text-[11px] text-obsidian/70">{{ $log->rendered_content }}</p>

                            @if($viewingLogId === $log->id && $isAdmin)
                                <div class="mt-3 rounded-xl border border-sandstone bg-linen/90 p-3 font-mono text-[11px] text-obsidian/80">
                                    <div><strong>Provider:</strong> {{ $log->provider_name }} · <strong>Message ID:</strong> {{ $log->provider_message_id ?? 'N/A' }}</div>
                                    <div><strong>Recipient Type:</strong> {{ $log->recipient_type }} · <strong>Created:</strong> {{ $log->created_at?->format('d M Y H:i:s') }}</div>
                                    <div class="mt-1.5 whitespace-pre-wrap rounded bg-white p-2">{{ $log->rendered_content }}</div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="p-6 text-center text-obsidian/60">No notifications dispatched yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
