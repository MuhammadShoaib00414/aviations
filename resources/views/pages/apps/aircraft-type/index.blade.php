<x-default-layout>
    @push('styles')
        <style>
            .scroll-buttons {
                position: fixed;
                bottom: 10px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 1000;
            }

            .select2-container .select2-selection--single .select2-selection__rendered {
                margin-top: 2px !important;
                padding-left: 3px !important;
            }

            .ms-options-wrap {
                display: flex;
                justify-content: center
            }

            .dataTables_scrollHead {
                background-color: #fff;
                position: sticky !important;
                top: 5.2rem;
                z-index: 89;
                left: 0;

            }
            .dataTables_scrollHead tr:first-child th:nth-of-type(2),
            .dataTables_scrollHead tr:nth-child(2) th:nth-of-type(1),
            .dataTables_scrollBody td:nth-child(2),
            .dataTables_scrollBody th:nth-child(2),
            .dataTables_scrollHead tr:nth-child(2) th:nth-of-type(2),
            .dataTables_scrollBody td:nth-of-type(3),
            .dataTables_scrollHead tr:nth-child(2) th:nth-of-type(3),
            .dataTables_scrollBody td:nth-of-type(4) {
                position: sticky;
                z-index: 1;
            }

            .dataTables_scrollBody tr:nth-child(even) td {
                background-color: inherit !important;
            }

            .dataTables_scrollBody tr:nth-child(odd) td {
                background-color: inherit !important;
            }
        </style>
    @endpush
    @section('title')
        Aircraft Type
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="{{ route('admin.aircraft-type.index') }}">Admin</a></li>
                <li><a href="{{ route('admin.aircraft-type.index') }}" class="secondStep">Aircraft Type</a></li>
            </ul>
        </div>
    </div>


    <div class="row mt-2">
        @can('Aircraft Type Create')
            <div class="add-button col-11 col-lg-4 text-md-start">

                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " id="addAircraftType">
                    <span class="rounded me-1 text-white pb-1 px-2 greenBtn"
                        style="padding-top: 0.15rem !important;">+</span>
                    Add Aircraft Type
                </button>
            </div>
        @endCan
        <div class="col-8 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end" fdprocessedid="8c0svi">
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


    <div class="data-table   ">
        <table class=" tableStandard table-bordered border-dark mt-0 align-middle airtable" id="aircraftTypeTable">
            <thead class="text-center">
                <tr>
                    <th rowspan="2" class="px-1 align-middle">Id</th>
{{--                    <th rowspan="1" class="px-5 align-middle" colspan="3">Aircraft Type</th>--}}
                    <th rowspan="1" class="px-5 align-middle" colspan="5">Aircraft Type</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="3">Airline</th>
{{--                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sub Fleet</th>--}}
                    {{--                    <th rowspan="2" class="px-5 align-middle" nowrap="2">Fleet Type</th> --}}
                    <th rowspan="1" class="px-5 align-middle" colspan="4">Default Configuration</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Requirements</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Requirements</th>
                    <th colspan="2" class="px-5 align-middle" nowrap="nowrap"> Configuration</th>
                    <th rowspan="1" class="px-5 align-middle" colspan="5">Specialization</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>
                </tr>
                <tr>
                    <th class="px-5 align-middle" nowrap="nowrap">Name</th>
                    <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                    <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Sub Fleet</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Count</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Airline</th>
                    <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                    <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                    <th class="px-5 align-middle" nowrap="nowrap">F</th>
                    <th class="px-5 align-middle" nowrap="nowrap">C</th>
                    <th class="px-5 align-middle" nowrap="nowrap">W</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Y</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Crew</th>
                    <th class="px-5 align-middle" nowrap="nowrap">passenger</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Speed</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Ceiling</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Range</th>
                    <th class="px-5 align-middle" nowrap="nowrap">MTOW</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Landing Weight</th>

                </tr>
            </thead>
        </table>
    </div>

    <!-- Add Modal Begin-->
    <div class="modal fade" id="addAircraftTypeModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="modalLable">Aircraft Type</span>
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="aircraftTypeForm">
                        <div class="row">
                            <div class="col-sm-12 d-flex mb-4">
                                <label class="w-200px" for="airline_id">Airline</label>
                                <div class="input-group">
                                    <select class="input rounded h-25px" id="airline_id" name="airline_id"
                                        data-allow-clear="true" data-placeholder="Select airline">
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

                            <div class="col-sm-12 d-flex mb-2">
                                <label class="w-200px" for="aircraft_type_master_id">Master Aircraft Type</label>
                                <div class="input-group">
                                    <select class="input rounded h-25px" data-control="select2"
                                        data-close-on-select="true" data-placeholder="Select Master Aircraft Type"
                                        data-allow-clear="true" id="aircraft_type_master_id"
                                        name="aircraft_type_master_id">
                                        <option value=""></option>
                                        @foreach ($master_aircraft_types as $master_aircraft_type)
                                            @php
                                                $name = $master_aircraft_type->name;
                                                /*if (strlen($name) > 2) {
                                                $name = substr($name, 0, 10) . '...';
                                            }*/
                                            @endphp
                                            <option value="{{ $master_aircraft_type->id }}"
                                                data-icao="{{ $master_aircraft_type->icao }}"
                                                data-iata="{{ $master_aircraft_type->iata }}"
                                                data-name="{{ $name }}">
                                                {{ $master_aircraft_type->icao }} |
                                                {{ empty($master_aircraft_type->iata) ? ' ' : $master_aircraft_type->iata }}
                                                | {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mb-4">
                                <label class="w-200px" for="sub_fleet_id">Sub Fleet</label>
                                <div class="input-group" style="width: 415px;">
                                    <select class="input rounded  h-25px" data-control="select2"
                                        data-close-on-select="true" data-placeholder="Select Sub Fleet"
                                        data-allow-clear="true" id="sub_fleet_id" name="sub_fleet_id">
                                        <option value=""></option>
                                    </select>
                                </div>

                                <div class="d-flex align-items-center">
                                    <a class="button ms-1" id="showSubFleet">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon ">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>

                            <div id="subFleetForm" style="display: none;">
                                <div class="col-sm-12 d-flex mb-4">
                                    <label class="w-200px" for="sub_fleet_name">Sub Fleet Name</label>
                                    <div class="input-group" style="width: 415px;">
                                        <input type="text" class="rounded input" id="sub_fleet_name"
                                            name="sub_fleet_name">
                                    </div>

                                    <div class="d-flex align-items-center">
                                        <button type="button" id="saveSubFleet" style="margin-left: 2px;"
                                            class="rounded text-white py-1 px-2 greenBtn"><i class="fas fa-save"
                                                style="color: white;"></i></button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-0">
                                <label class="w-200px" for="nameInput">Name</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="nameInput">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px" for="iataInput">IATA</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="iataInput" maxlength="3"
                                        pattern="[A-Za-z0-9]{3}" title="IATA code must be 3 alphanumeric characters">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px" for="icaoInput">ICAO</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="icaoInput" maxlength="4"
                                        pattern="[A-Za-z0-9]{4}" title="ICAO code must be 4 alphanumeric characters">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px"><b>Default Configuration</b></label>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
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
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">FCM Requirements</label>
                                <div class="input-group d-flex">
                                    <input type="number" class="rounded w-150px input" id="fcmMinInput"
                                        placeholder="minimum">
                                    <input type="number" class="rounded w-150px ms-4 input" id="fcmPolicyInput"
                                        placeholder="policy">
                                </div>
                            </div>
                            <input type="hidden" id="editAircraftTypeId">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-200px">CCM Requirements</label>
                                <div class="input-group d-flex">
                                    <input type="number" class="rounded w-150px input" id="ccmMinInput"
                                        placeholder="minimum">
                                    <input type="number" class="rounded w-150px ms-4 input" id="ccmPolicyInput"
                                        placeholder="policy">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px"><b>Configuration</b></label>
                            </div>
                            <div class="col-sm-6 d-flex mt-4">
                                <label class="w-200px" for=" ">Crew</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="crew" maxlength="4"
                                        pattern=" ">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-4">
                                <label class="w-200px" for=" ">Passengers</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="passenger" maxlength="4"
                                        pattern="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px"><b>Specialization</b></label>
                            </div>
                            <div class="col-sm-6 d-flex mt-4">
                                <label class="w-200px" for=" ">Speed</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="speed" maxlength="4"
                                        pattern=" ">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-4">
                                <label class="w-200px" for=" ">Ceiling</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="ceiling" maxlength="4"
                                        pattern="">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-4">
                                <label class="w-200px" for=" ">Range</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="range" maxlength="4"
                                        pattern="">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-4">
                                <label class="w-200px" for=" ">MTOW</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="mtow" maxlength="4"
                                        pattern="">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-4">
                                <label class="w-200px" for=" ">Landing Weight</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="landing_weight" maxlength="4"
                                        pattern="">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer pt-0">
                    <div class="d-flex">
                        <button class="submitButton submitButton-green w-100px" id="actionBtn"
                            onclick="Aircrafttype_save()">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Modal End-->

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#airline_id').select2({
                    dropdownParent: $('#addAircraftTypeModal'),
                    dropdownAutoWidth: true,
                    placeholder: 'Select airline',
                    allowClear: true,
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
                    if (!option.id) return option.text;
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return `${iata} | ${icao} | ${name}`;
                }

            });
            $(document).ready(function() {
                $('#aircraft_type_master_id').select2({
                    dropdownParent: $('#addAircraftTypeModal'),
                    dropdownAutoWidth: true,
                    templateResult: formatAircraftOption, // Customize option appearance
                    templateSelection: formatAircraftSelection // Customize selected item
                });

                // Format options with minimized spacing
                function formatAircraftOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const icao = $(option.element).data('icao');
                    const iata = $(option.element).data('iata');
                    const name = $(option.element).data('name');

                    return $(
                        `<div style="display: grid; grid-template-columns: 40px 5px 30px 5px 2fr; gap: 3px;">
                <span>${icao}</span>
                <span>|</span>
                <span>${iata}</span>
                <span>|</span>
                <span>${name}</span>
            </div>`
                    );
                }

                // Format the selected option
                function formatAircraftSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const icao = $(option.element).data('icao');
                    const iata = $(option.element).data('iata');
                    const name = $(option.element).data('name');

                    return `${icao} | ${iata} | ${name}`;
                }
            });

            $(document).ready(function() {
                $('#addAircraftTypeModal').on('hide.bs.modal', function() {
                    $("#aircraftTypeForm")[0].reset();
                    $("#airline_id").val(null).trigger('change');
                    $("#aircraft_type_master_id").val(null).trigger('change');
                    $("#sub_fleet_id").val(null).trigger('change');
                });

                // 'use strict';

                var canEdit = @json($canEdit);
                var canDelete = @json($canDelete);
                let rowCount = 1;

                var ATtable = $('#aircraftTypeTable').DataTable({
                    "ajax": "{{ route('admin.aircraft-type.index') }}",
                    processing: true,
                    serverSide: false,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Aircraft-Type",
                            filename: 'Aircraft-Type_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Aircraft-Type"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Aircraft-Type",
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
                    // fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 2
                    },
                    // fixedHeader: {
                    //     header: true,
                    // },
                    scrollX: true,
                    autoWidth: true,
                    scrollCollapse: true,

                    "columns": [{
                            data: null,
                            name: 'serial',
                            orderable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        }, {
                            "data": "name",
                            "class": "text-nowrap text-start",
                            "orderable": true,
                        },
                        {
                            "data": "iata_name",
                            "orderable": true,
                        },
                        {
                            "data": "icao",
                            "orderable": true,
                        },
                        {
                            "data": "sub_fleet",
                            "class": "text-nowrap text-start"
                        },
                        {
                            data: 'count'
                        },
                        {
                            "data": "airline",
                            "class": "text-nowrap text-start",
                            "orderable": true,
                        },
                        {
                            "data": "airline_iata",
                            "orderable": true,
                        },
                        {
                            "data": "airline_icao",
                            "orderable": true,
                        },
                        // {
                        //     "data": "sub_fleet",
                        //     "class": "text-nowrap text-start"
                        // },

                        {
                            "data": "config_a"
                        },
                        {
                            "data": "config_c"
                        },
                        {
                            "data": "config_w"
                        },
                        {
                            "data": "config_y"
                        },
                        {
                            "data": "min_ccm"
                        },
                        {
                            "data": "policy_ccm"
                        },
                        {
                            "data": "min_fcm"
                        },
                        {
                            "data": "policy_fcm"
                        },
                        {
                            "data": "crew"
                        },
                        {
                            "data": "passenger"
                        },
                        {
                            "data": "speed"
                        },
                        {
                            "data": "ceiling"
                        },
                        {
                            "data": "range"
                        },
                        {
                            "data": "mtow"
                        },
                        {
                            "data": "landing_weight"
                        },
                        {
                            "data": null,
                            "class": "text-nowrap",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                var buttons = '';
                                if (canEdit) {
                                    buttons += '<button id="editBtn_' + row.id +
                                        '" class="w-45px rounded-start editBtn" onclick="editAircraftType(' +
                                        row.id + ')">Edit</button>';
                                }
                                if (canDelete) {
                                    buttons += '<button id="deleteBtn_' + row.id +
                                        '" class="w-45px rounded-end deleteBtn" data-id="' + row.id +
                                        '">Delete</button>';
                                }
                                return buttons || '-'; // Return '-' if no buttons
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
                    initComplete: function() {
                        const $tableWrapper = $('#aircraftTypeTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                    .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);                        $(window).trigger('resize');
                        this.api().columns.adjust();
                    }
                });
                // Export to CSV
                $('.exportCsv').on('click', function() {
                    ATtable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    ATtable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    ATtable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    ATtable.button('.buttons-copy').trigger();
                });

                // ATtable.fixedHeader.adjust();

                // $(window).on('resize', function() {
                //     ATtable.columns.adjust();
                //     ATtable.fixedHeader.adjust();
                // });
                // $(window).on('scroll', function() {
                //     if (ATtable) {
                //          ATtable.fixedHeader.adjust();

                //         if (ATtable.fixedColumns) {
                //             ATtable.columns.adjust();  // This is the correct way to adjust columns
                //         }
                //     }
                // });
                // $('[data-kt-docs-table-filter="search"]').on('keyup', function() {
                //     var searchText = $(this).val();
                //     ATtable.search(searchText).draw();
                // });

                $('#aircraftTypeTable').on('click', '[id^="deleteBtn_"]', function() {
                    if (confirm('Are you sure you want to delete this Aircraft type?')) {
                        var id = $(this).attr('data-id');
                        $.ajax({
                            url: '/aircraft-type/delete/' + id,
                            type: 'POST',
                            data: {
                                '_method': 'DELETE'
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    $('#aircraftTypeTable').DataTable().ajax.reload();
                                }else{
                                    alert('could not delete aircraft type');
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Error deleting Aircraft type', error);
                                toastr.error("Failed to delete Aircraft type.");
                            }
                        });
                    }
                });

                $(document).on('click', '#addAircraftType', function(e) {
                    $("#modalLable").text("Add Aircraft Type");
                    $("#actionBtn").text("Save");
                    $("#addAircraftTypeModal").modal('show');
                });

                $(document).on("change", "#airline_id", function() {
                    var edit_id = $('#editAircraftTypeId').val() ?? "";
                    var airline_id = $(this).val() ?? "";
                    if (airline_id != "") {
                        $.ajax({
                            url: "{{ route('admin.airlineSubFleets') }}",
                            method: 'GET',
                            data: {
                                airline_id: airline_id,
                                edit_id: edit_id,
                            },
                            success: function(response) {
                                var sub_fleet_id = $('#sub_fleet_id');
                                sub_fleet_id.empty();
                                sub_fleet_id.append(response)
                            },
                            error: function(xhr, status, error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to fetching master aircraft type'
                                });
                            }
                        });
                    }
                });

                $(document).on('click', '#showSubFleet', function() {
                    var airline_id = $("#airline_id").val() ?? "";
                    if (airline_id == "") {
                        toastr.error("Error", "Please select airline first.");
                    } else {
                        $("#subFleetForm").slideToggle(500);
                    }
                })

                $(document).on('click', '#saveSubFleet', function() {
                    var airline_id = $("#airline_id").val() ?? "";
                    var sub_fleet_name = $("#sub_fleet_name").val() ?? "";
                    if (sub_fleet_name == "") {
                        toastr.error("Error", "Sub fleet name is required.");
                    } else {
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: "{{ route('admin.subFleetSave') }}",
                            method: 'POST',
                            data: {
                                "airline_id": airline_id,
                                "sub_fleet_name": sub_fleet_name
                            },
                            success: function(response) {
                                var sub_fleet_id = $('#sub_fleet_id');
                                sub_fleet_id.empty();
                                sub_fleet_id.append(response)
                                $("#subFleetForm").slideToggle(500);
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Sub fleet add successfully',
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                            },
                            error: function(xhr, status, error) {

                            }
                        });
                    }
                });

                $(document).on('change', "#aircraft_type_master_id", function() {
                    var edit_id = $('#editAircraftTypeId').val() ?? "";
                    var aircraft_type_master_id = $(this).val() ?? "";
                    if (edit_id == "" && aircraft_type_master_id != "") {
                        $.ajax({
                            url: "{{ route('admin.masterAircraftTypeDetails') }}",
                            method: 'GET',
                            data: {
                                aircraft_type_master_id: aircraft_type_master_id,
                            },
                            success: function(response) {
                                $("#nameInput").val(response.name);
                                $("#iataInput").val(response.iata);
                                $("#icaoInput").val(response.icao);
                                $("#fInput").val(response.config_a);
                                $("#cInput").val(response.config_c);
                                $("#wInput").val(response.config_w);
                                $("#yInput").val(response.config_y);
                                $("#ccmMinInput").val(response.min_ccm);
                                $("#ccmPolicyInput").val(response.policy_ccm);
                                $("#fcmMinInput").val(response.min_fcm);
                                $("#fcmPolicyInput").val(response.policy_fcm);
                            },
                            error: function(xhr, status, error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to fetching master aircraft type'
                                });
                            }
                        });
                    }
                });
            });

            function editAircraftType(id) {
                $.ajax({
                    url: '/aircraft-type/edit/' + id,
                    type: 'GET',
                    success: function(response) {
                        $('#editAircraftTypeId').val(response.id);
                        $("#airline_id").val(response.airline_id).trigger('change');
                        $("#aircraft_type_master_id").val(response.aircraft_type_master_id).trigger('change');
                        $("#sub_fleet_id").val(response.sub_fleet_id).trigger('change');
                        $('#nameInput').val(response.name);
                        $('#iataInput').val(response.iata_name);
                        $('#icaoInput').val(response.icao);
                        $('#fInput').val(response.config_a);
                        $('#cInput').val(response.config_c);
                        $('#wInput').val(response.config_w);
                        $('#yInput').val(response.config_y);
                        $('#fcmMinInput').val(response.min_fcm);
                        $('#fcmPolicyInput').val(response.policy_fcm);
                        $('#ccmMinInput').val(response.min_ccm);
                        $('#ccmPolicyInput').val(response.policy_ccm);
                        $('#crew').val(response.crew);
                        $('#passenger').val(response.passenger);
                        $('#speed').val(response.speed);
                        $('#ceiling').val(response.ceiling);
                        $('#range').val(response.range);
                        $('#mtow').val(response.mtow);
                        $('#landing_weight').val(response.landing_weight);
                        $("#modalLable").text("Edit Aircraft Type")
                        $("#actionBtn").text("Save Changes");

                        $('#addAircraftTypeModal').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching aircraft type:', error);
                    }
                });
            }

            function Aircrafttype_save() {
                const id = document.getElementById('editAircraftTypeId').value;
                const airline_id = document.getElementById('airline_id').value;
                const aircraft_type_master_id = document.getElementById('aircraft_type_master_id').value;
                const sub_fleet_id = document.getElementById('sub_fleet_id').value;
                const sub_fleet_name = document.getElementById('sub_fleet_name').value;
                const name = document.getElementById('nameInput').value;
                const iata = document.getElementById('iataInput').value;
                const icao = document.getElementById('icaoInput').value;
                const f = document.getElementById('fInput').value;
                const c = document.getElementById('cInput').value;
                const w = document.getElementById('wInput').value;
                const y = document.getElementById('yInput').value;
                const fcmMin = document.getElementById('fcmMinInput').value;
                const fcmPolicy = document.getElementById('fcmPolicyInput').value;
                const ccmMin = document.getElementById('ccmMinInput').value;
                const ccmPolicy = document.getElementById('ccmPolicyInput').value;
                const crew = document.getElementById('crew').value;
                const passenger = document.getElementById('passenger').value;
                const speed = document.getElementById('speed').value;
                const ceiling = document.getElementById('ceiling').value;
                const range = document.getElementById('range').value;
                const mtow = document.getElementById('mtow').value;
                const landing_weight = document.getElementById('landing_weight').value;

                const payload = {
                    id: id,
                    airline_id: airline_id,
                    aircraft_type_master_id: aircraft_type_master_id,
                    sub_fleet_id: sub_fleet_id,
                    sub_fleet_name: sub_fleet_name,
                    name: name,
                    iata: iata,
                    icao: icao,
                    f: f,
                    c: c,
                    w: w,
                    y: y,
                    fcmMin: fcmMin,
                    fcmPolicy: fcmPolicy,
                    ccmMin: ccmMin,
                    ccmPolicy: ccmPolicy,
                    crew: crew,
                    passenger: passenger,
                    speed: speed,
                    ceiling: ceiling,
                    range: range,
                    mtow: mtow,
                    landing_weight: landing_weight,
                };

                const method = id ? 'POST' : 'POST';

                $.ajax({
                    type: method,
                    url: '/aircraft-type/' + (id ? 'update/' + id : 'add'),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: JSON.stringify(payload),
                    contentType: 'application/json',
                    success: function(response) {
                        if (response.success) {

                            $('#flash-message-container').html(response.flasher);
                            $('#addAircraftTypeModal').modal('hide');

                            $("#aircraftTypeForm")[0].reset();
                            $("#airline_id").val(null).trigger('change');
                            $("#aircraft_type_master_id").val(null).trigger('change');
                            $("#sub_fleet_id").val(null).trigger('change');

                            $(this).find('input').val('');
                            $('#aircraftTypeTable').DataTable().ajax.reload();

                        }else{
                            alert('could not save aircraft type');
                        }

                    }
                    // error: function(xhr, status, error) {
                    //     console.error('Error' + (id ? 'update' : 'save') + 'aircraft Type:', error);
                    //     toastr.error('Failed to ' + (id ? 'update' : 'save') + ' aircraft type');
                    // }
                });
            }

            $('#scrollLeft').click(function() {
                var container = $('.data-table .table-responsive');
                container.scrollLeft(container.scrollLeft() - 100);
            });

            $('#scrollRight').click(function() {
                var container = $('.data-table .table-responsive');
                container.scrollLeft(container.scrollLeft() + 100);
            });

            $(document).ready(function() {
                // Wait until DataTable initializes
                setTimeout(function() {
                    function updateStickyColumns() {
                        let idColumn = $('.dataTables_scrollHead tr:first-child th:first-of-type');
                        let nameColumn = $('.dataTables_scrollHead tr:nth-child(2) th:nth-of-type(1)');
                        let iataColumn = $('.dataTables_scrollHead tr:nth-child(2) th:nth-of-type(2)');
                        let icaoColumn = $('.dataTables_scrollHead tr:nth-child(2) th:nth-of-type(3)');

                        if (idColumn.length && nameColumn.length && iataColumn.length) {
                            let idWidth = idColumn.outerWidth();

                            let idLeft = idWidth + 'px';

                            // Set dynamic left for the 2nd column
                            $('.dataTables_scrollHead tr:first-child th:nth-of-type(2), ' +
                                    '.dataTables_scrollHead tr:nth-child(2) th:nth-of-type(1), ' +
                                    '.dataTables_scrollBody td:nth-child(2), ' +
                                    '.dataTables_scrollBody th:nth-child(2)')
                                .css('left', idLeft);

                            let nameWidth = nameColumn.outerWidth();
                            let iataWidth = iataColumn.outerWidth();

                            // Set dynamic left for the 3rd column
                            $('.dataTables_scrollHead tr:nth-child(2) th:nth-of-type(2), ' +
                                    '.dataTables_scrollBody td:nth-of-type(3)')
                                .css('left', (idWidth + nameWidth) + 'px');

                            // Set dynamic left for the 4th column
                            $('.dataTables_scrollHead tr:nth-child(2) th:nth-of-type(3), ' +
                                    '.dataTables_scrollBody td:nth-of-type(4)')
                                .css('left', (idWidth + nameWidth + iataWidth) + 'px');
                        }
                    }

                    // Run the update after DataTable initializes
                    updateStickyColumns();
                    $(window).resize(updateStickyColumns);
                }, 5000); // Adjust delay if necessary
            });
        </script>
    @endpush
</x-default-layout>
