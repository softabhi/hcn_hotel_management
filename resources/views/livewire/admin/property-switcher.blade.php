<div>
    <label for="property-switcher-select" class="mb-1.5 flex items-center justify-between text-[10px] font-semibold uppercase tracking-[0.2em] text-brass-light/85">
        <span>Active Property Scope</span>
        <span class="h-1.5 w-1.5 rounded-full bg-aurora-emerald"></span>
    </label>
    <select
        id="property-switcher-select"
        wire:model.live="selectedPropertyId"
        class="w-full rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-xs font-medium text-alabaster backdrop-blur-md transition focus:border-brass-light focus:bg-midnight focus:outline-none"
    >
        @if($canUseGlobalScope)
            <option value="" class="bg-midnight text-alabaster">All Properties (Consolidated)</option>
        @endif
        @foreach($properties as $prop)
            <option value="{{ $prop->id }}" class="bg-midnight text-alabaster">
                {{ $prop->code }} — {{ $prop->name }}
            </option>
        @endforeach
    </select>
</div>
