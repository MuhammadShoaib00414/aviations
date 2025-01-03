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
                            <button type="button" class="submitButton h-30px submitButton-orange w-95px me-4" id="reset-filters">
                                Reset
                                <i class="fa fa-refresh"></i>
                            </button>
                            <button type="button" class="submitButton h-30px w-95px me-0" id="apply-filters">
                                Search <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
    </div>
    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol ps-lg-8">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 pe-lg-7">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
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
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                    </div>
                </div>
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                        id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="InventoryTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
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
$(document).ready(function () {
    // Initialize DataTable and assign it to the `table` variable
    let table = $('#InventoryTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("asset.inventory.data") }}',
            data: function (d) {
                d.asset_type = $('#filter-asset-type').val();
                d.department = $('#filter-department').val();
                d.asset_location = $('#filter-asset-location').val();
                d.asset_status = $('#filter-asset-status').val();
                d.date_from = $('#filter-from').val();
                d.date_to = $('#filter-to').val();
            }
        },        columns: [
            { data: 'no', name: 'no', className: 'text-center align-middle' },
            { data: 'asset_id', name: 'asset_id', className: 'text-center align-middle' },
            { data: 'asset_type', name: 'asset_type', className: 'text-center align-middle' },
            { data: 'asset_name', name: 'asset_name', className: 'text-center align-middle' },
            { data: 'brand', name: 'brand', className: 'text-center align-middle' },
            { data: 'model', name: 'model', className: 'text-center align-middle' },
            { data: 'serial_number', name: 'serial_number', className: 'text-center align-middle' },
            { data: 'details', name: 'details', className: 'text-center align-middle' },
            { data: 'purchase_date', name: 'purchase_date', className: 'text-center align-middle' },
            { data: 'warranty_expiry_date', name: 'warranty_expiry_date', className: 'text-center align-middle' },
            { data: 'purchase_cost', name: 'purchase_cost', className: 'text-center align-middle' },
            { data: 'condition', name: 'condition', className: 'text-center align-middle' },
            { data: 'current_location', name: 'current_location', className: 'text-center align-middle' },
            { data: 'authorised_by', name: 'authorised_by', className: 'text-center align-middle' },
            { data: 'order_by', name: 'order_by', className: 'text-center align-middle' },
            { data: 'receive_by', name: 'receive_by', className: 'text-center align-middle' },
            { data: 'position', name: 'position', className: 'text-center align-middle' },
            { data: 'accountability', name: 'accountability', className: 'text-center align-middle' },
            { data: 'asset_status', name: 'asset_status', className: 'text-center align-middle' },
            { data: 'assigned_by', name: 'assigned_by', className: 'text-center align-middle' },
            { data: 'employee_assigned_to', name: 'employee_assigned_to', className: 'text-center align-middle' },
            { data: 'assignment_date', name: 'assignment_date', className: 'text-center align-middle' },
            { data: 'usage_purpose', name: 'usage_purpose', className: 'text-center align-middle' },
            { data: 'asset_location', name: 'asset_location', className: 'text-center align-middle' },
            // { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center align-middle' },
        ]
    });

    // Apply filters
    $('#apply-filters').on('click', function () {
        table.ajax.reload();
    });

    // Reset filters
    $('#reset-filters').on('click', function () {
        $('#filter-asset-type').val('');
        $('#filter-department').val('');
        $('#filter-asset-location').val('');
        $('#filter-asset-status').val('');
        $('#filter-from').val('');
        $('#filter-to').val('');
        table.ajax.reload();
    });
    //  // Handle Edit button click
    //  $('#InventoryTable').on('click', '.edit-btn', function () {
    //     const id = $(this).data('id'); // Retrieve the ID from data-id attribute
    //     alert(`Edit asset with ID: ${id}`);
    //     // Add your edit logic here
    // });

    // // Handle Delete button click
    // $('#InventoryTable').on('click', '.delete-btn', function () {
    //     const id = $(this).data('id'); // Retrieve the ID from data-id attribute
    //     if (confirm(`Are you sure you want to delete asset with ID: ${id}?`)) {
    //         // Add your delete logic here
    //         alert('Delete confirmed');
    //     }
    // });
$('#search-input').on('keyup', function() {
    table.search(this.value).draw();
});

});
</script>