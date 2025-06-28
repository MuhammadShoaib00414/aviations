<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .input-group {
            position: relative;
        }

        #name-error {
            position: absolute;
            top: 100%;
            left: 0;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .blueBtn {
            background-color: rgb(13, 100, 214);
            color: white;
            border: none;
            -webkit-appearance: button;
            padding: 0.25rem 0.25rem 0.1rem 0.25rem;
            font-size: 0.75rem;
        }
        .select2-container .select2-selection--single .select2-selection__rendered {
            margin-top: 2px !important;
            padding-left: 3px !important;
        }

        .ms-options-wrap {
            display: flex;
            justify-content: center
        }

        .airline-option span {
            display: inline-block;
        }

        .airline-option span.airline-option-iata {
            width: 20px;
        }

        .airline-option span.airline-option-icao {
            width: 27px;
        }
    </style>
    @section('title')
        Aircraft Registration
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Aircraft Registration</a></li>
            </ul>


        </div>
    </div>


    <div class="row mt-2">
        {{--            <div class="col searchCol ps-5">--}}
        {{--                <div class="d-flex align-items-center position-relative my-1">--}}
        {{--                    <label>Search: <input type="text" data-kt-docs-table-filter="search" id="aircraftSearch"--}}
        {{--                            name="datatables-search" class="input rounded py-2 w-200px ps-4 h-35px"--}}
        {{--                            style="border-radius: 8px !important;">--}}
        {{--                    </label>--}}
        {{--                </div>--}}
        {{--            </div>--}}

        <div class="col-lg-12 col-sm-6 mt-1 m-t-1">

            <div class="d-flex justify-content-end exportBtns">
                @can('Aircraft Registration Delete')
                    <button type="button" class="submitButton mt-0 submitButton-red me-3 bulk-delete-btn w-95px">
                        Delete
                    </button>
                @endcan

                @can('Bulk Change')
                    <button type="button" class="submitButton mt-0 submitButton-orange me-4 w-95px"
                            id="bulk-change-btn">
                        Bulk Change
                    </button>
                @endcan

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
                        <button class="menu-link px-3 tableExportBtns 1copyToClipboard">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns 1exportExcel">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns 1exportCsv">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns 1exportPdf">Export to PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="data-table table-responsive  ">
        {{-- <div class="scroll-buttons">
                    <button type="button" class="btn btn-primary btn-sm w-95px" id="scrollLeft">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" class="btn btn-primary btn-sm w-95px" id="scrollRight">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div> --}}
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
               id="kt_table_aircraft_registration">
            <thead class="text-center h-20px">
            <tr>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap"><input type="checkbox"
                                                                                 id="selectAll"> Sel</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">AC Reg</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MVT</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">HEX Code</th>
                <th colspan="4" class="px-5 align-middle" nowrap="nowrap">Type</th>
                <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Airline</th>
                <th colspan="4" class="px-5 align-middle" nowrap="nowrap">Configuration</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Flexi Config</th>
                <th rowspan="2" class="text-center align-middle px-5 text-nowrap">Body Type</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Engine</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Delivered</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MSN</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Line Number</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">First Flight</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Status</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Email Forwarding</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>


            </tr>
            <tr>
                <th nowrap="nowrap" class="px-5 pt-1">Name</th>
                <th nowrap="nowrap" class="px-5">IATA</th>
                <th nowrap="nowrap" class="px-5">ICAO</th>
                <th nowrap="nowrap" class="px-5">Subfleet</th>
                <th nowrap="nowrap" class="px-5">Name</th>
                <th nowrap="nowrap" class="px-5">IATA</th>
                <th nowrap="nowrap" class="px-5">ICAO</th>
                <th nowrap="nowrap" class="px-5">F</th>
                <th nowrap="nowrap" class="px-5">C</th>
                <th nowrap="nowrap" class="px-5">W</th>
                <th nowrap="nowrap" class="px-5">Y</th>
            </tr>
            </thead>

        </table>
    </div>


    <div class="modal fade" id="quickeditaircraft" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh" >
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Bulk Change
                        </h5>
                        <button type="button" class="close w-30px rounded-circle closebulk deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body" id="bulkChanges">
                    <form id="bulkchangeForm">
                        <div class="row">
                            <input type="hidden" id="QeditAcreg">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Airline</label>
                                <div class="input-group ms-6">
                                    <select class="input rounded h-25px" id="airlineID" data-allow-clear="true"
                                            data-placeholder="Select airline">
                                        <option value=""></option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                                    data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                                {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-8">
                                <label class="w-150px">Type</label>
                                <div class="input-group ms-6" id="type">
                                    <select id="aircraftType" data-control="select2" class="input rounded">
                                        <option value="" selected disabled>Select Type</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-8">
                                <label class="w-150px">Owner Operator</label>
                                <div class="input-group ms-6">
                                    <select class="input rounded" id="owner_operator_ID"
                                            data-control="select2" data-placeholder="Select Owner Operator">
                                        <option value=""></option>
                                        @foreach ($other_operators as $airline)
                                            <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                                    data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                                {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-8">
                                <label class="w-150px">Body Type</label>
                                <div class="input-group ms-6">
                                    <select class="input rounded" id="body_type" data-control="select2"
                                            data-placeholder="Select Body Type">
                                        <option value=""></option>
                                        <option value="narrow body">Narrow Body</option>
                                        <option value="wide body">Wide Body</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-8">
                                <label class="w-150px"><b>Default Configuration</b></label>
                            </div>
                            <div class="col-sm-12 d-flex mt-8">
                                <label class="w-150px" for="fInput">F</label>
                                <div class="input-group">
                                    <input type="number" class="rounded input w-85px me-2" id="fInput">
                                </div>
                                <label class="w-150px" for="cInput">C</label>
                                <div class="input-group">
                                    <input type="number" class="rounded input w-85px me-2" id="cInput">
                                </div>
                                <label class="w-150px" for="wInput">W</label>
                                <div class="input-group">
                                    <input type="number" class="rounded input w-85px me-2" id="wInput">
                                </div>
                                <label class="w-150px" for="yInput">Y</label>
                                <div class="input-group">
                                    <input type="number" class="rounded input w-85px" id="yInput">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-8">
                                <label class=" w-125px">Flexi Config
                                </label>
                                <div class="form-check form-switch ms-4">
                                    <input class="form-check-input " id="f_flexi_config" type="checkbox"
                                           role="switch" id="flexSwitchCheckDefault">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer py-4">
                    <div class=" d-flex ">
                        <button
                            class="bulk_save  submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                            Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#airlineID').select2({
                    dropdownParent: $('#bulkChanges'),
                    dropdownAutoWidth: true,
                    templateResult: formatOption,
                    templateSelection: formatSelection
                });


                function formatOption(option) {
                    if (!option.id) return option.text;
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return $(
                        `<div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
                    );
                }

                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return `${iata} | ${icao} | ${name}`;
                }
            });
            $(document).ready(function() {

                $('#addNewaircraftreg').on('hide.bs.modal', function() {
                    $("#aircraftRegForm")[0].reset();
                    $('#airline_id').val(null).trigger('change');
                    $('#aircraft_type').html('<option value="" selected disabled>Select Type</option>').trigger(
                        'change');
                });

                $('#quickeditaircraft').on('hide.bs.modal', function() {
                    $("#bulkchangeForm")[0].reset();
                    $('#airlineID').val(null).trigger('change');
                    $('#aircraftType').html('<option value="" selected disabled>Select Type</option>').trigger(
                        'change');
                });

                $('#selectAll').off('change').on('change', function() {
                    const isChecked = $(this).prop('checked');
                    $('.row-select').prop('checked', isChecked);
                });



                var AT_REGtable = $('#kt_table_aircraft_registration').DataTable({

                    "ajax": "{{ route('admin.aircraft_reg_data', $aircraftType->id) }}",
                    processing: true,
                    // serverSide: false,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Aircraft-Registration",
                        filename: 'Aircraft-Registration_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Aircraft-Registration"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Aircraft-Registration",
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
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 3,
                    },
                    "columns": [{
                        "data": null,
                        "orderable": false,
                        "searchable": false,
                        "class": "text-center",
                        "render": function(data, type, row) {
                            return '<input type="checkbox" class="row-select" data-id="' + row.id +
                                '">';
                        }
                    },

                        {
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false,
                            class: 'fw-bold'
                        },
                        {
                            "data": "name",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "mvt_name",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "hex_code",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": 'aircraft_name',
                            "class": "text-start",
                        },
                        {
                            data: 'iata'
                        },
                        {
                            data: 'icao'
                        },
                        {
                            "data": "type_subfleet",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },

                        {
                            "data": "airline_name",
                            "class": "text-nowrap px-5 align-middle",
                            "render": function(data, type, row) {
                                return '<a target="_blank" href="' +
                                    '{{ url('/admin/airlines/list') }}/' + row.airline_id + '">' +
                                    data + '</a>';
                            }
                        },
                        {
                            "data": "airline_iata",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return '<a target="_blank" href="' +
                                    '{{ url('/admin/airlines/list') }}/' + row.airline_id + '">' +
                                    data + '</a>';
                            }
                        },
                        {
                            "data": "airline_icao",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return '<a target="_blank" href="' +
                                    '{{ url('/admin/airlines/list') }}/' + row.airline_id + '">' +
                                    data + '</a>';
                            }
                        },

                        {
                            "data": "config_a",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "config_c",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "config_w",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "config_y",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },

                        {
                            data: "flexi_config",
                            class: "text-nowrap px-5",
                            render: function (data, type, row) {
                                var status = data === 1 ? 'Yes' : 'No';
                                var badgeClass = data === 1 ? 'badge-light-success' : 'badge-light-danger';

                                return '<span class="flexiConfigEdit  badge ' + badgeClass + ' editable-flexi" data-id="' + row.id + '" data-value="' + data + '">' + status + '</span>';
                            }
                        },
                        {
                            data: "body_type",
                        },
                        {
                            "data": "engine_name",
                            class: "text-nowrap px-5",
                            render: function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "delivery_date",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "msn",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "line_number",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "first_flight",
                            "class": "text-nowrap px-5",
                            "render": function(data, type, row) {
                                return data ? data : "-";
                            }
                        },
                        {
                            "data": "airframe_status",
                            class: 'text-nowrap px-5',
                            render: function (data, type, row) {
                                var statusText = (data === 1) ? 'Active' : 'Inactive';
                                var badgeClass = (data === 1) ? 'badge-light-success' : 'badge-light-danger';

                                return '<span class="badge ' + badgeClass + ' airframeStatusEdit" ' +
                                    'data-id="' + row.id + '" data-value="' + data + '" ' +
                                    'style="cursor:pointer;">' + statusText + '</span>';
                            }
                        },
                        {
                            "data": "stop_emails",
                            "render": function(data, type, row) {
                                if (data === null || data === 0) {
                                    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px" viewBox="0 0 16 16">' +
                                        '<path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path>' +
                                        '</svg>';
                                } else {
                                    return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg text-success w-15px h-16px" viewBox="0 0 16 16">' +
                                        '<path d="M6.61 11.22a.75.75 0 0 0 1.08 0l5.5-5.5a.75.75 0 0 0-1.06-1.06L7.5 9.44 5.97 7.91a.75.75 0 0 0-1.06 1.06l2.5 2.5z"></path>' +
                                        '</svg>';
                                }
                            }
                        },
                        {
                            "data": null,
                            "class": "text-nowrap px-5",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                var editBtnId = 'editBtn_' + row.id;
                                var deleteBtnId = 'deleteBtn_' + row.id;

                                var action = '';

                                var canEdit = @json(auth()->user()->can('Aircraft Registration Edit'));
                                var canDelete = @json(auth()->user()->can('Aircraft Registration Delete'));
                                var showFlight = @json(auth()->user()->can('Show Flight View'));
                                var view = @json(auth()->user()->can('Aircraft Registration View'));

                                if (showFlight) {
                                    action += '<a href="/admin/aircraft_registration/show-flight/' + row
                                            .id +
                                        '" ><button class="greenBtn rounded-start">Show Flight</button></a>';
                                }

                                if (canEdit) {
                                    action += '<button id="' + editBtnId +
                                        '" class="editBtn w-50px" onclick="editAircraftreg(' + row.id +
                                        ')">Edit</button>';
                                }

                                if (view) {
                                    action +=
                                        '<button type="button" class="blueBtn w-50px">View</button>';
                                }

                                if (canDelete) {
                                    action += '<button id="' + deleteBtnId +
                                        '" class="removeBtn delAircraftBtn rounded-end" data-id="' + row.id +
                                        '">Remove</button>';
                                }

                                return action;

                            }
                        }
                    ],

                    initComplete: function() {
                        const $tableWrapper = $('#kt_table_aircraft_registration').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    }
                });
                // Export to CSV
                $('.1exportCsv').on('click', function() {
                    AT_REGtable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.1exportExcel').on('click', function() {
                    AT_REGtable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.1exportPdf').on('click', function() {
                    AT_REGtable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.1copyToClipboard').on('click', function() {
                    AT_REGtable.button('.buttons-copy').trigger();
                });
                AT_REGtable.fixedHeader.adjust();
                $('#aircraftSearch').on('keyup', function() {

                    var searchText = $(this).val();

                    AT_REGtable.search(searchText).draw();
                });


                // Flex Config Change

                $(document).on('click', '.flexiConfigEdit', function() {
                    var currentValue = parseInt($(this).data('value'));
                    var recordId = $(this).data('id');
                    var newValue = currentValue === 1 ? 0 : 1;


                    $.ajax({
                        url: "{{ route('admin.update-flexi-config') }}",
                        type: 'POST',
                        data: {
                            id: recordId,
                            flexi_config: newValue,
                            _token: '{{ csrf_token() }}',
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#kt_table_aircraft_registration').DataTable().ajax
                                    .reload();
                                $('#flash-message-container').html(response.flasher);
                                $('#kt_table_other_operator').DataTable().ajax
                                    .reload();
                            } else {
                                alert("Failed to delete records.");
                            }
                        },
                        error: function(xhr) {
                            alert('Something went wrong!');
                        }
                    });
                });

                // Aircraft Reg Status Change

                $(document).on('click', '.airframeStatusEdit', function() {
                    var currentValue = parseInt($(this).data('value'));
                    var recordId = $(this).data('id');
                    var newValue = currentValue === 1 ? 0 : 1;


                    $.ajax({
                        url: "{{ route('admin.update-aircraftReg-status') }}",
                        type: 'POST',
                        data: {
                            id: recordId,
                            airframe_status: newValue,
                            _token: '{{ csrf_token() }}',
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#kt_table_aircraft_registration').DataTable().ajax
                                    .reload();
                                $('#flash-message-container').html(response.flasher);
                                $('#kt_table_other_operator').DataTable().ajax
                                    .reload();


                            } else {
                                alert("Failed to delete records.");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('Something went wrong!');
                        }
                    });
                });


                $('#bulk-change-btn').on('click', function() {
                    var selectedIds = [];
                    $('.row-select:checked').each(function() {
                        selectedIds.push($(this).data('id'));
                    });

                    if (selectedIds.length > 0) {
                        $('#quickeditaircraft').modal('show'); // Show the modal
                        // Optionally prefill or adjust modal contents based on selected IDs
                    } else {
                        alert('No rows selected for bulk change.');
                    }
                });

                // For Bulk Aircraft Delete
                $('.bulk-delete-btn').on('click', function() {
                    var selectedIds = [];
                    $('.row-select:checked').each(function() {
                        selectedIds.push($(this).data('id'));
                    });

                    if (selectedIds.length > 0) {
                        if (confirm('Are you sure you want to delete the selected records?')) {
                            $.ajax({
                                url: '/aircraft-bulk-delete',
                                type: "GET",
                                data: {
                                    ids: selectedIds // Send selected IDs
                                },
                                success: function(response) {
                                    if (response.success) {
                                        $('#kt_table_aircraft_registration').DataTable().ajax
                                            .reload();
                                        $('#flash-message-container').html(response.flasher);
                                    } else {
                                        alert("Failed to delete records.");
                                    }
                                },
                                error: function(xhr) {
                                    alert("An error occurred: " + xhr.responseText);
                                }
                            });
                        }
                    } else {
                        alert('No rows selected for deletion.');
                    }

                });



            });

            $('#airlineID').on('change', function() {
                var airlineId = $(this).val();
                if (airlineId) {
                    $.ajax({
                        url: '/airline/types/' + airlineId,
                        method: 'GET',
                        success: function(data) {
                            var $typeSelect = $('#aircraftType');
                            $typeSelect.empty(); // Clear previous options

                            $typeSelect.append();

                            $.each(data, function(index, type) {
                                $typeSelect.append('<option value="' + type.id + '">' + type.name +
                                    '</option>');
                            });
                        },
                        error: function(xhr) {
                            console.error('Failed to fetch aircraft types', xhr);
                        }
                    });
                } else {
                    $('#aircraftType').empty().append('<option selected disabled>Select Type</option>');
                }
            });

        </script>
    @endpush
</x-default-layout>
