<x-default-layout>
    @section('title')
        Inventory
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Assets</a></li>
                <li><a href="#">Inventory</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mt-4">
                    <label class="mb-0">Asset Type</label>
                    <select class="input rounded h-25px" id="filter-asset-type">
                        <option value="" selected disabled>Select Type</option>
                        @foreach ($assetTypes as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col mt-4">
                    <label class="mb-0">Department</label>
                    <select class="input rounded h-25px" id="filter-department">
                        <option value="">All</option>
                        @foreach ($department as $item)
                            <option value="{{ $item->name }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col mt-4">
                    <label class="mb-0">Asset Location</label>
                    <select class="input rounded h-25px" id="filter-asset-location">
                        <option value="">All</option>
                        @foreach ($handling as $item)
                            <option value="{{ $item->iata_code }}">{{ $item->iata_code }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col mt-4">
                    <label class="mb-0">Asset Status</label>
                    <select class="input rounded h-25px" id="filter-asset-status">
                        <option value="">All</option>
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
                <div class="d-flex justify-content-end exportBtns">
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
                            <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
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
                        <th class="text-center align-middle text-nowrap px-5">Asset ID</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Type</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Name</th>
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
                        <th class="text-center align-middle text-nowrap px-5">Order By </th>
                        <th class="text-center align-middle text-nowrap px-5">Recieve By</th>
                        <th class="text-center align-middle text-nowrap px-5">Position</th>
                        <th class="text-center align-middle text-nowrap px-5">Accountability</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Status</th>
                        <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                        <th class="text-center align-middle text-nowrap px-5">Employee Assigned to</th>
                        <th class="text-center align-middle text-nowrap px-5">Assignment Date</th>
                        <th class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Location</th>
                        {{-- <th class="text-center align-middle text-nowrap px-5">Action</th> --}}
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
</x-default-layout>
<script>
    $(document).ready(function() {
        // Initialize DataTable and assign it to the `table` variable
        let table = $('#InventoryTable').DataTable({
            processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Asset-Inventory",
                        filename: 'Asset-Inventory_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Asset-Inventory"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Asset-Inventory",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5', // Add Copy Button
                        text: 'Copy to Clipboard', // Customize button text
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    }
                ],
                fixedHeader: true,
                scrollX: true, // Enable horizontal scrolling
            ajax: {
                url: '{{ route('asset.inventory.data') }}',
                data: function(d) {
                    d.asset_type = $('#filter-asset-type').val();
                    d.department = $('#filter-department').val();
                    d.asset_location = $('#filter-asset-location').val();
                    d.asset_status = $('#filter-asset-status').val();
                    d.date_from = $('#filter-from').val();
                    d.date_to = $('#filter-to').val();
                }
            },
            columns: [{
                    data: 'no',
                    name: 'no'
                },
                {
                    data: 'asset_id',
                    name: 'asset_id'
                },
                {
                    data: 'asset_type',
                    name: 'asset_type'
                },
                {
                    data: 'asset_name',
                    name: 'asset_name'
                },
                {
                    data: 'brand',
                    name: 'brand'
                },
                {
                    data: 'model',
                    name: 'model'
                },
                {
                    data: 'serial_number',
                    name: 'serial_number'
                },
                {
                    data: 'details',
                    name: 'details'
                },
                {
                    data: 'purchase_date',
                    name: 'purchase_date'
                },
                {
                    data: 'warranty_expiry_date',
                    name: 'warranty_expiry_date'
                },
                {
                    data: 'purchase_cost',
                    name: 'purchase_cost'
                },
                {
                    data: 'condition',
                    name: 'condition'
                },
                {
                    data: 'current_location',
                    name: 'current_location'
                },
                {
                    data: 'authorised_by',
                    name: 'authorised_by'
                },
                {
                    data: 'order_by',
                    name: 'order_by'
                },
                {
                    data: 'receive_by',
                    name: 'receive_by'
                },
                {
                    data: 'position',
                    name: 'position'
                },
                {
                    data: 'accountability',
                    name: 'accountability'
                },
                {
                    data: 'asset_status',
                    name: 'asset_status'
                },
                {
                    data: 'assigned_by',
                    name: 'assigned_by'
                },
                {
                    data: 'employee_assigned_to',
                    name: 'employee_assigned_to'
                },
                {
                    data: 'assignment_date',
                    name: 'assignment_date'
                },
                {
                    data: 'usage_purpose',
                    name: 'usage_purpose'
                },
                {
                    data: 'asset_location',
                    name: 'asset_location'
                },
                // { data: 'action', name: 'action', orderable: false, searchable: false },
            ]
        });

        // Apply filters
        $('#apply-filters').on('click', function() {
            table.ajax.reload();
        });

        // Reset filters
        $('#reset-filters').on('click', function() {
            $('#filter-asset-type').val('');
            $('#filter-department').val('');
            $('#filter-asset-location').val('');
            $('#filter-asset-status').val('');
            $('#filter-from').val('');
            $('#filter-to').val('');
            table.ajax.reload();
        });
        $('#search-input').on('keyup', function() {
            table.search(this.value).draw();
        });

    });
</script>
