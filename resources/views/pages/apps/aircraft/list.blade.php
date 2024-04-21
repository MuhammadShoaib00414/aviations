<x-default-layout>

    @section('title')
        Aircraft Registration
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('aircraft') }}
    @endsection

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    {!! getIcon('magnifier', 'fs-3 position-absolute ms-5') !!}
                    <input type="text" data-kt-user-table-filter="search" class="form-control form-control-solid w-250px ps-13" placeholder="Search aircraft" id="mySearchInput"/>
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add user-->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_aircraft_reg">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        Add Aircraft
                    </button>
                    <!--end::Add user-->
                </div>
                <!--end::Toolbar-->

                <!--begin::Modal-->
{{--                <livewire:user.add-user-modal></livewire:user.add-user-modal>--}}
                <livewire:aircraft.add-aircraft-modal></livewire:aircraft.add-aircraft-modal>
                <!--end::Modal-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->

        <!--begin::Card body-->
        <div class="card-body py-4">
            <!--begin::Table-->
            <div class="table-responsive">
{{--                {{ dd($dataTable->table()) }}--}}
{{--                <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold" id="aircraft-table">--}}

                <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded" id="aircraft-table">
                    <thead class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                        <tr class="fw-bold fs-6 text-gray-800 px-7">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td style="text-align: center; border: 1px solid var(--bs-border-color);" colspan="2" >Type</td>
                            <td style="text-align: center; border: 1px solid var(--bs-border-color);" colspan="3" >Airline</td>
                            <td style="text-align: center; border: 1px solid var(--bs-border-color);" colspan="4" >Configuration</td>
                            <td colspan="6"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>

    @push('scripts')
        {{ $dataTable->scripts() }}
        <script>
            document.getElementById('mySearchInput').addEventListener('keyup', function () {
                window.LaravelDataTables['aircraft-table'].search(this.value).draw();
            });
            document.addEventListener('livewire:load', function () {
                Livewire.on('success', function () {
                    $('#kt_modal_add_aircraft_reg').modal('hide');
                    window.LaravelDataTables['aircraft-table'].ajax.reload();
                });
            });
        </script>
    @endpush
</x-default-layout>
