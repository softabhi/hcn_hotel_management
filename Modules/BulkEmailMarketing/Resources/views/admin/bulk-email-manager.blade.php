<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-aurora-indigo/15 px-3 py-0.5 text-[10px] font-bold uppercase tracking-[0.2em] text-aurora-indigo">Isolated Marketing Module</span>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brass-dark">Occasion Greetings · Offer Broadcasts · Custom CSV Mailer</span>
            </div>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Bulk Email Marketing & Festive Campaign Studio</h1>
            <p class="mt-1 text-sm text-slate-600">Select or customize occasion/offer email templates and broadcast to all Guest CRM customers or uploaded CSV contact lists.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.bulk-email.sample-csv') }}" class="rounded-full border border-stone-dark bg-white px-4 py-2 text-xs font-semibold text-obsidian shadow-xs transition hover:border-obsidian">
                Download Sample CSV ↓
            </a>
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 px-4 py-2 text-xs font-semibold text-emerald-900">
                Existing CRM Reachable Emails: <strong class="mono">{{ $crmPreviewCount }}</strong>
            </div>
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
            {{ $flashMessage }}
        </div>
    @endif

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 rounded-2xl border border-stone-dark/60 bg-white/80 p-1.5">
        <button type="button" wire:click="switchTab('composer')" class="rounded-xl px-4 py-2 text-xs font-semibold transition {{ $activeTab === 'composer' ? 'bg-obsidian text-ivory shadow-xs' : 'text-slate-600 hover:text-obsidian' }}">
            1. Launch Bulk Campaign (CRM / CSV)
        </button>
        <button type="button" wire:click="switchTab('templates')" class="rounded-xl px-4 py-2 text-xs font-semibold transition {{ $activeTab === 'templates' ? 'bg-obsidian text-ivory shadow-xs' : 'text-slate-600 hover:text-obsidian' }}">
            2. Occasion & Offer Templates ({{ $templates->count() }})
        </button>
        <button type="button" wire:click="switchTab('history')" class="rounded-xl px-4 py-2 text-xs font-semibold transition {{ $activeTab === 'history' ? 'bg-obsidian text-ivory shadow-xs' : 'text-slate-600 hover:text-obsidian' }}">
            3. Campaign Delivery Logs ({{ $campaigns->count() }})
        </button>
    </div>

    {{-- TAB 1: COMPOSER & TRIGGER --}}
    @if($activeTab === 'composer')
        <div class="grid gap-6 xl:grid-cols-12">
            <form wire:submit="triggerBulkCampaign" class="space-y-4 rounded-3xl border border-stone-dark/70 bg-white p-6 shadow-xs xl:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-dark/50 pb-3">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Compose & Trigger Bulk Broadcast</h2>
                    <span class="text-[11px] font-medium text-slate-500">Merge tags: <code class="rounded bg-stone px-1.5 py-0.5">&#123;&#123;name&#125;&#125;</code> <code class="rounded bg-stone px-1.5 py-0.5">&#123;&#123;brand_name&#125;&#125;</code> <code class="rounded bg-stone px-1.5 py-0.5">&#123;&#123;coupon_code&#125;&#125;</code></span>
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wider text-slate-600">Load Ready Occasion / Offer Template</label>
                    <div class="mt-1.5 flex flex-wrap gap-2">
                        @foreach($templates as $tpl)
                            <button type="button" wire:click="applyTemplateToComposer({{ $tpl->id }})" class="rounded-xl border px-3 py-1.5 text-xs font-semibold transition {{ $selectedTemplateId === $tpl->id ? 'border-aurora-indigo bg-aurora-indigo/10 text-aurora-indigo' : 'border-stone-dark/70 bg-ivory/60 text-slate-700 hover:border-obsidian' }}">
                                {{ $tpl->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Campaign Internal Title *</label>
                        <input type="text" wire:model="campaignTitle" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3.5 py-2 text-sm">
                        @error('campaignTitle') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Target Audience Source *</label>
                        <select wire:model.live="audienceSource" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3.5 py-2 text-sm">
                            <option value="all_customers">All Existing Guest CRM & Registered Customers ({{ $crmPreviewCount }})</option>
                            <option value="custom_csv">Upload / Paste Custom CSV Contact List Only</option>
                            <option value="both">Combined (All Existing Customers + Custom CSV Deduplicated)</option>
                        </select>
                    </div>
                </div>

                @if(in_array($audienceSource, ['custom_csv', 'both'], true))
                    <div class="rounded-2xl border border-dashed border-aurora-indigo/50 bg-indigo-50/40 p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-aurora-indigo">Custom CSV Contacts Upload</div>
                                <p class="text-xs text-slate-600">Upload a `.csv` file with columns `email,name,city` (or paste CSV lines below).</p>
                            </div>
                            <input type="file" wire:model="csvUpload" accept=".csv,.txt" class="text-xs">
                        </div>
                        <textarea wire:model="inlineCsvText" rows="3" placeholder="Optional quick paste CSV:&#10;email,name,city&#10;ananya@example.com,Ananya Roy,Kolkata" class="w-full rounded-xl border border-stone-dark/70 bg-white px-3 py-2 font-mono text-xs"></textarea>
                        @error('csvUpload') <p class="text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Email Subject Line *</label>
                        <input type="text" wire:model.live="campaignSubject" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Hero Banner Headline *</label>
                        <input type="text" wire:model.live="campaignHeadline" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-4">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Offer Badge</label>
                        <input type="text" wire:model.live="campaignOfferBadge" placeholder="FESTIVE 15% OFF" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Coupon Code</label>
                        <input type="text" wire:model.live="campaignCouponCode" placeholder="WELCOME10" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs uppercase">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">CTA Button Text</label>
                        <input type="text" wire:model.live="campaignCtaLabel" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">CTA Link URL</label>
                        <input type="text" wire:model.live="campaignCtaUrl" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-700">Email Message Body (HTML Supported) *</label>
                    <textarea wire:model.live="campaignBodyHtml" rows="6" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3.5 py-2 font-mono text-xs"></textarea>
                    @error('campaignBodyHtml') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="submit" class="rounded-full bg-obsidian px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-ivory shadow-sm transition hover:bg-emerald-deep">
                        Trigger Bulk Email Campaign Now →
                    </button>
                </div>
            </form>

            {{-- LIVE LUXURY EMAIL PREVIEW --}}
            <div class="rounded-3xl border border-stone-dark/70 bg-ivory/70 p-5 xl:col-span-5">
                <div class="mb-3 flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Live Branded Email Preview</span>
                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-900">Syncs Global Brand Logo & Name</span>
                </div>
                @php
                    $previewTags = [
                        '{'.'{name}'.'}' => 'Aarav Sen',
                        '{'.'{brand_name}'.'}' => config('app.name', 'HCN Hospitality'),
                        '{'.'{coupon_code}'.'}' => (string) $campaignCouponCode,
                    ];
                @endphp
                <div class="overflow-hidden rounded-2xl border border-stone-dark bg-white shadow-md">
                    <div class="bg-gradient-to-br from-obsidian via-indigo-950 to-emerald-deep p-5 text-ivory">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-brass-light">Subject: {{ strtr((string) $campaignSubject, $previewTags) }}</span>
                            @if($campaignOfferBadge)
                                <span class="rounded-full border border-brass/50 bg-white/10 px-2.5 py-0.5 text-[10px] font-bold text-brass-light">{{ $campaignOfferBadge }}</span>
                            @endif
                        </div>
                        <h3 class="mt-3 font-serif text-xl font-semibold text-ivory">
                            {{ strtr((string) $campaignHeadline, $previewTags) }}
                        </h3>
                    </div>
                    <div class="space-y-4 p-5 text-sm leading-relaxed text-slate-700">
                        <div>
                            {!! strtr((string) $campaignBodyHtml, $previewTags) !!}
                        </div>
                        @if($campaignCouponCode)
                            <div class="rounded-xl border border-dashed border-brass bg-ivory p-3 text-center">
                                <div class="text-[10px] font-bold uppercase tracking-widest text-brass-dark">Direct Privilege Code</div>
                                <div class="mono mt-1 text-lg font-bold tracking-widest text-emerald-deep">{{ $campaignCouponCode }}</div>
                            </div>
                        @endif
                        @if($campaignCtaLabel)
                            <div class="pt-1 text-center">
                                <span class="inline-block rounded-full bg-emerald-deep px-5 py-2 text-xs font-bold uppercase tracking-wider text-white">
                                    {{ $campaignCtaLabel }} →
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- TAB 2: TEMPLATES STUDIO --}}
    @if($activeTab === 'templates')
        <div class="grid gap-6 xl:grid-cols-12">
            <div class="space-y-3 xl:col-span-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Saved Occasion & Offer Templates</h2>
                    <button type="button" wire:click="resetNewTemplate" class="rounded-full bg-obsidian px-3.5 py-1.5 text-xs font-semibold text-ivory">+ New Template</button>
                </div>
                <div class="overflow-x-auto rounded-2xl border border-stone-dark/70 bg-white">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-stone-dark/60 bg-ivory/70 text-[10px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-3 py-2.5">#</th>
                                <th class="px-3 py-2.5">Template</th>
                                <th class="px-3 py-2.5">Category</th>
                                <th class="px-3 py-2.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-dark/40">
                            @foreach($templates as $idx => $tpl)
                                <tr class="hover:bg-ivory/50">
                                    <td class="mono px-3 py-2.5 font-semibold text-slate-500">{{ $idx + 1 }}</td>
                                    <td class="px-3 py-2.5">
                                        <div class="font-semibold text-obsidian">{{ $tpl->name }}</div>
                                        @if($tpl->coupon_code)
                                            <span class="mono text-[10px] text-emerald-700">Code: {{ $tpl->coupon_code }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 uppercase text-slate-600">{{ str_replace('_', ' ', $tpl->occasion_category) }}</td>
                                    <td class="px-3 py-2.5 text-right space-x-1.5">
                                        <button type="button" wire:click="editTemplate({{ $tpl->id }})" class="font-semibold text-aurora-indigo hover:underline">Edit</button>
                                        @if($isAdminOnly)
                                            <button type="button" wire:click="deleteTemplate({{ $tpl->id }})" class="font-semibold text-rose-600 hover:underline">Delete</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <form wire:submit="saveTemplate" class="space-y-3 rounded-3xl border border-stone-dark/70 bg-white p-6 shadow-xs xl:col-span-7">
                <h3 class="font-serif text-xl font-semibold text-obsidian">{{ $editingTemplateId ? 'Edit Occasion Template' : 'Create New Occasion Template' }}</h3>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Template Name *</label>
                        <input type="text" wire:model="tplName" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Occasion Category *</label>
                        <select wire:model="tplCategory" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-sm">
                            <option value="festive">Festive Greeting (Durga Puja / Diwali / New Year)</option>
                            <option value="special_offer">Special Discount / Seasonal Offer</option>
                            <option value="corporate">Corporate & Medical Extended Stay</option>
                            <option value="loyalty">Returning Guest Loyalty</option>
                            <option value="general">General Announcement</option>
                        </select>
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Default Subject *</label>
                        <input type="text" wire:model="tplSubject" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Hero Headline</label>
                        <input type="text" wire:model="tplHeadline" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-4">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Offer Badge</label>
                        <input type="text" wire:model="tplOfferBadge" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Coupon Code</label>
                        <input type="text" wire:model="tplCouponCode" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">CTA Label</label>
                        <input type="text" wire:model="tplCtaLabel" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">CTA URL</label>
                        <input type="text" wire:model="tplCtaUrl" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-700">HTML Body *</label>
                    <textarea wire:model="tplBodyHtml" rows="6" class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-full bg-obsidian px-5 py-2 text-xs font-bold uppercase tracking-wider text-ivory">Save Template</button>
                </div>
            </form>
        </div>
    @endif

    {{-- TAB 3: CAMPAIGN DELIVERY LOGS --}}
    @if($activeTab === 'history')
        <div class="grid gap-6 xl:grid-cols-12">
            <div class="overflow-x-auto rounded-3xl border border-stone-dark/70 bg-white p-5 xl:col-span-7">
                <h2 class="mb-3 font-serif text-xl font-semibold text-obsidian">Executed Bulk Campaigns</h2>
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-stone-dark/60 bg-ivory/70 text-[10px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-3 py-2.5">#</th>
                            <th class="px-3 py-2.5">Code & Title</th>
                            <th class="px-3 py-2.5">Audience</th>
                            <th class="px-3 py-2.5">Sent / Total</th>
                            <th class="px-3 py-2.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-dark/40">
                        @forelse($campaigns as $idx => $camp)
                            <tr class="hover:bg-ivory/50">
                                <td class="mono px-3 py-2.5 font-semibold text-slate-500">{{ $idx + 1 }}</td>
                                <td class="px-3 py-2.5">
                                    <div class="mono font-bold text-obsidian">{{ $camp->campaign_code }}</div>
                                    <div class="text-slate-600">{{ $camp->title }}</div>
                                </td>
                                <td class="px-3 py-2.5 uppercase text-slate-600">
                                    {{ str_replace('_', ' ', $camp->audience_source) }}
                                    @if($camp->csv_filename)
                                        <div class="text-[10px] text-aurora-indigo">{{ $camp->csv_filename }}</div>
                                    @endif
                                </td>
                                <td class="mono px-3 py-2.5 font-semibold text-emerald-700">{{ $camp->sent_count }} / {{ $camp->total_recipients }}</td>
                                <td class="px-3 py-2.5 text-right space-x-2">
                                    <button type="button" wire:click="$set('inspectCampaignId', {{ $camp->id }})" class="font-semibold text-aurora-indigo hover:underline">View Recipients</button>
                                    @if($isAdminOnly)
                                        <button type="button" wire:click="deleteCampaign({{ $camp->id }})" class="font-semibold text-rose-600 hover:underline">Delete</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-3 py-6 text-center text-slate-500">No bulk campaigns triggered yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="rounded-3xl border border-stone-dark/70 bg-white p-5 xl:col-span-5">
                <h3 class="font-serif text-lg font-semibold text-obsidian">
                    Recipient Delivery Register {{ $inspectedCampaign ? "· {$inspectedCampaign->campaign_code}" : '' }}
                </h3>
                @if($inspectedCampaign)
                    <div class="mt-3 max-h-96 overflow-y-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-stone-dark/50 text-[10px] uppercase text-slate-500">
                                <tr>
                                    <th class="py-2">#</th>
                                    <th class="py-2">Guest / Contact</th>
                                    <th class="py-2">Source</th>
                                    <th class="py-2 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-dark/30">
                                @foreach($inspectedCampaign->recipients as $rIdx => $rec)
                                    <tr>
                                        <td class="mono py-2 text-slate-400">{{ $rIdx + 1 }}</td>
                                        <td class="py-2">
                                            <div class="font-semibold text-obsidian">{{ $rec->recipient_name }}</div>
                                            <div class="mono text-[11px] text-slate-500">{{ $rec->recipient_email }}</div>
                                        </td>
                                        <td class="py-2 uppercase text-[10px] text-slate-600">{{ str_replace('_', ' ', $rec->source_type) }}</td>
                                        <td class="py-2 text-right">
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $rec->status === 'sent' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">{{ $rec->status }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="mt-4 text-xs text-slate-500">Select a campaign to inspect per-recipient delivery status.</p>
                @endif
            </div>
        </div>
    @endif
</div>
