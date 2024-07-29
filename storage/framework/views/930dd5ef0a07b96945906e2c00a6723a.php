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
    <style>
        #emailGroupsTable_filter {
        display: none;
    }
    </style>
        <?php $__env->startSection('title', 'Flight Schedule'); ?>
        <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">

        <main class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <ul class="nav nav-tabs nav-line-tabs mb-2" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" aria-selected="true"
                                role="tab" tabindex="-1">LO DUS 12JUL24-30MAR25 Period (12 JUL 24 - 30 MAR 25) </a>
                        </li>
                    </ul>
                    <div class="data-table table-responsive align-middle mt-3">
                        <table class="table align-middle tableStandard">
                            <thead class="text-center">
                                <tr class="align-middle">
                                    <th rowspan="1">No</th>
                                    <th rowspan="1">Logo</th>
                                    <th rowspan="1">Airline</th>
                                    <th rowspan="1">IATA</th>
                                    <th rowspan="1">Flights</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                           <img class="ops-airline-logo w-70px"
                                                        src="<?php echo e(asset('storage/airline_img/lot.png')); ?>">
                                    </td>
                                    <td><a href="<?php echo e(url('/sinlgeFlightDetails')); ?>">LOT Polish Airline</a></td>
                                    <td>LO </td>
                                    <td>256</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>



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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-schedule_back_2_march_2024\singleFlight.blade.php ENDPATH**/ ?>