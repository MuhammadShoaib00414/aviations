<?php if (isset($component)) { $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e = $attributes; } ?>
<?php $component = App\View\Components\DefaultLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('default-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\DefaultLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <?php $__env->startSection('title'); ?>
        Roles
    <?php $__env->stopSection(); ?>

    <?php $__env->startSection('breadcrumbs'); ?>
        <?php echo e(Breadcrumbs::render('user-management.roles.index')); ?>

    <?php $__env->stopSection(); ?>

    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container container-xxl">
        <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('permission.role-list', [])->html();
} elseif ($_instance->childHasBeenRendered('np78dDM')) {
    $componentId = $_instance->getRenderedChildComponentId('np78dDM');
    $componentTag = $_instance->getRenderedChildComponentTagName('np78dDM');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('np78dDM');
} else {
    $response = \Livewire\Livewire::mount('permission.role-list', []);
    $html = $response->html();
    $_instance->logRenderedChild('np78dDM', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?></livewire:permission.role-list>
    </div>
    <!--end::Content container-->

    <!--begin::Modal-->
    <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('permission.role-modal', [])->html();
} elseif ($_instance->childHasBeenRendered('PJkcf4n')) {
    $componentId = $_instance->getRenderedChildComponentId('PJkcf4n');
    $componentTag = $_instance->getRenderedChildComponentTagName('PJkcf4n');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('PJkcf4n');
} else {
    $response = \Livewire\Livewire::mount('permission.role-modal', []);
    $html = $response->html();
    $_instance->logRenderedChild('PJkcf4n', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?></livewire:permission.role-modal>
    <!--end::Modal-->

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $attributes = $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $component = $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\user-management\roles\list.blade.php ENDPATH**/ ?>