<div class="add-search row align-items-center mt-md-1">
    <div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
        <div class="width100">
            <div class="col-sm-1 w-125px ps-1 d-flex">
                <input class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px selectAllCheckbox" type="checkbox" id="selectLiveAllCheckbox" aria-label="Select All">
                <label style="margin-top: 2.1rem !important;font-size: 20px;margin: 0px;" for="selectLiveAllCheckbox">Select All</label>
            </div>
            <div class="col-sm-4 ps-1 mt-4">
                <button type="button" class="deleteBtn rounded fs-7 py-1 cancelFlightMultiple" action-from="Live">Cancel selected flights</button>
                <button type="button" class="blueBtn rounded fs-7 py-1 removeFlightMultiple" action-from="Live">Remove selected flights</button>
            </div>

        </div>
    </div>

    <div class="row mb-2 mt-4">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" id="auto-created-flight-search" name="auto-created-flight-search"
                    class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
            </div>
        </div>
        <div class="col-sm-5 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
                </button>
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                            clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                            Excel</a>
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
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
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
                                    <select class="form-select form-select-sm form-select-solid"
                                        name="filter_status" id="filter_status">
                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button
                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                    data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="data-table table-responsive align-middle tableStandard mt-3">
    <table class="table dataTable align-middle" id="kt_table_auto_created_flights">
        <thead class="text-center">
            <tr class="align-middle">
                <th nowrap="nowrap" class="px-5" rowspan="2">Sel</th>
                <th nowrap="nowrap" class="px-5" class="align-middle text-center" rowspan="2">No.</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Actions</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Flight</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Call sign</th>
                <th nowrap="nowrap" class="px-5 text-center" rowspan="2">
                    Staff Assigned
                </th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Departure</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Arrival</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">A/C Type</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Aircraft</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">SVC Type</th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                    Departure Time
                </th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                    Arrival Time
                </th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Messages</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Notes</th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="2">
                    Last Update
                </th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="3">
                    Created
                </th> 

            </tr>
            <tr>
                <th nowrap="nowrap" class="px-13">STD
                </th>
                <th nowrap="nowrap" class="px-13">PTD
                </th>
                <th nowrap="nowrap" class="px-13">ETD
                </th>
                <th nowrap="nowrap" class="px-13">ATD
                </th>
                <th nowrap="nowrap" class="px-13">ABN
                </th>
                <th nowrap="nowrap" class="px-13">STA
                </th>
                <th nowrap="nowrap" class="px-13">PTA
                </th>

                <th nowrap="nowrap" class="px-13">ETA
                </th>
                <th nowrap="nowrap" class="px-13">TDN
                </th>
                <th nowrap="nowrap" class="px-13">ATA
                </th>
                <!-- 
                <th nowrap="nowrap" class="px-13">F
                </th>
                <th nowrap="nowrap" class="px-13">C
                </th>
                <th nowrap="nowrap" class="px-13">W
                </th>
                <th nowrap="nowrap" class="px-13">Y
                </th>
                <th nowrap="nowrap" class="px-13">INF
                </th>
                <th nowrap="nowrap" class="px-13">F
                </th>
                <th nowrap="nowrap" class="px-13">C
                </th>
                <th nowrap="nowrap" class="px-13">W
                </th>
                <th nowrap="nowrap" class="px-13">Y
                </th>
                <th nowrap="nowrap" class="px-13">INF
                </th>
            -->
                <th nowrap="nowrap" class="px-13">User
                </th>
                <th nowrap="nowrap" class="px-13">Date
                </th>
                <th nowrap="nowrap" class="px-13">Schedule
                </th>
                <th nowrap="nowrap" class="px-13">User
                </th>
                <th nowrap="nowrap" class="px-13">Date
                </th>
            </tr>
        </thead>
        <tbody>
     
        </tbody>
    </table>
</div>

@push('scripts')
<script>
    /*$(window).on('load', function() {
        loadAutoCreatedlights();
    });*/

    $(document).on('click','#autoCreatedFlightsTab',function(){
        loadAutoCreatedlights();
    });

    function loadAutoCreatedlights(){
        if ($.fn.DataTable.isDataTable('#kt_table_auto_created_flights')) {
            $('#kt_table_auto_created_flights').DataTable().destroy();
        }

        DataTables = $('#kt_table_auto_created_flights').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            enableExport: true,
            paging: false,
            reportName: "Auto Created Flights",
            lengthChange: false,
            ajax: {
                url: "{{ route('flights.index') }}",
                type: "GET",
                data: function (d) {
                    d.flightsFor    =   "AutoCreated";
                    // d.filter_status = $('[name="filter_status"]').val();
                    d.airline_id = $('[name="airline_id"]').val();
                    d.airport_id = $('[name="airport_id"]').val();
                    d.from_date = $('[name="from_date"]').val();
                    d.to_date = $('[name="to_date"]').val();
                    d.flight = $('[name="flight"]').val();
                    d.search = $("#auto-created-flight-search").val();
                }
            },
            columns: [
                { data: 'sel', searchable: false, sortable: false },
                { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold' },
                { data: 'actions',searchable: false, sortable: false },
                { data: 'flight' },
                { data: 'call_sign' },
                { data: 'staff_assigned' },
                { data: 'departure' },
                { data: 'arrival' },
                { data: 'aircraft_type' },
                { data: 'aircraft' },
                { data: 'svc_type' },
                { data: 'std',class: 'text-nowrap' },
                { data: 'ptd',class: 'text-nowrap' },
                { data: 'etd',class: 'text-nowrap' },
                { data: 'atd',class: 'text-nowrap' },
                { data: 'abn',class: 'text-nowrap' },
                { data: 'sta',class: 'text-nowrap' },
                { data: 'pta',class: 'text-nowrap' },
                { data: 'eta',class: 'text-nowrap' },
                { data: 'tdn',class: 'text-nowrap' },
                { data: 'ata',class: 'text-nowrap' },
                { data: 'messages',class:'text-start text-nowrap' },
                { data: 'notes',class:'text-start text-nowrap py-1' },
                { data: 'last_updated_user',class:'text-nowrap py-1' },
                { data: 'last_updated_at',class:'text-nowrap py-1' },
                { data: 'schedule',class:'text-nowrap py-1' },
                { data: 'created_by_user',class:'text-nowrap py-1' },
                { data: 'created_at',class:'text-nowrap py-1' },
            ]
        });

        $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
            const btn = $(e.currentTarget);
            const filter_status = $('[name="filter_status"]');
            
            if (btn.is('.btn-filter-apply')) {
                DataTables.settings()[0].ajax.data.filter_status = filter_status.val();
            }

            if (btn.is('.btn-filter-reset')) {
                DataTables.settings()[0].ajax.data.filter_status = 'Y';
                filter_status.eq(1).prop('selected', true);
            }

            DataTables.ajax.reload();
        });

        $('#auto-created-flight-search').on('input', function () {
            DataTables.ajax.reload();
        });

        $(document).on('submit','#searchForm',function(){
            if ($("#autoCreatedFlightsTab").hasClass("active")) {
                DataTables.ajax.reload();
            }
        });

        $(document).on('click','.resetSearchForm',function(){
            $("#searchForm")[0].reset();
            if ($("#autoCreatedFlightsTab").hasClass("active")) {
                DataTables.ajax.reload();
            }
        });
    }

</script>
@endpush