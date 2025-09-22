<x-default-layout>
    @section('title')
        Trainings And Other Duties
    @endsection
    @push('styles')
        <style>
            #tabreports .select2-container--bootstrap5 .select2-selection__clear {
                right: 1rem !important;
            }

            .select2-container--bootstrap5 .select2-selection__clear {
                display: block;
                height: 0.7rem;
                width: 0.7rem;
                top: 60%;
                right: 1rem;
                position: absolute;
                transform: translateY(-90%) !important;
            }

            #queryTable_wrapper .dataTables_length {
                padding-right: 1.25rem !important
            }
        </style>
    @endpush
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="w-250px secondStep">Trainings & Other Duties</a></li>
            </ul>
        </div>
    </div>

    <div class="" id="TrainingsandOfficeDuties">
        <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">

            @can('Office Dutie List View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 active"
                        data-bs-toggle="tab" href="#List" aria-selected="false" tabindex="-1" role="tab">List</a>
                </li>
            @endcan
            @can('Query')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                        data-bs-toggle="tab" href="#Query" aria-selected="false" tabindex="-1" role="tab">Query</a>
                </li>
            @endcan
            @can('Condition')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                        data-bs-toggle="tab" href="#Conditions" aria-selected="false" tabindex="-1"
                        role="tab">Condition</a>
                </li>
            @endcan
            @can('Trainigs And Office Duties Log View')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0"
                        data-bs-toggle="tab" href="#logTab" id="LogTabButton" aria-selected="false" tabindex="-1"
                        role="tab">Log</a>
                </li>
            @endcan

        </ul>

        <div class="tab-content">
            @can('Office Dutie List View')
                <div class="tab-pane fade show active" id="List" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <ul class="nav nav-tabs nav-line-tabs ps-6" role="tablist">


                        @foreach ($handling_airlines as $i => $airport)
                            <li class="nav-item-inner cursor-pointer ms-2" role="presentation">
                                <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative filter-airport {{ $i == 0 ? 'active' : '' }}"
                                    role="tab" aria-selected="false" data-id="{{ $airport->id }}">
                                    {{ $airport->iata_code }}
                                    <span class="underline"></span>
                                </a>
                            </li>
                        @endforeach


                    </ul>
                    <div class="row">
                        <div class="col">
                            @can('Office Dutie Create')
                                <button type="button"
                                    class="addOfficeDuties rounded border-0 py-2 px-5 px-lg-4 fw-medium ms-7 mt-1">
                                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                    Add New Duty
                                </button>
                            @endcan
                        </div>
                        <div class="col mt-1 ">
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
                                        <button class="menu-link px-3 tableExportBtns copyToClipboard3">Copy to
                                            Clipboard</button>
                                    </div>
                                    <div class="menu-item px-3">
                                        <button class="menu-link px-3 tableExportBtns exportExcel3">Export to Excel</button>
                                    </div>
                                    <div class="menu-item px-3">
                                        <button class="menu-link px-3 tableExportBtns exportCsv3">Export to CSV</button>
                                    </div>
                                    <div class="menu-item px-3">
                                        <button class="menu-link px-3 tableExportBtns exportPdf3">Export to PDF</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- <button type="button" class="addOfficeDuties btn btn-sm btn-primary"
                        style="float: right;">Create</button> --}}
                    @include('pages.apps.hr-module.trainings-and-office-duties.add-office-duties')
                    <div class="data-table table-responsive align-middle">
                        <table class="table align-middle tableStandard" id="rosterTable">
                            <thead class="text-center h-20px">
                                <tr>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">No</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Staff No
                                    </th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">First Name
                                    </th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Last Name
                                    </th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Position
                                    </th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Cost Center
                                    </th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Company</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Airport</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Condition
                                    </th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Airline</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Shift</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">From</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">To</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Actual Time
                                        In</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">Acutal Time
                                        Out</th>
                                    <th class="px-5 align-middle text-nowrap" nowrap="nowrap" rowspan="2">RMKS</th>
                                    <th class="px-5 align-middle text-nowrap" colspan="2">Created</th>
                                    <th class="px-5 align-middle text-nowrap" colspan="2">Updated</th>
                                </tr>
                                <tr>
                                    <th class="px-5">User
                                    </th>
                                    <th class="px-5" style="border-right: 1px solid #ddd !important">Time
                                    </th>
                                    <th class="px-5">User
                                    </th>
                                    <th class="px-5" style="border-right: 1px solid #ddd !important">Time
                                    </th>

                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endcan
            @can('Query')
                <div class="tab-pane fade" id="Query">
                    @include('pages.apps.hr-module.trainings-and-office-duties.query')
                </div>
            @endcan
            @can('Condition')
                <div class="tab-pane fade" id="Conditions">
                    <div class="row">
                        @can('Condition Create')
                            <div class="add-button col-11 col-lg-3 mt-1 text-md-start">
                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium" data-bs-toggle="modal"
                                    data-bs-target="#CreateCondition">
                                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                    Add New Condition
                                </button>
                            </div>
                        @endcan

                        <div class="col mt-1 ">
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
                                        <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to
                                            Clipboard</button>
                                    </div>
                                    <div class="menu-item px-3">
                                        <button class="menu-link px-3 tableExportBtns exportExcel2">Export to
                                            Excel</button>
                                    </div>
                                    <div class="menu-item px-3">
                                        <button class="menu-link px-3 tableExportBtns exportCsv2">Export to CSV</button>
                                    </div>
                                    <div class="menu-item px-3">
                                        <button class="menu-link px-3 tableExportBtns exportPdf2">Export to PDF</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="data-table table-responsive">
                        <table class="table dataTable no-footer mt-2 tableStandard" id="conditionsTable">
                            <thead class="h-40px">
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                    <th class="text-start align-middle text-nowrap px-5">Name</th>
                                    <th class="align-middle px-5">Abbr</th>
                                    <th class="text-end align-middle text-nowrap px-12 w-75"
                                        style="text-align: end !important">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                    <!-- Modal for Adding/Editing a Condition -->
                    <div class="modal fade" id="CreateCondition" tabindex="-1" role="dialog"
                        aria-labelledby="conditionLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                    <div class="d-flex align-items-center">
                                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                            height="35px">
                                        <h5 class="modal-title fs-6 text-white fw-bold conditionname">
                                            Add New Condition
                                        </h5>
                                    </div>
                                    <button type="button"
                                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <form method="POST" id="conditionForm">
                                    @csrf
                                    <!-- Hidden input for condition ID (for edit) -->
                                    <input type="hidden" id="condition_id" name="condition_id">


                                    <div class="modal-body py-2">
                                        <div class="row">
                                            <div class="col-sm-12 d-flex mt-5">
                                                <label class="w-175px">Name</label>
                                                <div class="input-group">
                                                    <input required="" name="condition_name" id="condition_name"
                                                        type="text" autocomplete="off" class="input rounded">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-7 mb-4">
                                                <label class="w-175px">Abbr</label>
                                                <div class="input-group">
                                                    <input required="" name="condition_abbr" id="condition_abbr"
                                                        type="text" autocomplete="off" class="input rounded">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer py-4">
                                        <button type="button" id="submitCondition"
                                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                                            <i class="fa-save fa-solid"></i></button>
                                    </div>
                                </form>
                                <div id="response-message" class="alert d-none"></div>
                            </div>
                        </div>
                    </div>

                </div>
            @endcan
            @can('Trainigs And Office Duties Log View')
                <div class="tab-pane fade" id="logTab">
                    @include('pages.apps.hr-module.trainings-and-office-duties.log')
                </div>
            @endcan

        </div>
    </div>



    @push('scripts')
        <script>
            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
        </script>

        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('.addOfficeDuties').on('click', function() {
                    const modal = $('#officeDutiesModal');

                    // Clear all input fields (excluding CSRF token if inside the modal)
                    modal.find('input:not([type="hidden"])').val('');

                    // Reset all select fields
                    modal.find('select').val('').trigger('change');
                    $('#previewTable tbody').empty();
                    $('#hiddenFieldsContainer').empty();

                    $('#previewSection').hide();
                    $('#previewSubmit').hide();
                    // Clear validation error styles and messages
                    modal.find('.input-error').removeClass('input-error');
                    modal.find('.error-message').remove();
                });
            });
            $(document).ready(function() {
                $('[data-bs-target="#CreateCondition"]').on('click', function() {
                    $('#conditionForm')[0].reset();
                    $('.conditionname').text('Add Condition');
                });
            });
            $(document).ready(function() {
                let isTableInitailized = false;
                getEquipmentDetails();
                $('a[href="#TrainingsandOfficeDuties"]').on('shown.bs.tab', function() {
                    if (!isTableInitailized) {
                        isTableInitailized = true;
                        // console.log("clicked")
                        if ($.fn.DataTable.isDataTable('#rosterTable')) {
                            $('#rosterTable').DataTable().destroy();
                        }
                        getEquipmentDetails();
                    }
                });
                $(document).on('click', '.filter-airport', function() {
                    var airportId = $(this).data('id'); // Get airport ID

                    $('.filter-airport, .nav-link.subNav').removeClass('active').attr('aria-selected', 'false');

                    $(this).addClass('active').attr('aria-selected', 'true');

                    getEquipmentDetails(); // Call function
                });

                function getEquipmentDetails() {
                    let airportId = $('a.subNav.active').data('id');
                    if ($.fn.DataTable.isDataTable('#rosterTable')) {
                        $('#rosterTable').DataTable().destroy();
                    }
                    rosterTable = $('#rosterTable').DataTable({
                        processing: true,
                        searching: true,
                        paging: true,
                        scrollX: true,
                        pageLength: 500,
                        fixedHeader: true,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        fixedColumns: {
                            leftColumns: 4
                        },
                        initComplete: function() {
                            const $tableWrapper = $('#rosterTable').closest('.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody').first();
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        ajax: {
                            url: "{{ route('searchListReport') }}",
                            data: {
                                airport: airportId,
                            }
                        },
                        order: [
                            [2, 'asc']
                        ],
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "Office-Duties",
                                filename: 'Office-Duties_' + new Date().toISOString()
                                    .slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "Office-Duties"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "Office-Duties",
                                orientation: 'landscape',
                                pageSize: 'A2',
                                customize: (doc) => {
                                    doc.pageMargins = [10, 10, 10,
                                        10
                                    ]; // Reduce margins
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
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'staff_no',
                                name: 'staff_no'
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
                                data: 'position_name',
                                name: 'position_name'
                            },
                            {
                                data: 'costcenter',
                                name: 'costcenter'
                            },
                            {
                                data: 'company',
                                name: 'company'
                            },
                            {
                                data: 'airlinebase',
                                name: 'base'
                            },
                            {
                                data: 'condition_name',
                                name: 'condition_name'
                            },
                            {
                                data: 'airline',
                                name: 'airline'
                            },
                            {
                                data: 'shift',
                                name: 'shift'
                            },
                            {
                                data: 'time_in',
                                name: 'time_in'
                            },
                            {
                                data: 'time_out',
                                name: 'time_out'
                            },
                            {
                                data: 'actual_time_in',
                                name: 'actual_time_in'
                            },
                            {
                                data: 'actual_time_out',
                                name: 'actual_time_out'
                            },
                            {
                                data: 'remark',
                                name: 'remark'
                            },
                            {
                                data: 'created_by',
                                name: 'created_by'
                            },
                            {
                                data: 'created_at',
                                name: 'created_at'
                            },
                            {
                                data: 'updated_by',
                                name: 'updated_by'
                            }, {
                                data: 'updated_at',
                                name: 'updated_at'
                            },

                        ],
                        drawCallback: function(settings) {
                            // Force renumbering after every draw (sorting, pagination, etc.)
                            var api = this.api();
                            api.column(0, {
                                page: 'current'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                    });
                    // Export to CSV
                    $('.exportCsv3').on('click', function() {
                        rosterTable.button('.buttons-csv').trigger(); // Trigger CSV export
                    });

                    // Export to Excel
                    $('.exportExcel3').on('click', function() {
                        rosterTable.button('.buttons-excel').trigger(); // Trigger Excel export
                    });

                    // Export to PDF
                    $('.exportPdf3').on('click', function() {
                        rosterTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                    });

                    // Trigger Copy to Clipboard
                    $('.copyToClipboard3').on('click', function() {
                        rosterTable.button('.buttons-copy').trigger();
                    });
                }

            });
        </script>
        <script>
            $('#condition_abbr').on('input', function() {
                $(this).val($(this).val().toUpperCase());
            });
            $('#airline_id').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption,
                closeOnSelect: false
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "select all") {
                    var $option = $('<div class="airline-option">Select All</div>');
                } else {
                    var $option = $(
                        '<div class="airline-option">' +
                        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        option.text.split('|')[2].trim() +
                        '</div>'
                    );
                }
                return $option;
            }

            $('#airline_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });


            $('#airline_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
            });


            $(document).ready(function() {
                $('#airport_id').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatOption, // Customize option appearance
                    templateSelection: formatSelection // Customize selected item
                });

                // Format options with minimized spacing
                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');

                    return $(
                        `<div style="display: grid; grid-template-columns: 30px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                </div>`
                    );
                }

                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    return `${iata} | ${icao}`;
                }
            });

            function initializeMultiSelect() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
            }

            function initDateTimePicker() {
                $(".datetimepicker-input").datetimepicker({
                    format: 'Y-m-d H:i',
                    step: 5,
                    closeOnDateSelect: true,
                    onChangeDateTime: function(ct, $i) {
                        var formattedDate = moment(ct).format("DD H:mm");
                        if (formattedDate !== "Invalid date") {
                            $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                        }
                        $(this).parent().find('.datetimepicker-view.active').css({
                            'display': 'flex',
                            'align-items': 'center'
                        });
                        $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                        $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                    }
                });
            }
            initDateTimePicker();
            $('.dmyDatepicker').datetimepicker({
                format: 'd-M-Y',
                timepicker: false
            });
            $(document).ready(function() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });

            });

            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
            $(document).ready(function() {
                // $('.select2').select2();
                $('#designation_id').select2();
                $('#report_id').select2();
                $('#department_id').select2();
                $('#branch_id').select2();
            });

            $(document).ready(function() {
                $('#generateReportButton').on('click', function() {
                    // alert('tst');
                    // Show loader
                    $('#loader').show();

                    $.ajax({
                        url: '{{ route('admin.generateReport') }}',
                        type: 'POST',
                        data: $('#generateReportForm').serialize(),
                        success: function(response) {
                            // Hide loader
                            if (response.nextPageUrl) {
                                $('#loadMoreBtn').show();
                            } else {
                                $('#loadMoreBtn').hide();
                            }
                            $('#loader').hide();
                            $('#airport_id').val(response.airportId);
                            $('#airline_ids').val(response.airline_ids);
                            $('#from_date').val(response.fromDate);
                            $('#to_date').val(response.toDate);
                            $('#time_zone').val(response.time_zone);
                            $('#loadMoreBtn').data('next-page', response.nextPageUrl);
                            if (response.html) {
                                $('#reportResult').html(response.html);

                                $('.multiselect').multiselect({
                                    columns: 1,
                                    texts: {
                                        placeholder: 'Select',
                                        search: 'Search'
                                    },
                                    search: true,
                                    selectAll: true
                                });
                            }
                        },
                        error: function(xhr) {
                            // Hide loader
                            $('#loader').hide();

                            if (xhr.status === 422) {
                                // Validation error
                                let errors = JSON.parse(xhr.responseText).errors;
                                let errorMessage = '';
                                for (let key in errors) {
                                    errorMessage += errors[key].join('<br>');
                                }
                                // Show validation errors
                                $('#reportResult').html('<div class="alert alert-danger">' +
                                    errorMessage + '</div>');
                            } else if (xhr.status === 404) {
                                // Show message if no records found
                                $('#reportResult').html('<p>No records found.</p>');
                            } else {
                                console.log(xhr.responseText);
                                alert('An error occurred. Please try again.');
                            }
                        }

                    });
                });
            });


            $(document).ready(function() {
                // Initially hide the button if no next page is provided
                let nextPageUrl = $('#loadMoreBtn').data('next-page');
                if (!nextPageUrl) {
                    $('#loadMoreBtn').hide(); // Hide the button if no next page is available
                } else {
                    $('#loadMoreBtn').show();
                }
                let currentPage = 1;
                // Handle the Load More button click
                $(document).on('click', '#loadMoreBtn', function() {
                    currentPage++;
                    let nextPageUrl = $(this).data('next-page');

                    if (nextPageUrl) {
                        $.ajax({
                            url: nextPageUrl,
                            method: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                airport_id: $('#airport_id').val(), // Preserving validated airport_id
                                airline_ids: $('#airline_ids').val().split(
                                    ','), // Preserving validated airline_ids
                                from_date: $('#from_date').val(), // Can be omitted on page > 1
                                to_date: $('#to_date').val(), // Can be omitted on page > 1
                                time_zone: $('#time_zone').val(),
                                page: currentPage // Sending page for pagination
                            },
                            beforeSend: function() {
                                $('#loadMoreBtn').text('Loading...').attr('disabled',
                                    true); // Disable button during loading
                            },
                            success: function(response) {
                                // Append the new flights data to the existing flight container
                                $('#flight-container').append(response.html);
                                initializeMultiSelect();
                                // Update the next page URL or hide the button if no more data
                                if (response.nextPageUrl) {
                                    $('#loadMoreBtn').data('next-page', response.nextPageUrl);
                                    $('#loadMoreBtn').text('Load More').attr('disabled',
                                        false); // Re-enable the button
                                } else {
                                    $('#loadMoreBtn').hide(); // No more data, hide the button
                                }

                            },
                            error: function() {
                                // alert('Something went wrong! Please try again.');
                                $('#loadMoreBtn').text('Load More').attr('disabled',
                                    false); // Re-enable the button on error
                            }
                        });
                    }
                });
            });
            document.getElementById('loadFlightsBtn').addEventListener('click', function() {
                // Get the selected value from the dropdown
                var selectedValue = document.getElementById('flightSelect').value;

                // Check if a value is selected
                if (selectedValue) {
                    // Redirect to the URL with the selected key
                    window.location.href = "staff-roster?key=" + selectedValue;
                } else {
                    alert('Please select a flight first.');
                }
            });
            $(document).ready(function() {
                $('#publishBtn').on('click', function() {
                    var selectedOption = $('#flightSelect').val();

                    if (selectedOption) {
                        $.ajax({
                            url: '{{ route('admin.updateStatus') }}', // The route to your controller method
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}', // Laravel CSRF token
                                key: selectedOption // The encrypted ID from the selected option
                            },
                            success: function(response) {

                                setTimeout(function() {
                                    window.location.href =
                                        '{{ url('staff-roster') }}';
                                }, 3000);
                            },
                            error: function(xhr) {
                                // Handle error
                                alert('An error occurred: ' + xhr.responseText);
                            }
                        });
                    } else {
                        alert('Please select an option.');
                    }
                });

            });
            $('.datepicker').datetimepicker({
                format: 'Y-m-d',
                timepicker: false
            });

            $(".datetimepicker").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
            });

            document.addEventListener('livewire:load', () => {
                Livewire.on('success', (message) => {
                    toastr.success(message);
                });
                Livewire.on('error', (message) => {
                    toastr.error(message);
                });
                Livewire.on('swal', (message, icon, confirmButtonText) => {
                    if (typeof icon === 'undefined') {
                        icon = 'success';
                    }
                    if (typeof confirmButtonText === 'undefined') {
                        confirmButtonText = 'Ok, got it!';
                    }
                    Swal.fire({
                        text: message,
                        icon: icon,
                        buttonsStyling: false,
                        confirmButtonText: confirmButtonText,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                });
            });
        </script>

        <script>
            $(document).ready(function() {

                var conditionsTable = $('#conditionsTable').DataTable({
                    ajax: {
                        url: '{{ route('hr.conditions.data') }}', // Route for loading conditions data
                        type: 'GET',
                        dataSrc: 'data' // DataTables expects the key 'data' for the array of items
                    },
                    processing: true,
                    searching: true,
                    paging: true,
                    fixedHeader: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    order: [
                        [1, 'asc']
                    ],
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Condition",
                            filename: 'Condition_' + new Date().toISOString()
                                .slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Condition"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Condition",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10,
                                    10
                                ]; // Reduce margins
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
                    columns: [{
                            data: null,
                            title: 'No',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            },
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            title: 'Name',
                            class: 'text-start'
                        },
                        {
                            data: 'abbr',
                            title: 'Abbr',
                            class: 'text-start'
                        },
                        {
                            data: null,
                            class: 'text-end',
                            title: 'Actions',
                            render: function(data, type, row) {
                                let buttons = [];

                                // Edit button
                                @can('Condition Edit')
                                    buttons.push(`<button class="editBtn editBtnCondition w-45px"
            data-id="${row.id}" data-name="${row.name}" data-abbr="${row.abbr}">Edit</button>`);
                                @endcan

                                // Delete button
                                @can('Condition Delete')
                                    buttons.push(`<button class="deleteBtn conditiondlt w-45px"
            data-id="${row.id}" data-name="${row.name}">Delete</button>`);
                                @endcan

                                // Apply rounded classes dynamically
                                if (buttons.length === 1) {
                                    buttons[0] = buttons[0].replace('w-45px', 'w-45px rounded');
                                } else if (buttons.length === 2) {
                                    buttons[0] = buttons[0].replace('w-45px', 'w-45px rounded-start');
                                    buttons[1] = buttons[1].replace('w-45px', 'w-45px rounded-end');
                                }

                                return `<div class="btn-group btn-group-sm" role="group">${buttons.join('')}</div>`;
                            }
                        }

                    ],
                    drawCallback: function(settings) {
                        // Force renumbering after every draw (sorting, pagination, etc.)
                        var api = this.api();
                        api.column(0, {
                            page: 'current'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    },
                });
                // Export to CSV
                $('.exportCsv2').on('click', function() {
                    conditionsTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel2').on('click', function() {
                    conditionsTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf2').on('click', function() {
                    conditionsTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard2').on('click', function() {
                    conditionsTable.button('.buttons-copy').trigger();
                });


                $('#submitCondition').on('click', function(e) {
                    e.preventDefault();

                    var conditionId = $('#condition_id').val();
                    var url = conditionId ? "{{ route('hr.condition.update', '') }}/" + conditionId :
                        "{{ route('hr.condition.store') }}";
                    var type = conditionId ? 'PUT' : 'POST';

                    // Get form data
                    var formData = {
                        '_token': $('input[name="_token"]').val(),
                        'condition_name': $('#condition_name').val(),
                        'condition_abbr': $('#condition_abbr').val(),
                    };

                    // AJAX request to submit form data
                    $.ajax({
                        url: url,
                        type: type,
                        data: formData,
                        success: function(response) {
                            var newConditionId = response.id;
                            var newConditionName = response.name;
                            $('#CreateCondition').modal('hide');
                            $('#flash-message-container').html(response.flasher);
                            $('#conditionForm')[0].reset();
                            $('#condition_id').val('');
                            var select = $('select[name="condition_id[]"]');
                            select.find('option[value="' + newConditionId + '"]').remove();
                            select.append('<option value="' +
                                newConditionId + '">' + newConditionName + '</option>');
                            conditionsTable.ajax.reload();
                        },
                        error: function(xhr, status, error) {
                            // Handle error
                            toastr.error('An error occurred while saving the condition.');
                        }
                    });
                });



                // Handle edit button click
                $(document).on('click', '.editBtnCondition', function() {
                    var conditionId = $(this).data('id');
                    var conditionName = $(this).data('name');
                    var conditionAbbr = $(this).data('abbr');
                    // Populate modal with existing data
                    $('#condition_id').val(conditionId);
                    $('#condition_name').val(conditionName);
                    $('#condition_abbr').val(conditionAbbr);

                    // Change modal title
                    $('.conditionname').text('Edit Condition');

                    // Show the modal
                    $('#CreateCondition').modal('show');
                });

                // Handle edit button click
                $(document).on('click', '.conditiondlt', function() {
                    var conditionId = $(this).data('id');
                    console.log(conditionId)
                    if (confirm('Are you sure you want to delete this item?')) {
                        $.ajax({
                            url: '/conditions-delete/' + conditionId,
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            success: function(response) {
                                if (response.status) {
                                    $('#flash-message-container').html(response.flasher);
                                    $('#conditionsTable').DataTable().ajax.reload();
                                } else {
                                    toastr.error(response.message || 'Something went wrong.');
                                }
                            },
                            error: function(xhr) {
                                toastr.error('Error while deleting.');
                            }
                        });
                    }
                    // Populate modal with existing data
                    // $('#condition_id').val(conditionId);
                    // $('#condition_name').val(conditionName);

                    // // Change modal title
                    // $('#modalTitle').text('Edit Condition');

                    // // Show the modal
                    // $('#CreateCondition').modal('show');
                });
                // // Handle add button click
                // $('.addBtn').on('click', function() {
                //     // Reset modal for adding a new condition
                //     $('#conditionForm')[0].reset();
                //     $('#condition_id').val(''); // Clear the condition_id field

                //     // Change modal title
                //     $('#modalTitle').text('Add New Condition');

                //     // Show the modal
                //     $('#CreateCondition').modal('show');
                // });
            });
            document.getElementById("airlineTabList").style.display = "none";
        </script>
    @endpush
</x-default-layout>
