<div class="row">
    @can('Airline Detail Flight Schedule')
        @if ($mode === 'edit')
            <div class="add-button px-1 col-11 ms-2 col-lg-3 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal"
                        data-target="#editflightnumbermodal">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Flight No.
                </button>
            </div>
        @endif
    @endCan
    <div class="col mt-1 m-t-1">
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
        </div>
    </div>
</div>
@can('Airline Detail Flight Schedule Delete')
    @if ($mode === 'edit')
        <div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline h-45px">
            <div class="w-100 d-flex ">
                <div class="col-sm-1 w-90px ps-1 d-flex">
                    <input class="border border-1 border-black mt-6 select-all-checkbox h-15px w-15px" flight-for="Live"
                           type="checkbox" id="selectAllFNCheckbox" aria-label="Select All">
                    <label class="mt-6" for="selectAllFNCheckbox">Select All</label>
                </div>
                <div class="col-sm-4 ps-1 mt-4">
                    <button type="button" class="deleteBtn rounded fs-7 py-1">Delete selected scheduled flight</button>
                </div>
            </div>
        </div>
    @endif
@endCan
<div class="data-table table-responsive align-middle">
    <div class="data-table table-responsive align-middle">
        <table class="table align-middle dataTable tableStandard" id="kt_table_handling_active_flights_schedules">
            <thead class="text-center h-20px">
            <tr class="align-middle">
                <th nowrap="nowrap" class="px-3" rowspan="2">Sel</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">No</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">FLT No </th>
                <th nowrap="nowrap" class="px-3" rowspan="2">EFF Date</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">End Date</th>
                <th nowrap="nowrap" class="px-3" colspan="7">Days</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">Flights Count</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">Origin</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">DEP Time (UTC)</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">DESTN</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">ARR Time (UTC)</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">A/C Type</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">A/C REGN</th>
                <th colspan="2">Last Updated</th>
                <th nowrap="nowrap" class="px-3" rowspan="2">Action</th>
            </tr>
            <tr class="align-middle">
                <th nowrap="nowrap" class="px-3">M </th>
                <th nowrap="nowrap" class="px-3">T </th>
                <th nowrap="nowrap" class="px-3">W </th>
                <th nowrap="nowrap" class="px-3">T </th>
                <th nowrap="nowrap" class="px-3">F </th>
                <th nowrap="nowrap" class="px-3">S </th>
                <th nowrap="nowrap" class="px-3">S </th>
                <th nowrap="nowrap" class="px-3">User </th>
                <th nowrap="nowrap" class="px-3">Date</th>
            </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
</div>

<div class="modal fade modal-lg" id="editFlightModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Edit Flight
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form action="{{route('occ.sinlgeFlightDetailUpdate')}}" id="createForm" method="POST">
                @csrf
                <div class="modal-body" id="editFlightModalBody">
                    {{-- <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="template_name">Template Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" name="template_name" id="template_name" autocomplete="off" class="input rounded required" >
                                <div class="text-danger" id="error_template_name"></div>
                            </div>
                        </div>
                    </div> --}}
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('scripts')

    <script>
        $(document).on('click', '#scheduleTab', function() {
            loadActiveFlightSchedules();
        });

        function loadActiveFlightSchedules() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_active_flights_schedules')) {
                $('#kt_table_handling_active_flights_schedules').DataTable().destroy();
            }

            Operatortables = $('#kt_table_handling_active_flights_schedules').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_active_flights_schedules')
                        .closest(
                            '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                reportName: "Active Flight Schedule",
                info: true,
                language: {
                    info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                    infoEmpty: "No Flights Available",
                    infoFiltered: "(filtered from _MAX_ total flights)"
                },
                ajax: {
                    url: "{{ url('/admin/airline-schedule') }}",
                    type: "GET",
                    data: {
                        airline_id: airlineId,
                    },
                },
                columns: [{
                    data: 'sel',
                    searchable: false,
                    sortable: false,
                    class: 'fw-bold'
                },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold'
                    },
                    {
                        data: 'flight_number'
                    },
                    {
                        data: 'from_date'
                    },
                    {
                        data: 'to_date'
                    },
                    {
                        data: 'monday'
                    },
                    {
                        data: 'tuesday'
                    },
                    {
                        data: 'wednesday'
                    },
                    {
                        data: 'thursday'
                    },
                    {
                        data: 'friday'
                    },
                    {
                        data: 'saturday'
                    },
                    {
                        data: 'sunday'
                    },
                    {
                        data: 'flight_count'
                    },
                    {
                        data: 'origin'
                    },
                    {
                        data: 'departure_time'
                    },
                    {
                        data: 'destination'
                    },
                    {
                        data: 'arrival_time'
                    },
                    {
                        data: 'aircraft_type'
                    },
                    {
                        data: 'aircraft'
                    },
                    { data: 'last_updated_user' },
                    { data: 'last_updated_date' },
                    {
                        data: 'actions'
                    },
                ]
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');

                if (btn.is('.btn-filter-apply')) {
                    Operatortables.settings()[0].ajax.data.filter_status = filter_status.val();
                }

                if (btn.is('.btn-filter-reset')) {
                    Operatortables.settings()[0].ajax.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }

                Operatortables.ajax.reload();
            });
        }



        function initializeFlightNumberDataTable() {
            if ($.fn.DataTable.isDataTable('#kt_table_flights_schedules')) {
                $('#kt_table_flights_schedules').DataTable().destroy();
            }
            let FlightType = $('#flight_filter_field').val();

            scheduleTable = $('#kt_table_flights_schedules').DataTable({
                fixedColumns: {
                    leftColumns: 3
                },
                processing: true,
                serverSide: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_flightNum').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                info: true,
                language: {
                    info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                    infoEmpty: "No Flights Available",
                    infoFiltered: "(filtered from _MAX_ total flights)"
                },
                buttons: [{
                    extend: 'excelHtml5',
                    title: () => "Flight-Number",
                    filename: 'Flight-Number_' + new Date().toISOString().slice(0, 10),
                    exportOptions: {
                        columns: ':visible' // Export only visible columns
                    }
                },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Flight-Number"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Flight-Number",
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
                scrollX: true,
                ajax: {
                    url: "{{ url('/admin/airline-schedule') }}",
                    data: {
                        airline_id: airlineId,
                    },
                    data1: function(d) {
                        d.airline_id = airlineId;

                    },
                    type: "GET",
                },
                columns: [

                    {
                        data: 'sel',
                        class: 'w-1',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                    },
                    // {
                    //     data: 'airline_name',
                    //     class: 'text-nowrap'
                    // },
                    {
                        data: 'flight_info',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'flight_type',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'call_sign',
                        class: 'text-nowrap'
                    },
                    {

                        data: 'departure_airport',
                        class: 'text-nowrap text-start'
                    },
                    {
                        data: 'arrival_airport',
                        class: 'text-nowrap text-start'
                    },
                    {
                        data: 'bound',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'duration',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'distance',
                        class: 'text-nowrap'
                    },
                        @if ($mode == 'edit')
                    {
                        data: 'actions',
                        class: 'text-nowrap'
                    }
                        @elseif ($mode == 'view') {
                        data: 'actions',
                        visible: false
                    }
                    @endif

                ],
                "order": [],
                "columnDefs": [{
                    "orderable": true, // Columns sortable hain
                    "sorting": false, // Initial state me sorting off
                }],
            });

            // Export to CSV
            $('.exportCsvFlight').on('click', function() {
                scheduleTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcelFlight').on('click', function() {
                scheduleTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdfFlight').on('click', function() {
                scheduleTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboardFlight').on('click', function() {
                scheduleTable.button('.buttons-copy').trigger();
            });
        }

        $(document).on('click','.editSchedule',function(){
            var id = $(this).attr('data-id');
            $.ajax({
                type:'GET',
                url:"{{url('/occ/single-flight-detail/edit')}}/"+id,
                success:function(data){
                    $("#editFlightModalBody").html(data);
                    $("#editFlightModal").modal('show');
                    $('#editFlightModal [data-control="select2"]').select2({ dropdownParent: "#createForm" });
                    $(".period").change();
                }
            });
        });
    </script>

@endpush
