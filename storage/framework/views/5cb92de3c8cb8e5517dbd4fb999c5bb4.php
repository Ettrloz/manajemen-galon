<?php # [BlazeVersion]:{v3} ?>
<?php
    use App\Enums\UserRole;

    $isOwner = auth()->user()?->role === UserRole::Admin;
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOwner): ?>
    <?php echo $__env->make('layouts::owner', ['slot' => $slot, 'title' => $title ?? null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\Users\Public\projects\manajemen-galon\resources\views\layouts/settings.blade.php ENDPATH**/ ?>