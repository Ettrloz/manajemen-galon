<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_a3b58fe5c5275455b5aa424c114187aa')):
function _a3b58fe5c5275455b5aa424c114187aa($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'name' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute on the checkbox if it has been set
// manually, but not if it has been set from the wire:model attribute...
$showName = isset($name);

if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    ->add('flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2')
    ;
?>

<?php if (!function_exists('_2c7414c7e5a369ee2dd1cdb643695866')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/with-inline-field.blade.php'); } ?>
<?php if (isset($__slots2c7414c7e5a369ee2dd1cdb643695866)) { $__slotsStack2c7414c7e5a369ee2dd1cdb643695866[] = $__slots2c7414c7e5a369ee2dd1cdb643695866; } ?>
<?php if (isset($__data2c7414c7e5a369ee2dd1cdb643695866)) { $__dataStack2c7414c7e5a369ee2dd1cdb643695866[] = $__data2c7414c7e5a369ee2dd1cdb643695866; } ?>
<?php $__data2c7414c7e5a369ee2dd1cdb643695866 = ['attributes' => $attributes]; ?>
<?php $__slots2c7414c7e5a369ee2dd1cdb643695866 = []; ?>
<?php $__blaze->pushData($__data2c7414c7e5a369ee2dd1cdb643695866); ?>
<?php ob_start(); ?>
    <ui-checkbox <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> data-flux-control data-flux-checkbox>
        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::checkbox.indicator", []); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_111d86aae7bece93b0a0b52d8f960114')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/checkbox/indicator.blade.php'); } ?>
<?php $__componentData = []; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _111d86aae7bece93b0a0b52d8f960114($__blaze, $__componentData, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
    </ui-checkbox>
<?php $__slots2c7414c7e5a369ee2dd1cdb643695866['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots2c7414c7e5a369ee2dd1cdb643695866); ?>
<?php _2c7414c7e5a369ee2dd1cdb643695866($__blaze, $__data2c7414c7e5a369ee2dd1cdb643695866, $__blaze->mergeAttributes(['attributes' => $__data2c7414c7e5a369ee2dd1cdb643695866['attributes']]), $__slots2c7414c7e5a369ee2dd1cdb643695866, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack2c7414c7e5a369ee2dd1cdb643695866)) { $__slots2c7414c7e5a369ee2dd1cdb643695866 = array_pop($__slotsStack2c7414c7e5a369ee2dd1cdb643695866); } ?>
<?php if (! empty($__dataStack2c7414c7e5a369ee2dd1cdb643695866)) { $__data2c7414c7e5a369ee2dd1cdb643695866 = array_pop($__dataStack2c7414c7e5a369ee2dd1cdb643695866); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/checkbox/variants/default.blade.php ENDPATH**/ ?>