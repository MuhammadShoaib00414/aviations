<x-default-layout>
    @section('title')
        Flight Numbers
    @endsection

    @push('styles')
        <style>
        </style>
    @endpush
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#" >Admin</a></li>
                <li><a href="#" class="secondStep w-200px" >Flight Numbers</a></li>
            </ul>
        </div>
    </div>

    <div class="add-button px-0 col-11 ms-0 col-lg-4 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addFlightNumberButton" ><span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>Add New Flight No
        </button>
    </div>

    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6"></i>
                <input type="text" id="searchFlightNumber" name="searchFlightNumber" class="input rounded py-2 w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
                </button>
                <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="w-150px fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">
                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="data-table table-responsive  ">
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="flightNumberTable">
            <thead class="text-center">
                <tr>
                    {{-- <th  class="px-1 align-middle w-1">Id</th>
                    <th  class="px-5 align-middle">Name</th>
                    <th  class="px-5 align-middle">Code</th>
                    <th  class="px-5 align-middle" nowrap="nowrap">Action</th> --}}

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
                    <th class="px-5" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <!-- Flight Number Add Begin-->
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
                                <label class="w-175px" for="airline_id">Airline</label>
                                <div class="input-group">
                                    <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="airline_id" name="airline_id">
                                        <option value="">Select</option>
                                        @foreach($airlines ?? [] as $airline)
                                            <option value="{{ $airline->id }}">{{!empty($airline->icao) ? $airline->icao : ""}} | {{!empty($airline->iata) ? $airline->iata : ""}} | {{ $airline->name }}</option>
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

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="flight_type_id">Flight Type</label>
                                <div class="input-group ">
                                    <select class=" fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="flight_type_id" name="flight_type_id">
                                        <option value="">Select</option>
                                        @foreach($flighttypes ?? [] as $flighttype)
                                            <option value="{{ $flighttype->id }}"> {{ $flighttype->name }}</option>
                                        @endforeach
                                    </select>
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
    <!-- Flight Number Add End-->

    @php
        $h_airports = $handling_airports->pluck('id')->toArray();
        $non_handling_airports = $airports->filter(function ($records) use ($h_airports) {
                        return !in_array($records->id, $h_airports);
                    });
    @endphp

    @push('scripts')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var flightNumberTable =   $('#flightNumberTable').DataTable({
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
                ajax: "{{ route('admin.admin-flight-number.index') }}",
                "columns": [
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
                ]
            });
            $('#searchFlightType').on('keyup', function() {
                var searchText = $(this).val();
                flightNumberTable.search(searchText).draw();
            });

            $(document).on('click','#addFlightNumberButton', function () {
                $("#addFlightNumberModal").modal('show');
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

            $(document).on("submit",'#addFlightNumberForm',function(e){
                e.preventDefault();
                var flag = true;
                var name = $("#name").val()??"";
                if(name == ""){
                    flag = false;
                    toastr.error("", "Flight type is required.", '');
                }

                if(flag == true){
                    var form_fields = $(this).serializeArray();
                    $.ajax({
                        url: "{{route('admin.flight-type.save')}}",
                        method: 'POST',
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("", data.message, '');
                            } else {
                                $("#addFlightTypeModal").modal('hide');
                                $("#addFlightTypeForm")[0].reset();
                                toastr.success("", data.message, '');
                                flightTypeTable.ajax.reload();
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

            $(document).on('click','.editFlightType',function(){
                var id = $(this).data('id');
                $.ajax({
                        url: "{{url('/flight-type/edit')}}",
                        method: 'GET',
                        data: {'id':id},
                        success: function(response) {
                            $("#updateFlightTypeBody").html(response);
                            $("#editFlightTypeModal").modal("show");
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                .responseJSON.message : "Failed to remove flight";
                            toastr.error("", errorMessage, '');
                        }
                    });
            });

            $(document).on("submit",'#updateFlightTypeForm',function(e){
                e.preventDefault();
                var flag = true;
                var name = $("#e_name").val()??"";
                if(name == ""){
                    flag = false;
                    toastr.error("", "Flight type is required.", '');
                }

                if(flag == true){
                    var form_fields = $(this).serializeArray();
                    $.ajax({
                        url: "{{route('admin.flight-type.update')}}",
                        method: 'POST',
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                toastr.error("", data.message, '');
                            } else {
                                $("#editFlightTypeModal").modal('hide');
                                $("#updateFlightTypeForm")[0].reset();
                                toastr.success("", data.message, '');
                                flightTypeTable.ajax.reload();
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

            $(document).on('click', '.deleteFlightType', function() {
                var id = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You are about to delete this record.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{route('admin.flight-type.delete')}}",
                            type: 'DELETE',
                            data: {'id':id},
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Flight type deleted successfully.',
                                    showConfirmButton: false,
                                    timer: 1500
                                });

                                flightTypeTable.ajax.reload();
                            },
                            error: function(xhr, status, error) {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to delete record: ' + error
                                });
                            }
                        });
                    }
                });
            });


        });
    </script>
    @endpush
</x-default-layout>
