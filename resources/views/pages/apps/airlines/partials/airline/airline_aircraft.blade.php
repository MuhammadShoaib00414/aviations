<style>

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
<ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist" style="border-bottom: none;">
    @can('Airline Detail A/c Type')
        <li class="nav-item-inner cursor-pointer" role="presentation">
            <a role="tab" aria-selected="true" id="subTabActype" href="#tabactype" data-bs-toggle="tab"
               class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active">
                A/C Type
                 <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Detail Sub Fleet')
        <li class="nav-item-inner ms-2 cursor-pointer" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center" id="subTabSubfleet" role="tab" aria-selected="false"
               href="#tabsubfleet" data-bs-toggle="tab" tabindex="-1">
                Sub Fleet
                 <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Detail A/c Registration')
        <li class="nav-item-inner ms-2 cursor-pointer" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center" id="subTabRegistration" role="tab"
               aria-selected="false" href="#tabreg" data-bs-toggle="tab" tabindex="-1">
                A/C Registration
                 <span class="underline"></span>
            </a>
        </li>
    @endCan

{{--        @can('Airline Detail A/c Registration')--}}
{{--            <li class="nav-item-inner ms-2 cursor-pointer" role="presentation">--}}
{{--                <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative text-center"--}}
{{--                   id="subTabRegistration"--}}
{{--                   role="tab"--}}
{{--                   aria-selected="false"--}}
{{--                   href="{{ route('admin.ailine-aircraft-registration', $id) }}"--}}
{{--                   target="_blank"--}}
{{--                   tabindex="-1">--}}
{{--                    A/C Registration--}}
{{--                    <span class="underline"></span>--}}
{{--                </a>--}}
{{--            </li>--}}
{{--        @endcan--}}


</ul>

<div class="tab-content mb-2">
    <div class="tab-pane fade active show" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">

        @include('pages.apps.airlines.partials.airline.partials.aircraft_type')
    </div>

    <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.partials.subfleet')
    </div>

    <div class="tab-pane fade" id="tabreg" role="tabpanel" aria-labelledby="flightsTab-tab">


        @include('pages.apps.airlines.partials.airline.partials.aircraft_reg')


    </div>

</div>



@push('scripts')
    <script>
        // DataTables for Aircraft Type
        function loadAircraftTypes() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_aircraft')) {
                $('#kt_table_handling_aircraft').DataTable().destroy();
            }
            var aicraftTable = $('#kt_table_handling_aircraft').DataTable({
                processing: true,
                serverSide: false,
                pageLength: 500,
                fixedHeader: true,
                scrollX: true,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedColumns: {
                    leftColumns: 4
                },
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_aircraft').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                ajax: "{{ route('admin.airport-aircraft.index', ['id' => $id]) }}",
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false,
                        orderable: false,
                        className: 'fw-bold text-center'
                    },
                    {
                        data: 'name',
                        class: 'text-nowrap px-5 text-start'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'sub_fleet'
                    },
                    {
                        data: 'count'
                    },
                    {
                        data: 'airline_name'
                    },
                    {
                        data: 'airline_iata'
                    },
                    {
                        data: 'airline_icao'
                    },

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
                       "data":"action"
                    }

                ],

            });
            // $('[data-kt-docs-table-filter="search"]').on('keyup', function () {
            //     var searchText = $(this).val();
            //     aicraftTable.search(searchText).draw();
            // });
            aicraftTable.fixedHeader.adjust();
        }

        // DataTables for Subfleet
        function loadAircraftSubfleet() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_subfleet')) {
                $('#kt_table_handling_subfleet').DataTable().destroy();
            }
            var subfleetTable = $('#kt_table_handling_subfleet').DataTable({
                // processing: true,
                // serverSide: true,
                // pageLength: 500,
                processing: true,
                serverSide: false,
                pageLength: 500,
                fixedHeader: true,
                scrollX: true,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedColumns: {
                    leftColumns: 4
                },
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_subfleet').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                ajax: "{{ route('admin.airport-subfleet.index', ['id' => $id]) }}",
                columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                    class: 'fw-bold'
                },
                    {
                        data: 'name',
                        class: 'text-nowrap px-5 text-start'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'airline_name'
                    },
                    {
                        data: 'airline_iata'
                    },
                    {
                        data: 'airline_icao'
                    },
                    {
                        data: 'sub_fleet'
                    },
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
                    }

                ],
                order: [
                    [1, 'ASC']
                ]
            });
            subfleetTable.fixedHeader.adjust();
            /*$('[data-kt-docs-filter="search"]').on('keyup', function () {
                var searchText = $(this).val();
                subfleetTable.search(searchText).draw();
            });*/
        }

        var aircraftRegTable;

        function loadAircraftRegistration() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_aircraft_registration')) {
                $('#kt_table_handling_aircraft_registration').DataTable().destroy();
            }
            aircraftRegTable = $('#kt_table_handling_aircraft_registration').DataTable({
                processing: true,
                searching: true,
                serverSide: false,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_aircraft_registration').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                fixedHeader: true,
                scrollX: true,
                dom: 'lfrtip',

                // autoWidth: false,
                fixedColumns: {
                    leftColumns: 4
                },

                ajax: "{{ route('admin.airport-aircraft_registration.index', ['id' => $id]) }}",
                columns: [
                    {
                        "data": null,
                        "orderable": false,
                        "searchable": false,
                        "class": "text-center",
                        "render": function (data, type, row) {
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
                        data: 'name',
                        class: 'text-nowrap px-5 text-start'
                    },
                    {
                        data: "mvt_name",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "hex_code",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: "type_subfleet",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },

                    {
                        data: "airline_name",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },

                    {
                        data: 'airline_iata'
                    },
                    {
                        data: 'airline_icao'
                    },
                    {
                        data: "config_a",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_c",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_w",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_y",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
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
                        data: "engine_name",
                        class: "text-nowrap px-5",
                        render: function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "delivery_date",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "msn",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "line_number",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "first_flight",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    // {
                    //     data: "airframe_status",
                    //     class: 'text-nowrap px-5',
                    //     "render": function (data, type, row) {
                    //         if (data === 1) {
                    //             return '<span class="badge badge-light-success">Active</span>';
                    //         } else {
                    //             return '<span class="badge badge-light-danger">Inactive</span>';
                    //         }
                    //     }
                    // },
                    {
                        data: "airframe_status",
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
                        data: "stop_emails",
                        "render": function (data, type, row) {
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
                        "render": function (data, type, row) {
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
                                    '" class="blueBtn rounded-start">Show Flight</a>';
                            }

                            if (canEdit) {
                                action += '<button id="' + editBtnId +
                                    '" class="editBtn w-50px" onclick="editAircraftreg(' + row.id +
                                    ')">Edit</button>';
                            }

                            if (view) {
                                action +=
                                    '<button type="button" class="greenBtn w-50px">View</button>';
                            }

                            if (canDelete) {
                                action += '<button type="button" id="' + deleteBtnId +
                                    '" class="deleteBtn aircraftDelBtn rounded-end" data-id="' + row.id +
                                    '">Remove</button>';
                            }

                            return action;

                        }
                    }

                    // { data: 'actions' },
                ],
                // order: [[1, 'ASC']]
            });

            // $('[data-kt-filter="search"]').on('keyup', function () {
            //     var searchText = $(this).val();
            //     aircraftRegTable.search(searchText).draw();
            // });
            // $.fn.dataTable.tables({ visible: true, api: true }).fixedHeader.adjust();
            aircraftRegTable.fixedHeader.adjust();
        }

        function loadOtherOperators() {
            if ($.fn.DataTable.isDataTable('#kt_table_other_operator')) {
                $('#kt_table_other_operator').DataTable().destroy();
            }
            var aircraftRegTable = $('#kt_table_other_operator').DataTable({
                processing: true,
                searching: true,
                serverSide: false,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_other_operator').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                fixedHeader: true,
                scrollX: true,
                dom: 'lfrtip',

                // autoWidth: false,
                fixedColumns: {
                    leftColumns: 4
                },

                ajax: "{{ route('admin.airport-aircraft_operator.index', ['id' => $id]) }}",
                columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                    class: 'fw-bold'
                },

                    {
                        data: 'name',
                        class: 'text-nowrap px-5 text-start'
                    },
                    {
                        data: "mvt_name",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "hex_code",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'iata'
                    },
                    {
                        data: "type_subfleet",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "owner_operator_name",
                        "class": "text-nowrap px-5 align-middle",
                        "render": function (data, type, row) {
                            return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                .owner_operator_id + '">' + data + '</a>';
                        }
                    },
                    {
                        "data": "owner_operator_iata",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                .owner_operator_id + '">' + data + '</a>';
                        }
                    },
                    {
                        "data": "owner_operator_icao",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row
                                .owner_operator_id + '">' + data + '</a>';
                        }
                    },

                    {
                        data: "config_a",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_c",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_w",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "config_y",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "flexi_config",
                        class: "text-nowrap px-5",
                        render: function (data, type, row) {
                            if (data === 1) {
                                return '<span class="badge badge-light-success">Yes</span>';
                            } else {
                                return '<span class="badge badge-light-danger">No</span>';
                            }
                        }
                    },
                    {
                        data: "engine_name",
                        class: "text-nowrap px-5",
                        render: function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "delivery_date",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "msn",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "line_number",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "first_flight",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: "airframe_status",
                        class: 'text-nowrap px-5',
                        "render": function (data, type, row) {
                            if (data === 1) {
                                return '<span class="badge badge-light-success">Active</span>';
                            } else {
                                return '<span class="badge badge-light-danger">Inactive</span>';
                            }
                        }
                    },
                    {
                        data: "stop_emails",
                        "render": function (data, type, row) {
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

                    // { data: 'actions' },
                ],
                // order: [[1, 'ASC']]
            });

            // $('[data-kt-filter="search"]').on('keyup', function () {
            //     var searchText = $(this).val();
            //     aircraftRegTable.search(searchText).draw();
            // });
            // $.fn.dataTable.tables({ visible: true, api: true }).fixedHeader.adjust();
            aircraftRegTable.fixedHeader.adjust();
        }


        $(document).ready(function () {
            $(document).on("click", "#aircraft", function () {
                loadAircraftTypes();
            });

            $(document).on("click", "#subTabActype", function () {
                loadAircraftTypes();
            });

            $(document).on("click", "#subTabSubfleet", function () {
                loadAircraftSubfleet();
            });

            $(document).on("click", "#subTabRegistration", function () {
                loadAircraftRegistration();
            });

            $(document).on("click", "#other_operator", function () {
                loadOtherOperators();
            });


            // For Delete Aircraft Registration
            $(document).on('click', '.aircraftDelBtn', function () {


                if (confirm('Are you sure you want to delete aircraft registration?')) {
                    var id = $(this).data('id');
                    $.ajax({
                        url: '/airline-aircraft/delete/' + id,
                        type: 'POST',
                        data: {
                            '_method': 'DELETE'
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                aircraftRegTable.ajax.reload();
                            } else {
                                $('#flash-message-container').html(response.flasher);

                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error deleting aircraft registration:', error);
                            toastr.error("Failed to delete aircraft registration.");
                        }
                    });
                }
            });
        });


        // Flex Config Change

        $(document).on('click', '.flexiConfigEdit', function() {
            var currentValue = parseInt($(this).data('value'));
            var recordId = $(this).data('id');
            var newValue = currentValue === 1 ? 0 : 1;

            if (!confirm('Are you sure you want to change Flexi Config?')) {
                return;
            }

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
                        $('#kt_table_handling_aircraft_registration').DataTable().ajax
                            .reload();
                        $('#flash-message-container').html(response.flasher);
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

            if (!confirm('Are you sure you want to change Status?')) {
                return; // Cancel kar diya to kuch nahi hoga
            }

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
                        $('#kt_table_handling_aircraft_registration').DataTable().ajax
                            .reload();
                        $('#flash-message-container').html(response.flasher);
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


        // For Bulk Delete
        $('#bulk-delete-btn').on('click', function () {
            var selectedIds = [];
            $('.row-select:checked').each(function () {
                selectedIds.push($(this).data('id'));
            });

            if (selectedIds.length > 0) {
                if (confirm('Are you sure you want to delete the selected records?')) {
                    $.ajax({
                        url: 'aircraft-bulk-delete',
                        type: "GET",
                        data: {
                            ids: selectedIds // Send selected IDs
                        },
                        success: function (response) {
                            if (response.success) {
                                $('#kt_table_handling_aircraft_registration').DataTable().ajax
                                    .reload();
                                $('#flash-message-container').html(response.flasher);
                            } else {
                                alert("Failed to delete records.");
                            }
                        },
                        error: function (xhr) {
                            alert("An error occurred: " + xhr.responseText);
                        }
                    });
                }
            } else {
                alert('No rows selected for deletion.');
            }

        });

        // For Bulk Change
        $('#bulk-change-btn').on('click', function () {
            var selectedIds = [];
            $('.row-select:checked').each(function () {
                selectedIds.push($(this).data('id'));
            });

            if (selectedIds.length > 0) {
                $('#quickeditaircraft').modal('show'); // Show the modal
                // Optionally prefill or adjust modal contents based on selected IDs
            } else {
                alert('No rows selected for bulk change.');
            }
        });

        // Save bulk changes
        $('.bulk_save').on('click', function () {

            event.preventDefault();

            var selectedIds = [];
            $('.row-select:checked').each(function () {
                selectedIds.push($(this).data('id'));
            });

            var airlineId = $('#airlineID').val();
            var aircraftType = $('#aircraftType').val();
            var owner_operator_id = $('#owner_operator_ID').val();
            var bodyType = $('#air_body_type').val();
            var fInput = $('#fInput').val();
            var cInput = $('#cInput').val();
            var wInput = $('#wInput').val();
            var yInput = $('#yInput').val();
            var flexiConfig = $('#flexi_config').is(':checked') ? 1 : 0;


            $.ajax({
                url: '/aircraf/bulk-change',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    ids: selectedIds,
                    airline_id: airlineId,
                    aircraft_type: aircraftType,
                    owner_operator_id: owner_operator_id,
                    body_type: bodyType,
                    f_input: fInput,
                    c_input: cInput,
                    w_input: wInput,
                    y_input: yInput,
                    flexi_config: flexiConfig
                },
                success: function (response) {
                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                        $('#kt_table_handling_aircraft_registration').DataTable().ajax.reload();
                        $('#quickeditaircraft').modal('hide');
                        $('#bulkchangeForm')[0].reset();
                        $('#owner_operator_ID').val(null).trigger('change');
                        $('#airline_id').val(null).trigger('change');
                        $('#aircraft_type').html(
                            '<option value="" selected disabled>Select Type</option>')
                            .trigger('change');
                    } else {
                        alert("Failed to update records.");
                    }
                },
                error: function (xhr) {
                    console.error('Failed to apply bulk changes', xhr);
                }
            });
        });


        // Select Aircratft Type through airline
        $('#airline_aircraft_id').on('change', function () {
            var airlineId = $(this).val();

            if (airlineId) {
                $.ajax({
                    url: '/aircraft/types/' + airlineId,
                    method: 'GET',
                    success: function (data) {
                        var $typeSelect = $('#aircraft_type');
                        var $statusSelect = $('#status_select');

                        $typeSelect.empty();
                        $statusSelect.empty();

                        $typeSelect.append();
                        $.each(data.types, function (index, type) {
                            $typeSelect.append('<option value="' + type.id + '">' + type.name +
                                '</option>');
                        });

                        $statusSelect.append();
                        if (data.airline_status === 'Y') {
                            $statusSelect.append('<option value="Y">Active</option>');
                        } else {
                            $statusSelect.append('<option value="N">Inactive</option>');
                        }
                    },
                    error: function (xhr) {
                        console.error('Failed to fetch aircraft types and airline status', xhr);
                    }
                });
            } else {
                $('#type_select').empty().append('<option selected disabled>Select Type</option>');
                $('#status_select').empty().append('<option selected disabled>Select Status</option>');
            }
        });

        // Select Aircraft Data For Bulk Change
        $('#airlineID').on('change', function () {
            var airlineId = $(this).val();
            if (airlineId) {
                $.ajax({
                    url: '/airline/types/' + airlineId,
                    method: 'GET',
                    success: function (data) {
                        var $typeSelect = $('#aircraftType');
                        $typeSelect.empty(); // Clear previous options

                        $typeSelect.append();

                        $.each(data, function (index, type) {
                            $typeSelect.append('<option value="' + type.id + '">' + type.name +
                                '</option>');
                        });
                    },
                    error: function (xhr) {
                        console.error('Failed to fetch aircraft types', xhr);
                    }
                });
            } else {
                $('#aircraftType').empty().append('<option selected disabled>Select Type</option>');
            }
        });


        // For Edit Aircraft Registration
        function editAircraftreg(id) {
            $.ajax({
                url: '/aircraft_registration/edit/' + id,
                type: 'GET',
                success: function (response) {
                    var aircraftreg = response.aircraftreg;
                    var aircraftClasses = response.aircraftClass;

                    // Populate general aircraft registration fields
                    $('#editAcreg').val(aircraftreg.id);
                    $('#name').val(aircraftreg.name);
                    $('#mvt_name').val(aircraftreg.mvt_name);
                    $('#hex_code').val(aircraftreg.hex_code);
                    $('#aircraft_type').val(aircraftreg.type_select);

                    var selectedValue = aircraftreg.owner_operator_id;
                    if (selectedValue) {
                        $('#owner_operator_id').val(selectedValue).trigger('change');
                    }

                    var airline_value = aircraftreg.airline_id;
                    if (airline_value) {
                        $('#airline_aircraft_id').val(airline_value).trigger('change');
                    }

                    $('#engine_id').val(aircraftreg.engine_id);
                    $('#delivery_date').val(aircraftreg.delivery_date);
                    $('#description').val(aircraftreg.description);
                    $('#msn').val(aircraftreg.msn);
                    $('#line_number').val(aircraftreg.line_number);
                    $('#first_flight').val(aircraftreg.first_flight);
                    $('#status_select').val(aircraftreg.status_select);
                    $('#noise_category').val(aircraftreg.noise_category);
                    $('#cargo_compartments').val(aircraftreg.cargo_compartments);
                    $('#cargo_volume').val(aircraftreg.cargo_volume);
                    $('#hourly_fuel_consumption').val(aircraftreg.hourly_fuel_consumption);
                    $('#email_recipients').val(aircraftreg.email_recipients);
                    $('#stop_emails').val(aircraftreg.stop_emails);

                    // Populate class-specific fields
                    aircraftClasses.forEach(function (aircraftClass) {
                        if (aircraftClass.class_type === 'First Class') {
                            $('#f_capacity').val(aircraftClass.capacity);
                            $('#f_row_starts').val(aircraftClass.row_starts);
                            $('#f_row_end').val(aircraftClass.row_end);

                            var seatLetters = JSON.parse(aircraftClass.seat_letters);
                            $('#f_seat_letters').val(seatLetters[0] || '');
                            $('#f_seat_letters_2').val(seatLetters[1] || '');
                            $('#f_seat_letters_3').val(seatLetters[2] || '');
                            $('#f_empty_rows').val(aircraftClass.empty_rows);
                            $('#f_empty_seats').val(aircraftClass.empty_seats);
                            $('#f-extra_seat').val(aircraftClass.extra_space);
                            $('#flexi_config').prop('checked', aircraftClass.flexi_config);
                            $('#f_number_decks').val(aircraftClass.number_decks);
                            $('#f_default_configuration').prop('checked', aircraftClass
                                .set_aircraft_default);
                        }
                        if (aircraftClass.class_type === 'Business Class') {
                            $('#b_capacity').val(aircraftClass.capacity);
                            $('#b_row_starts').val(aircraftClass.row_starts);
                            $('#b_row_end').val(aircraftClass.row_end);

                            // Parse the seat letters from JSON
                            var seatLetters = JSON.parse(aircraftClass.seat_letters);

                            $('#b_seat_letters_1').val(seatLetters[0] || '');
                            $('#b_seat_letters_2').val(seatLetters[1] || '');
                            $('#b_seat_letters_3').val(seatLetters[2] || '');

                            $('#b_empty_rows').val(aircraftClass.empty_rows);
                            $('#b_empty_seats').val(aircraftClass.empty_seats);
                            $('#b_extra_seat').val(aircraftClass.extra_space);
                            $('#b_flexi_config').prop('checked', aircraftClass.flexi_config);
                            $('#b_number_decks').val(aircraftClass.number_decks);
                            $('#b_default_configuration').prop('checked', aircraftClass
                                .default_configuration);
                        }
                        if (aircraftClass.class_type === 'Premium Economy') {
                            $('#p_capacity').val(aircraftClass.capacity);
                            $('#p_row_starts').val(aircraftClass.row_starts);
                            $('#p_row_end').val(aircraftClass.row_end);

                            var seatLetters = JSON.parse(aircraftClass.seat_letters);

                            $('#p_seat_letters_1').val(seatLetters[0] || '');
                            $('#p_seat_letters_2').val(seatLetters[1] || '');
                            $('#p_seat_letters_3').val(seatLetters[2] || '');

                            $('#p_empty_rows').val(aircraftClass.empty_rows);
                            $('#p_empty_seats').val(aircraftClass.empty_seats);
                            $('#p_extra_seat').val(aircraftClass.extra_space);
                            $('#p_flexi_config').prop('checked', aircraftClass.flexi_config);
                            $('#p_number_decks').val(aircraftClass.number_decks);
                            $('#p_default_configuration').prop('checked', aircraftClass
                                .default_configuration);
                        }
                        if (aircraftClass.class_type === 'Economy') {
                            $('#e_capacity').val(aircraftClass.capacity);
                            $('#e_row_starts').val(aircraftClass.row_starts);
                            $('#e_row_end').val(aircraftClass.row_end);

                            // Parse the seat letters from JSON
                            var seatLetters = JSON.parse(aircraftClass.seat_letters);

                            $('#e_seat_letters_1').val(seatLetters[0] || '');
                            $('#e_seat_letters_2').val(seatLetters[1] || '');
                            $('#e_seat_letters_3').val(seatLetters[2] || '');

                            $('#e_empty_rows').val(aircraftClass.empty_rows);
                            $('#e_empty_seats').val(aircraftClass.empty_seats);
                            $('#e_extra_seat').val(aircraftClass.extra_space);
                            $('#e_flexi_config').prop('checked', aircraftClass.flexi_config);
                            $('#e_number_decks').val(aircraftClass.number_decks);
                            $('#e_default_configuration').prop('checked', aircraftClass
                                .default_configuration);
                        }
                    });

                    // Show the modal for editing
                    $('#addNewaircraftreg').modal('show');
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching aircraft registration:', error);
                }
            });
        }

        function Aircraftreg_save() {
            const id = document.getElementById('editAcreg').value;
            const name = document.getElementById('name').value;
            const mvt_name = document.getElementById('mvt_name').value;
            const hex_code = document.getElementById('hex_code').value;
            const owner_operator_id = document.getElementById('owner_operator_id').value;
            const airline_id = document.getElementById('airline_aircraft_id').value;
            const type_select = document.getElementById('aircraft_type').value;
            const engine_id = document.getElementById('engine_id').value;
            const delivery_date = document.getElementById('delivery_date').value;
            const status_select = document.getElementById('status_select').value;
            const description = document.getElementById('description').value;
            const msn = document.getElementById('msn').value;
            const line_number = document.getElementById('line_number').value;
            const first_flight = document.getElementById('first_flight').value;
            const noise_category = document.getElementById('noise_category').value;
            const cargo_compartments = document.getElementById('cargo_compartments').value;
            const cargo_volume = document.getElementById('cargo_volume').value;
            const hourly_fuel_consumption = document.getElementById('hourly_fuel_consumption').value;
            const email_recipients = document.getElementById('email_recipients').value;
            const stop_emails = document.getElementById('stop_emails').checked ? 1 : 0;


            // First class specific fields

            const fcapacity = document.getElementById('f_capacity').value;
            const frowStarts = document.getElementById('f_row_starts').value;
            const frowEnd = document.getElementById('f_row_end').value;
            const fseatLetters = Array.from(document.querySelectorAll('#firstclass input.h-25px')).map(input => input
                .value);
            // const fseatLetters = document.getElementById('f_seat_letters').value;
            const femptyRows = document.getElementById('f_empty_rows').value;
            const femptySeats = document.getElementById('f_empty_seats').value;
            const fextraSpace = document.getElementById('f-extra_seat').value;
            const fflexiConfig = document.getElementById('f_flexi_config').checked; // checkbox, so use checked property
            const fnumberDecks = document.getElementById('f_number_decks').value;
            const fdefaultConfig = document.getElementById('f_default_configuration').checked; // checkbox

            // Business class specific fields
            const bcapacity = document.getElementById('b_capacity').value;
            const browStarts = document.getElementById('b_row_starts').value;
            const browEnd = document.getElementById('b_row_end').value;
            const bseatLetters1 = document.getElementById('b_seat_letters_1').value;
            const bseatLetters2 = document.getElementById('b_seat_letters_2').value;
            const bseatLetters3 = document.getElementById('b_seat_letters_3').value;
            const bemptyRows = document.getElementById('b_empty_rows').value;
            const bemptySeats = document.getElementById('b_empty_seats').value;
            const bextraSpace = document.getElementById('b_extra_seat').value;
            const bflexiConfig = document.getElementById('b_flexi_config').checked;
            const bnumberDecks = document.getElementById('b_number_decks').value;
            const bdefaultConfig = document.getElementById('b_default_configuration').checked;

            // Premium economy class specific fields
            const pcapacity = document.getElementById('p_capacity').value;
            const prowStarts = document.getElementById('p_row_starts').value;
            const prowEnd = document.getElementById('p_row_end').value;
            const pseatLetters1 = document.getElementById('p_seat_letters_1').value;
            const pseatLetters2 = document.getElementById('p_seat_letters_2').value;
            const pseatLetters3 = document.getElementById('p_seat_letters_3').value;
            const pemptyRows = document.getElementById('p_empty_rows').value;
            const pemptySeats = document.getElementById('p_empty_seats').value;
            const pextraSpace = document.getElementById('p_extra_seat').value;
            const pflexiConfig = document.getElementById('p_flexi_config').checked;
            const pnumberDecks = document.getElementById('p_number_decks').value;
            const pdefaultConfig = document.getElementById('p_default_configuration').checked;

            // Economy class specific fields
            const ecapacity = document.getElementById('e_capacity').value;
            const erowStarts = document.getElementById('e_row_starts').value;
            const erowEnd = document.getElementById('e_row_end').value;
            const eseatLetters1 = document.getElementById('e_seat_letters_1').value;
            const eseatLetters2 = document.getElementById('e_seat_letters_2').value;
            const eseatLetters3 = document.getElementById('e_seat_letters_3').value;
            const eemptyRows = document.getElementById('e_empty_rows').value;
            const eemptySeats = document.getElementById('e_empty_seats').value;
            const eextraSpace = document.getElementById('e_extra_seat').value;
            const eflexiConfig = document.getElementById('e_flexi_config').checked;
            const enumberDecks = document.getElementById('e_number_decks').value;
            const edefaultConfig = document.getElementById('e_default_configuration').checked;

            const payload = {
                id: id,
                name: name,
                mvt_name: mvt_name,
                hex_code: hex_code,
                owner_operator_id: owner_operator_id,
                airline_id: airline_id,
                engine_id: engine_id,
                type_select: type_select,
                delivery_date: delivery_date,
                description: description,
                msn: msn,
                status_select: status_select,
                line_number: line_number,
                first_flight: first_flight,
                noise_category: noise_category,
                cargo_compartments: cargo_compartments,
                cargo_volume: cargo_volume,
                hourly_fuel_consumption: hourly_fuel_consumption,
                email_recipients: email_recipients,
                stop_emails: stop_emails,

                // Include First class specific fields
                first_class: first_class,
                fcapacity: fcapacity,
                frowStarts: frowStarts,
                frowEnd: frowEnd,
                fseatLetters: fseatLetters,
                femptyRows: femptyRows,
                femptySeats: femptySeats,
                fextraSpace: fextraSpace,
                fflexiConfig: fflexiConfig,
                fnumberDecks: fnumberDecks,
                fdefaultConfig: fdefaultConfig,
                //
                /// Business class specific fields
                bcapacity: bcapacity,
                browStarts: browStarts,
                browEnd: browEnd,
                bseatLetters: [bseatLetters1, bseatLetters2, bseatLetters3],
                bemptyRows: bemptyRows,
                bemptySeats: bemptySeats,
                bextraSpace: bextraSpace,
                bflexiConfig: bflexiConfig,
                bnumberDecks: bnumberDecks,
                bdefaultConfig: bdefaultConfig,


                // Premium economy class specific fields
                pcapacity: pcapacity,
                prowStarts: prowStarts,
                prowEnd: prowEnd,
                pseatLetters: [pseatLetters1, pseatLetters2, pseatLetters3], // Array of seat letters
                pemptyRows: pemptyRows,
                pemptySeats: pemptySeats,
                pextraSpace: pextraSpace,
                pflexiConfig: pflexiConfig,
                pnumberDecks: pnumberDecks,
                pdefaultConfig: pdefaultConfig,

                // Economy class specific fields
                ecapacity: ecapacity,
                erowStarts: erowStarts,
                erowEnd: erowEnd,
                eseatLetters: [eseatLetters1, eseatLetters2, eseatLetters3], // Array of seat letters
                eemptyRows: eemptyRows,
                eemptySeats: eemptySeats,
                eextraSpace: eextraSpace,
                eflexiConfig: eflexiConfig,
                enumberDecks: enumberDecks,
                edefaultConfig: edefaultConfig


            };

            const method = id ? 'PUT' : 'POST';

            $.ajax({
                type: method,
                url: '/aircraft_registration/' + (id ? 'update/' + id : 'add'),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: JSON.stringify(payload),
                contentType: 'application/json',
                success: function(response) {
                    if (response.success) {
                        $("#aircraftRegForm")[0].reset();
                        $('#airline_aircraft_id').val(null).trigger('change');
                        $('#aircraft_type').html('<option value="" selected disabled>Select Type</option>')
                            .trigger(
                                'change');
                        $('#kt_table_handling_aircraft_registration').DataTable().ajax.reload();
                        $('#addNewaircraftreg').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                    }

                },
                error: function(xhr, status, error) {

                }
            });
        }


    </script>

    <script>
        $(document).ready(function () {

            $('#airlineID').select2({
                dropdownParent: $('#bulkChanges'),
                dropdownAutoWidth: true,
                templateResult: formatbulkOption,
                templateSelection: formatbulkSelection
            });

            $('#airline_aircraft_id').select2({
                dropdownParent: $('#addNewaircraftreg'),
                dropdownAutoWidth: true,
                templateResult: formatbulkOption,
                templateSelection: formatbulkSelection
            });


            function formatbulkOption(option) {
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
            function formatbulkSelection(option) {
                if (!option.id) return option.text; // For placeholder
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');
                const name = $(option.element).data('name');

                return `${iata} | ${icao} | ${name}`;
            }


            $('#owner_operator_Id').select2({
                dropdownParent: $('#bulkChanges'),
                dropdownAutoWidth: true,
                templateResult: formatOperatorBulkResult,
                templateSelection: formatOperatorBulkSelection
            });

            $('#owner_operator_ID').select2({
                dropdownParent: $('#bulkChanges'),
                dropdownAutoWidth: true,
                templateResult: formatOperatorBulkResult,
                templateSelection: formatOperatorBulkSelection
            });

            function formatOperatorBulkResult(option) {
                if (!option.id) return option.text;
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');
                const name = $(option.element).data('name');

                return $(`
                    <div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                        <span>${iata}</span>
                        <span>|</span>
                        <span>${icao}</span>
                        <span>|</span>
                        <span>${name}</span>
                    </div>
                `);
            }

            function formatOperatorBulkSelection(option) {
                if (!option.id) return option.text;
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');
                const name = $(option.element).data('name');

                return `${iata} | ${icao} | ${name}`;
            }
        });
    </script>


@endpush
