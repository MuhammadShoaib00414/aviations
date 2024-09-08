
@push('styles')
<style>
    .w-12 {
        width:12px !important;
    }
    .w-30px {
        width:30px !important;
    }
    .select2-container .select2-selection--single .select2-selection__rendered {
    padding-left: 5px !important;
    padding-top: 5px !important;
}
</style>
@endpush

{{-- <div class="add-button  col-11  col-lg-2  text-md-start mt-2">
    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 addAirport">
        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
        Add Airport
    </button>
</div> --}}

<div class="col ms-0 searchCol">
    <div class="d-flex align-items-center position-relative my-1">
        <div class="add-button px-1 col-11 col-lg-4 text-md-start">
            <button id="addFlightNumberButton" class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Flight No
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6"></i>
            {{-- data-kt-docs-table-filter="search"  --}}
            <input type="text" id="AirlineSearchFlightNumber" name="AirlineSearchFlightNumber" class="input rounded py-2 w-250px ps-15" placeholder="Search">
        </div>
    </div>
    <div class="col-sm-5 mt-1 m-t-1">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
                <i class="ki-solid ki-exit-down fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export Report
            </button>
            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                        clipboard</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                        Excel</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                        CSV</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                        PDF</a>
                </div>
            </div>
            <div id="kt_datatable_export_buttons" class="d-none"></div>
            <div data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-solid ki-filter fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Filters
                </button>
                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                    id="kt-toolbar-filter">
                    <div class="px-7 py-5">
                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <div class="px-7 py-5">
                        <section class="mb-10">
                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                    id="filter_status">
                                    <option selected="" value="Y">Online</option>
                                    <option value="N">Offline</option>&gt;
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="filter">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline h-45px">
    <div class="width100 d-flex ">
        <div class="col-sm-1 w-125px ps-1 d-flex">
            <input class="border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px" flight-for="Live" type="checkbox" id="selectAllFNCheckbox" aria-label="Select All">
            <label style="margin-top: 2.1rem !important;font-size: 20px;margin: 0px;" for="selectAllFNCheckbox">Select All</label>
        </div>
        <div class="col-sm-4 ps-1 mt-4">
            <button type="button" class="deleteBtn rounded fs-7 py-1" id="deleteAllCheckedFN">Delete selected flight numbers</button>
        </div>
    </div>
</div>


<div class="table-responsive">
    <table class="table mt-4 align-middle" id="kt_table_flightNum">
        <thead class="text-center">
            <tr class="align-middle">
                <th class="px-5" scope="col">Sel</th>
                <th class="px-5" class="align-middle text-center" scope="col">No.</th>
                <th class="px-5" scope="col">Airline</th>
                <th class="px-5" scope="col">Flight Number</th>
                <th class="px-5" scope="col">Flight Type</th>
                <th class="px-5" scope="col">ATC CIS</th>
                <th class="px-5" scope="col">Departure Airport</th>
                <th class="px-5" scope="col">Arrival Airport</th>
                <th class="px-5" scope="col">Direction</th>
                <th class="px-5" scope="col">Duration</th>
                <th class="px-5" scope="col">Distance (km)</th>
                {{--
                --}}
                <th class="px-5" scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>

<div class="modal fade" id="addFlightNumberModal" data-bs-backdrop="static" aria-hidden="true"
    aria-labelledby="exampleModalToggleLabel" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add New Flight Number
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="addFlightNumberForm">
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label style="width: 190px;" for="flight_type_id">Flight Type</label>
                            <div class="input-group ">
                                <select class=" fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="flight_type_id" name="flight_type_id">
                                    <option value="">Select</option>
                                    @foreach($flighttypes ?? [] as $flighttype)
                                        <option value="{{ $flighttype->id }}"> {{ $flighttype->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex align-items-center">
                                <a class="button ms-1 addFlightType">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        
                        <div class="flight_type_fields" style="display: none;">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="flight_type_name">Flight Type Name</label>
                                <div class="input-group">
                                    <input type="text" name="flight_type_name" id="flight_type_name" class="input rounded" />
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="flight_type_code">Flight Type Code</label>
                                <div class="input-group">
                                    <input type="text" name="flight_type_code" id="flight_type_code" class="input rounded" />
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="airline_id">Airline</label>
                            <div class="input-group">
                                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="airline_id" name="airline_id">
                                    @foreach($airlines ?? [] as $airline)
                                        @if($airline->id == $id)
                                        <option value="{{ $airline->id }}">{{!empty($airline->icao) ? $airline->icao : ""}} | {{!empty($airline->iata) ? $airline->iata : ""}} | {{ $airline->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="flight_number">Flight Number</label>
                            <div class="input-group">
                                <input name="flight_number" id="flight_number" class="input rounded" />
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="direction">Direction</label>
                            <div class="input-group">
                                <select name="direction" id="direction" class="input rounded">
                                    <option value="">Select Direction</option>
                                    <option value="In Bound">In-Bound</option>
                                    <option value="Out Bound">Out-Bound</option>
                                </select>
                            </div>
                        </div>

                        <!-- Departure Airport Dropdown -->
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="departure_airport">Departure Airport</label>
                            <div class="input-group">
                                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="departure_airport" name="departure_airport"></select>
                            </div>
                        </div>

                        <!-- Arrival Airport Dropdown -->
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="arrival_airport">Arrival Airport</label>
                            <div class="input-group">
                                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="arrival_airport" name="arrival_airport"></select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px" for="distance">Distance (km)</label>
                            <div class="input-group">
                                <input type="number" name="distance" id="distance" class="input rounded" />
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <p class="text-danger fs-7 ms-5">*Note that the
                                distance is calculated based on latitude and longitude points at
                                airports and may not be precised</p>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editFlightNumberModal" data-bs-backdrop="static" aria-hidden="true"
    aria-labelledby="exampleModalToggleLabel" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">Edit Flight Number
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="updateFlightNumberForm">
                <div class="modal-body py-2" id="editFlightNumberForm">
                    
                </div>
                <div class="modal-footer">
                    <button type="submit" class="submitButton">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@php
$h_airports = $handling_airports->pluck('id')->toArray();
$non_handling_airports = $airports->filter(function ($records) use ($h_airports) {
                    return !in_array($records->id, $h_airports);
                });
@endphp

@push('scripts')
    <script>
        $(document).ready(function() {
            $(document).on('click',".addFlightType",function(){
                $(".flight_type_fields").css("display","block");
            });

            var airlineId = window.location.pathname.split('/').pop();
            var FlightNumberTable;

            function initializeFlightNumberDataTable(){
                if ($.fn.DataTable.isDataTable('#kt_table_flightNum')) {
                    $('#kt_table_flightNum').DataTable().destroy();
                }
                FlightNumberTable= $('#kt_table_flightNum').DataTable({
                    processing: true,
                    serverSide: false,
                    searching: true,
                    // lengthChange: false,

                    enableExport: true,
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 3,
                        rightColumns: 1
                    },
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    ajax: {
                        url: "{{ route('admin.flight-number.index') }}",
                        data: {
                            airline_id: airlineId
                        },
                        data1: function(d) {
                            d.airline_id = airlineId;

                        },
                        type: "GET",
                    },
                    columns: [
                        { data: 'sel',class:'w-12', searchable: false, sortable: false },
                        {
                            data: 'DT_RowIndex',
                            searchable: false,
                            // sortable: false,
                            class: 'fw-bold w-12'
                        },
                        {
                            data: 'airline_name',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'flight_info',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'flight_type',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'cs',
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
                        {
                            data: 'actions',
                            class: 'text-nowrap'
                        },

                    ],
                });
            }

            $('#AirlineSearchFlightNumber').on('keyup', function() {
                FlightNumberTable.search($('#AirlineSearchFlightNumber').val()).draw();
            });

            $('#flnum').on('click', function () {
                initializeFlightNumberDataTable();
            });

            //Bulk Delete Begin
            $('#selectAllFNCheckbox').on('change', function() {
                var isChecked = $(this).prop('checked');
                $('input[class^="select-fn-checkbox"]').prop('checked', isChecked);
            });

            $(document).on('change', '.select-fn-checkbox', function() {
                if ($('.select-fn-checkbox:checked').length === $('.select-fn-checkbox').length) {
                    $("#selectAllFNCheckbox").prop('checked', true);
                } else {
                    $("#selectAllFNCheckbox").prop('checked', false);
                }
            });

            $('#deleteAllCheckedFN').on('click', function() {
                var selectedIds = [];

                $('input[class^="select-fn-checkbox"]:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    toastr.error("","Please select items to delete.", '');
                    return;
                }

                $.ajax({
                    url: "{{ route('admin.airline.flight-number.delete_selected') }}",
                    type: 'DELETE',
                    data: {
                        ids: selectedIds,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("", "Failed to remove flight number", '');
                        } else {
                            toastr.success("", data.message, '');
                            $("#selectAllFNCheckbox").prop('checked', false);
                            FlightNumberTable.ajax.reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight number";
                        toastr.error("", errorMessage, '');
                    }
                });
            });
            
            $(document).on('click', '.deleteFlightNumber', function() {
                var Id = $(this).attr('data-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You will not be able to recover this item!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.airline.flight-number.delete', ['id' => ':Id']) }}"
                                .replace(':Id', Id),
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(data) {
                                if (data.status == false) {
                                    toastr.error("", data.message, '');
                                } else {
                                    toastr.success("", data.message, '');
                                    FlightNumberTable.DataTable().ajax.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                    .responseJSON.message : "Failed to remove flight number";
                                toastr.error("", errorMessage, '');
                            }

                        });
                    }
                });
            });

            $(document).on('click','#addFlightNumberButton',function(){
                $("#addFlightNumberModal").modal("show");
            });

            $(document).on('change','#direction',function(){
                var direction = $(this).val();
                var handling_airports = @json($handling_airports);
                var airports = @json($non_handling_airports);
                $("#departure_airport").empty();
                $("#arrival_airport").empty();

                $("#departure_airport").append('<option value="">Select</option>');
                $("#arrival_airport").append('<option value="">Select</option>');
                if(direction == "In Bound"){
                    $.each(airports, function(index, airport) {
                        var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;
                        $("#departure_airport").append('<option value="' + airport.id + '">' + airport_opt + '</option>');
                    });

                    $.each(handling_airports, function(index, airport) {
                        var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;
                        $("#arrival_airport").append('<option value="' + airport.id + '">' + airport_opt + '</option>');
                    });
                } else {
                    $.each(handling_airports, function(index, airport) {
                        var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;
                        $("#departure_airport").append('<option value="' + airport.id + '">' + airport_opt + '</option>');
                    });

                    $.each(airports, function(index, airport) {
                        var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;
                        $("#arrival_airport").append('<option value="' + airport.id + '">' + airport_opt + '</option>');
                    });
                }

                $('#addFlightNumberForm [data-control="select2"]').select2({ dropdownParent: "#addFlightNumberModal" });
            });

            $(document).on("change","#departure_airport,#arrival_airport",function(){
                var departure_airport = $("#departure_airport").val();
                var arrival_airport = $("#arrival_airport").val();
                var airports = @json($airports);
                // Filter airports for matching departure airport ID
                var dep_air = airports.filter(function(airport) {
                    return airport.id == departure_airport; // Match departure_airport with airport id
                });

                // Filter airports for matching arrival airport ID
                var arr_air = airports.filter(function(airport) {
                    return airport.id == arrival_airport; // Match arrival_airport with airport id
                });

                if(dep_air.length > 0 && arr_air.length > 0){
                    var dep_lat     =   dep_air[0].latitude;
                    var dep_long    =   dep_air[0].longitude;

                    var arr_lat     =   arr_air[0].latitude;
                    var arr_long    =   arr_air[0].longitude;
                    var distance = calculateDistance(dep_lat,dep_long,arr_lat,arr_long);
                    $("#distance").val(distance);
                }
            });

            function calculateDistance(lat1, lon1, lat2, lon2) {
                var R = 6371;
                var dLat = (lat2 - lat1) * (Math.PI / 180);
                var dLon = (lon2 - lon1) * (Math.PI / 180);
                var a =
                    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * (Math.PI / 180)) * Math.cos(lat2 * (Math.PI / 180)) *
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
                var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                var distance = R * c;

                distance = Math.round(distance);
                return distance;
            }

            $(document).on("submit","#addFlightNumberForm",function(e){
                e.preventDefault();
                var flag = true;
                var flight_type_id = $("#flight_type_id").val();
                var flight_type_name = $("#flight_type_name").val()??"";
                var flight_type_code = $("#flight_type_code").val()??"";
                var airline_id = $("#airline_id").val();
                var flight_number = $("#flight_number").val();
                var direction = $("#direction").val();
                var departure_airport = $("#departure_airport").val();
                var arrival_airport = $("#arrival_airport").val();
                var distance = $("#distance").val();

                if (airline_id == "") {
                    flag = false;
                    toastr.error("", "Airline is required.", '');
                }

                if (flight_number == "") {
                    flag = false;
                    toastr.error("", "Flight number is required.", '');
                }

                if (direction == "") {
                    flag = false;
                    toastr.error("", "Direction is required.", '');
                }

                if (departure_airport == "") {
                    flag = false;
                    toastr.error("", "Departure airport is required.", '');
                }

                if (arrival_airport == "") {
                    flag = false;
                    toastr.error("", "Arrival airport is required.", '');
                }

                if(flag == true){
                    var requestData = {
                        airline_id: airline_id,
                        departure_airport_id: departure_airport,
                        arrival_airport_id: arrival_airport,
                        flight_type_id: flight_type_id,
                        flight_type_name: flight_type_name,
                        flight_type_code: flight_type_code,
                        bound: direction,
                        flight_number: flight_number,
                        distance: distance,
                        _token: "{{ csrf_token() }}",
                    };
                    $.ajax({
                        url: "{{route('admin.airline.flightnum-add')}}",
                        method: 'POST',
                        data: requestData,
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("", data.message, '');
                            } else {
                                $("#addFlightNumberModal").modal('hide');
                                $("#addFlightNumberForm")[0].reset();
                                toastr.success("", data.message, '');
                                FlightNumberTable.ajax.reload();
                                // var $section = $('#airport-filter');
                                // $section.load(window.location.href + ' #airport-filter > *');
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("", errorMessage, '');
                        }
                    });
                }
            });

            //Edit Code Begin
                $(document).on("click",".editFlightNumber",function(){
                    var id = $(this).data("id");
                    var editRoute = "{{ route('admin.airline-flight-number.edit', ['id' => ':id']) }}".replace(':id', id);
                    $.ajax({
                        url: editRoute,
                        type: "GET",
                        
                        success: function(data) {
                            $("#editFlightNumberForm").html(data);
                            $('#updateFlightNumberForm [data-control="select2"]').select2({ dropdownParent: "#editFlightNumberModal" });
                            $("#editFlightNumberModal").modal("show");
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            alert(
                                'An error occurred while fetching data. Please check the console for more details.'
                            );
                        }
                    });
                });

                $(document).on('change','#e_direction',function(){
                    var direction = $(this).val();
                    var handling_airports = @json($handling_airports);
                    var airports = @json($non_handling_airports);
                    $("#e_departure_airport").empty();
                    $("#e_arrival_airport").empty();
                    $("#e_distance").val("");

                    $("#e_departure_airport").append('<option value="">Select</option>');
                    $("#e_arrival_airport").append('<option value="">Select</option>');
                    if(direction == "In Bound"){
                        $.each(airports, function(index, airport) {
                            var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;
                            $("#e_departure_airport").append('<option value="' + airport.id + '">' + airport_opt + '</option>');
                        });

                        $.each(handling_airports, function(index, airport) {
                            var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;
                            $("#e_arrival_airport").append('<option value="' + airport.id + '">' + airport_opt + '</option>');
                        });
                    } else {
                        $.each(handling_airports, function(index, airport) {
                            var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;
                            $("#e_departure_airport").append('<option value="' + airport.id + '">' + airport_opt + '</option>');
                        });

                        $.each(airports, function(index, airport) {
                            var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;
                            $("#e_arrival_airport").append('<option value="' + airport.id + '">' + airport_opt + '</option>');
                        });
                    }

                    $('#updateFlightNumberForm [data-control="select2"]').select2({ dropdownParent: "#editFlightNumberModal" });
                });

                $(document).on("change","#e_departure_airport,#e_arrival_airport",function(){
                    var departure_airport = $("#e_departure_airport").val();
                    var arrival_airport = $("#e_arrival_airport").val();
                    var airports = @json($airports);
                    // Filter airports for matching departure airport ID
                    var dep_air = airports.filter(function(airport) {
                        return airport.id == departure_airport; // Match departure_airport with airport id
                    });

                    // Filter airports for matching arrival airport ID
                    var arr_air = airports.filter(function(airport) {
                        return airport.id == arrival_airport; // Match arrival_airport with airport id
                    });

                    if(dep_air.length > 0 && arr_air.length > 0){
                        var dep_lat     =   dep_air[0].latitude;
                        var dep_long    =   dep_air[0].longitude;

                        var arr_lat     =   arr_air[0].latitude;
                        var arr_long    =   arr_air[0].longitude;
                        var distance = calculateDistance(dep_lat,dep_long,arr_lat,arr_long);
                        $("#e_distance").val(distance);
                    }
                });

                $(document).on("submit","#updateFlightNumberForm",function(e){
                    e.preventDefault();
                    var flag = true;
                    var id = $("#e_id").val();
                    var flight_type_id = $("#e_flight_type_id").val();
                    var flight_type_name = $("#e_flight_type_name").val()??"";
                    var flight_type_code = $("#e_flight_type_code").val()??"";
                    var airline_id = $("#e_airline_id").val();
                    var flight_number = $("#e_flight_number").val();
                    var direction = $("#e_direction").val();
                    var departure_airport = $("#e_departure_airport").val();
                    var arrival_airport = $("#e_arrival_airport").val();
                    var distance = $("#e_distance").val();

                    if (airline_id == "") {
                        flag = false;
                        toastr.error("", "Airline is required.", '');
                    }

                    if (flight_number == "") {
                        flag = false;
                        toastr.error("", "Flight number is required.", '');
                    }

                    if (direction == "") {
                        flag = false;
                        toastr.error("", "Direction is required.", '');
                    }

                    if (departure_airport == "") {
                        flag = false;
                        toastr.error("", "Departure airport is required.", '');
                    }

                    if (arrival_airport == "") {
                        flag = false;
                        toastr.error("", "Arrival airport is required.", '');
                    }

                    if(flag == true){
                        var requestData = {
                            id: id,
                            airline_id: airline_id,
                            departure_airport_id: departure_airport,
                            arrival_airport_id: arrival_airport,
                            flight_type_id: flight_type_id,
                            flight_type_name: flight_type_name,
                            flight_type_code: flight_type_code,
                            bound: direction,
                            flight_number: flight_number,
                            distance: distance,
                            _token: "{{ csrf_token() }}",
                        };
                        $.ajax({
                            url: "{{route('admin.airline-flight-number.update')}}",
                            method: 'POST',
                            data: requestData,
                            success: function(data) {
                                if (data.status == false) {
                                    toastr.error("", data.message, '');
                                } else {
                                    $("#editFlightNumberModal").modal('hide');
                                    $("#editFlightNumberForm")[0].reset();
                                    toastr.success("", data.message, '');
                                    FlightNumberTable.ajax.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                    .responseJSON.message : "Failed to update flight number";
                                toastr.error("", errorMessage, '');
                            }
                        });
                    }
                });
            //Edit Code End
        });


        $(document).ready(function() {




            /*$('#btnflightNumber').click(function() {
                var departureAirportInput = $('input[name="departure_airport"]');
                var arrivalAirportInput = $('input[name="arrival_airport"]');

                var departureAirportId = getSelectedAirportId(departureAirportInput,
                    '#departureAirportDatalist');

                var arrivalAirportId = getSelectedAirportId(arrivalAirportInput, '#arrivalAirportDatalist');

                function getSelectedAirportId(inputElement, datalistId) {
                    var enteredValue = inputElement.val().trim().toLowerCase();
                    var matchingOption = $(datalistId + ' option').filter(function() {
                        return $(this).val().trim().toLowerCase() === enteredValue;
                    });

                    if (matchingOption.length > 0) {
                        return matchingOption.data('id');
                    } else {
                        return null;
                    }
                }
                var flightType = $('#flight_type_id').val();
                var airlineInput = $('input[name="airline"]');
                var selectedAirlineId = getSelectedAirlineId(airlineInput, '#airlineDatalist');

                function getSelectedAirlineId(inputElement, datalistId) {
                    var enteredValue = inputElement.val().trim().toLowerCase();
                    var matchingOption = $(datalistId + ' option').filter(function() {
                        return $(this).val().trim().toLowerCase() === enteredValue;
                    });

                    if (matchingOption.length > 0) {
                        return matchingOption.data('id');
                    } else {
                        return null;
                    }
                }


                var direction = $('select[name="direction"]').val();
                var flightNumber = $('input[name="flight_number"]').val();
                var duration = $('input[name="duration"]').val();
                if (departureAirportId && arrivalAirportId) {

                    var departureLat = parseFloat(getSelectedAirportData(departureAirportInput,
                        '#departureAirportDatalist', 'latitude'));
                    var departureLon = parseFloat(getSelectedAirportData(departureAirportInput,
                        '#departureAirportDatalist', 'longitude'));

                    var arrivalLat = parseFloat(getSelectedAirportData(arrivalAirportInput,
                        '#arrivalAirportDatalist', 'latitude'));
                    var arrivalLon = parseFloat(getSelectedAirportData(arrivalAirportInput,
                        '#arrivalAirportDatalist', 'longitude'));

                    function getSelectedAirportData(inputElement, datalistId, dataAttribute) {
                        var enteredValue = inputElement.val().trim().toLowerCase();
                        var matchingOption = $(datalistId + ' option').filter(function() {
                            return $(this).val().trim().toLowerCase() === enteredValue;
                        });

                        if (matchingOption.length > 0) {
                            return matchingOption.data(dataAttribute);
                        } else {
                            return null;
                        }
                    }
                    var distance = calculateDistance(departureLat, departureLon, arrivalLat, arrivalLon);
                    $('input[name="distance"]').val(distance.toFixed(2));

                } else {
                    alert('Please select both departure and arrival airports.');
                }

                var requestData = {
                    id: editedServiceId,
                    departure_airport_id: departureAirportId,
                    arrival_airport_id: arrivalAirportId,
                    flight_type_id: flightType,
                    airline_id: selectedAirlineId,
                    bound: direction,
                    flight_number: flightNumber,
                    duration: duration,
                    distance: distance,
                    _token: "{{ csrf_token() }}",
                };

                $.ajax({
                    type: 'POST',
                    url: '{{ route('admin.airline.flightnum-add') }}',
                    data: requestData,
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Flight Numbers Added',
                            text: response.message,
                        });
                        $('select[name="departure_airport_id"]').val('');
                        $('select[name="arrival_airport_id"]').val('');
                        $('#flight_type_id').val('');
                        $('select[name="airline_id"]').val('');
                        $('select[name="direction"]').val('');
                        $('input[name="flight_number"]').val('');
                        $('input[name="duration"]').val('');
                        $('input[name="distance"]').val('');
                        $('#kt_table_flightNum').DataTable().ajax.reload();
                        $('#exampleModalToggle').modal('hide');
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();
                        clearModalInputs();
                        if (response.success) {}
                    },
                    error: function(error) {
                        alert('Error adding flight type. Please try again.');
                    }
                });

            });*/

            /*$('#submitBtn').click(function(event) {
                event.preventDefault();

                var name = $('#flight_type_name').val();
                var code = $('#code').val();

                var requestData = {
                    name: name,
                    code: code,
                    _token: "{{ csrf_token() }}",
                };

                $.ajax({
                    type: 'POST',
                    url: '{{ route('admin.airline.flighttype-add') }}',
                    data: requestData,
                    dataType: 'json',
                    success: function(response) {
                        clearModalInputs();
                        Swal.fire({
                            icon: 'success',
                            title: 'Flight Type Added',
                            text: response.message,
                        });
                        if (response.success) {
                            $('#flight_type_id').load(window.location.href +
                                ' #flight_type_id > *');
                        }
                    },
                    error: function(error) {
                        alert('Error adding flight type. Please try again.');
                    }
                });
            });

            $('#backToFirstBtn').click(function() {
                $('form').submit();
            });


            var editedServiceId;
            $(document).on('click', '[id^="editBtn_"]', function() {
                editedServiceId = $(this).data('service-id');
                console.log('Clicked Edit Button. Service ID:', editedServiceId);

                clearModalInputs();

                var editRoute = "{{ route('admin.airline-flight-number.edit', ['id' => ':id']) }}".replace(':id',
                    editedServiceId);

                if (editRoute) {
                    editRoute = editRoute.replace(':id', editedServiceId);
                    $.ajax({
                        type: 'GET',
                        url: editRoute,
                        success: function(data) {
                            console.log('the data for flight numbers are :', data);
                            $('#serviceId').val(data.id);
                            $('select[name="flight_type_id"]').val(data.flight_type_id);
                            $('input[name="duration"]').val(data.duration);
                            $('select[name="direction"]').val(data.bound);
                            $('input[name="distance"]').val(data.distance);


                            $('#airlineDatalist option').each(function() {
                                if ($(this).data('id') == data.airline_id) {
                                    $('#airline').val($(this).text());
                                    return false;
                                }
                            });
                            $('#departureAirportDatalist option').each(function() {
                                if ($(this).data('id') == data.departure_airport_id) {
                                    $('#departureAirport').val($(this).text());
                                    return false;
                                }
                            });
                            $('#arrivalAirportDatalist option').each(function() {
                                if ($(this).data('id') == data.arrival_airport_id) {
                                    $('#arrivalAirport').val($(this).text());
                                    return false;
                                }
                            });
                            $('input[name="flight_number"]').val(data.flight_number);
                            // Show the modal
                            $('#exampleModalToggle').modal('show');
                        },
                        error: function(error) {
                            console.log('Error fetching data:', error);
                        }
                    });
                } else {
                    console.log('Edit route is not defined.');
                }
            });

            // Function to clear modal inputs
            function clearModalInputs() {
                $('#serviceId').val('');
                $('select[name="flight_type_id"]').val('');
                $('input[name="duration"]').val('');
                $('select[name="direction"]').val('');
                $('input[name="distance"]').val('');
                $('#airline').val('');
                $('#departureAirport').val('');
                $('#arrivalAirport').val('');
                $('input[name="flight_number"]').val('');
            }

            document.addEventListener("DOMContentLoaded", function() {
                // Find the button by its ID
                var addButton = document.getElementById('addFlightButton');

                // Attach a click event listener to the button
                addButton.addEventListener("click", function() {
                    // Find the modal form by its ID
                    var modalForm = document.getElementById('flightForm');

                    // Reset the form
                    clearModalInputs();
                });
            });*/
        });


    </script>
@endpush
