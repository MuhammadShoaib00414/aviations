<style>
    #kt_table_handling_aircraft_wrapper .dataTables_scroll.dtfc-has-left .dataTables_scrollHead {
        background-color: #fff;
        position: sticky !important;
        top: 5.2rem;
        z-index: 80;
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
    @can('Airline Detail A/C Type View')
        <li class="nav-item-inner cursor-pointer" role="presentation">
            <a role="tab" aria-selected="true" id="subTabActype" href="#tabactype" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active">
                A/C Type
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Detail Sub Fleet View')
        <li class="nav-item-inner ms-2 cursor-pointer" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                id="subTabSubfleet" role="tab" aria-selected="false" href="#tabsubfleet" data-bs-toggle="tab"
                tabindex="-1">
                Sub Fleet
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    {{--    @can('Airline Detail A/c Registration') --}}
    {{--        <li class="nav-item-inner ms-2 cursor-pointer" role="presentation"> --}}
    {{--            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center" id="subTabRegistration" role="tab" --}}
    {{--               aria-selected="false" href="#tabreg" data-bs-toggle="tab" tabindex="-1"> --}}
    {{--                A/C Registration --}}
    {{--                 <span class="underline"></span> --}}
    {{--            </a> --}}
    {{--        </li> --}}
    {{--    @endCan --}}

    @can('Airline Detail A/c Registration')
        <li class="nav-item-inner ms-2 cursor-pointer" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative text-center"
                id="subTabRegistration" role="tab" aria-selected="false"
                href="{{ route('admin.ailine-aircraft-registration', $id) }}" target="_blank" tabindex="-1">
                A/C Registration
                <span class="underline"></span>
            </a>
        </li>
    @endcan


</ul>

<div class="tab-content mb-2">
    @can('Airline Detail A/C Type View')
        <div class="tab-pane fade active show" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">

            @include('pages.apps.airlines.partials.airline.partials.aircraft_type')
        </div>
    @endcan


    @can('Airline Detail Sub Fleet View')
        <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.airlines.partials.airline.partials.subfleet')
        </div>
    @endcan


    {{--    <div class="tab-pane fade" id="tabreg" role="tabpanel" aria-labelledby="flightsTab-tab"> --}}


    {{--        @include('pages.apps.airlines.partials.airline.partials.aircraft_reg') --}}


    {{--    </div> --}}

</div>



@push('scripts')
    <script>
        {{-- var symbols = @json($symbols); --}}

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
                // initComplete: function() {
                //     const $tableWrapper = $('#kt_table_handling_aircraft').closest(
                //         '.dataTables_wrapper');
                //     const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                //         .first(); // Use first to avoid multiple matches
                //     enableHorizontalScrollOnDrag($scrollBody);
                // },
                ajax: "{{ route('admin.airport-aircraft.index', ['id' => $id]) }}",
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
                columns: [
                    {
                        data: null,
                        name: 'serial',
                        orderable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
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
                        "data": "performance_data",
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

                    @foreach ($configColumns as $configKey)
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
                        data: 'body_type',
                    },
                    {
                        data: "flexi_config",
                        class: "text-nowrap px-5",
                        render: function (data, type, row) {
                            var status = data === 1 ? 'Yes' : 'No';
                            var badgeClass = data === 1 ? 'badge-light-success' : 'badge-light-danger';

                            return '<span class="flexiConfigEdit badge ' + badgeClass + ' editable-flexi" data-id="' + row.id + '" data-value="' + data + '">' + status + '</span>';
                        }
                    },

                    {
                        "data": "action",
                        "class": "text-center",
                    }

                ],
                order: [
                    [1, 'asc']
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

                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    var total = api
                        .column(5, { search: 'applied' })
                        .data()
                        .reduce(function(a, b) {
                            // Extract number from HTML if it's a link
                            var aValue = typeof a === 'string' ?
                                (a.includes('<a') ? parseInt($(a).text()) || 0 : parseInt(a) || 0) :
                                parseInt(a) || 0;

                            var bValue = typeof b === 'string' ?
                                (b.includes('<a') ? parseInt($(b).text()) || 0 : parseInt(b) || 0) :
                                parseInt(b) || 0;

                            return aValue + bValue;
                        }, 0);

                    // Use the specific ID to display the total
                    $('#aircraft-total').html(total);
                }

            });

            // Export to CSV
            $('.exportCsvAircraftType').on('click', function() {
                aicraftTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcelAircraftType').on('click', function() {
                aicraftTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdfAircraftType').on('click', function() {
                aicraftTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboardAircraftType').on('click', function() {
                aicraftTable.button('.buttons-copy').trigger();
            });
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
                    @foreach ($configColumns as $configKey)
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
                    @endif {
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



        $(document).ready(function() {
            $(document).on("click", "#aircraft", function() {
                loadAircraftTypes();
            });

            $(document).on("click", "#subTabActype", function() {
                loadAircraftTypes();
            });

            $(document).on("click", "#subTabSubfleet", function() {
                loadAircraftSubfleet();
            });

            $(document).on("click", "#subTabRegistration", function() {
                loadAircraftRegistration();
            });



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
                    aircraftType: 'aircraft_type',
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.success) {
                        $('#kt_table_handling_aircraft').DataTable().ajax.reload();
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



        // Select Aircratft Type through airline
        $('#airline_aircraft_id').on('change', function() {
            var airlineId = $(this).val();

            if (airlineId) {
                $.ajax({
                    url: '/aircraft/types/' + airlineId,
                    method: 'GET',
                    success: function(data) {
                        var $typeSelect = $('#aircraft_type');
                        var $statusSelect = $('#status_select');

                        $typeSelect.empty();
                        $statusSelect.empty();

                        $typeSelect.append();
                        $.each(data.types, function(index, type) {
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
                    error: function(xhr) {
                        console.error('Failed to fetch aircraft types and airline status', xhr);
                    }
                });
            } else {
                $('#type_select').empty().append('<option selected disabled>Select Type</option>');
                $('#status_select').empty().append('<option selected disabled>Select Status</option>');
            }
        });

        // Select Aircraft Data For Bulk Change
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
