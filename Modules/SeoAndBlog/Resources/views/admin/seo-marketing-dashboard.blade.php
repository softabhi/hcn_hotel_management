<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span
                    class="rounded-full bg-emerald-500/15 px-3 py-0.5 text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-800">Isolated
                    SEO & Blog Module</span>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brass-dark">Digital Marketing ·
                    PageSpeed · Keyword Rank · Editorial Blog</span>
            </div>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">SEO, PageSpeed, Keyword Rank & Blog Command
                Suite</h1>
            <p class="mt-1 text-sm text-slate-600">Dedicated workspace for the SEO & Digital Marketing team — manage
                Kolkata Journal stories, reader comments, PageSpeed, rankings, meta tags, and sitemaps.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if (\Illuminate\Support\Facades\Route::has('blog.index'))
                <a href="{{ route('blog.index') }}" target="_blank"
                    class="rounded-full border border-stone-dark bg-white px-4 py-2 text-xs font-semibold text-obsidian transition hover:border-obsidian">
                    View Live Journal ↗
                </a>
            @endif
            <a href="{{ url('/sitemap.xml') }}" target="_blank"
                class="rounded-full border border-stone-dark bg-white px-4 py-2 text-xs font-semibold text-obsidian transition hover:border-obsidian">
                sitemap.xml ↗
            </a>
            @if ($bulkEmailActive && \Illuminate\Support\Facades\Route::has('admin.bulk-email'))
                <a href="{{ route('admin.bulk-email') }}" wire:navigate
                    class="rounded-full bg-aurora-indigo px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:opacity-95">
                    Bulk Email Studio →
                </a>
            @endif
        </div>
    </div>

    @if ($flashMessage)
        <div class="rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
            {{ $flashMessage }}
        </div>
    @endif

    {{-- Navigation Tabs --}}
    <div class="flex flex-wrap gap-1.5 rounded-2xl border border-stone-dark/60 bg-white/85 p-1.5">
        @foreach ([
        'overview' => '1. Marketing & UTM Overview',
        'blog' => '2. Blog Posts & Stories (' . $posts->count() . ')',
        'comments' => '3. Reader Comments (' . $comments->count() . ')',
        'pagespeed' => '4. PageSpeed & Core Web Vitals',
        'keywords' => '5. Keyword Rank Tracker (' . $keywords->count() . ')',
        'technical' => '6. Meta Tags, 301 Redirects & Robots',
    ] as $tKey => $tLabel)
            <button type="button" wire:click="switchTab('{{ $tKey }}')"
                class="rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ $activeTab === $tKey ? 'bg-obsidian text-ivory shadow-xs' : 'text-slate-600 hover:text-obsidian' }}">
                {{ $tLabel }}
            </button>
        @endforeach
    </div>

    {{-- 1. OVERVIEW --}}
    @if ($activeTab === 'overview')
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-stone-dark/70 bg-white p-5">
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Avg PageSpeed Score</div>
                <div class="mono mt-2 text-3xl font-bold text-emerald-700">
                    {{ (int) round($audits->avg('performance_score') ?: 93) }}<span
                        class="text-base text-slate-400">/100</span></div>
                <p class="mt-1 text-xs text-slate-500">Core Web Vitals · Good Threshold</p>
            </div>
            <div class="rounded-3xl border border-stone-dark/70 bg-white p-5">
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Top-10 Ranked Keywords</div>
                <div class="mono mt-2 text-3xl font-bold text-aurora-indigo">
                    {{ $keywords->where('current_rank', '<=', 10)->count() }} <span class="text-base text-slate-400">/
                        {{ $keywords->count() }}</span></div>
                <p class="mt-1 text-xs text-slate-500">Tracked across Kolkata & India SERPs</p>
            </div>
            <div class="rounded-3xl border border-stone-dark/70 bg-white p-5">
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Published Blog Stories</div>
                <div class="mono mt-2 text-3xl font-bold text-obsidian">
                    {{ $posts->where('status', 'published')->count() }}</div>
                <p class="mt-1 text-xs text-slate-500">{{ number_format($posts->sum('views_count')) }} views ·
                    {{ number_format($posts->sum('likes_count')) }} likes</p>
            </div>
            <div class="rounded-3xl border border-stone-dark/70 bg-white p-5">
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Community Comments</div>
                <div class="mono mt-2 text-3xl font-bold text-brass-dark">
                    {{ $comments->where('status', 'approved')->count() }}</div>
                <p class="mt-1 text-xs text-slate-500">Synced live across Website & Flutter App</p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-12">
            <div class="rounded-3xl border border-stone-dark/70 bg-white p-6 xl:col-span-7">
                <h2 class="font-serif text-xl font-semibold text-obsidian">UTM Digital Campaign Attribution</h2>
                <p class="text-xs text-slate-500">Direct reservations attributed to `utm_source`, `utm_medium`, and
                    `utm_campaign` tags.</p>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-stone-dark/60 bg-ivory/60 text-[10px] uppercase text-slate-500">
                            <tr>
                                <th class="px-3 py-2">#</th>
                                <th class="px-3 py-2">UTM Source / Medium</th>
                                <th class="px-3 py-2">Campaign</th>
                                <th class="px-3 py-2">Bookings</th>
                                <th class="px-3 py-2 text-right">Attributed Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-dark/40">
                            @forelse($utmRows as $uIdx => $uRow)
                                <tr>
                                    <td class="mono px-3 py-2.5 text-slate-400">{{ $uIdx + 1 }}</td>
                                    <td class="px-3 py-2.5 font-semibold text-obsidian">{{ $uRow['utm_source'] }} /
                                        {{ $uRow['utm_medium'] }}</td>
                                    <td class="mono px-3 py-2.5 text-aurora-indigo">{{ $uRow['utm_campaign'] }}</td>
                                    <td class="mono px-3 py-2.5">{{ $uRow['bookings_count'] }}</td>
                                    <td class="mono px-3 py-2.5 text-right font-bold text-emerald-700">
                                        ₹{{ number_format($uRow['revenue_total'], 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-6 text-center text-slate-500">Share links with
                                        `?utm_source=google&utm_medium=cpc&utm_campaign=kolkata_stays` to track
                                        conversions automatically.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-3xl border border-stone-dark/70 bg-white p-6 xl:col-span-5 space-y-3">
                <h2 class="font-serif text-xl font-semibold text-obsidian">Quick Marketing Actions</h2>
                <button type="button" wire:click="switchTab('blog')"
                    class="flex w-full items-center justify-between rounded-2xl border border-stone-dark/60 bg-ivory/60 px-4 py-3 text-left text-xs font-semibold text-obsidian hover:border-obsidian">
                    <span>Publish New Kolkata Blog Post (Syncs to Website & App)</span>
                    <span>→</span>
                </button>
                <button type="button" wire:click="switchTab('pagespeed')"
                    class="flex w-full items-center justify-between rounded-2xl border border-stone-dark/60 bg-ivory/60 px-4 py-3 text-left text-xs font-semibold text-obsidian hover:border-obsidian">
                    <span>Run Live PageSpeed & Core Web Vitals Audit</span>
                    <span>→</span>
                </button>
                <button type="button" wire:click="switchTab('keywords')"
                    class="flex w-full items-center justify-between rounded-2xl border border-stone-dark/60 bg-ivory/60 px-4 py-3 text-left text-xs font-semibold text-obsidian hover:border-obsidian">
                    <span>Track Target Keyword Rankings & On-Page Density</span>
                    <span>→</span>
                </button>
            </div>
        </div>
    @endif

    {{-- 2. BLOG POSTS & CATEGORIES STUDIO --}}
    @if ($activeTab === 'blog')
        <div class="grid gap-6 xl:grid-cols-12">
            <div class="space-y-4 xl:col-span-5">
                <div class="rounded-3xl border border-stone-dark/70 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif text-lg font-semibold text-obsidian">Published & Draft Stories</h2>
                        <button type="button" wire:click="resetPostEditor"
                            class="rounded-full bg-obsidian px-3.5 py-1.5 text-xs font-semibold text-ivory">+ New
                            Post</button>
                    </div>
                    <div class="mt-3 overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead
                                class="border-b border-stone-dark/60 bg-ivory/60 text-[10px] uppercase text-slate-500">
                                <tr>
                                    <th class="px-2.5 py-2">#</th>
                                    <th class="px-2.5 py-2">Story</th>
                                    <th class="px-2.5 py-2">SEO</th>
                                    <th class="px-2.5 py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-dark/40">
                                @foreach ($posts as $pIdx => $post)
                                    <tr class="hover:bg-ivory/50">
                                        <td class="mono px-2.5 py-2.5 font-semibold text-slate-500">{{ $pIdx + 1 }}
                                        </td>
                                        <td class="px-2.5 py-2.5">
                                            <div class="font-semibold text-obsidian">{{ $post->title }}</div>
                                            <div class="text-[11px] text-slate-500">
                                                {{ $post->category?->name ?? 'Journal' }} ·
                                                {{ strtoupper($post->status) }} · 💬 {{ $post->comments_count }}</div>
                                        </td>
                                        <td
                                            class="mono px-2.5 py-2.5 font-bold {{ $post->seo_score >= 80 ? 'text-emerald-700' : 'text-amber-700' }}">
                                            {{ $post->seo_score }}/100</td>
                                        <td class="px-2.5 py-2.5 text-right space-x-1.5">
                                            @if (\Illuminate\Support\Facades\Route::has('blog.show'))
                                                <a href="{{ route('blog.show', $post->slug) }}" target="_blank"
                                                    class="font-semibold text-emerald-700 hover:underline">View</a>
                                            @endif
                                            <button type="button" wire:click="editPost({{ $post->id }})"
                                                class="font-semibold text-aurora-indigo hover:underline">Edit</button>
                                            @if ($isAdminOnly)
                                                <button type="button" wire:click="deletePost({{ $post->id }})"
                                                    class="font-semibold text-rose-600 hover:underline">Delete</button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Quick Category Add --}}
                <form wire:submit="createCategory"
                    class="rounded-3xl border border-stone-dark/70 bg-white p-5 space-y-2.5">
                    <h3 class="font-serif text-base font-semibold text-obsidian">Add Blog Category</h3>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <input type="text" wire:model="newCategoryName"
                            placeholder="Category name (e.g. Heritage Walks)"
                            class="rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                        <input type="text" wire:model="newCategoryDescription" placeholder="Short description"
                            class="rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                    <button type="submit"
                        class="rounded-full border border-obsidian px-4 py-1.5 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-ivory">+
                        Add Category</button>
                </form>
            </div>

            {{-- Post Editor + Live SEO Score --}}
            <form wire:submit="savePost"
                class="space-y-4 rounded-3xl border border-stone-dark/70 bg-white p-6 shadow-xs xl:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-dark/50 pb-3">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">
                        {{ $editingPostId ? 'Edit Blog Post' : 'Publish New Blog Post' }}</h2>
                    <span
                        class="rounded-full px-3 py-1 font-mono text-xs font-bold {{ $livePostScore['score'] >= 80 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        Live SEO Score: {{ $livePostScore['score'] }}/100
                    </span>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Headline / Post Title *</label>
                        <input type="text" wire:model.live="postTitle"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-sm">
                        @error('postTitle')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">URL Slug (Auto-generated if blank)</label>
                        <input type="text" wire:model="postSlug" placeholder="kolkata-heritage-guide"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Category</label>
                        <select wire:model="postCategoryId"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Linked Sanctuary (Optional)</label>
                        <select wire:model="postPropertyId"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                            <option value="">All Kolkata Properties</option>
                            @foreach ($properties as $prop)
                                <option value="{{ $prop->id }}">{{ $prop->code }} — {{ $prop->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Author Byline</label>
                        <input type="text" wire:model="postAuthorName"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-700">Short Summary / Excerpt</label>
                    <textarea wire:model.live="postExcerpt" rows="2"
                        class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs"></textarea>
                </div>

                {{-- Unbranded Rich Editorial Studio WYSIWYG Editor + Insert Inline Photos Between Paragraphs --}}
                <div x-data="{
                    mode: 'visual',
                    showInlineImageDrawer: false,
                    savedRange: null,
                    init() {
                        this.$nextTick(() => {
                            if (this.$refs.editor) {
                                this.$refs.editor.innerHTML = $wire.postBodyHtml || '<p></p>';
                            }
                        });
                        window.addEventListener('hcn-editor-load-html', (e) => {
                            if (this.$refs.editor) {
                                this.$refs.editor.innerHTML = (e.detail && e.detail.html) ? e.detail.html : '<p></p>';
                            }
                        });
                        window.addEventListener('hcn-editor-insert-html', (e) => {
                            if (!this.$refs.editor || !e.detail) return;
                            if (e.detail.fullHtml) {
                                this.$refs.editor.innerHTML = e.detail.fullHtml;
                            } else if (e.detail.html) {
                                this.insertRawHtml(e.detail.html);
                            }
                            this.showInlineImageDrawer = false;
                        });
                    },
                    saveSelection() {
                        const sel = window.getSelection();
                        if (sel && sel.rangeCount > 0 && this.$refs.editor && this.$refs.editor.contains(sel.anchorNode)) {
                            this.savedRange = sel.getRangeAt(0).cloneRange();
                        }
                    },
                    restoreSelection() {
                        if (!this.savedRange) return;
                        const sel = window.getSelection();
                        sel.removeAllRanges();
                        sel.addRange(this.savedRange);
                    },
                    syncToWire() {
                        if (this.$refs.editor) {
                            $wire.set('postBodyHtml', this.$refs.editor.innerHTML);
                        }
                    },
                    exec(cmd, val = null) {
                        if (this.mode !== 'visual') return;
                        this.$refs.editor.focus();
                        this.restoreSelection();
                        document.execCommand(cmd, false, val);
                        this.saveSelection();
                        this.syncToWire();
                    },
                    formatBlock(tag) {
                        this.exec('formatBlock', tag);
                    },
                    insertLink() {
                        const url = window.prompt('Enter destination URL (e.g. https://... or /properties):', '/book');
                        if (url) {
                            this.exec('createLink', url);
                        }
                    },
                    insertRawHtml(snippet) {
                        this.$refs.editor.focus();
                        this.restoreSelection();
                        document.execCommand('insertHTML', false, snippet);
                        this.syncToWire();
                    },
                    insertCallout() {
                        this.insertRawHtml('<blockquote><strong>Concierge Tip:</strong> Share insider Kolkata neighbourhood guidance or guest privileges here.</blockquote><p><br></p>');
                    },
                    toggleMode(nextMode) {
                        if (nextMode === 'visual' && this.mode === 'html' && this.$refs.editor) {
                            this.$refs.editor.innerHTML = $wire.postBodyHtml || '<p></p>';
                        }
                        this.mode = nextMode;
                    }
                }" class="space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="text-xs font-semibold text-slate-700">Article Body (Rich Visual Studio &amp;
                            HTML) *</label>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="showInlineImageDrawer = !showInlineImageDrawer"
                                class="rounded-full border border-emerald-600/40 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-900 transition hover:bg-emerald-100">
                                🖼 + Add Photo Between Paragraphs
                            </button>
                            <div
                                class="inline-flex rounded-full border border-stone-dark/70 bg-ivory p-0.5 text-[11px] font-semibold">
                                <button type="button" @click="toggleMode('visual')"
                                    :class="mode === 'visual' ? 'bg-obsidian text-ivory shadow-xs' : 'text-slate-600'"
                                    class="rounded-full px-2.5 py-0.5 transition">Visual Editor</button>
                                <button type="button" @click="toggleMode('html')"
                                    :class="mode === 'html' ? 'bg-obsidian text-ivory shadow-xs' : 'text-slate-600'"
                                    class="rounded-full px-2.5 py-0.5 transition">HTML Source</button>
                            </div>
                        </div>
                    </div>

                    {{-- Inline Image Between Paragraphs Uploader Drawer --}}
                    <div x-show="showInlineImageDrawer" x-cloak
                        class="rounded-2xl border border-emerald-300 bg-emerald-50/60 p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-emerald-900">Insert
                                    Editorial Image Between Post Paragraphs</div>
                                <p class="text-[11px] text-slate-600">Upload a photo or paste an image URL — inserts a
                                    captioned `
                                <figure>` right inside your article for both Website &amp; Flutter App.</p>
                            </div>
                            <button type="button" @click="showInlineImageDrawer = false"
                                class="text-xs font-semibold text-slate-500 hover:text-obsidian">✕ Close</button>
                        </div>
                        <div class="grid gap-2.5 sm:grid-cols-2">
                            <div>
                                <label class="text-[11px] font-semibold text-slate-700">Upload Inline Photo</label>
                                <input type="file" wire:model="inlineImageUpload" accept="image/*"
                                    class="mt-1 block w-full text-xs">
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-slate-700">Or Image Path / URL</label>
                                <input type="text" wire:model="inlineImageUrlInput"
                                    placeholder="/images/hospitality/courtyard-dining.svg"
                                    class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                                @error('inlineImageUrlInput')
                                    <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-slate-700">Caption Below Image
                                    (Optional)</label>
                                <input type="text" wire:model="inlineImageCaption"
                                    placeholder="Evening courtyard dining at Ballygunge..."
                                    class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-slate-700">Alt Text for SEO</label>
                                <input type="text" wire:model="inlineImageAlt" placeholder="Descriptive alt text"
                                    class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="button" wire:click="insertInlineImageBetweenParagraphs"
                                class="rounded-full bg-emerald-deep px-4 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-obsidian">
                                Insert Photo Into Story Body →
                            </button>
                        </div>
                    </div>

                    {{-- Rich Formatting Toolbar --}}
                    <div x-show="mode === 'visual'"
                        class="overflow-hidden rounded-2xl border border-stone-dark/90 bg-white shadow-xs">
                        <div
                            class="flex flex-wrap items-center gap-1 border-b border-stone-dark/60 bg-ivory/80 px-2.5 py-2 text-xs">
                            <select @change="formatBlock($event.target.value); $event.target.value=''"
                                class="rounded-lg border border-stone-dark/70 bg-white px-2 py-1 text-[11px] font-semibold text-obsidian">
                                <option value="">Paragraph / Heading...</option>
                                <option value="P">Normal Paragraph</option>
                                <option value="H2">Heading 2 (Section)</option>
                                <option value="H3">Heading 3 (Sub-section)</option>
                                <option value="H4">Heading 4 (Highlight)</option>
                                <option value="BLOCKQUOTE">Editorial Quote</option>
                            </select>

                            <span class="mx-0.5 h-4 w-px bg-stone-dark/70"></span>

                            <button type="button" @click="exec('bold')" title="Bold"
                                class="rounded-lg px-2 py-1 font-bold text-obsidian hover:bg-stone">B</button>
                            <button type="button" @click="exec('italic')" title="Italic"
                                class="rounded-lg px-2 py-1 italic font-serif text-obsidian hover:bg-stone">I</button>
                            <button type="button" @click="exec('underline')" title="Underline"
                                class="rounded-lg px-2 py-1 underline text-obsidian hover:bg-stone">U</button>
                            <button type="button" @click="exec('strikeThrough')" title="Strikethrough"
                                class="rounded-lg px-2 py-1 line-through text-obsidian hover:bg-stone">S</button>

                            <span class="mx-0.5 h-4 w-px bg-stone-dark/70"></span>

                            <button type="button" @click="exec('foreColor', '#0F5E4E')" title="Emerald Text"
                                class="rounded-lg px-1.5 py-1 font-bold text-emerald-deep hover:bg-stone">A</button>
                            <button type="button" @click="exec('foreColor', '#6366F1')" title="Indigo Text"
                                class="rounded-lg px-1.5 py-1 font-bold text-aurora-indigo hover:bg-stone">A</button>
                            <button type="button" @click="exec('foreColor', '#8B6928')" title="Gold Text"
                                class="rounded-lg px-1.5 py-1 font-bold text-brass-dark hover:bg-stone">A</button>
                            <button type="button" @click="exec('foreColor', '#11161C')" title="Default Ink"
                                class="rounded-lg px-1.5 py-1 font-bold text-obsidian hover:bg-stone">A</button>

                            <span class="mx-0.5 h-4 w-px bg-stone-dark/70"></span>

                            <button type="button" @click="exec('insertUnorderedList')" title="Bullet List"
                                class="rounded-lg px-2 py-1 font-semibold text-obsidian hover:bg-stone">• List</button>
                            <button type="button" @click="exec('insertOrderedList')" title="Numbered List"
                                class="rounded-lg px-2 py-1 font-semibold text-obsidian hover:bg-stone">1.
                                List</button>
                            <button type="button" @click="exec('justifyLeft')" title="Align Left"
                                class="rounded-lg px-2 py-1 text-obsidian hover:bg-stone">⇤</button>
                            <button type="button" @click="exec('justifyCenter')" title="Align Center"
                                class="rounded-lg px-2 py-1 text-obsidian hover:bg-stone">⇔</button>

                            <span class="mx-0.5 h-4 w-px bg-stone-dark/70"></span>

                            <button type="button" @click="insertLink()" title="Insert Link"
                                class="rounded-lg px-2 py-1 font-semibold text-aurora-indigo hover:bg-stone">🔗
                                Link</button>
                            <button type="button" @click="insertCallout()" title="Insert Concierge Callout"
                                class="rounded-lg px-2 py-1 font-semibold text-emerald-800 hover:bg-stone">❝
                                Callout</button>
                            <button type="button" @click="exec('insertHorizontalRule')" title="Divider Line"
                                class="rounded-lg px-2 py-1 text-slate-600 hover:bg-stone">―</button>
                            <button type="button" @click="exec('removeFormat')" title="Clear Formatting"
                                class="rounded-lg px-2 py-1 text-[11px] text-rose-600 hover:bg-rose-50">Clear</button>
                        </div>

                        <div wire:ignore>
                            <div x-ref="editor" contenteditable="true"
                                data-placeholder="Compose your Kolkata story here — add headings, quotes, links, and inline photos between paragraphs..."
                                @input.debounce.250ms="syncToWire()" @keyup="saveSelection()"
                                @mouseup="saveSelection()" @blur="syncToWire()"
                                class="hcn-wysiwyg-surface px-4 py-3.5 text-sm"></div>
                        </div>

                        <div
                            class="flex items-center justify-between border-t border-stone-dark/50 bg-ivory/60 px-3.5 py-1.5 text-[11px] text-slate-500">
                            <span>Rich Editorial Visual Canvas · Inline figures sync automatically to Website &amp;
                                Flutter App</span>
                            <span class="mono font-semibold text-obsidian">{{ $livePostScore['word_count'] ?? 0 }}
                                words</span>
                        </div>
                    </div>

                    {{-- HTML Source Mode --}}
                    <div x-show="mode === 'html'" x-cloak>
                        <textarea wire:model.live="postBodyHtml" rows="8" placeholder="<p>Share your Kolkata story...</p>"
                            class="w-full rounded-2xl border border-stone-dark/80 px-3.5 py-2.5 font-mono text-xs"></textarea>
                    </div>
                    @error('postBodyHtml')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-3 rounded-2xl border border-stone-dark/60 bg-ivory/50 p-4 sm:grid-cols-3">
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Blog Card Thumbnail Image</label>
                        <p class="text-[10px] text-slate-500">Displayed on `/journal`, Home cards &amp; App feed</p>
                        <input type="file" wire:model="postThumbnailUpload" accept="image/*"
                            class="mt-1.5 block w-full text-xs">
                        <input type="text" wire:model.live="postThumbnailImage"
                            placeholder="Defaults to Cover Photo if blank"
                            class="mt-2 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Article Hero Cover Photo</label>
                        <p class="text-[10px] text-slate-500">Full-width banner at top of article</p>
                        <input type="file" wire:model="postFeaturedUpload" accept="image/*"
                            class="mt-1.5 block w-full text-xs">
                        <input type="text" wire:model.live="postFeaturedImage" placeholder="Or image path / URL"
                            class="mt-2 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Cover Alt Text &amp; Gallery</label>
                        <p class="text-[10px] text-slate-500">SEO accessibility &amp; bottom photo strip</p>
                        <input type="text" wire:model.live="postFeaturedAlt"
                            placeholder="Descriptive alt text for SEO"
                            class="mt-1.5 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                        <input type="file" wire:model="postGalleryUploads" multiple accept="image/*"
                            class="mt-2 block w-full text-xs">
                    </div>
                </div>

                {{-- Per-Post SEO Box --}}
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-4 space-y-3">
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-900">Search Engine Optimization
                        & Checklist</div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-slate-700">Focus Keyword</label>
                            <input type="text" wire:model.live="postFocusKeyword"
                                placeholder="e.g. mukundapur guest house"
                                class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-700">Tags (Comma-separated)</label>
                            <input type="text" wire:model="postTagsCsv"
                                class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-700">Custom Meta Title</label>
                            <input type="text" wire:model.live="postMetaTitle"
                                class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-700">Custom Meta Description</label>
                            <input type="text" wire:model.live="postMetaDescription"
                                class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-white px-3 py-1.5 text-xs">
                        </div>
                    </div>
                    <div class="grid gap-1.5 sm:grid-cols-2 pt-1">
                        @foreach ($livePostScore['checks'] as $chk)
                            <div
                                class="flex items-center gap-1.5 text-[11px] {{ $chk['passed'] ? 'text-emerald-800' : 'text-slate-500' }}">
                                <span>{{ $chk['passed'] ? '✓' : '○' }}</span>
                                <span>{{ $chk['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <div class="flex flex-wrap items-center gap-4 text-xs">
                        <select wire:model="postStatus"
                            class="rounded-xl border border-stone-dark/80 px-3 py-1.5 text-xs font-semibold">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Archived</option>
                        </select>
                        <label class="inline-flex items-center gap-1.5 font-semibold text-slate-700">
                            <input type="checkbox" wire:model="postIsFeatured"> Featured on Home & App
                        </label>
                        <label class="inline-flex items-center gap-1.5 font-semibold text-slate-700">
                            <input type="checkbox" wire:model="postAllowComments"> Allow Reader Comments
                        </label>
                    </div>
                    <button type="submit"
                        class="rounded-full bg-obsidian px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-ivory hover:bg-emerald-deep">
                        Save & Publish Story →
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- 3. READER COMMENTS --}}
    @if ($activeTab === 'comments')
        <div class="rounded-3xl border border-stone-dark/70 bg-white p-6">
            <h2 class="font-serif text-xl font-semibold text-obsidian">Community Blog Comments & Moderation</h2>
            <p class="text-xs text-slate-500">Approve, moderate, or post official replies to comments submitted from
                the Website or Flutter App.</p>
            <div class="mt-4 space-y-3">
                @forelse($comments as $cIdx => $comment)
                    <div class="rounded-2xl border border-stone-dark/60 bg-ivory/40 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="mono text-xs text-slate-400">#{{ $cIdx + 1 }}</span>
                                <span class="ml-1 font-semibold text-obsidian">{{ $comment->author_name }}</span>
                                <span
                                    class="ml-2 text-xs text-amber-600">{{ str_repeat('★', (int) $comment->rating) }}</span>
                                <span class="ml-2 text-xs text-slate-500">on
                                    <strong>{{ $comment->post?->title ?? 'Post' }}</strong></span>
                            </div>
                            <div class="flex items-center gap-2 text-xs">
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $comment->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $comment->status }}</span>
                                <button type="button" wire:click="setCommentStatus({{ $comment->id }}, 'approved')"
                                    class="font-semibold text-emerald-700 hover:underline">Approve</button>
                                <button type="button" wire:click="setCommentStatus({{ $comment->id }}, 'spam')"
                                    class="font-semibold text-amber-700 hover:underline">Spam</button>
                                @if ($isAdminOnly)
                                    <button type="button" wire:click="deleteComment({{ $comment->id }})"
                                        class="font-semibold text-rose-600 hover:underline">Delete</button>
                                @endif
                            </div>
                        </div>
                        <p class="mt-2 text-sm text-slate-700">{{ $comment->comment_body }}</p>
                        @if ($comment->admin_reply)
                            <div
                                class="mt-2 rounded-xl border-l-4 border-emerald-600 bg-white px-3 py-2 text-xs text-slate-700">
                                <strong class="text-emerald-800">Official Reply:</strong> {{ $comment->admin_reply }}
                            </div>
                        @endif
                        <div class="mt-3 flex gap-2">
                            <input type="text" wire:model="replyDrafts.{{ $comment->id }}"
                                placeholder="Write an official hospitality reply..."
                                class="flex-1 rounded-xl border border-stone-dark/70 bg-white px-3 py-1.5 text-xs">
                            <button type="button" wire:click="saveCommentReply({{ $comment->id }})"
                                class="rounded-xl bg-obsidian px-4 py-1.5 text-xs font-semibold text-ivory">Post
                                Reply</button>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-slate-500">No blog comments yet.</p>
                @endforelse
            </div>
        </div>
    @endif

    {{-- 4. PAGESPEED & CORE WEB VITALS --}}
    @if ($activeTab === 'pagespeed')
        <div class="grid gap-6 xl:grid-cols-12">
            <div class="space-y-4 xl:col-span-5">
                <form wire:submit="runPageAudit"
                    class="rounded-3xl border border-stone-dark/70 bg-white p-6 space-y-3">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Run PageSpeed & Vitals Audit</h2>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Page Path or URL *</label>
                        <input type="text" wire:model="auditUrlInput" placeholder="/ or /properties or /journal"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs">
                    </div>
                    <div class="flex flex-wrap gap-1.5 text-[11px]">
                        @foreach (['/', '/properties', '/book', '/journal', '/offers'] as $qPath)
                            <button type="button" wire:click="$set('auditUrlInput', '{{ $qPath }}')"
                                class="rounded-lg border border-stone-dark/60 bg-ivory px-2.5 py-1 font-mono hover:border-obsidian">{{ $qPath }}</button>
                        @endforeach
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Device Profile</label>
                        <select wire:model="auditDevice"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                            <option value="mobile">Mobile 4G / Moto G Power Simulation</option>
                            <option value="desktop">Desktop Broadband Simulation</option>
                        </select>
                    </div>
                    <button type="submit"
                        class="w-full rounded-full bg-obsidian py-2.5 text-xs font-bold uppercase tracking-wider text-ivory hover:bg-emerald-deep">
                        Analyze PageSpeed & Core Web Vitals →
                    </button>
                </form>

                <div class="rounded-3xl border border-stone-dark/70 bg-white p-5">
                    <h3 class="font-serif text-base font-semibold text-obsidian">Recent Audit History</h3>
                    <div class="mt-3 divide-y divide-stone-dark/40 text-xs">
                        @foreach ($audits as $aIdx => $aud)
                            <button type="button" wire:click="$set('selectedAuditId', {{ $aud->id }})"
                                class="flex w-full items-center justify-between py-2.5 text-left hover:bg-ivory/50">
                                <div>
                                    <span class="mono text-slate-400">#{{ $aIdx + 1 }}</span>
                                    <span class="mono ml-1 font-semibold text-obsidian">{{ $aud->audited_url }}</span>
                                    <span
                                        class="ml-1 uppercase text-[10px] text-slate-500">({{ $aud->device_strategy }})</span>
                                </div>
                                <span class="mono font-bold text-emerald-700">Perf {{ $aud->performance_score }} · SEO
                                    {{ $aud->seo_score }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-stone-dark/70 bg-white p-6 xl:col-span-7">
                @if ($selectedAudit)
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-dark/50 pb-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-700">Core Web
                                Vitals Report · {{ strtoupper($selectedAudit->device_strategy) }}</span>
                            <h3 class="mono text-xl font-bold text-obsidian">{{ $selectedAudit->audited_url }}</h3>
                        </div>
                        <span class="mono text-xs text-slate-500">{{ $selectedAudit->response_time_ms }} ms TTFB ·
                            {{ $selectedAudit->html_size_kb }} KB HTML</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ([['Performance', $selectedAudit->performance_score], ['Technical SEO', $selectedAudit->seo_score], ['Accessibility', $selectedAudit->accessibility_score], ['Best Practices', $selectedAudit->best_practices_score]] as [$gLabel, $gVal])
                            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4 text-center">
                                <div class="mono text-2xl font-bold text-emerald-800">{{ $gVal }}</div>
                                <div class="mt-1 text-[11px] font-semibold text-slate-600">{{ $gLabel }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-3 rounded-2xl bg-ivory/70 p-4 text-center text-xs">
                        <div>
                            <div class="text-[10px] uppercase text-slate-500">LCP (Largest Paint)</div>
                            <div class="mono mt-1 text-base font-bold text-obsidian">
                                {{ number_format($selectedAudit->lcp_ms / 1000, 2) }}s</div>
                        </div>
                        <div>
                            <div class="text-[10px] uppercase text-slate-500">CLS (Layout Shift)</div>
                            <div class="mono mt-1 text-base font-bold text-obsidian">{{ $selectedAudit->cls_score }}
                            </div>
                        </div>
                        <div>
                            <div class="text-[10px] uppercase text-slate-500">INP (Interactivity)</div>
                            <div class="mono mt-1 text-base font-bold text-obsidian">{{ $selectedAudit->inp_ms }} ms
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 space-y-2">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Diagnostic Checks</h4>
                        @foreach ($selectedAudit->checks_json ?? [] as $chk)
                            <div
                                class="flex items-center gap-2 text-xs {{ !empty($chk['passed']) ? 'text-emerald-800' : 'text-amber-700' }}">
                                <span>{{ !empty($chk['passed']) ? '✓' : '⚠' }}</span>
                                <span>{{ $chk['label'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 rounded-2xl border border-stone-dark/60 bg-ivory/50 p-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-obsidian">Optimization
                            Recommendations</h4>
                        <ul class="mt-2 list-disc pl-5 text-xs text-slate-700 space-y-1">
                            @foreach ($selectedAudit->recommendations_json ?? [] as $rec)
                                <li>{{ $rec }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- 5. KEYWORD RANKING TRACKER --}}
    @if ($activeTab === 'keywords')
        <div class="space-y-6">
            <form wire:submit="addKeyword"
                class="grid gap-3 rounded-3xl border border-stone-dark/70 bg-white p-5 sm:grid-cols-5">
                <input type="text" wire:model="newKeyword" placeholder="Target Keyword (e.g. kolkata suite)"
                    class="rounded-xl border border-stone-dark/80 px-3 py-2 text-xs sm:col-span-2">
                <input type="text" wire:model="newKeywordTargetUrl" placeholder="Target Path (e.g. /properties)"
                    class="rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs">
                <input type="text" wire:model="newKeywordMarket" placeholder="Market (Kolkata, IN)"
                    class="rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                <button type="submit"
                    class="rounded-xl bg-obsidian px-4 py-2 text-xs font-bold uppercase tracking-wider text-ivory">+
                    Track Keyword</button>
            </form>

            <div class="rounded-3xl border border-stone-dark/70 bg-white p-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Tracked Search Keywords & SERP Rank
                        Positions</h2>
                    <button type="button" wire:click="refreshAllKeywords"
                        class="rounded-full border border-obsidian px-4 py-1.5 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-ivory">
                        ↻ Refresh All Rankings
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-stone-dark/60 bg-ivory/60 text-[10px] uppercase text-slate-500">
                            <tr>
                                <th class="px-3 py-2.5">#</th>
                                <th class="px-3 py-2.5">Keyword & Market</th>
                                <th class="px-3 py-2.5">Target Page</th>
                                <th class="px-3 py-2.5">Est. Volume</th>
                                <th class="px-3 py-2.5">Current Rank</th>
                                <th class="px-3 py-2.5">Best</th>
                                <th class="px-3 py-2.5">On-Page Density</th>
                                <th class="px-3 py-2.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-dark/40">
                            @foreach ($keywords as $kIdx => $kw)
                                @php
                                    $delta = ($kw->previous_rank ?? $kw->current_rank) - $kw->current_rank;
                                @endphp
                                <tr class="hover:bg-ivory/50">
                                    <td class="mono px-3 py-2.5 font-semibold text-slate-500">{{ $kIdx + 1 }}</td>
                                    <td class="px-3 py-2.5">
                                        <div class="font-semibold text-obsidian">{{ $kw->keyword }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $kw->location_market }}</div>
                                    </td>
                                    <td class="mono px-3 py-2.5 text-aurora-indigo">{{ $kw->target_url }}</td>
                                    <td class="mono px-3 py-2.5">{{ number_format($kw->search_volume_estimate) }}/mo
                                    </td>
                                    <td class="mono px-3 py-2.5 font-bold text-obsidian">
                                        #{{ $kw->current_rank }}
                                        @if ($delta > 0)
                                            <span
                                                class="ml-1 text-[11px] text-emerald-700">▲{{ $delta }}</span>
                                        @elseif($delta < 0)
                                            <span class="ml-1 text-[11px] text-rose-600">▼{{ abs($delta) }}</span>
                                        @endif
                                    </td>
                                    <td class="mono px-3 py-2.5 text-emerald-700">#{{ $kw->best_rank }}</td>
                                    <td class="mono px-3 py-2.5">
                                        {{ number_format($kw->density_percent, 2) }}%
                                        <span
                                            class="ml-1 text-[10px] {{ $kw->keyword_in_page ? 'text-emerald-700' : 'text-amber-600' }}">{{ $kw->keyword_in_page ? '(Matched)' : '(Add to meta)' }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 text-right space-x-2">
                                        <button type="button" wire:click="refreshKeyword({{ $kw->id }})"
                                            class="font-semibold text-aurora-indigo hover:underline">Refresh</button>
                                        <button type="button" wire:click="deleteKeyword({{ $kw->id }})"
                                            class="font-semibold text-rose-600 hover:underline">Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- 6. TECHNICAL SEO, META TAGS, 301 REDIRECTS & ROBOTS --}}
    @if ($activeTab === 'technical')
        <div class="grid gap-6 xl:grid-cols-12">
            <div class="space-y-4 xl:col-span-6">
                <form wire:submit="saveQuickSeoPage"
                    class="rounded-3xl border border-stone-dark/70 bg-white p-6 space-y-3">
                    <h2 class="font-serif text-xl font-semibold text-obsidian">Route Meta Tags & OpenGraph Editor</h2>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Select Public Route</label>
                        <select wire:change="selectSeoPage($event.target.value)"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                            @foreach ($seoPages as $sp)
                                <option value="{{ $sp->id }}" @selected($editingSeoPageId === $sp->id)>
                                    {{ $sp->page_label }} ({{ $sp->path_pattern }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Meta & OpenGraph Title</label>
                        <input type="text" wire:model="seoMetaTitle"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Meta Description</label>
                        <textarea wire:model="seoMetaDescription" rows="3"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs"></textarea>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-slate-700">Focus Keyword</label>
                            <input type="text" wire:model="seoFocusKeyword"
                                class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-700">Robots Directive</label>
                            <input type="text" wire:model="seoRobots"
                                class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs">
                        </div>
                    </div>
                    <button type="submit"
                        class="rounded-full bg-obsidian px-5 py-2 text-xs font-bold uppercase tracking-wider text-ivory">Save
                        Route SEO</button>
                </form>

                <form wire:submit="saveGlobalSeo"
                    class="rounded-3xl border border-stone-dark/70 bg-white p-6 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-serif text-xl font-semibold text-obsidian">Search Console, GA4, Robots &amp;
                            Header/Footer Tag Importer</h2>
                        <label
                            class="inline-flex items-center gap-1.5 rounded-full border border-stone-dark/70 bg-ivory px-3 py-1 text-[11px] font-semibold text-obsidian">
                            <input type="checkbox" wire:model="seoGlobal.enable_custom_scripts"
                                class="rounded text-emerald-deep">
                            Inject Custom Header/Footer Tags
                        </label>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-slate-700">Google Site Verification</label>
                            <input type="text" wire:model="seoGlobal.google_site_verification"
                                class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-700">GA4 Measurement ID</label>
                            <input type="text" wire:model="seoGlobal.google_analytics_id"
                                placeholder="G-XXXXXXXXXX"
                                class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Header Tag &amp; Script Importer
                            (`&lt;head&gt;` — GTM, Meta Pixel, Clarity, Custom Meta)</label>
                        <textarea wire:model="seoGlobal.head_custom_scripts" rows="3"
                            placeholder="&lt;!-- Paste &lt;script&gt; or &lt;meta&gt; tags to inject inside &lt;head&gt; --&gt;"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-ivory/40 px-3 py-2 font-mono text-xs"></textarea>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">After `&lt;body&gt;` Open Tag Importer (GTM
                            `&lt;noscript&gt;`)</label>
                        <textarea wire:model="seoGlobal.body_start_scripts" rows="2"
                            placeholder="&lt;!-- Optional GTM &lt;noscript&gt; snippet immediately after &lt;body&gt; --&gt;"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-ivory/40 px-3 py-2 font-mono text-xs"></textarea>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Footer Tag &amp; Script Importer (Before
                            `&lt;/body&gt;` — Conversion Pixels, Chat Widgets)</label>
                        <textarea wire:model="seoGlobal.footer_custom_scripts" rows="3"
                            placeholder="&lt;!-- Paste footer analytics, remarketing, or widget &lt;script&gt; tags --&gt;"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 bg-ivory/40 px-3 py-2 font-mono text-xs"></textarea>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">Custom `robots.txt` Rules</label>
                        <textarea wire:model="seoGlobal.robots_custom_rules" rows="2"
                            class="mt-1 w-full rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs"></textarea>
                    </div>
                    <button type="submit"
                        class="rounded-full bg-obsidian px-5 py-2 text-xs font-bold uppercase tracking-wider text-ivory hover:bg-emerald-deep">Save
                        Technical Directives &amp; Tags</button>
                </form>
            </div>

            <div class="rounded-3xl border border-stone-dark/70 bg-white p-6 space-y-4 xl:col-span-6">
                <h2 class="font-serif text-xl font-semibold text-obsidian">301 / 302 URL Redirect Manager</h2>
                <form wire:submit="createRedirect" class="grid gap-2 sm:grid-cols-4">
                    <input type="text" wire:model="redirectSource" placeholder="/old-url"
                        class="rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs">
                    <input type="text" wire:model="redirectTarget" placeholder="/properties"
                        class="rounded-xl border border-stone-dark/80 px-3 py-2 font-mono text-xs sm:col-span-2">
                    <button type="submit"
                        class="rounded-xl bg-obsidian px-4 py-2 text-xs font-bold uppercase text-ivory">+ Add
                        301</button>
                </form>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-stone-dark/60 bg-ivory/60 text-[10px] uppercase text-slate-500">
                            <tr>
                                <th class="px-3 py-2">#</th>
                                <th class="px-3 py-2">Source Path</th>
                                <th class="px-3 py-2">Target URL</th>
                                <th class="px-3 py-2">Code</th>
                                <th class="px-3 py-2 text-right">Hits</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-dark/40">
                            @foreach ($redirects as $rIdx => $red)
                                <tr>
                                    <td class="mono px-3 py-2 text-slate-400">{{ $rIdx + 1 }}</td>
                                    <td class="mono px-3 py-2 font-semibold text-obsidian">{{ $red->source_path }}
                                    </td>
                                    <td class="mono px-3 py-2 text-aurora-indigo">{{ $red->target_url }}</td>
                                    <td class="mono px-3 py-2">{{ $red->status_code }}</td>
                                    <td class="mono px-3 py-2 text-right">{{ $red->hits_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
