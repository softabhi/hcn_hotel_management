<div class="space-y-6">
    <div class="glass-card rounded-3xl p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-aurora-indigo">Editable Frontend Engine</p>
                <h1 class="mt-1 font-serif text-3xl font-bold text-obsidian">Website Content CMS Studio</h1>
                <p class="mt-1 text-sm text-charcoal/70">Update public copy, hero headlines, aurora bento pillars, curatorial experiences, FAQs, legal policies & guest testimonials in real time.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}" target="_blank" class="rounded-xl border border-sandstone bg-white/80 px-4 py-2 text-xs font-semibold text-obsidian transition hover:border-aurora-indigo hover:text-aurora-indigo">
                    Preview Live Site &nearr;
                </a>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2 border-t border-sandstone/70 pt-4">
            @foreach([
                'hero_brand' => '1. Global Bar, Hero & Stats',
                'sections_story' => '2. Pillars, Experiences & Story',
                'faqs_policies' => '3. FAQs & Policies',
                'reviews_enquiries' => '4. Reviews & Enquiries',
            ] as $tabKey => $tabLabel)
                <button wire:click="switchTab('{{ $tabKey }}')"
                        type="button"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeTab === $tabKey ? 'btn-aurora text-white shadow-md' : 'border border-sandstone bg-white/80 text-charcoal hover:border-aurora-indigo' }}">
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-aurora-emerald/30 bg-aurora-emerald/10 px-5 py-3 text-sm font-medium text-forest">
            {{ $flashMessage }}
        </div>
    @endif

    @if($activeTab === 'hero_brand')
        <form wire:submit="saveGlobalAndHero" class="grid gap-6 lg:grid-cols-12">
            <div class="glass-card rounded-3xl p-6 space-y-5 lg:col-span-7">
                <div class="flex items-center justify-between border-b border-sandstone/70 pb-3">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Homepage Hero & Announcement Ribbon</h2>
                    <button type="button" wire:click="resetSectionDefaults('home_hero')" class="text-[11px] font-semibold text-aurora-rose hover:underline">Restore Hero Defaults</button>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="flex items-center gap-2 text-xs font-semibold text-charcoal">
                            <input type="checkbox" wire:model="globalBar.announcement_enabled" class="rounded border-sandstone text-aurora-emerald">
                            Enable Top Announcement Ribbon Across Public Site
                        </label>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-charcoal/70">Ribbon Badge</label>
                        <input type="text" wire:model="globalBar.announcement_badge" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-charcoal/70">Primary Reserve CTA Label</label>
                        <input type="text" wire:model="globalBar.reserve_button_label" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-charcoal/70">Announcement Message</label>
                        <input type="text" wire:model="globalBar.announcement_text" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-charcoal/70">Ribbon CTA Text</label>
                        <input type="text" wire:model="globalBar.announcement_cta_label" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-charcoal/70">Ribbon CTA URL</label>
                        <input type="text" wire:model="globalBar.announcement_cta_url" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                    </div>
                </div>

                <div class="border-t border-sandstone/70 pt-4 space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-aurora-indigo">Hero Typography & Direct Promo</h3>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-charcoal/70">Eyebrow Tag</label>
                            <input type="text" wire:model="homeHero.eyebrow" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-charcoal/70">Headline Prefix</label>
                            <input type="text" wire:model="homeHero.headline_prefix" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-charcoal/70">Gradient Highlight Words</label>
                            <input type="text" wire:model="homeHero.headline_gradient" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs font-semibold text-aurora-indigo">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-charcoal/70">Headline Suffix</label>
                            <input type="text" wire:model="homeHero.headline_suffix" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-charcoal/70">Hero Subtitle</label>
                            <textarea wire:model="homeHero.subtitle" rows="3" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-charcoal/70">Promo Code Pill</label>
                            <input type="text" wire:model="homeHero.promo_code" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs font-mono font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-charcoal/70">Promo Description</label>
                            <input type="text" wire:model="homeHero.promo_label" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-charcoal/70">Hero Architectural Image Path / URL</label>
                            <input type="text" wire:model="homeHero.hero_image" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs">
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card rounded-3xl p-6 space-y-5 lg:col-span-5">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Marquee Ticker & Animated KPI Counters</h2>
                <div>
                    <label class="block text-xs font-semibold text-charcoal/70">Scrolling Marquee Items (one highlight per line)</label>
                    <textarea wire:model="marqueeLines" rows="6" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs leading-relaxed"></textarea>
                </div>

                <div class="space-y-3 border-t border-sandstone/70 pt-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-aurora-emerald">Hero Count-Up Metrics (4 Cards)</p>
                    @foreach($homeStats as $i => $st)
                        <div class="grid grid-cols-12 gap-2 rounded-xl border border-sandstone/80 bg-white/70 p-2.5 text-xs">
                            <div class="col-span-3">
                                <label class="text-[10px] text-charcoal/60">Value</label>
                                <input type="text" wire:model="homeStats.{{ $i }}.value" class="mt-0.5 w-full rounded-lg border border-sandstone px-2 py-1 text-xs font-bold">
                            </div>
                            <div class="col-span-3">
                                <label class="text-[10px] text-charcoal/60">Suffix</label>
                                <input type="text" wire:model="homeStats.{{ $i }}.suffix" class="mt-0.5 w-full rounded-lg border border-sandstone px-2 py-1 text-xs">
                            </div>
                            <div class="col-span-6">
                                <label class="text-[10px] text-charcoal/60">Label</label>
                                <input type="text" wire:model="homeStats.{{ $i }}.label" class="mt-0.5 w-full rounded-lg border border-sandstone px-2 py-1 text-xs font-semibold">
                            </div>
                            <div class="col-span-8">
                                <label class="text-[10px] text-charcoal/60">Sub-note</label>
                                <input type="text" wire:model="homeStats.{{ $i }}.note" class="mt-0.5 w-full rounded-lg border border-sandstone px-2 py-1 text-xs">
                            </div>
                            <div class="col-span-4">
                                <label class="text-[10px] text-charcoal/60">Accent</label>
                                <select wire:model="homeStats.{{ $i }}.accent" class="mt-0.5 w-full rounded-lg border border-sandstone px-2 py-1 text-xs">
                                    <option value="emerald">Emerald</option>
                                    <option value="indigo">Indigo</option>
                                    <option value="brass">Brass</option>
                                    <option value="rose">Rose</option>
                                    <option value="teal">Teal</option>
                                    <option value="violet">Violet</option>
                                </select>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-sandstone/70 pt-4 space-y-2.5">
                    <p class="text-xs font-bold uppercase tracking-wider text-aurora-amber">Footer Brand & Social Links</p>
                    <textarea wire:model="globalBar.footer_tagline" rows="2" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 text-xs"></textarea>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" wire:model="globalBar.social_instagram" placeholder="Instagram URL" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5 text-xs">
                        <input type="text" wire:model="globalBar.social_facebook" placeholder="Facebook URL" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5 text-xs">
                        <input type="text" wire:model="globalBar.social_linkedin" placeholder="LinkedIn URL" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5 text-xs">
                        <input type="text" wire:model="globalBar.social_youtube" placeholder="YouTube URL" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5 text-xs">
                    </div>
                </div>

                <button type="submit" class="btn-aurora w-full rounded-2xl py-3 text-sm font-semibold text-white shadow-lg">
                    Publish Global Bar, Hero & Stats
                </button>
            </div>
        </form>
    @elseif($activeTab === 'sections_story')
        <form wire:submit="saveSectionsAndStory" class="space-y-6">
            <div class="glass-card rounded-3xl p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-serif text-xl font-semibold text-obsidian">Luxury Pillars Bento Grid ({{ count($homePillars) }})</h2>
                        <p class="text-xs text-charcoal/70">Mixed aurora glass cards showcased on the public landing page.</p>
                    </div>
                    <button type="button" wire:click="addPillar" class="rounded-xl border border-aurora-indigo/40 bg-aurora-indigo/10 px-3 py-1.5 text-xs font-semibold text-aurora-indigo hover:bg-aurora-indigo/20">
                        + Add Pillar Card
                    </button>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    @foreach($homePillars as $idx => $pillar)
                        <div class="rounded-2xl border border-sandstone bg-white/80 p-4 space-y-2.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono font-bold text-aurora-indigo">Pillar #{{ $pillar['number'] ?? ($idx + 1) }}</span>
                                <button type="button" wire:click="removePillar({{ $idx }})" class="text-[11px] font-semibold text-aurora-rose hover:underline">Remove</button>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <input type="text" wire:model="homePillars.{{ $idx }}.number" placeholder="01" class="rounded-lg border border-sandstone px-2 py-1">
                                <input type="text" wire:model="homePillars.{{ $idx }}.tag" placeholder="Tag" class="col-span-2 rounded-lg border border-sandstone px-2 py-1">
                            </div>
                            <input type="text" wire:model="homePillars.{{ $idx }}.title" placeholder="Title" class="w-full rounded-lg border border-sandstone px-2.5 py-1.5 font-semibold">
                            <textarea wire:model="homePillars.{{ $idx }}.description" rows="2" class="w-full rounded-lg border border-sandstone px-2.5 py-1.5"></textarea>
                            <select wire:model="homePillars.{{ $idx }}.accent" class="w-full rounded-lg border border-sandstone px-2 py-1">
                                @foreach(['emerald', 'indigo', 'brass', 'rose', 'teal', 'violet'] as $acc)
                                    <option value="{{ $acc }}">Accent: {{ ucfirst($acc) }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-12">
                <div class="glass-card rounded-3xl p-6 space-y-4 lg:col-span-6">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Curated Kolkata Neighbourhood Experiences</h2>
                    @foreach($homeExperiences as $idx => $exp)
                        <div class="rounded-2xl border border-sandstone bg-white/80 p-3.5 space-y-2 text-xs">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" wire:model="homeExperiences.{{ $idx }}.tag" class="rounded-lg border border-sandstone px-2 py-1">
                                <input type="text" wire:model="homeExperiences.{{ $idx }}.highlight" class="rounded-lg border border-sandstone px-2 py-1 font-semibold text-aurora-emerald">
                            </div>
                            <input type="text" wire:model="homeExperiences.{{ $idx }}.title" class="w-full rounded-lg border border-sandstone px-2 py-1 font-semibold">
                            <textarea wire:model="homeExperiences.{{ $idx }}.description" rows="2" class="w-full rounded-lg border border-sandstone px-2 py-1"></textarea>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" wire:model="homeExperiences.{{ $idx }}.cta_label" class="rounded-lg border border-sandstone px-2 py-1">
                                <input type="text" wire:model="homeExperiences.{{ $idx }}.cta_url" class="rounded-lg border border-sandstone px-2 py-1 font-mono">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="glass-card rounded-3xl p-6 space-y-5 lg:col-span-6">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif text-xl font-semibold text-obsidian">Suites vs. Pods Matrix & About Heritage</h2>
                        <button type="button" wire:click="addComparisonRow" class="rounded-lg border border-sandstone bg-white px-2.5 py-1 text-xs font-semibold hover:border-aurora-indigo">+ Add Row</button>
                    </div>

                    <div class="space-y-2 max-h-72 overflow-y-auto pr-1 text-xs">
                        @foreach($homeCraft['comparison_rows'] ?? [] as $rIdx => $cRow)
                            <div class="grid grid-cols-12 gap-1.5 rounded-xl border border-sandstone bg-white/80 p-2">
                                <input type="text" wire:model="homeCraft.comparison_rows.{{ $rIdx }}.feature" class="col-span-4 rounded border border-sandstone px-2 py-1 font-semibold">
                                <input type="text" wire:model="homeCraft.comparison_rows.{{ $rIdx }}.private_suites" class="col-span-4 rounded border border-sandstone px-2 py-1">
                                <input type="text" wire:model="homeCraft.comparison_rows.{{ $rIdx }}.capsule_pods" class="col-span-3 rounded border border-sandstone px-2 py-1">
                                <button type="button" wire:click="removeComparisonRow({{ $rIdx }})" class="col-span-1 text-aurora-rose font-bold">&times;</button>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-sandstone/70 pt-4 space-y-2.5 text-xs">
                        <h3 class="font-serif text-lg font-semibold text-obsidian">/about Heritage Copy</h3>
                        <input type="text" wire:model="aboutPage.heading" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-semibold">
                        <textarea wire:model="aboutPage.lead" rows="2" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                        <textarea wire:model="aboutPage.story_body" rows="4" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-aurora rounded-2xl px-8 py-3 text-sm font-semibold text-white shadow-lg">
                    Save All Story Sections & Matrix
                </button>
            </div>
        </form>
    @elseif($activeTab === 'faqs_policies')
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="glass-card rounded-3xl p-6 space-y-4 lg:col-span-7">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Manage Website FAQs ({{ count($faqs) }})</h2>
                    <button type="button" wire:click="saveFaqsAndPolicies" class="btn-aurora rounded-xl px-4 py-2 text-xs font-semibold text-white">Save FAQ Edits</button>
                </div>

                <div class="space-y-3" data-js-list data-page-size="4" data-pager-key="cms-faqs">
                    @foreach($faqs as $fIdx => $faq)
                        <div class="rounded-2xl border border-sandstone bg-white/80 p-4 space-y-2 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <input type="text" wire:model="faqs.{{ $fIdx }}.category" class="rounded-lg border border-sandstone bg-linen/50 px-2.5 py-1 font-semibold text-aurora-indigo">
                                <button type="button" wire:click="removeFaq({{ $fIdx }})" class="font-semibold text-aurora-rose hover:underline">Delete</button>
                            </div>
                            <input type="text" wire:model="faqs.{{ $fIdx }}.q" class="w-full rounded-lg border border-sandstone bg-white px-2.5 py-1.5 font-semibold text-obsidian">
                            <textarea wire:model="faqs.{{ $fIdx }}.a" rows="2" class="w-full rounded-lg border border-sandstone bg-white px-2.5 py-1.5"></textarea>
                        </div>
                    @endforeach
                </div>

                <form wire:submit="addFaq" class="rounded-2xl border border-aurora-emerald/30 bg-aurora-emerald/5 p-4 space-y-2.5 text-xs">
                    <p class="font-bold uppercase tracking-wider text-aurora-emerald">+ Add New FAQ Question</p>
                    <div class="grid gap-2 sm:grid-cols-3">
                        <input type="text" wire:model="newFaqCategory" placeholder="Category" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5">
                        <input type="text" wire:model="newFaqQuestion" placeholder="Question..." class="sm:col-span-2 rounded-lg border border-sandstone bg-white px-2.5 py-1.5">
                    </div>
                    <textarea wire:model="newFaqAnswer" rows="2" placeholder="Clear, helpful answer..." class="w-full rounded-lg border border-sandstone bg-white px-2.5 py-1.5"></textarea>
                    <button type="submit" class="rounded-xl bg-aurora-emerald px-4 py-2 text-xs font-semibold text-white">Publish New FAQ</button>
                </form>
            </div>

            <form wire:submit="saveFaqsAndPolicies" class="glass-card rounded-3xl p-6 space-y-4 lg:col-span-5">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Policy Documents</h2>
                <div class="flex flex-wrap gap-1.5">
                    @foreach(array_keys($policies) as $pKey)
                        <button type="button" wire:click="$set('activePolicyKey', '{{ $pKey }}')"
                                class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $activePolicyKey === $pKey ? 'bg-obsidian text-white' : 'border border-sandstone bg-white text-charcoal' }}">
                            {{ ucfirst($pKey) }}
                        </button>
                    @endforeach
                </div>

                @if(isset($policies[$activePolicyKey]))
                    <div class="space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-charcoal/70">Policy Subtitle</label>
                            <input type="text" wire:model="policies.{{ $activePolicyKey }}.subtitle" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                        </div>
                        @foreach($policies[$activePolicyKey]['paragraphs'] ?? [] as $pIdx => $para)
                            <div>
                                <label class="block text-[11px] font-semibold text-charcoal/60">Clause {{ $pIdx + 1 }}</label>
                                <textarea wire:model="policies.{{ $activePolicyKey }}.paragraphs.{{ $pIdx }}" rows="3" class="mt-1 w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                            </div>
                        @endforeach
                    </div>
                @endif

                <button type="submit" class="btn-aurora w-full rounded-2xl py-3 text-xs font-semibold text-white">Save Policies & FAQs</button>
            </form>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="glass-card rounded-3xl p-6 space-y-4 lg:col-span-6">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Guest Reviews & Testimonials ({{ $reviews->count() }})</h2>
                <div class="space-y-3" data-js-list data-page-size="4" data-pager-key="cms-reviews">
                    @foreach($reviews as $rv)
                        <div class="rounded-2xl border border-sandstone bg-white/85 p-4 space-y-2 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="font-semibold text-obsidian">{{ $rv->reviewer_name }}</span>
                                    <span class="text-charcoal/60">&middot; {{ $rv->property?->code }} &middot; {{ $rv->rating }}&#9733;</span>
                                </div>
                                <button type="button" wire:click="toggleReviewPublish({{ $rv->id }})"
                                        class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $rv->is_published ? 'bg-aurora-emerald/15 text-aurora-emerald' : 'bg-sandstone text-charcoal' }}">
                                    {{ $rv->is_published ? 'Published' : 'Hidden' }}
                                </button>
                            </div>
                            <p class="text-charcoal/80">&ldquo;{{ $rv->comment }}&rdquo;</p>
                            <div class="flex gap-2">
                                <input type="text" wire:model="reviewReplies.{{ $rv->id }}" placeholder="Write management response..." class="flex-1 rounded-lg border border-sandstone bg-white px-2.5 py-1">
                                <button type="button" wire:click="saveReviewReply({{ $rv->id }})" class="rounded-lg bg-obsidian px-3 py-1 font-semibold text-white">Reply</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form wire:submit="createCuratedReview" class="rounded-2xl border border-aurora-indigo/30 bg-aurora-indigo/5 p-4 space-y-2.5 text-xs">
                    <p class="font-bold uppercase tracking-wider text-aurora-indigo">+ Publish Verified Guest Testimonial</p>
                    <div class="grid grid-cols-2 gap-2">
                        <select wire:model="newReviewPropertyId" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5">
                            @foreach($properties as $prop)
                                <option value="{{ $prop->id }}">{{ $prop->name }}</option>
                            @endforeach
                        </select>
                        <select wire:model="newReviewRating" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5">
                            @foreach([5,4,3,2,1] as $stars)
                                <option value="{{ $stars }}">{{ $stars }} Stars</option>
                            @endforeach
                        </select>
                        <input type="text" wire:model="newReviewName" placeholder="Guest Name" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5">
                        <input type="text" wire:model="newReviewOrigin" placeholder="Origin City" class="rounded-lg border border-sandstone bg-white px-2.5 py-1.5">
                    </div>
                    <input type="text" wire:model="newReviewTitle" placeholder="Headline" class="w-full rounded-lg border border-sandstone bg-white px-2.5 py-1.5">
                    <textarea wire:model="newReviewComment" rows="2" placeholder="Guest review quote..." class="w-full rounded-lg border border-sandstone bg-white px-2.5 py-1.5"></textarea>
                    <button type="submit" class="btn-aurora rounded-xl px-4 py-2 text-xs font-semibold text-white">Add Testimonial</button>
                </form>
            </div>

            <div class="glass-card rounded-3xl p-6 space-y-4 lg:col-span-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Website Enquiries ({{ $enquiries->count() }})</h2>
                    <select wire:model.live="enquiryStatusFilter" class="rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs">
                        <option value="all">All Statuses</option>
                        <option value="new">New</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-sandstone text-left text-xs" data-page-size="6" data-pager-key="cms-enquiries">
                        <thead class="bg-linen/70 text-[11px] uppercase tracking-wider text-charcoal/70">
                            <tr>
                                <th class="px-3 py-2.5">Sender</th>
                                <th class="px-3 py-2.5">Subject / Message</th>
                                <th class="px-3 py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sandstone/60">
                            @forelse($enquiries as $enq)
                                <tr>
                                    <td class="px-3 py-2.5 align-top">
                                        <p class="font-semibold text-obsidian">{{ $enq->name }}</p>
                                        <p class="text-[11px] text-charcoal/70">{{ $enq->phone }}</p>
                                        @if($enq->property)
                                            <span class="text-[10px] font-semibold text-aurora-indigo">{{ $enq->property->code }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 align-top">
                                        <p class="font-semibold text-obsidian">{{ $enq->subject }}</p>
                                        <p class="text-[11px] text-charcoal/70">{{ Str::limit($enq->message, 120) }}</p>
                                    </td>
                                    <td class="px-3 py-2.5 align-top">
                                        <select wire:change="updateEnquiryStatus({{ $enq->id }}, $event.target.value)" class="rounded-lg border border-sandstone bg-white px-2 py-1 text-[11px]">
                                            @foreach(['new', 'in_progress', 'resolved', 'archived'] as $st)
                                                <option value="{{ $st }}" @selected($enq->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-3 py-6 text-center text-charcoal/60">No contact enquiries match this filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
