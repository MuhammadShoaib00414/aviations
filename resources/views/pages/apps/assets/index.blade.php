<x-default-layout>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

    @section('title')
        Assets
    @endsection
    <style>
        .select2-results__options {
            max-height: 200px;
            /* Adjust as needed */
            overflow-y: auto;
        }

        .modal-body {
            overflow-y: auto;
            max-height: 80vh;
        }

        .dataTables_scrollBody {
            overflow-x: auto;
            overflow-y: hidden;
            cursor: grab;
            user-select: none;
            white-space: nowrap;
            padding-bottom: 10px;
        }

        .dataTables_scrollBody.dragging {
            cursor: grabbing;
        }

        #InventoryTable_wrapper .dataTables_length {
            padding-right: 0.75rem !important;
        }
    </style>
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Assets</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                @can('Asset')
                    <li class="nav-item-inner" role="presentation">
                        <a role="tab" aria-selected="false" href="#Assets" data-bs-toggle="tab"
                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active"
                            tabindex="-1">Assets
                        </a>
                    </li>
                @endcan
                @can('Equipment')
                    <li class="nav-item-inner ms-3" role="presentation">
                        <a role="tab" aria-selected="false" href="#EquipmentsMain" data-bs-toggle="tab"
                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                            tabindex="-1">
                            Equipments
                        </a>
                    </li>
                @endcan

                @can('Inventory Report')
                    <li class="nav-item-inner ms-3" role="presentation">
                        <a role="tab" aria-selected="false" href="#InventoryReport" data-bs-toggle="tab"
                            class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                            tabindex="-1">
                            Inventory Report
                        </a>
                    </li>
                @endcan

            </ul>
        </div>
        <div class="col-lg-2 d-flex justify-content-end">
            {{-- <a href="{{ url('Admin-Inventory') }}" target="_blank">
                <button class="submitButton w-150px me-0" fdprocessedid="4h9q9">Asset Inventory Report</button>
            </a> --}}
            {{-- <a href="{{url('Admin-Inventory')}}" target="_blank">
                <button class="submitButton submitButton-orange w-90px" fdprocessedid="4h9q9">Asset Type</button>
            </a> --}}
        </div>
    </div>
    <div class="tab-content">
        @can('Asset')
            <div class="tab-pane fade show active" id="Assets" role="tabpanel">
                <ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
                    @can('Asset List')
                        <li class="nav-item-inner ms-1" role="presentation">
                            <a role="tab" aria-selected="false" href="#Staff-Assets" data-bs-toggle="tab"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                                tabindex="-1">
                                List
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('Asset Type')
                        <li class="nav-item-inner ms-3" role="presentation">
                            <a role="tab" aria-selected="false" href="#AssetType" data-bs-toggle="tab"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                                tabindex="-1">
                                Asset Type
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan
                </ul>
                <div class="tab-content">
                    @can('Asset List')
                        <div class="tab-pane fade show active" id="Staff-Assets" role="tabpanel">
                            @include('pages.apps.assets.partial.asset')
                        </div>
                    @endcan
                    @can('Asset Type')
                        <div class="tab-pane fade" id="AssetType" role="tabpanel">
                            @include('pages.apps.assets.partial.assetType')
                        </div>
                    @endcan

                </div>
            </div>
        @endcan

        @can('Equipment')
            <div class="tab-pane fade" id="EquipmentsMain" role="tabpanel">
                <ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
                    @can('Equipment List')
                        <li class="nav-item-inner ms-1" role="presentation">
                            <a role="tab" aria-selected="false" href="#Equipments" data-bs-toggle="tab"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                                tabindex="-1">
                                List
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                    @can('Equipment Type')
                        <li class="nav-item-inner ms-3" role="presentation">
                            <a role="tab" aria-selected="false" href="#EquipmentType" data-bs-toggle="tab"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                                tabindex="-1">
                                Equipment Type
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endcan

                </ul>
                <div class="tab-content">
                    @can('Equipment List')
                        <div class="tab-pane fade show active" id="Equipments" role="tabpanel">
                            @include('pages.apps.assets.partial.equipment')
                        </div>
                    @endcan

                    @can('Equipment Type')
                        <div class="tab-pane fade" id="EquipmentType" role="tabpanel">
                            @include('pages.apps.assets.partial.equipmentType')
                        </div>
                    @endcan

                </div>
            </div>
        @endcan

        @can('Inventory Report')
            <div class="tab-pane fade" id="InventoryReport" role="tabpanel">
                <div class="card my-2">
                    <div class="card-body py-3 px-5">
                        <div class="row justify-content-center">
                            <h4 class="text-muted">Filter Criteria</h4>
                            <hr class="m-0">
                            <div class="col mt-4">
                                <label class="mb-0 ms-2">Asset Type</label>
                                <select class="input rounded h-25px" id="filter-asset-type">
                                    <option value="" selected disabled>Select Type</option>
                                    @foreach ($assetTypes as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col mt-4">
                                <label class="mb-0 ms-2">Department</label>
                                <select class="input rounded h-25px" id="filter-department">
                                    <option value="" selected disabled>Select</option>
                                    @foreach ($departments as $item)
                                        <option value="{{ $item->name }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col mt-4">
                                <label class="mb-0 ms-2">Asset Location</label>
                                <select class="input rounded h-25px" id="filter-asset-location">
                                    <option value="" selected disabled>Select</option>
                                    @foreach ($handling as $item)
                                        <option value="{{ $item->iata_code }}">{{ $item->iata_code }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col mt-4">
                                <label class="mb-0 ms-2">Asset Status</label>
                                <select class="input rounded h-25px" id="filter-asset-status">
                                    <option value="" selected disabled>Select</option>
                                    <option>Assigned to staff</option>
                                    <option>In Hand</option>
                                    <option>Assigned to Department</option>
                                </select>
                            </div>

                            <div class="col mt-4">
                                <label class="my-0 ms-2">From</label>
                                <input type="text" class="datepicker input rounded h-25px" id="filter-from">
                            </div>

                            <div class="col mt-4">
                                <label class="my-0 ms-2">To</label>
                                <input type="text" class="datepicker input rounded h-25px" id="filter-to">
                            </div>

                            <div class="card-footer p-3 pe-0">
                                <div class="col-sm-12 mt-1">
                                    <div class="d-flex justify-content-end">
                                        <button type="button"
                                            class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                                            id="reset-filters">
                                            Reset
                                            <i class="text-light fa fa-refresh"></i>
                                        </button>
                                        <button type="button"
                                            class="submitButton h-30px d-flex justify-content-between align-items-center ms-0 w-95px"
                                            id="apply-filters">
                                            Search <i class="text-light fa fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col mt-1">
                        <div class="d-flex justify-content-end exportBtns pe-3">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end">
                                <i class="ki-duotone ki-exit-up fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Export
                            </button>
                            <div id="kt_datatable_export_menu"
                                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard" id="InventoryTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-5">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Asset Name</th>
                                <th class="text-center align-middle text-nowrap px-5">Asset ID</th>
                                <th class="text-center align-middle text-nowrap px-5">Asset Type</th>
                                <th class="text-center align-middle text-nowrap px-5">Brand</th>
                                <th class="text-center align-middle text-nowrap px-5">Model</th>
                                <th class="text-center align-middle text-nowrap px-5">Serial_Number</th>
                                <th class="text-center align-middle text-nowrap px-5">Details</th>
                                <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                                <th class="text-center align-middle text-nowrap px-5">Warranty Expiry Date</th>
                                <th class="text-center align-middle text-nowrap px-5">Purchase Cost</th>
                                <th class="text-center align-middle text-nowrap px-5">Condition </th>
                                <th class="text-center align-middle text-nowrap px-5">Current Location </th>
                                <th class="text-center align-middle text-nowrap px-5">Authorised By </th>
                                <th class="text-center align-middle text-nowrap px-5">Ordered By </th>
                                <th class="text-center align-middle text-nowrap px-5">Received By</th>
                                <th class="text-center align-middle text-nowrap px-5">Position</th>
                                <th class="text-center align-middle text-nowrap px-5">Accountability</th>
                                <th class="text-center align-middle text-nowrap px-5">Asset Status</th>
                                <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                                <th class="text-center align-middle text-nowrap px-5">Employee Assigned to</th>
                                <th class="text-center align-middle text-nowrap px-5">Assignment Date</th>
                                <th class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
                                <th class="text-center align-middle text-nowrap px-5">Asset Location</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        @endcan

    </div>






    {{-- <div id="documentModal" class="modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <div class="d-flex align-items-center">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            Document Viewer
                        </h5>
                    </div>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="documentImage" src="" alt="Document" class="img-fluid">
                </div>
            </div>
        </div>
    </div> --}}


    @push('scripts')
        {{-- Other Js Code Here --}}
        <script>
            function ApplyEmployeeSelect2WithAirportCode(element, dropDownParent, placeholder) {

                $(element).select2({
                    dropdownParent: $(dropDownParent),
                    placeholder: placeholder,
                    allowClear: true,
                    dropdownAutoWidth: true,
                    templateResult: formatOption, // Customize option appearance
                    templateSelection: formatSelection // Customize selected item
                });

                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const name = $(option.element).data('name');


                    return $(
                        `<div style="display: grid; grid-template-columns: 30px 5px 200px 5px 2fr; gap: 4px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${name}</span>

                </div>`
                    );
                }
                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const name = $(option.element).data('name');


                    return `${iata} | ${name}`;
                }
            }
            $(document).ready(function() {
                let isEquipTableInitialized = false;

                $('a[href="#EquipmentsMain"]').on('shown.bs.tab', function() {
                    if (!isEquipTableInitialized) {
                        isEquipTableInitialized = true;
                        if ($.fn.DataTable.isDataTable('#EquipnmentTable')) {
                            $('#EquipnmentTable').DataTable().destroy();
                        }
                        getEquipmentDetails();
                    }
                });

                let isAssetInventoryReport = false;

                $('a[href="#InventoryReport"]').on('shown.bs.tab', function() {
                    if (!isAssetInventoryReport) {
                        isAssetInventoryReport = true;
                        if ($.fn.DataTable.isDataTable('#InventoryTable')) {
                            $('#InventoryTable').DataTable().destroy();
                        }
                        AssetInventoryReport();
                    }
                });


                // Select2 Initialize Here

                $('#filter-asset-type').select2({
                    dropdownAutoWidth: true,

                });
                $('#filter-department').select2({
                    dropdownAutoWidth: true,

                });
                $('#filter-asset-location').select2({
                    dropdownAutoWidth: true,

                });
                $('#filter-asset-status').select2({
                    dropdownAutoWidth: true,

                });








            });
        </script>
    @endpush


</x-default-layout>
