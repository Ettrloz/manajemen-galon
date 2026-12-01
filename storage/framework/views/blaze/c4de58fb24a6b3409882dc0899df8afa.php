<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__b93fb07d57b39a097997a9a57998f4be')):
function __b93fb07d57b39a097997a9a57998f4be($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
$__delegateData = $__data;
unset($__data, $__attributes);
ob_start();
?>


<?php
$__defaults = [
    'variant' => 'default',
];
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
unset($__defaults);
?>

<?php if (!function_exists('__91ac0d3b98324e0c93e9cc581323ffc0')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/with-field.blade.php'); } ?>
<?php if (isset($__slots91ac0d3b98324e0c93e9cc581323ffc0)) { $__slotsStack91ac0d3b98324e0c93e9cc581323ffc0[] = $__slots91ac0d3b98324e0c93e9cc581323ffc0; } ?>
<?php if (isset($__data91ac0d3b98324e0c93e9cc581323ffc0)) { $__dataStack91ac0d3b98324e0c93e9cc581323ffc0[] = $__data91ac0d3b98324e0c93e9cc581323ffc0; } ?>
<?php $__data91ac0d3b98324e0c93e9cc581323ffc0 = ['attributes' => $attributes]; ?>
<?php $__slots91ac0d3b98324e0c93e9cc581323ffc0 = []; ?>
<?php $__blaze->pushData($__data91ac0d3b98324e0c93e9cc581323ffc0); ?>
<?php ob_start(); ?>
    <?php $__resolved = $__blaze->resolve('flux::' . 'select.variants.' . $variant); ?>
<?php $__delegatedData = $__delegateData ?? $__env->getCurrentComponentData(); ?>
<?php $__blaze->pushData($__delegatedData); ?>
<?php if ($__resolved !== false): ?>
<?php if (isset($__slots36bf7ef62a00d88c61ddb9dfe7bccb3a)) { $__slotsStack36bf7ef62a00d88c61ddb9dfe7bccb3a[] = $__slots36bf7ef62a00d88c61ddb9dfe7bccb3a; } ?>
<?php $__slots36bf7ef62a00d88c61ddb9dfe7bccb3a = []; ?>
<?php ob_start(); ?><?php echo e($slot); ?><?php $__slots36bf7ef62a00d88c61ddb9dfe7bccb3a['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__slots36bf7ef62a00d88c61ddb9dfe7bccb3a = array_merge($__blaze->mergedComponentSlots(), $__slots36bf7ef62a00d88c61ddb9dfe7bccb3a); ?>
<?php ('__' . $__resolved)($__blaze, $__delegatedData, $attributes->getAttributes(), $__slots36bf7ef62a00d88c61ddb9dfe7bccb3a, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack36bf7ef62a00d88c61ddb9dfe7bccb3a)) { $__slots36bf7ef62a00d88c61ddb9dfe7bccb3a = array_pop($__slotsStack36bf7ef62a00d88c61ddb9dfe7bccb3a); } ?>
<?php else: ?>
<?php if (! Flux::componentExists(('select.variants.' . $variant))) throw new \Exception('Flux component [' . ('select.variants.' . $variant) . '] does not exist.'); ?>
<?php if (isset($component)) { $__componentOriginal3fe7d856302add181cc5f4e55d7285f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fe7d856302add181cc5f4e55d7285f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => (app()->version() >= 12 ? hash('xxh128', 'flux') : md5('flux')) . '::' . ('select.variants.' . $variant), 'data' => array_merge($__delegatedData, $__blaze->mergedComponentSlots())] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::' . ('select.variants.' . $variant)); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes($attributes->getAttributes()); ?>
<?php echo e($slot); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fe7d856302add181cc5f4e55d7285f6)): ?>
<?php $attributes = $__attributesOriginal3fe7d856302add181cc5f4e55d7285f6; ?>
<?php unset($__attributesOriginal3fe7d856302add181cc5f4e55d7285f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fe7d856302add181cc5f4e55d7285f6)): ?>
<?php $component = $__componentOriginal3fe7d856302add181cc5f4e55d7285f6; ?>
<?php unset($__componentOriginal3fe7d856302add181cc5f4e55d7285f6); ?>
<?php endif; ?>
<?php endif; ?>
<?php $__blaze->popData(); ?>
<?php unset($__resolved, $__delegatedData) ?>
<?php $__slots91ac0d3b98324e0c93e9cc581323ffc0['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots91ac0d3b98324e0c93e9cc581323ffc0); ?>
<?php __91ac0d3b98324e0c93e9cc581323ffc0($__blaze, $__data91ac0d3b98324e0c93e9cc581323ffc0, $__blaze->mergeAttributes(['attributes' => $__data91ac0d3b98324e0c93e9cc581323ffc0['attributes']]), $__slots91ac0d3b98324e0c93e9cc581323ffc0, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack91ac0d3b98324e0c93e9cc581323ffc0)) { $__slots91ac0d3b98324e0c93e9cc581323ffc0 = array_pop($__slotsStack91ac0d3b98324e0c93e9cc581323ffc0); } ?>
<?php if (! empty($__dataStack91ac0d3b98324e0c93e9cc581323ffc0)) { $__data91ac0d3b98324e0c93e9cc581323ffc0 = array_pop($__dataStack91ac0d3b98324e0c93e9cc581323ffc0); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/select/index.blade.php ENDPATH**/ ?>