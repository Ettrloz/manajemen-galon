<?php # [BlazeVersion]:{v3} ?>
<?php # [BlazeFolded]:{flux::button}:{C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/button/index.blade.php}:{1795048155} ?>
<?php if (isset($component)) { $__componentOriginal5d9d02d8d652d09153ee68acca0f7eaa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d9d02d8d652d09153ee68acca0f7eaa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::auth.galon','data' => ['title' => __('Masuk')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::auth.galon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Masuk'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div
        x-data="{
            email: <?php echo \Illuminate\Support\Js::from(old('email', ''))->toHtml() ?>,
            password: ''
        }"
        class="flex flex-col gap-6"
    >
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100"><?php echo e(__('Masuk ke Akun Admin')); ?></h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400"><?php echo e(__('Silakan masuk untuk mengelola depot galon.')); ?></p>
        </div>

        <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'text-center','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>

        <form method="POST" action="<?php echo e(route('login.store')); ?>" class="space-y-5">
            <?php echo csrf_field(); ?>

            <?php if (!function_exists('_280e177f5d6e2e0d027047b73153c9a3')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/input/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'email','label' => __('Email'),'xModel' => 'email','type' => 'email','required' => true,'autofocus' => true,'autocomplete' => 'email','placeholder' => 'nama@email.com']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _280e177f5d6e2e0d027047b73153c9a3($__blaze, $__componentData, ['name' => 'email', 'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['label']), 'x-model' => 'email', 'type' => 'email', 'required' => true, 'autofocus' => true, 'autocomplete' => 'email', 'placeholder' => 'nama@email.com'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

            <?php if (!function_exists('_280e177f5d6e2e0d027047b73153c9a3')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/input/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'password','xModel' => 'password','type' => 'password','label' => __('Password'),'required' => true,'autocomplete' => 'current-password','placeholder' => __('Masukkan password'),'viewable' => true]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _280e177f5d6e2e0d027047b73153c9a3($__blaze, $__componentData, ['name' => 'password', 'x-model' => 'password', 'type' => 'password', 'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['label']), 'required' => true, 'autocomplete' => 'current-password', 'placeholder' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['placeholder']), 'viewable' => true], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

            <?php if (!function_exists('_f453d6d0e74c80042ce9469adbf70895')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/checkbox/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'remember','label' => __('Ingat saya'),'checked' => old('remember', true)]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _f453d6d0e74c80042ce9469adbf70895($__blaze, $__componentData, ['name' => 'remember', 'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['label']), 'checked' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['checked'])], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

            <?php ob_start(); ?><button type="submit" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-10 text-sm rounded-lg gap-2 ps-4 pe-4 inline-flex  bg-[var(--color-accent)] hover:bg-[color-mix(in_oklab,_var(--color-accent),_transparent_10%)] text-[var(--color-accent-foreground)] border border-black/10 dark:border-0 shadow-[inset_0px_1px_--theme(--color-white/.2)] [[data-flux-button-group]_&amp;]:border-e-0 [:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-[1px] dark:[:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-0 [:is([data-flux-button-group]&gt;&amp;:not(:first-child),_[data-flux-button-group]_:not(:first-child)&gt;&amp;)]:border-s-[1px]! [:is([data-flux-button-group]&gt;&amp;:not(:first-child),_[data-flux-button-group]_:not(:first-child)&gt;&amp;)]:border-s-[color-mix(in_srgb,var(--color-accent-foreground),transparent_85%)] *:transition-opacity [&amp;[disabled]&gt;:not([data-flux-loading-indicator])]:opacity-0 [&amp;[disabled]&gt;[data-flux-loading-indicator]]:opacity-100 [&amp;[disabled]]:pointer-events-none   w-full justify-center" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target" data-test="login-button">
        <div class="absolute inset-0 flex items-center justify-center opacity-0" data-flux-loading-indicator>
                <svg class="shrink-0 [:where(&amp;)]:size-4 animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true" data-slot="icon">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
                    </div>
        
        
                    
            
            <span><?php ob_start(); ?>
                <?php echo e(__('Masuk')); ?>

            <?php echo trim(ob_get_clean()); ?></span>
    </button>
<?php echo ltrim(ob_get_clean()); ?>
        </form>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d9d02d8d652d09153ee68acca0f7eaa)): ?>
<?php $attributes = $__attributesOriginal5d9d02d8d652d09153ee68acca0f7eaa; ?>
<?php unset($__attributesOriginal5d9d02d8d652d09153ee68acca0f7eaa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d9d02d8d652d09153ee68acca0f7eaa)): ?>
<?php $component = $__componentOriginal5d9d02d8d652d09153ee68acca0f7eaa; ?>
<?php unset($__componentOriginal5d9d02d8d652d09153ee68acca0f7eaa); ?>
<?php endif; ?><?php /**PATH C:\Users\Public\projects\manajemen-galon\resources\views\pages/auth/login.blade.php ENDPATH**/ ?>