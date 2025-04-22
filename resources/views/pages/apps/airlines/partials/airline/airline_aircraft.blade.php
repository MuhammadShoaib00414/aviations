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
{{--    @can('Airline Detail A/c Registration')--}}
{{--        <li class="nav-item-inner ms-2 cursor-pointer" role="presentation">--}}
{{--            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center" id="subTabRegistration" role="tab"--}}
{{--               aria-selected="false" href="#tabreg" data-bs-toggle="tab" tabindex="-1">--}}
{{--                A/C Registration--}}
{{--                 <span class="underline"></span>--}}
{{--            </a>--}}
{{--        </li>--}}
{{--    @endCan--}}

        @can('Airline Detail A/c Registration')
            <li class="nav-item-inner ms-2 cursor-pointer" role="presentation">
                <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative text-center"
                   id="subTabRegistration"
                   role="tab"
                   aria-selected="false"
                   href="{{ route('admin.ailine-aircraft-registration', $id) }}"
                   target="_blank"
                   tabindex="-1">
                    A/C Registration
                    <span class="underline"></span>
                </a>
            </li>
        @endcan


</ul>

<div class="tab-content mb-2">
    <div class="tab-pane fade active show" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">

        @include('pages.apps.airlines.partials.airline.partials.aircraft_type')
    </div>

    <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.partials.subfleet')
    </div>

{{--    <div class="tab-pane fade" id="tabreg" role="tabpanel" aria-labelledby="flightsTab-tab">--}}


{{--        @include('pages.apps.airlines.partials.airline.partials.aircraft_reg')--}}


{{--    </div>--}}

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





    </script>




@endpush
