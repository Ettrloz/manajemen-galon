<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__b86456674dd7e6b69e03a6ccf36fbe02')):
function __b86456674dd7e6b69e03a6ccf36fbe02($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
unset($__data, $__attributes);
ob_start();
?>


<?php
$__defaults = [
    'iconVariant' => 'mini',
    'size' => null,
];
$iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant']; unset($attributes['iconVariant'], $attributes['icon-variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
unset($__defaults);
?>

<?php
$attributes = $attributes->merge([
    'variant' => 'subtle',
    'class' => '-me-1',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('__9e06f9def86e4b6d6eab55a986ce508b')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/button/index.blade.php'); } ?>
<?php if (isset($__slots9e06f9def86e4b6d6eab55a986ce508b)) { $__slotsStack9e06f9def86e4b6d6eab55a986ce508b[] = $__slots9e06f9def86e4b6d6eab55a986ce508b; } ?>
<?php if (isset($__data9e06f9def86e4b6d6eab55a986ce508b)) { $__dataStack9e06f9def86e4b6d6eab55a986ce508b[] = $__data9e06f9def86e4b6d6eab55a986ce508b; } ?>
<?php $__data9e06f9def86e4b6d6eab55a986ce508b = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputViewable','xOn:click' => 'toggle()','xBind:dataViewableOpen' => 'open','ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slots9e06f9def86e4b6d6eab55a986ce508b = []; ?>
<?php $__blaze->pushData($__data9e06f9def86e4b6d6eab55a986ce508b); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('__0751ef7762867829f8213dd52c715484')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/icon/eye-slash.blade.php'); } ?>
<?php $__componentData = ['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php __0751ef7762867829f8213dd52c715484($__blaze, $__componentData, ['variant' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__componentData['variant']), 'class' => 'hidden [[data-viewable-open]>&]:block'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('__ef02b0926395b2bfde29d5962838bfdf')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/icon/eye.blade.php'); } ?>
<?php $__componentData = ['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php __ef02b0926395b2bfde29d5962838bfdf($__blaze, $__componentData, ['variant' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__componentData['variant']), 'class' => 'block [[data-viewable-open]>&]:hidden'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots9e06f9def86e4b6d6eab55a986ce508b['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots9e06f9def86e4b6d6eab55a986ce508b); ?>
<?php __9e06f9def86e4b6d6eab55a986ce508b($__blaze, $__data9e06f9def86e4b6d6eab55a986ce508b, $__blaze->mergeAttributes(['attributes' => $__data9e06f9def86e4b6d6eab55a986ce508b['attributes'], 'size' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__data9e06f9def86e4b6d6eab55a986ce508b['size']), 'x-data' => 'fluxInputViewable', 'x-on:click' => 'toggle()', 'x-bind:data-viewable-open' => 'open', 'aria-label' => $__data9e06f9def86e4b6d6eab55a986ce508b['ariaLabel']]), $__slots9e06f9def86e4b6d6eab55a986ce508b, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack9e06f9def86e4b6d6eab55a986ce508b)) { $__slots9e06f9def86e4b6d6eab55a986ce508b = array_pop($__slotsStack9e06f9def86e4b6d6eab55a986ce508b); } ?>
<?php if (! empty($__dataStack9e06f9def86e4b6d6eab55a986ce508b)) { $__data9e06f9def86e4b6d6eab55a986ce508b = array_pop($__dataStack9e06f9def86e4b6d6eab55a986ce508b); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/input/viewable.blade.php ENDPATH**/ ?>