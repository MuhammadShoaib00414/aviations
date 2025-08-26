<x-default-layout>
    @section('title')
        Airports
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Airport</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        @can('Hanling Airport')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active"
                    data-bs-toggle="tab" href="#kt_tab_handling_airports" aria-selected="true" role="tab"
                    tabindex="-1">Handling Airports</button>
            </li>
        @endcan
        @can('Hanling Airlines')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 kt_tab_handling_airlines px-2 fs-6 mt-2 lightwatchTab ms-4 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#kt_tab_handling_airlines" id="handlingAirlines" aria-selected="false"
                    role="tab" tabindex="-1">Handling Airlines</button>
            </li>
        @endcan
        @can('Staff Location')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-4 text-dark rounded border-0"data-bs-toggle="tab"
                    href="#kt_tab_staff_locations" aria-selected="false" id="staffAirportTab" role="tab"
                    tabindex="-1">Staff Locations</button>
            </li>
        @endcan
        @can('All Airport')
            <li class="nav-item-inner px-0" role="presentation">
                <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-4 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#kt_tab_all_airports" id="allAirportTab" aria-selected="false" role="tab"
                    tabindex="-1">All Airports</button>
            </li>
        @endcan
    </ul>

    <div class="tab-content" id="myTabContent">
        @can('Hanling Airport')
            <div class="tab-pane fade show active" id="kt_tab_handling_airports" role="tabpanel">
                @include('pages.apps.airport.partials.handling_airports')
            </div>
        @endcan

        <div class="tab-pane fade" id="kt_tab_handling_airlines" role="tabpanel">
            @can('Hanling Airlines Edit')
                <div class="d-flex justify-content-end">
                    <div class="form-check form-switch d-flex align-items-center" style="position: absolute;top: 195px;">
                        <label class="form-check-label fw-medium" for="ahaSwitch"
                            style="color: var(--bs-body-color); margin-right: 55px;">
                            Edit Airline Handling Airport
                        </label>
                        <input class="form-check-input w-75px h-25px" style="margin-bottom: 7px;" type="checkbox"
                            role="switch" id="ahaSwitch">
                    </div>
                </div>
            @endcan
            @can('Hanling Airlines')
                <div id="viewAHA">
                    @include('pages.apps.airport.partials.handling_airlines')
                </div>
            @endcan
            <div id="editAHA" style="display: none;">
                @include('pages.apps.airport.partials.edit_handling_airlines')
            </div>
        </div>
        @can('Staff Location')
            <div class="tab-pane fade" id="kt_tab_staff_locations" role="tabpanel">
                @include('pages.apps.airport.partials.staff_locations')
            </div>
        @endcan
        @can('All Airport')
            <div class="tab-pane fade" id="kt_tab_all_airports" role="tabpanel">
                @include('pages.apps.airport.partials.all_airports')
            </div>
        @endcan
    </div>

    <div class="modal fade" id="addAirportModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <form id="addAirportForm" action="{{ route('admin.airport.saveAirport') }}">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold" id="editEmailGroupLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add New Airport
                        </h5>
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2" id="addAirportFormBody">

                    </div>
                    <div class="modal-footer py-4">
                        <button
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).on('submit', '#updateAirportForm', function(e) {
                e.preventDefault(); // Prevent default form submission

                var url = $(this).attr('action');
                var form_data = $(this).serialize();

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: form_data,
                    success: function(response) {
                        // window.location.reload();

                        if (response.success) {
                            $("#editAirportModal").modal('hide');
                            $('#updateAirportForm')[0].reset();
                            $('#flash-message-container').html(response.flasher);
                            // allAirportTable.ajax.reload();
                        }
                        window.location.href = "/admin/airports";

                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        $('#flash-message-container').html(response.flasher);
                    }
                });
            })

            $(document).ready(function() {




                $(document).on('change', '#ahaSwitch', function() {
                    if ($(this).is(':checked')) {
                        edit_airline_handling_airports();
                        $("#edit_airline_handling_airports").click();
                        $("#viewAHA").css('display', 'none');
                        $('#editAHA').css('display', 'block');
                    } else {
                        airline_handling_airports();
                        $("#editAHA").css('display', 'none');
                        $('#viewAHA').css('display', 'block');
                    }
                });

                $(document).on('click', '.addAirport', function() {
                    $.ajax({
                        url: "{{ route('admin.airport.addAirportForm') }}",
                        success: function(response) {
                            $("#addAirportFormBody").html(response);
                            $('[data-control="select2"]').select2({
                                dropdownParent: "#addAirportForm"
                            })
                            $('#addAirportModal').modal('show');

                        },
                        error: function(xhr, status, error) {
                            // Handle the error response
                            console.error(error);
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                error // Message
                            );
                            // toastr.error(error);
                        }
                    });
                });

                $(document).on('submit', '#addAirportForm', function(e) {
                    e.preventDefault(); // Prevent default form submission

                    var url = $(this).attr('action');
                    var form_data = $(this).serialize();

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: form_data,
                        success: function(response) {
                            if (response.success) {
                                $("#addAirportModal").modal('hide');
                                $('#addAirportForm')[0].reset();
                                $('#flash-message-container').html(response.flasher);
                                location.reload();
                                // allAirportTable.ajax.reload();

                            } else {
                                renderFlasher(
                                    'error', // Type (success/error/warning/info)
                                    'Error', // Title
                                    response.message // Message
                                );
                                $('#flash-message-container').html(response.flasher);
                            }
                        },
                        // success: function(response) {
                        //     if (response.status === false) {
                        //         toastr.error(response.message);
                        //     } else {
                        //         $("#addAirportModal").modal('hide');
                        //         $('#addAirportForm')[0].reset();
                        //         toastr.success(response.message);
                        //         allAirportTable.ajax.reload(); // Reload the DataTable
                        //     }
                        // },
                        error: function(xhr, status, error) {
                            // console.error(error);
                            // toastr.error(error);
                            $('#flash-message-container').html(response.flasher);
                            alert('error');
                        }
                    });
                })

                $(document).on('click', '.addMoreTerminal3', function() {
                    var row = $(this).closest('.modal-body').find('.newAirports3').last();
                    var row_clone = row.clone();
                    row_clone.find('input').val('');
                    row.after(row_clone);
                    if ($('.terminals3').length > 1) {
                        $('.t-lable').closest('col-sm-12').addClass('d-flex');
                        $('.t-lable').removeClass('w-175px');
                        $('.removeTerminal3').css('display', 'block');
                    }
                });

                $(document).on('click', '.removeTerminal3', function() {

                    $(this).closest('.row').remove();
                    if ($('.terminals3').length < 2) {
                        $('.t-lable').closest('row').find('.col-sm-12').removeClass('d-flex');
                        $('.t-lable').addClass('w-175px');
                        $('.removeTerminal3').css('display', 'none');
                    }
                });
            });
        </script>
    @endpush
</x-default-layout>
