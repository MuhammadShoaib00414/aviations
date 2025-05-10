<div class="card my-2">
    <form id="expiryReportForm">
        <div class="card-body py-3 px-5">
            <div class="row">
                <div class="col-lg-2 col-sm-6">
                    <label class="w-95px ps-2 mb-0">Airport</label>
                    <select class="input rounded h-25px" name="exp_rep_airport_id" id="exp_rep_airport_id">
                        <option value="" disabled selected>Select Airport</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}" data-icao="{{ $airport->icao_code }}"
                                data-iata="{{ $airport->iata_code }}">
                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                            </option>
                        @endforeach

                    </select>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <label class="mb-0 ms-2">Department</label>
                    <select class="input rounded h-25px" id="exp_rep_department_id" name="exp_rep_department_id">
                        <option value="" selected disabled>Select Department</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" data-name=" {{ $department->name }}">
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <label class="mb-0 ms-2">Position</label>
                    <select class="input rounded h-25px" id="exp_position_id" name="position_id">
                        <option value="" selected disabled>Select Position</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}" data-name=" {{ $position->name }}">
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="d-flex justify-content-end">
                <button type="submit"
                    class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                    Search
                    <i class="fa-search  fa-solid"></i>
                </button>
            </div>
        </div>
    </form>
</div>

<ul class="nav nav-tabs nav-line-tabs mb-3 ps-5" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" data-period="daily" href="#dailyReminder" data-bs-toggle="tab"
            class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent active">
            Daily Reminder
            <span class="underline"></span>
        </a>
    </li>
    @can('7 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="7days" href="#7daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                7 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('14 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="14days" href="#14daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                14 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('30 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="30days" href="#30daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                30 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('60 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="60days" href="#60daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                60 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('90 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" data-period="90days" href="#90daysReminder" data-bs-toggle="tab"
                tabindex="-1">
                90 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan
</ul>
<div class="tab-content">
    <div class="tab-pane expiry-pane fade show active" id="dailyReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="dailyReminderTable">
                <thead class="text-center">
                    <tr>
                        <th class="px-5 align-middle">No</th>
                        <th class="px-5 align-middle">Picture</th>
                        <th class="px-5 align-middle text-nowrap">First Name</th>
                        <th class="px-5 align-middle text-nowrap">Last Name</th>
                        <th class="px-5 align-middle text-nowrap">User Status</th>
                        <th class="px-5 align-middle">Station</th>
                        <th class="px-5 align-middle">License</th>
                        <th class="px-5 align-middle">Expiry Date</th>
                        <th class="px-5 align-middle">Status</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane expiry-pane  fade" id="7daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="7daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane expiry-pane fade" id="14daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="14daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane expiry-pane fade" id="30daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab"
        id="30daysReminderTable">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="30daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane expiry-pane fade" id="60daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="60daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane expiry-pane fade" id="90daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="90daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>


</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            function ExpiryReportinitSelect2() {

                $('#exp_rep_airport_id').select2({
                    minimumResultsForSearch: Infinity,
                    maximumSelectionLength: 2,
                    placeholder: 'Select Airport',
                    dropdownAutoWidth: true,
                    templateResult: formatOption,
                    templateSelection: formatSelection
                });


                $("#exp_rep_department_id").select2({
                    minimumResultsForSearch: Infinity,
                    maximumSelectionLength: 2,
                    placeholder: 'Select Department',
                    dropdownAutoWidth: true,

                });
                $("#exp_position_id").select2({
                    minimumResultsForSearch: Infinity,
                    maximumSelectionLength: 2,
                    placeholder: 'Select Position',
                    dropdownAutoWidth: true,

                });
            }
            ExpiryReportinitSelect2();

            function formatOption(option) {
                if (!option.id) return option.text;
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');

                return $(
                    `<div style="display: grid; grid-template-columns: 30px 5px 30px 5px 2fr; gap: 4px;">
            <span>${iata}</span>
            <span>|</span>
            <span>${icao}</span>
        </div>`
                );
            }

            // Format the selected option
            function formatSelection(option) {
                if (!option.id) return option.text;
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');

                return `${iata} | ${icao}`;
            }

            const initializedTables = new Set();

            function InitializeDataTable(element, period = 'daily') {


                if ($.fn.DataTable.isDataTable(element)) {
                    $(element).DataTable().destroy();
                    initializedTables.delete(element);
                }

                const table = $(element).DataTable({
                    serverSide: false,
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    // autoWidth: false,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"],
                    ],
                    dom: 'lfrtip',

                    scrollX: true,
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 4,
                    },
                    order: [
                        [0, 'asc']
                    ],
                    ajax: {
                        url: "{{ route('hr.expiry-report-data') }}",
                        type: "POST",
                        data: function(d) {
                            d.exp_airport_id = $('#exp_rep_airport_id').val() || '';
                            d.department_id = $('#exp_rep_department_id').val();
                            d.position_id = $('#exp_position_id').val();
                            d._token = $('meta[name="csrf-token"]').attr('content');
                            d.period = period;
                        }
                    },
                    columns: [{
                            data: null,
                            name: 'id',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'profile_image',
                            name: 'profile_image',
                        },
                        {
                            data: 'first_name',
                            name: 'first_name',
                        },
                        {
                            data: 'last_name',
                            name: 'last_name',
                        },
                        {
                            data: 'user_status',
                            name: 'user_status',
                        },
                        {
                            data: 'station',
                            name: 'station',
                        },
                        {
                            data: 'license',
                            name: 'license',
                        },
                        {
                            data: 'expiry_date',
                            name: 'expiry_date',
                        },
                        {
                            data: 'status',
                            name: 'status',
                        },
                    ],
                    initComplete: function() {
                        initializedTables.add(element);
                        const $scrollBody = $('.dataTables_scrollBody');
                        enableHorizontalScrollOnDrag($scrollBody);
                    }
                })

                return table;

            }

            // Initialize Datatable when tab is activated
            $(document).on('click', 'a[href="#Expiry-Reports"]', function() {
                setTimeout(function() {
                    InitializeDataTable("#dailyReminderTable", 'daily');
                }, 50);
            });

            $(document).on('click', '.ExpiryReportTabBtn', function() {

                var TableId = $(this).attr('href');
                var period = $(this).data('period');

                if (!initializedTables.has(`${TableId}Table`)) {
                    InitializeDataTable(`${TableId}Table`, period);
                }
            })

            $('#expiryReportForm').on('submit', function(e) {
                e.preventDefault();

                console.log(initializedTables)
                const activeTab = $('.expiry-pane.active').attr('id');
                const activeTabTable = `#${activeTab}Table`;
                const activePeriod = $(`.ExpiryReportTabBtn[href="#${activeTab}"]`).data('period');
                initializedTables.forEach(tableSelector => {
                    
                    if (tableSelector === activeTabTable) {
                        if ($.fn.DataTable.isDataTable(tableSelector)) {
                            $(tableSelector).DataTable().ajax.reload();
                        }
                    } else {
                        if ($.fn.DataTable.isDataTable(tableSelector)) {
                            $(tableSelector).DataTable().destroy();
                            $(`${tableSelector} tbody`).empty();
                            initializedTables.delete(tableSelector);
                        }
                    }
                });




                if (!initializedTables.has(`${activeTab}Table`)) {
                    InitializeDataTable(`${activeTab}`, activePeriod);
                    initializedTables.add(activeTabTable);

                }
            });


        })
    </script>
@endpush
