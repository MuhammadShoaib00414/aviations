<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @php
        // $profile = asset(Storage::url('uploads/avatar/'));
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    <style>
        .input.form-control.form-control-sm.form-control-solid {
            border: 1.5px solid #032e66 !important;
            /* width: 17%; */
            border-radius: 8px !important;
            background: none !important;
        }

        select.form-select.form-select-sm.form-select-solid {
            border: 1.5px solid #032e66 !important;
            /* width: 17%; */
            border-radius: 8px !important;
            background: none !important;
        }

        input.dataTable-input {
            outline: none;
            border: 1.5px solid #032e66;
            width: 17%;
            border-radius: 8px;
            background: none;
            padding-left: 5px;
            font-size: 1rem;
            color: #050505;
            transition: border 150ms cubic-bezier(0.4, 0, 0.2, 1);
            float: right;
            height: 34px;
            position: relative;
            top: -15px;
            display: none;
        }

        .dataTable-dropdown {
            position: relative;
            margin-bottom: 10px;
        }

        ul.dataTable-pagination-list {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        .staffListTable a {
            color: black
        }
    </style>
    @section('title')
        Staff List
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Staff List</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-2 pe-0 align-items-center ">
        <div class="col ms-0">
            <div class="d-flex align-items-center">
                @can('Staff Create')
                    <a href="{{ route('hr.staff.create') }}">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal"
                            data-target="#addStaff">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Staff
                        </button>
                    </a>
                @endCan
                @can('Upload Staff List')
                    <a href="{{ url('/upload-staff') }}" class="text-dark">
                        <button type="button" class="submitButton rounded w-100px ms-2">Upload
                            Staff</button></a>
                @endCan
            </div>
        </div>

    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                data-bs-toggle="tab" href="#allCurrentStaff" aria-selected="true" role="tab" tabindex="-1">
                All Current Staff</button>
        </li>

        <li class="nav-item-inner ms-1" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#byStation" aria-selected="false" role="tab" tabindex="-1"
                id="byStationTab">
                By Station</button>
        </li>
        <li class="nav-item-inner ms-1" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#byDepartment" aria-selected="false" role="tab" tabindex="-1"
                id="departmentTab">
                By Department</button>
        </li>
        <li class="nav-item-inner ms-1" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#terminatedStaff" aria-selected="false" role="tab" tabindex="-1"
                id="terminateStaffTab">
                Terminated Staff</button>
        </li>
        <li class="nav-item-inner ms-1" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#deletedStaff" aria-selected="false" role="tab" tabindex="-1"
                id="deletedStaffTab">
                Deleted Staff</button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="allCurrentStaff" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.partials.staff-data')
        </div>
        <div class="tab-pane fade" id="byStation" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.partials.by-station')

        </div>
        <div class="tab-pane fade" id="byDepartment" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.partials.by-department')

        </div>
        <div class="tab-pane fade" id="terminatedStaff" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.partials.terminated-staff')
        </div>
        <div class="tab-pane fade" id="deletedStaff" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.partials.deleted-staff')
        </div>
    </div>
</x-default-layout>

<script src="{{ asset('hrm/assets/js/plugins/simple-datatables.js') }}"></script>
{{-- <script>
    const dataTable = new simpleDatatables.DataTable("#kt_table_handling_airports");
</script> --}}




<script>
    $(document).ready(function() {
        // Handle the search functionality
        $('#search-input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#kt_table_handling_airports tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });




        // by Station
        var byStationEmployeeTable;

        $(document).on('click', '#byStationTab', function() {
            initializeByStationEmployeeDataTable();
        });

        function initializeByStationEmployeeDataTable(airportId = null) {
            if ($.fn.DataTable.isDataTable('#byStationEmployeeTable')) {
                $('#byStationEmployeeTable').DataTable().destroy();
            }

            byStationEmployeeTable = $('#byStationEmployeeTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Staff-List-By-Station",
                        filename: 'Staff-List-By-Station_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Staff-List-By-Station"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Staff-List-By-Station",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10];
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5',
                        text: 'Copy to Clipboard',
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ],
                ajax: {
                    url: "{{ url('get-employee-data') }}",
                    type: "GET",
                    data: function(d) {
                        d.airport_id = airportId; // Send airport ID in the request
                    }
                },
                columns: [
                    // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    {
                        data: 'no',
                        name: 'no',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'picture',
                        name: 'picture',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'first_name',
                        name: 'first_name'
                    },
                    {
                        data: 'last_name',
                        name: 'last_name'
                    },
                    {
                        data: 'branch_id',
                        name: 'branch_id'
                    },
                    {
                        data: 'station',
                        name: 'station'
                    },
                    {
                        data: 'company',
                        name: 'company'
                    },
                    {
                        data: 'department',
                        name: 'department'
                    },
                    {
                        data: 'position',
                        name: 'position'
                    },
                    {
                        data: 'staff_no',
                        name: 'staff_no'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'company_doj',
                        name: 'company_doj'
                    },
                    {
                        data: 'min_hours',
                        name: 'min_hours'
                    },
                    {
                        data: 'max_hours',
                        name: 'max_hours'
                    },
                    {
                        data: 'annual_leave',
                        name: 'annual_leave'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],
            });
        }
        // Export to CSV
        $('.exportCsv2').on('click', function() {
            byStationEmployeeTable.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('.exportExcel2').on('click', function() {
            byStationEmployeeTable.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('.exportPdf2').on('click', function() {
            byStationEmployeeTable.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('.copyToClipboard2').on('click', function() {
            byStationEmployeeTable.button('.buttons-copy').trigger();
        });

        $(document).on('click', '.filter-airport', function() {
            var airportId = $(this).data('id'); // Get airport ID

            $('.filter-airport, .nav-link.subNav').removeClass('active').attr('aria-selected', 'false');

            $(this).addClass('active').attr('aria-selected', 'true');

            initializeByStationEmployeeDataTable(airportId); // Call function
        });
        $(document).on('click', '[href="#byStation_all"]', function() {
            $('.filter-airport, .nav-link.subNav').removeClass('active').attr('aria-selected', 'false');

            $(this).addClass('active').attr('aria-selected', 'true');

            initializeByStationEmployeeDataTable(null);
        });



    });
</script>
