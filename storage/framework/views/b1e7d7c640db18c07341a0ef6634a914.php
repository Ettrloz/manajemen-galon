<?php # [BlazeVersion]:{v3} ?>
<?php # [BlazeFolded]:{flux::separator}:{C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/separator.blade.php}:{1795048155} ?>
<?php # [BlazeFolded]:{flux::heading}:{C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/heading.blade.php}:{1795048155} ?>
<?php # [BlazeFolded]:{flux::subheading}:{C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/subheading.blade.php}:{1795048155} ?>
<div class="flex items-start max-md:flex-col">
    <div class="me-10 w-full pb-4 md:w-[220px]">
        <?php
            $items = [
                ['route' => 'profile.edit', 'label' => 'Profil'],
                ['route' => 'security.edit', 'label' => 'Keamanan'],
                ['route' => 'appearance.edit', 'label' => 'Tampilan'],
            ];
        ?>

        <nav class="space-y-1" aria-label="Navigasi pengaturan">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a
                    href="<?php echo e(route($item['route'])); ?>"
                    wire:navigate
                    class="block rounded-lg px-3 py-2 text-sm transition <?php echo e(request()->routeIs($item['route']) ? 'bg-sky-50 font-semibold text-sky-700 dark:bg-sky-950 dark:text-sky-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-slate-100'); ?>"
                >
                    <?php echo e($item['label']); ?>

                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </nav>
    </div>

    <?php ob_start(); ?><div data-orientation="horizontal" role="none" class="border-0 [print-color-adjust:exact] bg-zinc-800/15 dark:bg-white/20 h-px w-full md:hidden" data-flux-separator></div>
<?php echo ltrim(ob_get_clean()); ?>

    <div class="flex-1 self-stretch max-md:pt-6">
        <?php ob_start(); ?><div class="font-medium [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white text-sm [&amp;:has(+[data-flux-subheading])]:mb-2 [[data-flux-subheading]+&amp;]:mt-2" data-flux-heading><?php ob_start(); ?><?php echo e($heading ?? ''); ?><?php echo trim(ob_get_clean()); ?></div>
<?php echo ltrim(ob_get_clean()); ?>
        <?php ob_start(); ?><div class="text-sm [:where(&amp;)]:text-zinc-500 [:where(&amp;)]:dark:text-white/70" data-flux-subheading>
    <?php ob_start(); ?><?php echo e($subheading ?? ''); ?><?php echo trim(ob_get_clean()); ?>

</div>
<?php echo ltrim(ob_get_clean()); ?>

        <div class="mt-5 w-full max-w-lg">
            <?php echo e($slot); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\Users\Public\projects\manajemen-galon\resources\views\pages/settings/layout.blade.php ENDPATH**/ ?>