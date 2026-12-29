<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Rooms, Dormitory Pods &amp; Blocks</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Property Inventory Master</h1>
            <p class="mt-1 text-sm text-obsidian/70">Configure rich room &amp; hostel pod categories, optional multi-photo galleries (synced to Website &amp; Flutter App), individual rooms/beds, maintenance blocks, and CSV bulk import/export.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <select wire:model.live="propertyId" class="rounded-xl border border-sandstone bg-alabaster px-3.5 py-2 text-sm font-semibold text-obsidian focus:border-brass focus:outline-none">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($prop->id); ?>"><?php echo e($prop->code); ?> — <?php echo e($prop->name); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property): ?>
                <a href="<?php echo e(route('admin.inventory.export', $property)); ?>" class="rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                    Export CSV ↓
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flashMessage): ?>
        <div class="rounded-2xl border border-emerald-deep/25 bg-emerald-deep/10 px-4 py-3 text-sm font-medium text-emerald-deep">
            <?php echo e($flashMessage); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 px-4 py-3 text-sm font-medium text-amber-burnt">
            <?php echo e($errorMessage); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($importErrors)): ?>
        <div class="rounded-2xl border border-amber-burnt/30 bg-amber-burnt/10 p-4 text-xs text-amber-burnt">
            <p class="font-semibold">CSV Import Warnings:</p>
            <ul class="mt-1 list-disc pl-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $importErrors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li><?php echo e($err); ?></li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid gap-8 lg:grid-cols-12">
        
        <div class="space-y-6 lg:col-span-7">
            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Room &amp; Dormitory Categories (<?php echo e($roomTypes->count()); ?>)</h2>
                    <span class="text-[11px] text-obsidian/55">Synced to Website &amp; Flutter</span>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-2" data-js-list data-page-size="6" data-pager-key="inv-room-types">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $rtImages = is_array($rt->images_json) ? array_filter($rt->images_json) : []; ?>
                        <div class="flex flex-col justify-between rounded-xl border border-sandstone/80 bg-linen p-3.5" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'cat-card-'.e($rt->id).''; ?>wire:key="cat-card-<?php echo e($rt->id); ?>">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span data-serial-badge class="rounded bg-obsidian/10 px-1.5 py-0.5 font-mono text-[10px] font-bold text-obsidian">#<?php echo e($loop->iteration); ?></span>
                                        <span class="font-mono text-xs font-semibold text-brass"><?php echo e($rt->code); ?></span>
                                    </div>
                                    <span class="rounded-md bg-alabaster px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-obsidian/70"><?php echo e($rt->inventory_unit); ?> unit</span>
                                </div>
                                <p class="mt-1.5 font-serif text-base font-semibold text-obsidian"><?php echo e($rt->name); ?></p>
                                <p class="mt-0.5 font-mono text-xs text-obsidian/70">
                                    Base ₹<?php echo e(number_format($rt->base_rate, 0)); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rt->weekend_rate): ?> · Wknd ₹<?php echo e(number_format($rt->weekend_rate, 0)); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    · Max <?php echo e($rt->max_adults); ?> Ad
                                </p>
                                <p class="mt-1 text-[11px] text-obsidian/60">
                                    <?php echo e($rt->bed_configuration ?: 'Standard Bed'); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rt->room_size_sqft): ?> · <?php echo e($rt->room_size_sqft); ?> sq.ft <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rt->view_type): ?> · <?php echo e($rt->view_type); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </p>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($rtImages)): ?>
                                    <div class="mt-2.5 flex items-center gap-1.5 overflow-x-auto pb-1">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($rtImages, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <img src="<?php echo e($img); ?>" alt="<?php echo e($rt->name); ?>" class="h-11 w-16 shrink-0 rounded-lg border border-sandstone object-cover">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($rtImages) > 4): ?>
                                            <span class="rounded-lg bg-obsidian/10 px-2 py-1 font-mono text-[10px] font-bold">+<?php echo e(count($rtImages) - 4); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-1.5 border-t border-sandstone/50 pt-2.5 text-[10px]">
                                <span class="font-semibold <?php echo e($rt->is_active ? 'text-emerald-deep' : 'text-amber-burnt'); ?>">
                                    <?php echo e($rt->is_active ? '● Active' : '○ Hidden'); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($rtImages)): ?> · <?php echo e(count($rtImages)); ?> photo(s) <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" wire:click="openItemModal('category', <?php echo e($rt->id); ?>, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 font-semibold text-obsidian hover:bg-alabaster">View</button>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canManage): ?>
                                        <button type="button" wire:click="openItemModal('category', <?php echo e($rt->id); ?>, 'edit')" class="rounded-lg bg-indigo-500/10 px-2 py-1 font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                                        <button type="button" wire:click="deleteInventoryItem('category', <?php echo e($rt->id); ?>)" wire:confirm="Delete room category <?php echo e($rt->name); ?>?" class="rounded-lg bg-rose-500/10 px-2 py-1 font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p data-empty-placeholder class="text-xs text-obsidian/60">No room or dorm categories configured for this property yet.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div class="overflow-hidden rounded-2xl border border-sandstone bg-alabaster shadow-sm">
                <div class="flex items-center justify-between border-b border-sandstone px-5 py-4">
                    <h2 class="font-serif text-lg font-semibold text-obsidian">Rooms &amp; Hostel Beds (<?php echo e($rooms->count()); ?> Rooms / <?php echo e($beds->count()); ?> Beds)</h2>
                </div>
                <div class="divide-y divide-sandstone/70" data-js-list data-page-size="6" data-pager-key="inv-rooms">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php $rmImages = is_array($room->images_json) ? array_filter($room->images_json) : []; ?>
                        <div class="p-4" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'room-row-'.e($room->id).''; ?>wire:key="room-row-<?php echo e($room->id); ?>">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span data-serial-badge class="rounded bg-obsidian/10 px-1.5 py-0.5 font-mono text-[10px] font-bold text-obsidian">#<?php echo e($loop->iteration); ?></span>
                                        <span class="font-mono text-sm font-bold text-obsidian">Room <?php echo e($room->room_number); ?></span>
                                        <span class="text-xs font-semibold text-brass"><?php echo e($room->roomType?->name); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->floor_label): ?>
                                            <span class="rounded bg-linen px-2 py-0.5 text-[10px] text-obsidian/70"><?php echo e($room->floor_label); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <p class="mt-1 text-[11px] text-obsidian/60">
                                        <?php echo e($room->bed_configuration ?: ($room->roomType?->bed_configuration ?: 'Standard Setup')); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->room_size_sqft): ?> · <?php echo e($room->room_size_sqft); ?> sq.ft <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->view_type): ?> · <?php echo e($room->view_type); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->notes): ?> · Note: <?php echo e($room->notes); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 text-[10px]">
                                    <span class="rounded-full bg-stone-warm px-2.5 py-0.5 font-semibold text-obsidian"><?php echo e(strtoupper($room->operational_status->value)); ?></span>
                                    <span class="rounded-full bg-emerald-deep/10 px-2.5 py-0.5 font-semibold text-emerald-deep">HK: <?php echo e(strtoupper($room->housekeeping_status->value)); ?></span>
                                    <button type="button" wire:click="openItemModal('room', <?php echo e($room->id); ?>, 'view')" class="rounded-lg border border-sandstone bg-white px-2 py-1 font-semibold text-obsidian hover:bg-linen">View</button>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canManage): ?>
                                        <button type="button" wire:click="openItemModal('room', <?php echo e($room->id); ?>, 'edit')" class="rounded-lg bg-indigo-500/10 px-2 py-1 font-semibold text-indigo-800 hover:bg-indigo-500/20">Edit</button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                                        <button type="button" wire:click="deleteInventoryItem('room', <?php echo e($room->id); ?>)" wire:confirm="Delete Room <?php echo e($room->room_number); ?> and any attached dorm beds?" class="rounded-lg bg-rose-500/10 px-2 py-1 font-semibold text-rose-700 hover:bg-rose-500/20">Delete</button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($rmImages)): ?>
                                <div class="mt-2.5 flex items-center gap-2 overflow-x-auto pb-1">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rmImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rImg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <img src="<?php echo e($rImg); ?>" alt="Room <?php echo e($room->room_number); ?>" class="h-12 w-18 shrink-0 rounded-lg border border-sandstone object-cover">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->beds->isNotEmpty()): ?>
                                <div class="mt-3 space-y-1.5 rounded-xl border border-sandstone/60 bg-linen/75 p-2.5">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/60">Dormitory Beds / Pods in Room <?php echo e($room->room_number); ?> (<?php echo e($room->beds->count()); ?>)</p>
                                    <div class="grid gap-2 sm:grid-cols-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $room->beds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bed): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <?php $bImgs = is_array($bed->images_json) ? array_filter($bed->images_json) : []; ?>
                                            <div class="flex items-center justify-between gap-2 rounded-lg border border-sandstone bg-alabaster px-2.5 py-1.5 text-[11px]" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'bed-chip-'.e($bed->id).''; ?>wire:key="bed-chip-<?php echo e($bed->id); ?>">
                                                <div class="min-w-0">
                                                    <div class="flex items-center gap-1.5 font-mono">
                                                        <span class="text-[10px] text-obsidian/50">#<?php echo e($loop->iteration); ?></span>
                                                        <strong class="text-obsidian"><?php echo e($bed->bed_code); ?></strong>
                                                        <span class="text-[10px] text-obsidian/60"><?php echo e(str_replace('_', ' ', $bed->bed_type)); ?></span>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($bImgs)): ?>
                                                            <span class="rounded bg-emerald-deep/10 px-1 text-[9px] font-bold text-emerald-deep">📷 <?php echo e(count($bImgs)); ?></span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                    <span class="text-[10px] text-obsidian/55"><?php echo e(strtoupper($bed->operational_status->value)); ?> · HK <?php echo e(strtoupper($bed->housekeeping_status->value)); ?></span>
                                                </div>
                                                <div class="inline-flex shrink-0 items-center gap-1 text-[10px]">
                                                    <button type="button" wire:click="openItemModal('bed', <?php echo e($bed->id); ?>, 'view')" class="rounded border border-sandstone bg-white px-1.5 py-0.5 font-semibold">View</button>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canManage): ?>
                                                        <button type="button" wire:click="openItemModal('bed', <?php echo e($bed->id); ?>, 'edit')" class="rounded bg-indigo-500/10 px-1.5 py-0.5 font-semibold text-indigo-800">Edit</button>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                                                        <button type="button" wire:click="deleteInventoryItem('bed', <?php echo e($bed->id); ?>)" wire:confirm="Delete Dorm Bed <?php echo e($bed->bed_code); ?>?" class="rounded bg-rose-500/10 px-1.5 py-0.5 font-semibold text-rose-700">Del</button>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p data-empty-placeholder class="p-5 text-xs text-obsidian/60">No rooms or dorm units found.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h2 class="font-serif text-lg font-semibold text-obsidian">Active Availability &amp; Owner Blocks</h2>
                <div class="mt-3 space-y-2.5" data-js-list data-page-size="5" data-pager-key="inv-blocks">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $blocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $block): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex items-center justify-between rounded-xl border border-sandstone bg-linen px-3.5 py-2.5 text-xs">
                            <div>
                                <p class="font-semibold text-obsidian">
                                    <span data-serial-badge class="mr-1 font-mono text-[10px] text-obsidian/60">#<?php echo e($loop->iteration); ?></span>
                                    <?php echo e($block->bed ? "Bed {$block->bed->bed_code}" : ($block->room ? "Room {$block->room->room_number}" : 'Property-wide Block')); ?>

                                    · <span class="font-mono"><?php echo e($block->start_date->format('d M')); ?> → <?php echo e($block->end_date->format('d M Y')); ?></span>
                                </p>
                                <p class="text-obsidian/65"><?php echo e($block->reason); ?></p>
                            </div>
                            <button type="button" wire:click="releaseBlock(<?php echo e($block->id); ?>)" class="rounded-lg bg-obsidian px-3 py-1 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                                Release
                            </button>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p data-empty-placeholder class="text-xs text-obsidian/60">No active inventory blocks.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="space-y-6 lg:col-span-5">
            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Create Room / Dorm Category</h3>
                <p class="mt-0.5 text-[11px] text-obsidian/60">Configure pricing, occupancy, amenities, and optional multiple photos.</p>
                <form wire:submit="createRoomType" class="mt-3 space-y-3 text-xs">
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Code *</label>
                            <input type="text" wire:model="catCode" placeholder="DLX / POD-F" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Inventory Unit *</label>
                            <select wire:model.live="catUnit" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 focus:border-brass focus:outline-none">
                                <option value="room">Whole Room / Suite</option>
                                <option value="bed">Hostel Dorm Bed / Pod</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Category Title *</label>
                        <input type="text" wire:model="catName" placeholder="e.g. Deluxe Courtyard King Suite" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 focus:border-brass focus:outline-none">
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Base Rate ₹ *</label>
                            <input type="number" step="50" wire:model="catBaseRate" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Weekend ₹ (Opt)</label>
                            <input type="number" step="50" wire:model="catWeekendRate" placeholder="Auto" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Extra Bed ₹</label>
                            <input type="number" step="50" wire:model="catExtraBedCharge" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Max Adults</label>
                            <input type="number" min="1" wire:model="catMaxAdults" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Max Children</label>
                            <input type="number" min="0" wire:model="catMaxChildren" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Size (sq.ft)</label>
                            <input type="number" min="40" wire:model="catSizeSqft" placeholder="320" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        </div>
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Bed Configuration</label>
                            <input type="text" wire:model="catBedConfig" placeholder="1 King Poster Bed / Twin" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        </div>
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">View Type</label>
                            <input type="text" wire:model="catViewType" placeholder="Courtyard / Pool / Garden" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                        </div>
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Default Meal Plan</label>
                            <select wire:model="catMealPlan" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                <option value="room_only">EP · Room Only</option>
                                <option value="breakfast">CP · With Breakfast</option>
                                <option value="half_board">MAP · Breakfast + Dinner</option>
                                <option value="full_board">AP · All Meals</option>
                            </select>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($catUnit === 'bed'): ?>
                            <div>
                                <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Dorm Gender Policy</label>
                                <select wire:model="catDormGender" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    <option value="any">Mixed / Co-Ed</option>
                                    <option value="female_only">Female Only Dorm</option>
                                    <option value="male_only">Male Only Dorm</option>
                                </select>
                            </div>
                        <?php else: ?>
                            <div>
                                <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Smoking Policy</label>
                                <select wire:model="catSmokingPolicy" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                                    <option value="non_smoking">Non-Smoking</option>
                                    <option value="balcony_smoking">Balcony Smoking Allowed</option>
                                </select>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase text-obsidian/60">Amenities (Comma-Separated)</label>
                        <input type="text" wire:model="catAmenitiesCsv" placeholder="WiFi, AC, Smart TV, Rain Shower, Locker" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>

                    <textarea rows="2" wire:model="catShortDesc" placeholder="Short description shown on Website & Flutter App..." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2"></textarea>

                    <div class="rounded-xl border border-dashed border-brass/50 bg-linen/60 p-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Upload Multiple Category Photos (Optional)</label>
                        <input type="file" wire:model="catPhotos" multiple accept="image/*" class="mt-1.5 w-full text-[11px] text-obsidian">
                        <p class="mt-1 text-[10px] text-obsidian/55">Optional — select multiple JPG/PNG/WebP photos to showcase on Website &amp; Flutter App.</p>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="catIsAccessible"> Wheelchair Accessible</label>
                        <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="catIsFeatured"> Featured Category</label>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        + Create Room / Dorm Category
                    </button>
                </form>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Add Physical Room / Dormitory</h3>
                <form wire:submit="createRoomAndBeds" class="mt-3 space-y-3 text-xs">
                    <select wire:model="roomTypeId" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 focus:border-brass focus:outline-none">
                        <option value="">Select Category *</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($rt->id); ?>"><?php echo e($rt->name); ?> (<?php echo e($rt->inventory_unit); ?>)</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>

                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <input type="text" wire:model="roomNumber" placeholder="Room / Dorm # (e.g. 204 or DORM-M1) *" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono focus:border-brass focus:outline-none">
                        <input type="text" wire:model="roomFloorLabel" placeholder="Floor / Wing (e.g. 2nd Fl · East)" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-3">
                        <input type="text" wire:model="roomBedConfig" placeholder="Bed Setup (Opt)" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                        <input type="number" wire:model="roomSizeSqft" placeholder="Sq.ft (Opt)" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                        <input type="text" wire:model="roomViewType" placeholder="View (Opt)" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                    </div>

                    <input type="text" wire:model="bedCodesCsv" placeholder="If Dorm: Bed Codes CSV (e.g. D1-B1,D1-B2,D1-B3,D1-B4)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    <input type="text" wire:model="roomNotes" placeholder="Internal housekeeping / room notes (optional)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">

                    <div class="rounded-xl border border-dashed border-brass/50 bg-linen/60 p-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Upload Multiple Room Photos (Optional)</label>
                        <input type="file" wire:model="roomPhotos" multiple accept="image/*" class="mt-1.5 w-full text-[11px] text-obsidian">
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="roomIsAccessible"> Accessible</label>
                        <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="roomIsSmoking"> Smoking Allowed</label>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-2.5 text-xs font-semibold text-alabaster hover:bg-brass hover:text-obsidian">
                        + Create Physical Room / Dorm
                    </button>
                </form>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Add Individual Hostel Bed / Pod</h3>
                <p class="mt-0.5 text-[11px] text-obsidian/60">Create a single bunk/capsule pod with pod features &amp; optional multiple photos.</p>
                <form wire:submit="createSingleBed" class="mt-3 space-y-3 text-xs">
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <select wire:model="singleBedRoomId" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="">Select Dorm Room *</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($r->id); ?>">Room <?php echo e($r->room_number); ?> (<?php echo e($r->roomType?->name); ?>)</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <input type="text" wire:model="singleBedCode" placeholder="Bed Code (e.g. D1-B5) *" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono uppercase">
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-3">
                        <select wire:model="singleBedType" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="bunk_lower">Lower Bunk</option>
                            <option value="bunk_upper">Upper Bunk</option>
                            <option value="single_pod">Single Capsule</option>
                            <option value="queen_pod">Queen Pod</option>
                        </select>
                        <select wire:model="singleBedGender" class="rounded-xl border border-sandstone bg-linen px-3 py-2">
                            <option value="any">Co-Ed / Any</option>
                            <option value="female_only">Female Only</option>
                            <option value="male_only">Male Only</option>
                        </select>
                        <input type="number" step="50" wire:model="singleBedRateModifier" placeholder="Rate +/- ₹" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono">
                    </div>

                    <div class="flex flex-wrap gap-3 text-[11px]">
                        <label class="flex items-center gap-1"><input type="checkbox" wire:model="singleBedCurtain"> Privacy Curtain</label>
                        <label class="flex items-center gap-1"><input type="checkbox" wire:model="singleBedLocker"> Smart Locker</label>
                        <label class="flex items-center gap-1"><input type="checkbox" wire:model="singleBedLight"> Reading Lamp</label>
                    </div>

                    <input type="text" wire:model="singleBedNotes" placeholder="Pod notes (near window, extra socket...)" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2">

                    <div class="rounded-xl border border-dashed border-brass/50 bg-linen/60 p-3">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Upload Multiple Bed / Pod Photos (Optional)</label>
                        <input type="file" wire:model="bedPhotos" multiple accept="image/*" class="mt-1.5 w-full text-[11px] text-obsidian">
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-emerald-deep px-4 py-2.5 text-xs font-semibold text-alabaster hover:bg-obsidian">
                        + Add Hostel Bed / Pod
                    </button>
                </form>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">Block Room / Bed Dates</h3>
                <form wire:submit="createBlock" class="mt-3 space-y-3">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <select wire:model="blockRoomId" class="rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                            <option value="">Specific Room (optional)</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($r->id); ?>">Room <?php echo e($r->room_number); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <select wire:model="blockBedId" class="rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                            <option value="">Specific Bed (optional)</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $beds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($b->id); ?>"><?php echo e($b->bed_code); ?> (Room <?php echo e($b->room?->room_number); ?>)</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input type="date" wire:model="blockStart" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                        <input type="date" wire:model="blockEnd" class="rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-xs focus:border-brass focus:outline-none">
                    </div>
                    <input type="text" wire:model="blockReason" placeholder="Reason for block" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-xs focus:border-brass focus:outline-none">
                    <button type="submit" class="w-full rounded-xl border border-obsidian px-4 py-2.5 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster">
                        Apply Availability Block
                    </button>
                </form>
            </div>

            
            <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                <h3 class="font-serif text-lg font-semibold text-obsidian">CSV Bulk Inventory Import</h3>
                <p class="mt-1 text-[11px] text-obsidian/65">Format columns: <code>room_type_code,room_number,bed_code</code> (export current property CSV as a template).</p>
                <form wire:submit="importCsv" class="mt-3 space-y-3">
                    <input type="file" wire:model="csvUpload" accept=".csv,.txt" class="w-full text-xs text-obsidian">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['csvUpload'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <button type="submit" class="w-full rounded-xl border border-sandstone bg-linen px-4 py-2 text-xs font-semibold text-obsidian hover:border-obsidian">
                        Upload &amp; Import CSV
                    </button>
                </form>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal): ?>
        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'inventory-item-modal'; ?>wire:key="inventory-item-modal" data-modal-root="true" class="fixed inset-0 z-[80] flex items-center justify-center bg-midnight/65 p-4 backdrop-blur-sm">
            <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'inventory-item-modal-card'; ?>wire:key="inventory-item-modal-card" class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl border border-sandstone bg-alabaster p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-sandstone pb-4">
                    <div>
                        <span class="rounded-full bg-brass/20 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-obsidian">
                            <?php echo e(strtoupper($modalMode)); ?> <?php echo e(strtoupper($modalType)); ?>

                        </span>
                        <h3 class="mt-2 font-serif text-2xl font-semibold text-obsidian"><?php echo e($editCode); ?> — <?php echo e($editName); ?></h3>
                    </div>
                    <button type="button" wire:click="closeModal" class="rounded-xl border border-sandstone px-3 py-1.5 text-xs font-semibold hover:bg-linen">✕</button>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($existingPhotos)): ?>
                    <div class="mt-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-obsidian/60">Uploaded Gallery Photos (<?php echo e(count($existingPhotos)); ?>)</p>
                        <div class="mt-2 grid grid-cols-3 gap-2.5 sm:grid-cols-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $existingPhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="group relative overflow-hidden rounded-xl border border-sandstone bg-obsidian">
                                    <img src="<?php echo e($url); ?>" alt="Gallery photo" class="aspect-[16/10] w-full object-cover">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($modalMode === 'edit'): ?>
                                        <button type="button" wire:click="removeExistingPhoto(<?php echo e($idx); ?>)" class="absolute right-1 top-1 rounded-md bg-rose-600 px-1.5 py-0.5 text-[10px] font-bold text-white shadow">✕</button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($modalMode === 'view'): ?>
                    <div class="mt-4 space-y-2 rounded-2xl border border-sandstone bg-linen p-4 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($modalType === 'category'): ?>
                            <div class="flex justify-between"><span>Base Tariff</span><strong class="font-mono">₹<?php echo e(number_format($editBaseRate, 2)); ?></strong></div>
                            <div class="flex justify-between"><span>Max Occupancy</span><strong><?php echo e($editMaxAdults); ?> Adults · <?php echo e($editMaxChildren); ?> Children</strong></div>
                            <div class="flex justify-between"><span>Bed Configuration</span><strong><?php echo e($editBedConfig ?: 'Standard'); ?></strong></div>
                            <div class="flex justify-between"><span>Size / View</span><strong><?php echo e($editSizeSqft ?: '—'); ?> sq.ft · <?php echo e($editViewType ?: 'Standard'); ?></strong></div>
                            <div class="flex justify-between"><span>Meal Plan</span><strong><?php echo e(strtoupper(str_replace('_', ' ', $editMealPlan))); ?></strong></div>
                            <div class="flex justify-between"><span>Amenities</span><strong><?php echo e($editAmenitiesCsv ?: '—'); ?></strong></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editShortDesc): ?>
                                <p class="border-t border-sandstone/50 pt-2 text-obsidian/75"><?php echo e($editShortDesc); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php elseif($modalType === 'room'): ?>
                            <div class="flex justify-between"><span>Room Number</span><strong class="font-mono"><?php echo e($editCode); ?></strong></div>
                            <div class="flex justify-between"><span>Floor / Wing</span><strong><?php echo e($editFloorLabel ?: 'Main Wing'); ?></strong></div>
                            <div class="flex justify-between"><span>Bed Setup · Size</span><strong><?php echo e($editBedConfig ?: 'Category Default'); ?> · <?php echo e($editSizeSqft ?: '—'); ?> sq.ft</strong></div>
                            <div class="flex justify-between"><span>Operational / HK</span><strong><?php echo e(strtoupper($editOpStatus)); ?> · <?php echo e(strtoupper($editHkStatus)); ?></strong></div>
                            <div class="flex justify-between"><span>Notes</span><strong><?php echo e($editNotes ?: '—'); ?></strong></div>
                        <?php else: ?>
                            <div class="flex justify-between"><span>Bed / Pod Code</span><strong class="font-mono"><?php echo e($editCode); ?></strong></div>
                            <div class="flex justify-between"><span>Bunk Type · Gender</span><strong><?php echo e(str_replace('_', ' ', $editUnit)); ?> · <?php echo e(str_replace('_', ' ', $editGenderPolicy)); ?></strong></div>
                            <div class="flex justify-between"><span>Rate Modifier</span><strong class="font-mono">₹<?php echo e(number_format($editRateModifier, 2)); ?></strong></div>
                            <div class="flex justify-between"><span>Operational / HK</span><strong><?php echo e(strtoupper($editOpStatus)); ?> · <?php echo e(strtoupper($editHkStatus)); ?></strong></div>
                            <div class="flex justify-between"><span>Notes</span><strong><?php echo e($editNotes ?: '—'); ?></strong></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mt-5 flex items-center justify-between border-t border-sandstone pt-4 text-xs">
                        <div class="flex gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canManage): ?>
                                <button type="button" wire:click="openItemModal('<?php echo e($modalType); ?>', <?php echo e($editingId); ?>, 'edit')" class="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white">Switch to Edit</button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                                <button type="button" wire:click="deleteInventoryItem('<?php echo e($modalType); ?>', <?php echo e($editingId); ?>)" wire:confirm="Permanently delete this item?" class="rounded-xl bg-rose-500/15 px-4 py-2 font-semibold text-rose-700">Delete</button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <button type="button" wire:click="closeModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Close</button>
                    </div>
                <?php else: ?>
                    <form wire:submit="saveModalChanges" class="mt-4 space-y-3 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($modalType === 'category'): ?>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Code *</label>
                                    <input type="text" wire:model="editCode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono uppercase">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Category Name *</label>
                                    <input type="text" wire:model="editName" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-2.5">
                                <div>
                                    <label class="mb-1 block font-semibold">Base ₹</label>
                                    <input type="number" step="50" wire:model="editBaseRate" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Weekend ₹</label>
                                    <input type="number" step="50" wire:model="editWeekendRate" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Extra Ad ₹</label>
                                    <input type="number" step="50" wire:model="editExtraAdult" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Extra Bed ₹</label>
                                    <input type="number" step="50" wire:model="editExtraBed" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <div>
                                    <label class="mb-1 block font-semibold">Max Adults</label>
                                    <input type="number" min="1" wire:model="editMaxAdults" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Max Children</label>
                                    <input type="number" min="0" wire:model="editMaxChildren" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Size sq.ft</label>
                                    <input type="number" wire:model="editSizeSqft" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <div>
                                    <label class="mb-1 block font-semibold">Bed Setup</label>
                                    <input type="text" wire:model="editBedConfig" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">View Type</label>
                                    <input type="text" wire:model="editViewType" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Meal Plan</label>
                                    <select wire:model="editMealPlan" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        <option value="room_only">EP · Room Only</option>
                                        <option value="breakfast">CP · Breakfast</option>
                                        <option value="half_board">MAP · Half Board</option>
                                        <option value="full_board">AP · Full Board</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Amenities CSV</label>
                                <input type="text" wire:model="editAmenitiesCsv" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Short Description</label>
                                <input type="text" wire:model="editShortDesc" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>
                            <div>
                                <label class="mb-1 block font-semibold">Full Description</label>
                                <textarea rows="2" wire:model="editNotes" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                            </div>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="editIsActive"> Active on Website &amp; App</label>
                                <label class="flex items-center gap-1.5"><input type="checkbox" wire:model="editIsAccessible"> Accessible</label>
                            </div>
                        <?php elseif($modalType === 'room'): ?>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Room Number *</label>
                                    <input type="text" wire:model="editCode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Floor / Wing</label>
                                    <input type="text" wire:model="editFloorLabel" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <input type="text" wire:model="editBedConfig" placeholder="Bed Config" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                <input type="number" wire:model="editSizeSqft" placeholder="Size sq.ft" class="rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                <input type="text" wire:model="editViewType" placeholder="View Type" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block font-semibold">Operational Status</label>
                                    <select wire:model="editOpStatus" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $unitStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $us): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($us->value); ?>"><?php echo e(strtoupper($us->value)); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Housekeeping Status</label>
                                    <select wire:model="editHkStatus" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $hkStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($hs->value); ?>"><?php echo e(strtoupper($hs->value)); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <textarea rows="2" wire:model="editNotes" placeholder="Room Notes" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                        <?php else: ?>
                            <div class="grid grid-cols-3 gap-2.5">
                                <div>
                                    <label class="mb-1 block font-semibold">Bed Code *</label>
                                    <input type="text" wire:model="editCode" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono uppercase">
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Pod Type</label>
                                    <select wire:model="editUnit" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2">
                                        <option value="bunk_lower">Lower Bunk</option>
                                        <option value="bunk_upper">Upper Bunk</option>
                                        <option value="single_pod">Single Pod</option>
                                        <option value="queen_pod">Queen Pod</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block font-semibold">Rate Modifier ₹</label>
                                    <input type="number" step="50" wire:model="editRateModifier" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2 font-mono">
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <select wire:model="editGenderPolicy" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <option value="any">Co-Ed / Any</option>
                                    <option value="female_only">Female Only</option>
                                    <option value="male_only">Male Only</option>
                                </select>
                                <select wire:model="editOpStatus" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $unitStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $us): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($us->value); ?>"><?php echo e(strtoupper($us->value)); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                                <select wire:model="editHkStatus" class="rounded-xl border border-sandstone bg-white px-3 py-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $hkStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($hs->value); ?>"><?php echo e(strtoupper($hs->value)); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                            <textarea rows="2" wire:model="editNotes" placeholder="Pod Notes" class="w-full rounded-xl border border-sandstone bg-white px-3 py-2"></textarea>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'inventory-modal-photos-box'; ?>wire:key="inventory-modal-photos-box" class="rounded-xl border border-dashed border-brass/60 bg-linen p-3">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-obsidian/75">Add More Photos (Optional · Multiple Allowed)</label>
                            <input <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'inventory-modal-photo-input'; ?>wire:key="inventory-modal-photo-input" type="file" wire:model="editNewPhotos" multiple accept="image/*" class="mt-1.5 w-full text-[11px] text-obsidian">
                        </div>

                        <div class="flex items-center justify-between border-t border-sandstone pt-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                                <button type="button" wire:click="deleteInventoryItem('<?php echo e($modalType); ?>', <?php echo e($editingId); ?>)" wire:confirm="Permanently delete this item?" class="rounded-xl bg-rose-500/15 px-4 py-2 font-semibold text-rose-700">Delete</button>
                            <?php else: ?>
                                <span></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="flex gap-2">
                                <button type="button" wire:click="closeModal" class="rounded-xl border border-sandstone px-4 py-2 font-semibold">Cancel</button>
                                <button type="submit" class="rounded-xl bg-obsidian px-5 py-2 font-semibold text-alabaster hover:bg-brass hover:text-obsidian">Save Changes</button>
                            </div>
                        </div>
                    </form>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/inventory-manager.blade.php ENDPATH**/ ?>