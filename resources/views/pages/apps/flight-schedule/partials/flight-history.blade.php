<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Flight Schedule History
    @endsection
    <div class="row">
        <div class="col-md-1">
            @php
                $image_path = ($import_flight_schedule->Airline->picture) ? asset('storage/airline_img/' . $import_flight_schedule->Airline->picture) : asset('storage/airline_img/no_logo.png');
            @endphp
            <img class="logo-img w-125px"src="{{ $image_path }}" alt="">


        </div>

        <div class="data-table table-responsive align-middle">
            <table class="table align-middle dataTable tableStandard" id="historyTable">
                <thead class="text-center h-20px">
                <tr class="align-middle">
                    <th nowrap="nowrap" class="text-center align-middle px-0 w-1">No</th>
                    <th nowrap="nowrap" class="text-center align-middle px-0">Flight</th>
                    <th nowrap="nowrap" class="text-center align-middle px-0">Departure</th>
                    <th nowrap="nowrap" class="text-center align-middle px-0">Arrival</th>
                    <th nowrap="nowrap" class="text-center align-middle px-0">STD</th>
                    <th nowrap="nowrap" class="text-center align-middle px-0">STA</th>
                    <th nowrap="nowrap" class="text-center align-middle px-0">History</th>
                    <th nowrap="nowrap" class="text-center align-middle px-0">Status</th>
                </tr>

                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>



    @push('scripts')
        <script>
            $(document).ready(function(){


                $('#historyTable').DataTable({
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

            });
        </script>
    @endpush
</x-default-layout>

