@can('Airline Operator Create')
    <div class="add-button  col-11  col-lg-2  text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
            data-bs-target="#addairline">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add Airline
        </button>
    </div>
@endCan

<ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
    @can('Airline Operator')
        <li class="nav-item-inner me-3" role="presentation">
            <a role="tab" aria-selected="true" href="#tabactype" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                tabindex="-1"> Airline/Operators
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Operator')
        <li class="nav-item-inner me-3" role="presentation">
            <a role="tab" aria-selected="true" href="#airlineView" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                tabindex="-1"> Airline View
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Info')
        <li class="nav-item-inner me-3" role="presentation">
            <a role="tab" aria-selected="false" href="#tabsubfleet" data-bs-toggle="tab" id="airline_info"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">Airline
                Info
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Service')
        <li class="nav-item-inner me-3" role="presentation">
            <a role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" id="airline_service"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                Airline Services
                <span class="underline"></span>
            </a>
        </li>
    @endCan
    @can('Airline Handling Airport')
        <li class="nav-item-inner me-3" role="presentation">
            <a role="tab" aria-selected="false" href="#airline_handling_airports_tab" data-bs-toggle="tab"
                id="airline_handling_airports"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
                Airline Handling Airports
                <span class="underline"></span>
            </a>
        </li>
    @endCan
</ul>
<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.airline_operator')
    </div>
    <div class="tab-pane fade" id="airlineView" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.airline_view')
    </div>
    <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.airline_info')
    </div>
    <div class="tab-pane fade" id="tabsubfleet-l" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.airlines.partials.airline.airline_service')
    </div>

    <div class="tab-pane fade" id="airline_handling_airports_tab" role="tabpanel" aria-labelledby="flightsTab-tab">
        @can('Airline Handling Airport Edit')
            <div class="d-flex justify-content-end">
                <div class="form-check form-switch d-flex align-items-center" style="position: absolute;top: 280px;">
                    <label class="form-check-label fw-medium" for="ahaSwitch"
                        style="color: var(--bs-body-color); margin-right: 55px;">
                        Edit Airline Handling Airport
                    </label>
                    <input class="form-check-input w-75px h-25px" style="margin-bottom: 7px;" type="checkbox" role="switch"
                        id="ahaSwitch">
                </div>
            </div>
        @endcan


        <div id="viewAHA">
            @include('pages.apps.airlines.partials.airline.airline_handling_airport_listing')
        </div>
        <div id="editAHA" style="display: none;">
            @include('pages.apps.airlines.partials.airline.edit_airline_handling_airports')
        </div>
    </div>

</div>
<div class="modal fade" id="addairline" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form method="POST" action="{{ route('admin.airlines.store') }}">
                @csrf
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Airline
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">Enter ICAO Code <strong style="color: red">*</strong></label>
                            <div class="input-group">
                                <input required="" type="text" name="icao" id="ICAOCode"
                                    autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7 mb-3">
                            <label class="w-175px">Enter IATA Code</label>
                            <div class="input-group">
                                <input type="text" name="iata" id="IATACode" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        $('#ICAOCode').on('input', function() {
            let cleanVal = $(this).val().replace(/[^A-Za-z]/g, '').toUpperCase();
            $(this).val(cleanVal.substring(0, 3));
        });

        $('#IATACode').on('input', function() {
            let cleanVal = $(this).val().replace(/[^A-Za-z0-9]/g, '').toUpperCase();
            $(this).val(cleanVal.substring(0, 2));
        });

        $(document).on('change', '#ahaSwitch', function() {



            if ($(this).is(':checked')) {
                edit_airline_handling_airports();
                $("#edit_airline_handling_airports").click();
                $("#viewAHA").css('display', 'none');
                $('#editAHA').css('display', 'block');

                setTimeout(function() {
                    $('#kt_table_edit_airline_handling_airports').DataTable().columns.adjust().responsive
                        .recalc();
                }, 500); // Small delay ensures visibility
            } else {
                airline_handling_airports();
                $("#editAHA").css('display', 'none');
                $('#viewAHA').css('display', 'block');

                setTimeout(function() {
                    $('#kt_table_handling_airline_listing').DataTable().columns.adjust().responsive
                        .recalc();
                }, 500);
            }
        });

        // Make the modal draggable
        $(document).ready(function() {
            $("#addairline .modal-content").draggable({
                handle: ".modal-header"
            });

            $('a.subNav').on('shown.bs.tab', function(e) {
                $.fn.dataTable.tables({
                    visible: true,
                    api: true
                }).columns.adjust();
            });
        });
    </script>
@endpush
