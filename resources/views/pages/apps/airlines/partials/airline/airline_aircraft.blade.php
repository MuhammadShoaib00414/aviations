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
    .dataTables_scrollHead {
                background-color: #fff;
                position: sticky !important;
                top: 5.2rem;
                z-index: 999;
                left: 0;
            }


</style>
@php
    $symbols = getCabinSymbolsByAirline($airline->id);
    $typeMap = [
        'First class' => 'config_a',
        'Business class' => 'config_c',
        'Premium economy' => 'config_w',
        'Economy class' => 'config_y',
    ];

    $configColumns = [];

    foreach ($symbols as $item) {
        $type = $item['type'];
        if (isset($typeMap[$type])) {
            $configColumns[] = $typeMap[$type];
        }
    }
//    dd(count($symbols));
//    dd($symbols);
@endphp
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

        {{--var symbols = @json($symbols);--}}

        // DataTables for Aircraft Type
        function loadAircraftTypes() {

            const cabinSymbols = @json(getCabinSymbolsByAirline($id));

            if ($.fn.DataTable.isDataTable('#kt_table_handling_aircraft')) {
                $('#kt_table_handling_aircraft').DataTable().destroy();
            }
            var aicraftTable = $('#kt_table_handling_aircraft').DataTable({
                processing: true,
                serverSide: false,
                pageLength: 500,
                // fixedHeader: true,
                scrollX: true,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedColumns: {
                    leftColumns: 4
                },
                // initComplete: function() {
                //     const $tableWrapper = $('#kt_table_handling_aircraft').closest(
                //         '.dataTables_wrapper');
                //     const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                //         .first(); // Use first to avoid multiple matches
                //     enableHorizontalScrollOnDrag($scrollBody);
                // },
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

                    @foreach($configColumns as $configKey)
                        {
                            data: '{{ $configKey }}',
                            name: '{{ $configKey }}',
                            className: 'text-center'
                        },
                            @endforeach

                            @if (count($configColumns) === 0)
                        {
                            data: 'config_placeholder',
                            name: 'config_placeholder',
                            defaultContent: '-',
                            className: 'text-center'
                        },
                    @endif

                    {
                        data : 'body_type',
                    },

                    {
                       "data":"action",
                        "class":"text-center",
                    }

                ],

            });
            // $('[data-kt-docs-table-filter="search"]').on('keyup', function () {
            //     var searchText = $(this).val();
            //     aicraftTable.search(searchText).draw();
            // });
            // aicraftTable.fixedHeader.adjust();
        }



        // DataTables for Subfleet
        function loadAircraftSubfleet() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_subfleet')) {
                $('#kt_table_handling_subfleet').DataTable().destroy();
            }
            var subfleetTable = $('#kt_table_handling_subfleet').DataTable({
                processing: true,
                serverSide: false,
                pageLength: 500,
                // fixedHeader: true,
                scrollX: true,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedColumns: {
                    leftColumns: 4
                },
                // initComplete: function() {
                //     const $tableWrapper = $('#kt_table_handling_subfleet').closest(
                //         '.dataTables_wrapper');
                //     const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                //         .first(); // Use first to avoid multiple matches
                //     enableHorizontalScrollOnDrag($scrollBody);
                // },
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
                    @foreach($configColumns as $configKey)
                        {
                            data: '{{ $configKey }}',
                            name: '{{ $configKey }}',
                            className: 'text-center'
                        },
                    @endforeach

                    @if (count($configColumns) === 0)
                        {
                            data: 'config_placeholder',
                            name: 'config_placeholder',
                            defaultContent: '-',
                            className: 'text-center'
                        },
                    @endif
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
            // subfleetTable.fixedHeader.adjust();
            /*$('[data-kt-docs-filter="search"]').on('keyup', function () {
                var searchText = $(this).val();
                subfleetTable.search(searchText).draw();
            });*/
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
