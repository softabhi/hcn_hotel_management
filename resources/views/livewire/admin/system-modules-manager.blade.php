<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Modular Architecture Registry &amp; Package Installer</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Platform Modules &amp; Google My Business Sync</h1>
            <p class="mt-1 text-sm text-obsidian/70">Each module lives in its own isolated folder (<code class="rounded bg-linen px-1.5 py-0.5 font-mono text-xs">Modules/*</code>) with standalone <code class="rounded bg-linen px-1.5 py-0.5 font-mono text-xs">.zip</code> packages in <code class="rounded bg-linen px-1.5 py-0.5 font-mono text-xs">module-packages/</code>. Choose a module package file below to install and activate.</p>
        </div>
    </div>

    @if($flashMessage)
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">{{ $flashMessage }}</div>
    @endif
    @if($errorMessage)
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">{{ $errorMessage }}</div>
    @endif

    {{-- Universal Package File Uploader (.zip) --}}
    <div class="rounded-3xl border border-sandstone bg-alabaster p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-sandstone/70 pb-4 lg:flex-row lg:items-center">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-brass">Upload Module Package (.zip)</p>
                <h2 class="mt-1 font-serif text-2xl font-semibold text-obsidian">Install &amp; Activate Module from File</h2>
                <p class="mt-1 text-xs text-obsidian/70">Select a module <code class="font-mono">.zip</code> archive (for example from <code class="rounded bg-linen px-1.5 py-0.5 font-mono">module-packages/</code>) to extract into <code class="rounded bg-linen px-1.5 py-0.5 font-mono">Modules/</code>, run module migrations, and activate across Web, Guest Portal &amp; Flutter App.</p>
            </div>
            {{-- <div class="flex flex-wrap items-center gap-2 text-[11px]">
                @foreach($modules as $dlMod)
                    <a
                        href="{{ route('admin.modules.download-package', $dlMod->module_key) }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-sandstone bg-linen px-3 py-1.5 font-mono text-[11px] font-semibold text-obsidian transition hover:border-obsidian hover:bg-obsidian hover:text-alabaster"
                    >
                        <span>↓ {{ $moduleMeta[$dlMod->module_key]['package_file'] ?? ($dlMod->module_key.'.zip') }}</span>
                    </a>
                @endforeach
            </div> --}}
        </div>

        <form wire:submit="uploadAndInstallArchive" class="mt-5 grid gap-4 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-6">
                <label class="mb-1.5 block text-xs font-semibold text-obsidian/80">Choose Module Package File (<code class="font-mono">.zip</code>)</label>
                <input
                    type="file"
                    wire:model="moduleArchive"
                    accept=".zip,application/zip"
                    class="block w-full cursor-pointer rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs text-obsidian file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-obsidian file:px-3 file:py-1.5 file:text-[11px] file:font-bold file:uppercase file:tracking-wider file:text-alabaster hover:file:bg-brass hover:file:text-obsidian focus:border-brass focus:outline-none"
                >
                @error('moduleArchive')
                    <p class="mt-1 text-xs font-medium text-amber-burnt">{{ $message }}</p>
                @enderror
                <div wire:loading wire:target="moduleArchive" class="mt-1.5 text-[11px] font-semibold text-indigo-700">
                    Uploading package archive...
                </div>
            </div>

            <div class="lg:col-span-3">
                <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-sandstone bg-linen/70 px-3.5 py-2.5 text-xs font-semibold text-obsidian">
                    <input type="checkbox" wire:model="activateAfterUpload" class="h-4 w-4 rounded border-sandstone text-emerald-deep focus:ring-emerald-deep">
                    <span>Activate immediately after install</span>
                </label>
            </div>

            <div class="lg:col-span-3">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="moduleArchive,uploadAndInstallArchive"
                    class="w-full rounded-xl bg-emerald-deep px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-alabaster shadow-sm transition hover:bg-obsidian disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="uploadAndInstallArchive">Install &amp; Activate File</span>
                    <span wire:loading wire:target="uploadAndInstallArchive">Extracting &amp; Activating...</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Installed / Available Modules Grid (Both Modules Isolated in Separate Folders) --}}
    <div class="grid gap-6 lg:grid-cols-2">
        @foreach($modules as $mod)
            @php
                $meta = $moduleMeta[$mod->module_key] ?? [
                    'folder' => 'Modules/'.\Illuminate\Support\Str::studly($mod->module_key),
                    'directory_present' => false,
                    'package_file' => $mod->module_key.'.zip',
                    'package_exists' => false,
                ];
                $isInstalled = $mod->is_installed && $meta['directory_present'];
                $isActive = $isInstalled && $mod->is_enabled;
                $showCardUploader = (! $isInstalled) || ($expandedUploaderKey === $mod->module_key);
                $statusBadge = ! $isInstalled
                    ? ['label' => 'Uninstalled · Choose .zip to Install', 'class' => 'bg-stone-warm text-obsidian/65']
                    : ($mod->is_enabled
                        ? ['label' => 'Installed & Active Everywhere', 'class' => 'bg-emerald-deep/15 text-emerald-deep']
                        : ['label' => 'Installed · Disabled (Safely Hidden)', 'class' => 'bg-amber-burnt/15 text-amber-burnt']);
            @endphp
            <div class="flex flex-col justify-between rounded-3xl border {{ $isActive ? 'border-emerald-deep/30 shadow-md' : 'border-sandstone' }} bg-alabaster p-6">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-lg bg-obsidian px-2.5 py-0.5 font-mono text-[10px] font-semibold uppercase text-brass-light">
                                    v{{ $mod->version }}
                                </span>
                                <span class="rounded-full px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $statusBadge['class'] }}">
                                    {{ $statusBadge['label'] }}
                                </span>
                            </div>
                            <h2 class="mt-3 font-serif text-2xl font-semibold text-obsidian">{{ $mod->name }}</h2>
                            @if($mod->tagline)
                                <p class="mt-1 text-xs font-semibold text-brass">{{ $mod->tagline }}</p>
                            @endif
                        </div>
                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-obsidian/75">{{ $mod->description }}</p>

                    {{-- <div class="mt-4 flex flex-wrap gap-2 text-[10px] font-mono">
                        <span class="rounded-lg bg-linen px-2.5 py-1 text-obsidian/70">Key: {{ $mod->module_key }}</span>
                        <span class="rounded-lg {{ $meta['directory_present'] ? 'bg-emerald-deep/10 text-emerald-deep' : 'bg-stone-warm/70 text-obsidian/60' }} px-2.5 py-1">
                            Folder: {{ $meta['folder'] }}
                        </span>
                        <a href="{{ route('admin.modules.download-package', $mod->module_key) }}" class="rounded-lg bg-linen px-2.5 py-1 font-semibold text-indigo-800 underline hover:text-obsidian">
                            Package: {{ $meta['package_file'] }} ↓
                        </a>
                        @if($isInstalled && $mod->installed_at)
                            <span class="rounded-lg bg-linen px-2.5 py-1 text-obsidian/70">Installed: {{ $mod->installed_at->format('d M Y') }}</span>
                        @endif
                        @if($mod->last_synced_at)
                            <span class="rounded-lg bg-emerald-deep/10 px-2.5 py-1 text-emerald-deep">Last Synced: {{ $mod->last_synced_at->diffForHumans() }}</span>
                        @endif
                    </div> --}}

                    {{-- Per-Module Choose File (.zip) -> Install & Activate Box --}}
                    @if($showCardUploader)
                        <div class="mt-5 rounded-2xl border border-dashed border-brass/60 bg-linen/70 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-obsidian">
                                    {{ $isInstalled ? 'Reinstall / Update Module from .zip File' : 'Choose Module .zip File to Install & Activate' }}
                                </p>
                                @if($isInstalled)
                                    <button type="button" wire:click="toggleCardUploader('{{ $mod->module_key }}')" class="text-[11px] font-semibold text-obsidian/60 hover:text-obsidian">
                                        Cancel ✕
                                    </button>
                                @endif
                            </div>
                            <p class="mt-1 text-[11px] text-obsidian/65">
                                Select <code class="rounded bg-alabaster px-1.5 py-0.5 font-mono">module-packages/{{ $meta['package_file'] }}</code> to extract into <code class="rounded bg-alabaster px-1.5 py-0.5 font-mono">{{ $meta['folder'] }}</code>.
                            </p>

                            <div class="mt-3 space-y-3">
                                <input
                                    type="file"
                                    wire:model="cardArchives.{{ $mod->module_key }}"
                                    accept=".zip,application/zip"
                                    class="block w-full cursor-pointer rounded-xl border border-sandstone bg-alabaster px-3 py-2 text-xs text-obsidian file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-obsidian file:px-3 file:py-1.5 file:text-[10px] file:font-bold file:uppercase file:tracking-wider file:text-alabaster hover:file:bg-brass hover:file:text-obsidian focus:border-brass focus:outline-none"
                                >
                                @error("cardArchives.{$mod->module_key}")
                                    <p class="text-xs font-medium text-amber-burnt">{{ $message }}</p>
                                @enderror
                                <div wire:loading wire:target="cardArchives.{{ $mod->module_key }}" class="text-[11px] font-semibold text-indigo-700">
                                    Validating selected .zip file...
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-obsidian">
                                        <input type="checkbox" wire:model="cardActivateOnInstall.{{ $mod->module_key }}" class="h-4 w-4 rounded border-sandstone text-emerald-deep focus:ring-emerald-deep">
                                        <span>Activate module immediately</span>
                                    </label>

                                    <button
                                        type="button"
                                        wire:click="installModuleFromCardFile('{{ $mod->module_key }}')"
                                        wire:loading.attr="disabled"
                                        wire:target="cardArchives.{{ $mod->module_key }},installModuleFromCardFile('{{ $mod->module_key }}')"
                                        class="rounded-xl bg-emerald-deep px-4 py-2 text-xs font-bold uppercase tracking-wider text-alabaster transition hover:bg-obsidian disabled:cursor-not-allowed disabled:opacity-60"
                                    >
                                        Install &amp; Activate
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                @if($isInstalled)
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-sandstone/70 pt-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                wire:click="toggleEnable('{{ $mod->module_key }}')"
                                class="rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-wider transition {{ $mod->is_enabled ? 'bg-amber-burnt/15 text-amber-burnt hover:bg-amber-burnt hover:text-white' : 'bg-emerald-deep text-alabaster hover:bg-obsidian' }}"
                            >
                                {{ $mod->is_enabled ? 'Disable Module' : 'Enable Module' }}
                            </button>
                            <button
                                type="button"
                                wire:click="toggleCardUploader('{{ $mod->module_key }}')"
                                class="rounded-xl border border-sandstone bg-linen px-3.5 py-2 text-xs font-semibold text-obsidian hover:border-obsidian"
                            >
                                Upload .zip Package
                            </button>
                            <button
                                type="button"
                                wire:click="uninstallModule('{{ $mod->module_key }}')"
                                class="rounded-xl border border-sandstone px-3.5 py-2 text-xs font-semibold text-obsidian/70 hover:bg-stone-warm hover:text-obsidian"
                            >
                                Uninstall
                            </button>
                        </div>

                        @if(!empty($meta['admin_route']) && $isActive && \Illuminate\Support\Facades\Route::has($meta['admin_route']))
                            <a href="{{ route($meta['admin_route']) }}" wire:navigate class="text-xs font-bold text-indigo-700 underline hover:text-obsidian">
                                {{ $meta['admin_console_label'] ?? 'Open Module Console →' }}
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Google My Business Live Reviews Integration & Sync Panel (Loaded from Modules/GoogleBusinessReviews when installed) --}}
    @if($gmbInstalled && view()->exists('google-reviews::admin.sync-panel'))
        @include('google-reviews::admin.sync-panel')
    @endif
</div>
