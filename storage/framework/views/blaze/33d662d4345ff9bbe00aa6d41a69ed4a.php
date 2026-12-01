<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__30b379df982cf47329c4404af0225e63')):
function __30b379df982cf47329c4404af0225e63($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
extract(Flux::forwardedAttributes($attributes, [
    'tooltipPosition',
    'tooltipKbd',
    'tooltip',
]));
?>

<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>

<?php
$__defaults = [
    'tooltipPosition' => 'top',
    'tooltipKbd' => null,
    'tooltip' => null,
];
$tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition']; unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
$tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd']; unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
$tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip']; unset($attributes['tooltip']);
unset($__defaults);
?>

<?php if ($tooltip): ?>
    <?php if (!function_exists('__c7f701d208ac0c27a511954c9ff0ff4c')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slotsc7f701d208ac0c27a511954c9ff0ff4c)) { $__slotsStackc7f701d208ac0c27a511954c9ff0ff4c[] = $__slotsc7f701d208ac0c27a511954c9ff0ff4c; } ?>
<?php if (isset($__datac7f701d208ac0c27a511954c9ff0ff4c)) { $__dataStackc7f701d208ac0c27a511954c9ff0ff4c[] = $__datac7f701d208ac0c27a511954c9ff0ff4c; } ?>
<?php $__datac7f701d208ac0c27a511954c9ff0ff4c = ['class' => 'inline-flex','content' => $tooltip,'position' => $tooltipPosition,'kbd' => $tooltipKbd]; ?>
<?php $__slotsc7f701d208ac0c27a511954c9ff0ff4c = []; ?>
<?php $__blaze->pushData($__datac7f701d208ac0c27a511954c9ff0ff4c); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slotsc7f701d208ac0c27a511954c9ff0ff4c['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsc7f701d208ac0c27a511954c9ff0ff4c); ?>
<?php __c7f701d208ac0c27a511954c9ff0ff4c($__blaze, $__datac7f701d208ac0c27a511954c9ff0ff4c, ['class' => 'inline-flex', 'content' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__datac7f701d208ac0c27a511954c9ff0ff4c['content']), 'position' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__datac7f701d208ac0c27a511954c9ff0ff4c['position']), 'kbd' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__datac7f701d208ac0c27a511954c9ff0ff4c['kbd'])], $__slotsc7f701d208ac0c27a511954c9ff0ff4c, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc7f701d208ac0c27a511954c9ff0ff4c)) { $__slotsc7f701d208ac0c27a511954c9ff0ff4c = array_pop($__slotsStackc7f701d208ac0c27a511954c9ff0ff4c); } ?>
<?php if (! empty($__dataStackc7f701d208ac0c27a511954c9ff0ff4c)) { $__datac7f701d208ac0c27a511954c9ff0ff4c = array_pop($__dataStackc7f701d208ac0c27a511954c9ff0ff4c); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/with-tooltip.blade.php ENDPATH**/ ?>