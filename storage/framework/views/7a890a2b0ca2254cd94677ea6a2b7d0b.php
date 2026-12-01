<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_91ac0d3b98324e0c93e9cc581323ffc0')):
function _91ac0d3b98324e0c93e9cc581323ffc0($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'name',
    'descriptionTrailing',
    'description',
    'label',
    'badge',
]));
?>

<?php $descriptionTrailing = $descriptionTrailing ??= $attributes->pluck('description:trailing'); ?>

<?php
$__defaults = [
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'descriptionTrailing' => null,
    'description' => null,
    'label' => null,
    'badge' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$descriptionTrailing ??= $attributes['description-trailing'] ?? $attributes['descriptionTrailing'] ?? $__defaults['descriptionTrailing']; unset($attributes['descriptionTrailing'], $attributes['description-trailing']);
$description ??= $attributes['description'] ?? $__defaults['description']; unset($attributes['description']);
$label ??= $attributes['label'] ?? $__defaults['label']; unset($attributes['label']);
$badge ??= $attributes['badge'] ?? $__defaults['badge']; unset($attributes['badge']);
unset($__defaults);
?>

<?php if (isset($label) || isset($description) || isset($descriptionTrailing)): ?>
    <?php

        $fieldAttributes = Flux::attributesAfter('field:', $attributes, []);
        $labelAttributes = Flux::attributesAfter('label:', $attributes, ['badge' => $badge]);
        $descriptionAttributes = Flux::attributesAfter('description:', $attributes, []);
        $errorAttributes = Flux::attributesAfter('error:', $attributes, ['name' => $name]);
    ?>
    <?php if (!function_exists('_3c68cee0152774932dc1fcc12ded83ae')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/field.blade.php'); } ?>
<?php if (isset($__slots3c68cee0152774932dc1fcc12ded83ae)) { $__slotsStack3c68cee0152774932dc1fcc12ded83ae[] = $__slots3c68cee0152774932dc1fcc12ded83ae; } ?>
<?php if (isset($__data3c68cee0152774932dc1fcc12ded83ae)) { $__dataStack3c68cee0152774932dc1fcc12ded83ae[] = $__data3c68cee0152774932dc1fcc12ded83ae; } ?>
<?php $__data3c68cee0152774932dc1fcc12ded83ae = ['attributes' => $fieldAttributes]; ?>
<?php $__slots3c68cee0152774932dc1fcc12ded83ae = []; ?>
<?php $__blaze->pushData($__data3c68cee0152774932dc1fcc12ded83ae); ?>
<?php ob_start(); ?>
        <?php if (isset($label)): ?>
            <?php if (!function_exists('_63b1711358a2bc1e1bfe3af40a4ff554')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/label.blade.php'); } ?>
<?php if (isset($__slots63b1711358a2bc1e1bfe3af40a4ff554)) { $__slotsStack63b1711358a2bc1e1bfe3af40a4ff554[] = $__slots63b1711358a2bc1e1bfe3af40a4ff554; } ?>
<?php if (isset($__data63b1711358a2bc1e1bfe3af40a4ff554)) { $__dataStack63b1711358a2bc1e1bfe3af40a4ff554[] = $__data63b1711358a2bc1e1bfe3af40a4ff554; } ?>
<?php $__data63b1711358a2bc1e1bfe3af40a4ff554 = ['attributes' => $labelAttributes]; ?>
<?php $__slots63b1711358a2bc1e1bfe3af40a4ff554 = []; ?>
<?php $__blaze->pushData($__data63b1711358a2bc1e1bfe3af40a4ff554); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slots63b1711358a2bc1e1bfe3af40a4ff554['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots63b1711358a2bc1e1bfe3af40a4ff554); ?>
<?php _63b1711358a2bc1e1bfe3af40a4ff554($__blaze, $__data63b1711358a2bc1e1bfe3af40a4ff554, $__blaze->mergeAttributes(['attributes' => $__data63b1711358a2bc1e1bfe3af40a4ff554['attributes']]), $__slots63b1711358a2bc1e1bfe3af40a4ff554, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack63b1711358a2bc1e1bfe3af40a4ff554)) { $__slots63b1711358a2bc1e1bfe3af40a4ff554 = array_pop($__slotsStack63b1711358a2bc1e1bfe3af40a4ff554); } ?>
<?php if (! empty($__dataStack63b1711358a2bc1e1bfe3af40a4ff554)) { $__data63b1711358a2bc1e1bfe3af40a4ff554 = array_pop($__dataStack63b1711358a2bc1e1bfe3af40a4ff554); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('_51692aa867d2c30e768b733d9358e075')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/description.blade.php'); } ?>
<?php if (isset($__slots51692aa867d2c30e768b733d9358e075)) { $__slotsStack51692aa867d2c30e768b733d9358e075[] = $__slots51692aa867d2c30e768b733d9358e075; } ?>
<?php if (isset($__data51692aa867d2c30e768b733d9358e075)) { $__dataStack51692aa867d2c30e768b733d9358e075[] = $__data51692aa867d2c30e768b733d9358e075; } ?>
<?php $__data51692aa867d2c30e768b733d9358e075 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slots51692aa867d2c30e768b733d9358e075 = []; ?>
<?php $__blaze->pushData($__data51692aa867d2c30e768b733d9358e075); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slots51692aa867d2c30e768b733d9358e075['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots51692aa867d2c30e768b733d9358e075); ?>
<?php _51692aa867d2c30e768b733d9358e075($__blaze, $__data51692aa867d2c30e768b733d9358e075, $__blaze->mergeAttributes(['attributes' => $__data51692aa867d2c30e768b733d9358e075['attributes']]), $__slots51692aa867d2c30e768b733d9358e075, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack51692aa867d2c30e768b733d9358e075)) { $__slots51692aa867d2c30e768b733d9358e075 = array_pop($__slotsStack51692aa867d2c30e768b733d9358e075); } ?>
<?php if (! empty($__dataStack51692aa867d2c30e768b733d9358e075)) { $__data51692aa867d2c30e768b733d9358e075 = array_pop($__dataStack51692aa867d2c30e768b733d9358e075); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php if (!function_exists('_f90afe0250d963e1bafda4700856332b')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/error.blade.php'); } ?>
<?php $__componentData = ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _f90afe0250d963e1bafda4700856332b($__blaze, $__componentData, $__blaze->mergeAttributes(['attributes' => $__componentData['attributes']]), [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>

        <?php if (isset($descriptionTrailing)): ?>
            <?php if (!function_exists('_51692aa867d2c30e768b733d9358e075')) { require $__blaze->compile('C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/description.blade.php'); } ?>
<?php if (isset($__slots51692aa867d2c30e768b733d9358e075)) { $__slotsStack51692aa867d2c30e768b733d9358e075[] = $__slots51692aa867d2c30e768b733d9358e075; } ?>
<?php if (isset($__data51692aa867d2c30e768b733d9358e075)) { $__dataStack51692aa867d2c30e768b733d9358e075[] = $__data51692aa867d2c30e768b733d9358e075; } ?>
<?php $__data51692aa867d2c30e768b733d9358e075 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slots51692aa867d2c30e768b733d9358e075 = []; ?>
<?php $__blaze->pushData($__data51692aa867d2c30e768b733d9358e075); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slots51692aa867d2c30e768b733d9358e075['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots51692aa867d2c30e768b733d9358e075); ?>
<?php _51692aa867d2c30e768b733d9358e075($__blaze, $__data51692aa867d2c30e768b733d9358e075, $__blaze->mergeAttributes(['attributes' => $__data51692aa867d2c30e768b733d9358e075['attributes']]), $__slots51692aa867d2c30e768b733d9358e075, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack51692aa867d2c30e768b733d9358e075)) { $__slots51692aa867d2c30e768b733d9358e075 = array_pop($__slotsStack51692aa867d2c30e768b733d9358e075); } ?>
<?php if (! empty($__dataStack51692aa867d2c30e768b733d9358e075)) { $__data51692aa867d2c30e768b733d9358e075 = array_pop($__dataStack51692aa867d2c30e768b733d9358e075); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slots3c68cee0152774932dc1fcc12ded83ae['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots3c68cee0152774932dc1fcc12ded83ae); ?>
<?php _3c68cee0152774932dc1fcc12ded83ae($__blaze, $__data3c68cee0152774932dc1fcc12ded83ae, $__blaze->mergeAttributes(['attributes' => $__data3c68cee0152774932dc1fcc12ded83ae['attributes']]), $__slots3c68cee0152774932dc1fcc12ded83ae, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack3c68cee0152774932dc1fcc12ded83ae)) { $__slots3c68cee0152774932dc1fcc12ded83ae = array_pop($__slotsStack3c68cee0152774932dc1fcc12ded83ae); } ?>
<?php if (! empty($__dataStack3c68cee0152774932dc1fcc12ded83ae)) { $__data3c68cee0152774932dc1fcc12ded83ae = array_pop($__dataStack3c68cee0152774932dc1fcc12ded83ae); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Public\projects\manajemen-galon\vendor\livewire\flux\stubs\resources\views\flux/with-field.blade.php ENDPATH**/ ?>