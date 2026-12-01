<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__8dc7b299de0375475e72e8751d15b734')):
function __8dc7b299de0375475e72e8751d15b734($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
unset($__data, $__attributes);
ob_start();
?>


<?php
$__defaults = [
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'resize' => 'vertical',
    'invalid' => null,
    'rows' => 4,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$resize ??= $attributes['resize'] ?? $__defaults['resize']; unset($attributes['resize']);
$invalid ??= $attributes['invalid'] ?? $__defaults['invalid']; unset($attributes['invalid']);
$rows ??= $attributes['rows'] ?? $__defaults['rows']; unset($attributes['rows']);
unset($__defaults);
?>

<?php
$classes = Flux::classes()
    ->add('block p-3 w-full')
    ->add('shadow-xs disabled:shadow-none border rounded-lg')
    ->add('bg-white dark:bg-white/10 dark:disabled:bg-white/[7%]')
    ->add($resize ? match ($resize) {
        'none' => 'resize-none',
        'both' => 'resize',
        'horizontal' => 'resize-x',
        'vertical' => 'resize-y',
        default => 'resize-y',
    } : 'resize-none')
    ->add($rows === 'auto' ? 'field-sizing-content' : '')
    ->add('text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500')
    ->add('border-zinc-200 border-b-zinc-300/80 dark:border-white/10')
    ->add('data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500')
    ;
?>

<?php if (!function_exists('__91ac0d3b98324e0c93e9cc581323ffc0')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/with-field.blade.php'); } ?>
<?php if (isset($__slots91ac0d3b98324e0c93e9cc581323ffc0)) { $__slotsStack91ac0d3b98324e0c93e9cc581323ffc0[] = $__slots91ac0d3b98324e0c93e9cc581323ffc0; } ?>
<?php if (isset($__data91ac0d3b98324e0c93e9cc581323ffc0)) { $__dataStack91ac0d3b98324e0c93e9cc581323ffc0[] = $__data91ac0d3b98324e0c93e9cc581323ffc0; } ?>
<?php $__data91ac0d3b98324e0c93e9cc581323ffc0 = ['attributes' => $attributes]; ?>
<?php $__slots91ac0d3b98324e0c93e9cc581323ffc0 = []; ?>
<?php $__blaze->pushData($__data91ac0d3b98324e0c93e9cc581323ffc0); ?>
<?php ob_start(); ?>
    <textarea
        <?php echo e($attributes->class($classes)); ?>

        rows="<?php echo e($rows); ?>"
        <?php if(isset($name)): ?> name="<?php echo e($name); ?>" <?php endif; ?>
        [STARTCOMPILEDUNBLAZE:qbJiJxtQNs]<?php \Livewire\Blaze\Unblaze::storeScope("qbJiJxtQNs", scope: ['name' => $name ?? null, 'invalid' => $invalid ?? false]) ?><?php \Livewire\Blaze\Unblaze::storeReplacement("qbJiJxtQNs", "CiAgICAgICAgPD9waHAgaWYgKCRzY29wZVsnaW52YWxpZCddIHx8ICgkc2NvcGVbJ25hbWUnXSAmJiAkZXJyb3JzLT5oYXMoJHNjb3BlWyduYW1lJ10pKSk6ID8+CiAgICAgICAgYXJpYS1pbnZhbGlkPSJ0cnVlIiBkYXRhLWludmFsaWQKICAgICAgICA8P3BocCBlbmRpZjsgPz4KICAgICAgICA=") ?>[ENDCOMPILEDUNBLAZE:qbJiJxtQNs]
        data-flux-control
        data-flux-textarea
    ><?php echo e($slot); ?></textarea>
<?php $__slots91ac0d3b98324e0c93e9cc581323ffc0['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots91ac0d3b98324e0c93e9cc581323ffc0); ?>
<?php __91ac0d3b98324e0c93e9cc581323ffc0($__blaze, $__data91ac0d3b98324e0c93e9cc581323ffc0, $__blaze->mergeAttributes(['attributes' => $__data91ac0d3b98324e0c93e9cc581323ffc0['attributes']]), $__slots91ac0d3b98324e0c93e9cc581323ffc0, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack91ac0d3b98324e0c93e9cc581323ffc0)) { $__slots91ac0d3b98324e0c93e9cc581323ffc0 = array_pop($__slotsStack91ac0d3b98324e0c93e9cc581323ffc0); } ?>
<?php if (! empty($__dataStack91ac0d3b98324e0c93e9cc581323ffc0)) { $__data91ac0d3b98324e0c93e9cc581323ffc0 = array_pop($__dataStack91ac0d3b98324e0c93e9cc581323ffc0); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/textarea.blade.php ENDPATH**/ ?>