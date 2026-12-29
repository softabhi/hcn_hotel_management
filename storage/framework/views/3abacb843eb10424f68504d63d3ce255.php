<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 border-b border-sandstone pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brass">Multi-Property Portfolio</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold text-obsidian">Properties, Logos, Galleries &amp; GSTINs</h1>
            <p class="mt-1 text-sm text-obsidian/70">Register or edit independent hotel, guest house, and hostel properties with custom Property Logo and multi-photo galleries synced live to Website &amp; Flutter App.</p>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editingId): ?>
            <button type="button" wire:click="resetForm" class="rounded-xl border border-sandstone bg-alabaster px-4 py-2 text-xs font-semibold text-obsidian hover:bg-stone-warm">
                Cancel Edit / Create New
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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

    <div class="grid gap-8 lg:grid-cols-12">
        
        <div class="lg:col-span-7">
            <div class="space-y-4" data-js-list data-page-size="5" data-pager-key="admin-props">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $propLogo = $prop->displayLogoUrl();
                        $propPhotos = $prop->allGalleryImages();
                    ?>
                    <div class="rounded-2xl border border-sandstone bg-alabaster p-5 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($propLogo): ?>
                                    <img src="<?php echo e($propLogo); ?>" alt="<?php echo e($prop->name); ?>" class="h-14 w-14 shrink-0 rounded-2xl border border-sandstone bg-white object-cover shadow-sm">
                                <?php else: ?>
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-obsidian font-mono text-xs font-bold text-brass-light">
                                        #<?php echo e($loop->iteration); ?>

                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded bg-linen px-2 py-0.5 font-mono text-[11px] font-bold text-obsidian/65">#<?php echo e($loop->iteration); ?></span>
                                        <span class="rounded-lg bg-obsidian px-2.5 py-1 font-mono text-xs font-semibold text-brass-light"><?php echo e($prop->code); ?></span>
                                        <span class="rounded-lg bg-stone-warm px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-obsidian/75">
                                            <?php echo e(str_replace('_', ' ', $prop->type->value)); ?> · <?php echo e(strtoupper($prop->inventory_mode->value)); ?>

                                        </span>
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold <?php echo e($prop->status === 'active' ? 'bg-emerald-deep/10 text-emerald-deep' : 'bg-amber-burnt/10 text-amber-burnt'); ?>">
                                            <?php echo e(strtoupper($prop->status)); ?>

                                        </span>
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold <?php echo e($prop->hasSwimmingPool() ? 'bg-sky-500/15 text-sky-900' : 'bg-stone-warm text-obsidian/65'); ?>">
                                            <?php echo e($prop->hasSwimmingPool() ? '🏊 Pool Enabled' : 'No Pool'); ?>

                                        </span>
                                    </div>
                                    <h2 class="mt-2 font-serif text-xl font-semibold text-obsidian"><?php echo e($prop->name); ?></h2>
                                    <p class="mt-1 text-xs text-obsidian/70"><?php echo e($prop->area); ?>, <?php echo e($prop->city); ?>, <?php echo e($prop->state); ?> · <?php echo e($prop->address_line_1); ?></p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" wire:click="toggleSwimmingPool(<?php echo e($prop->id); ?>)" class="rounded-xl border border-sandstone bg-white px-3 py-1.5 text-xs font-semibold text-obsidian hover:bg-linen">
                                    <?php echo e($prop->hasSwimmingPool() ? 'Disable Pool' : 'Enable Pool'); ?>

                                </button>
                                <button type="button" wire:click="editProperty(<?php echo e($prop->id); ?>)" class="rounded-xl border border-sandstone bg-linen px-3 py-1.5 text-xs font-semibold text-obsidian hover:border-obsidian">
                                    Edit
                                </button>
                                <button type="button" wire:click="toggleStatus(<?php echo e($prop->id); ?>)" class="rounded-xl border border-sandstone px-3 py-1.5 text-xs font-semibold text-obsidian/75 hover:bg-stone-warm">
                                    <?php echo e($prop->status === 'active' ? 'Set Inactive' : 'Activate'); ?>

                                </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdminOnly): ?>
                                    <button type="button" wire:click="deleteProperty(<?php echo e($prop->id); ?>)" wire:confirm="Delete or archive <?php echo e($prop->name); ?>?" class="rounded-xl bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-500/20">
                                        Delete
                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($propPhotos)): ?>
                            <div class="mt-3.5 flex items-center gap-2 overflow-x-auto pb-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($propPhotos, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pImg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <img src="<?php echo e($pImg); ?>" alt="<?php echo e($prop->name); ?>" class="h-14 w-24 shrink-0 rounded-xl border border-sandstone object-cover">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($propPhotos) > 5): ?>
                                    <span class="rounded-xl bg-linen px-3 py-2 font-mono text-[11px] font-semibold text-obsidian/70">+<?php echo e(count($propPhotos) - 5); ?> more</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="mt-4 grid gap-3 border-t border-sandstone/60 pt-3 text-xs text-obsidian/75 sm:grid-cols-3">
                            <div>
                                <span class="block text-[10px] uppercase tracking-wider text-obsidian/50">Phone / WhatsApp</span>
                                <span class="font-mono"><?php echo e($prop->contact_phone); ?></span>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase tracking-wider text-obsidian/50">GSTIN</span>
                                <span class="font-mono"><?php echo e($prop->gstin ?: 'Not set'); ?></span>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase tracking-wider text-obsidian/50">Public Microsite</span>
                                <a href="<?php echo e(route('properties.show', $prop->slug)); ?>" target="_blank" class="font-semibold text-brass underline">/properties/<?php echo e($prop->slug); ?> ↗</a>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canCreate || $editingId): ?>
            <div class="rounded-2xl border border-sandstone bg-alabaster p-6 shadow-sm lg:col-span-5">
                <h2 class="font-serif text-xl font-semibold text-obsidian">
                    <?php echo e($editingId ? 'Edit Property, Logo & Images' : 'Register New Property'); ?>

                </h2>
                <p class="mt-1 text-xs text-obsidian/65">Configure legal GSTIN, property logo, and multi-photo gallery synced across Website &amp; Flutter App.</p>

                <form wire:submit="saveProperty" class="mt-5 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Property Code *</label>
                            <input type="text" wire:model="code" placeholder="HCN-PARK" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm uppercase focus:border-brass focus:outline-none">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Tax Profile</label>
                            <select wire:model="tax_profile_id" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $taxProfiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($tp->id); ?>"><?php echo e($tp->name); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Property Name *</label>
                        <input type="text" wire:model="name" placeholder="HCN Residences Park Street" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="space-y-3 rounded-2xl border border-brass/35 bg-linen/80 p-4">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label class="text-xs font-bold text-obsidian">Property Crest / Logo (Optional)</label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingLogoUrl): ?>
                                    <button type="button" wire:click="removeExistingLogo" class="text-[11px] font-semibold text-rose-700 hover:underline">Remove Logo</button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingLogoUrl): ?>
                                <img src="<?php echo e($existingLogoUrl); ?>" alt="Property Logo" class="mt-2 h-12 w-12 rounded-xl border border-sandstone bg-white object-cover">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <input type="file" wire:model="logoUpload" accept="image/*" class="mt-2 w-full rounded-xl border border-sandstone bg-alabaster px-3 py-1.5 text-xs">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['logoUpload'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="border-t border-sandstone/60 pt-3">
                            <label class="block text-xs font-bold text-obsidian">Property Gallery Images (Multiple Optional)</label>
                            <p class="text-[11px] text-obsidian/60">Upload facade, lobby, courtyard, and dining photos. First image becomes the primary hero photo on Website &amp; App.</p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($existingGallery)): ?>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $existingGallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $gUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <div class="relative">
                                            <img src="<?php echo e($gUrl); ?>" alt="Gallery" class="h-14 w-20 rounded-lg border border-sandstone object-cover">
                                            <button type="button" wire:click="removeGalleryPhoto(<?php echo e($idx); ?>)" class="absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white shadow">✕</button>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <input type="file" wire:model="galleryUploads" multiple accept="image/*" class="mt-2 w-full rounded-xl border border-sandstone bg-alabaster px-3 py-1.5 text-xs">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['galleryUploads.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Legal Entity Name</label>
                        <input type="text" wire:model="legal_entity_name" placeholder="HCN Guest House Pvt. Ltd." class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Property Type</label>
                            <select wire:model="type" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                                <option value="guest_house">Guest House</option>
                                <option value="home_stay">Home Stay</option>
                                <option value="hotel">Boutique Hotel</option>
                                <option value="hostel">Hostel / Pod Dormitory</option>
                                <option value="serviced_apartment">Serviced Apartments</option>
                                <option value="lodge">Executive Lodge</option>
                                <option value="">No Required</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Inventory Mode</label>
                            <select wire:model="inventory_mode" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                                <option value="room">Room Level</option>
                                <option value="bed">Bed / Dormitory Level</option>
                                <option value="hybrid">Hybrid (Rooms &amp; Beds)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Locality / Area</label>
                            <input type="text" wire:model="area" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">City *</label>
                            <input type="text" wire:model="city" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">State</label>
                            <input type="text" wire:model="state" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Street Address</label>
                        <input type="text" wire:model="address_line_1" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Contact Phone *</label>
                            <input type="text" wire:model="contact_phone" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm focus:border-brass focus:outline-none">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['contact_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-amber-burnt"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">WhatsApp Number</label>
                            <input type="text" wire:model="whatsapp_number" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm focus:border-brass focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">Contact Email</label>
                            <input type="email" wire:model="contact_email" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-obsidian/75">GSTIN</label>
                            <input type="text" wire:model="gstin" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 font-mono text-sm uppercase focus:border-brass focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-obsidian/75">Editorial Summary</label>
                        <textarea wire:model="short_summary" rows="2" class="w-full rounded-xl border border-sandstone bg-linen px-3 py-2 text-sm focus:border-brass focus:outline-none"></textarea>
                    </div>

                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-sandstone bg-linen/80 p-3.5 text-xs">
                        <input type="checkbox" wire:model="hasSwimmingPool" class="mt-0.5 rounded text-emerald-deep">
                        <span>
                            <strong class="block text-obsidian">Swimming Pool Available at This Property</strong>
                            <span class="text-[11px] text-obsidian/65">Uncheck if this property does NOT have a pool — automatically hides Poolside Food Ordering, Poolside Cabana Table Zone, Poolside POS Tab, and Swimming Pool Passes for this property across Website, Admin &amp; Flutter App.</span>
                        </span>
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-obsidian px-4 py-3 text-sm font-semibold text-alabaster transition hover:bg-brass hover:text-obsidian">
                        <?php echo e($editingId ? 'Save Property, Logo & Gallery' : 'Create Property'); ?>

                    </button>
                </form>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\abhi_workspace\hcn_new1\hcn\resources\views/livewire/admin/properties-manager.blade.php ENDPATH**/ ?>