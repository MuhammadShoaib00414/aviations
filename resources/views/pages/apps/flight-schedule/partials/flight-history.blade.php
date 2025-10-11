<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Flight Schedule History
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class="row">
        <div class="col-md-1">
            @php
                $image_path = ($import_flight_schedule->Airline->picture) ? asset('storage/airline_img/' . $import_flight_schedule->Airline->picture) : asset('storage/airline_img/no_logo.png');
            @endphp
            <img class="logo-img w-125px"src="{{ $image_path }}" alt="">
        </div>

        <div class="navigation mb-0 mt-4">
            <ul class="nav nav-tabs nav-line-tabs mb-4" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#Active" data-bs-toggle="tab" class="active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0" id="activeFlightSchedule">
                        Newly Created
                    </a>
                </li>

                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        role="tab" aria-selected="false" id="updatedTab" href="#handlingAirport" data-bs-toggle="tab" tabindex="-1">
                        Updated
                    </a>
                </li>

                    <li class="nav-item-inner" role="presentation">
                        <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                           role="tab" aria-selected="false" id="removedTab" href="#Deleted" data-bs-toggle="tab" tabindex="-1">
                            To Be Removed
                        </a>
                    </li>

            </ul>
        </div>

        <div class="tab-content flight-schedule-tab tableStandard">

            <div class="tab-pane fade show active" id="Active" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.flight-schedule.partials.schedule_details.new_created')
            </div>

            <div class="tab-pane fade show" id="handlingAirport" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.flight-schedule.partials.schedule_details.updated_flight')
            </div>

            <div class="tab-pane fade show" id="Deleted" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.flight-schedule.partials.schedule_details.removed_flight')
            </div>
        </div>


    </div>



    @push('scripts')
        <script>
            $(document).ready(function(){

                // Created Flight Schedule History
                $('#createdTable').DataTable({
                    processing: true,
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
                    scrollX: true,

                    ajax: "{{ url('occ/flight-schedule/history/' . $id) }}",
                    columns: [
                        { data: null, name: 'sr_no', orderable: false, searchable: false },
                        { data: 'flight', name: 'flight' },
                        { data: 'departure', name: 'departure' },
                        { data: 'arrival', name: 'arrival' },
                        { data: 'std', name: 'std' },
                        { data: 'sta', name: 'sta' },
                        { data: 'history', name: 'history' },
                        { data: 'status', name: 'status' },
                    ],
                    order: [[1, 'asc']],
                    drawCallback: function(settings) {
                        var table = this.api();
                        var pageStart = table.page.info().start; // gets the index of the first row of current page
                        table.column(0, { order: 'applied' }).nodes().each(function(cell, i) {
                            cell.innerHTML = pageStart + i + 1;
                        });
                    }
                });

                // Updated Flight Schedule History

                $(document).on('click', '#updatedTab', function() {
                    loadUpdatedFlightSchedules();
                });

                function loadUpdatedFlightSchedules() {
                    if ($.fn.DataTable.isDataTable('#updatedFlightTable')) {
                        $('#updatedFlightTable').DataTable().destroy();
                    }

                    $('#updatedFlightTable').DataTable({
                        processing: true,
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
                        scrollX: true,

                        ajax: "{{ url('occ/flight-schedule/update-flight/' . $id) }}",
                        columns: [
                            { data: null, name: 'sr_no', orderable: false, searchable: false },
                            { data: 'flight', name: 'flight' },
                            { data: 'departure', name: 'departure' },
                            { data: 'arrival', name: 'arrival' },
                            { data: 'std', name: 'std' },
                            { data: 'sta', name: 'sta' },
                            { data: 'history', name: 'history' },
                            { data: 'status', name: 'status' },
                        ],
                        order: [[1, 'asc']],
                        drawCallback: function(settings) {
                            var table = this.api();
                            var pageStart = table.page.info().start; // gets the index of the first row of current page
                            table.column(0, { order: 'applied' }).nodes().each(function(cell, i) {
                                cell.innerHTML = pageStart + i + 1;
                            });
                        }
                    });

                }

                // Removed Flight Schedule History
                $(document).on('click', '#removedTab', function() {
                    loadRemovedFlightSchedules();
                });

                function loadRemovedFlightSchedules() {
                    if ($.fn.DataTable.isDataTable('#removedFlightTable')) {
                        $('#removedFlightTable').DataTable().destroy();
                    }

                    $('#removedFlightTable').DataTable({
                        processing: true,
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
                        scrollX: true,

                        ajax: "{{ url('occ/flight-schedule/removed-flight/' . $id) }}",
                        columns: [
                            { data: 'sel', name: 'sel' },
                            { data: null, name: 'sr_no', orderable: false, searchable: false },
                            { data: 'flight', name: 'flight' },
                            { data: 'departure', name: 'departure' },
                            { data: 'arrival', name: 'arrival' },
                            { data: 'std', name: 'std' },
                            { data: 'sta', name: 'sta' },
                            { data: 'history', name: 'history' },
                            { data: 'status', name: 'status' },
                        ],
                        order: [[2, 'asc']],
                        drawCallback: function(settings) {
                            var table = this.api();
                            var pageStart = table.page.info().start; // gets the index of the first row of current page
                            table.column(1, { order: 'applied' }).nodes().each(function(cell, i) {
                                cell.innerHTML = pageStart + i + 1;
                            });
                        }
                    });

                }

                // Bulk Delete Removed Flight Schedules

                $(document).on("change", "#selectAllScheduleCheckbox", function() {
                    var isChecked = $(this).prop("checked");
                    $(".scheduleSelect").prop("checked", isChecked);
                });

                $(document).on("click", ".removeBtn", function() {
                    let selected = [];
                    $(".scheduleSelect:checked").each(function() {
                        selected.push($(this).val());
                    });

                    if (selected.length === 0) {
                        alert("Please select at least one schedule to delete.");
                        return;
                    }

                    if (!confirm("Are you sure you want to delete selected schedules?")) {
                        return;
                    }

                    $.ajax({
                        url: "{{ url('occ/delete-bulk-schedule') }}", // your route for bulk delete
                        type: "POST",
                        data: {
                            ids: selected,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#removedFlightTable').DataTable().ajax.reload();
                                $("#selectAllScheduleCheckbox").prop("checked", false);
                                $('#flash-message-container').html(response.flasher);

                            } else {
                                $('#flash-message-container').html(response.flasher);
                            }

                        },
                        error: function(xhr) {
                            alert("Error deleting schedules. Check console.");
                            console.error(xhr.responseText);
                        }
                    });
                });


            });
        </script>
    @endpush
</x-default-layout>

