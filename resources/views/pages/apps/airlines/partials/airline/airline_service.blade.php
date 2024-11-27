@php
    $services = \App\Models\Admin\Service::select('id', 'abbr')->get();
@endphp
<style>
    #kt_table_handling_airline_service tr{
        background-color: white !important
    }
</style>
<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_handling_airline_service">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Airline</th>
                <th class="text-center">Name</th>
                <th class="text-center">ICAO</th>
                <th class="text-center">IATA</th>
                <th class="text-center">Airport</th>
                @foreach($services as $service)
                    <th class="text-center">{{ $service->abbr }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody id="airline_service_body"></tbody>
    </table>
</div>

@push('scripts')
<script>
    $(document).ready(function() {

        $.ajax({
            url: "{{ route('admin.airline-service.index') }}",
            method: "GET",
            success: function(data) {
                let tableBody = '';
                let noCounter = 1;

                data.forEach((row, index) => {
                    tableBody += '<tr class="h-30px">';

                    if (row.rowspan > 0) {
                        tableBody += `<td class="text-center" rowspan="${row.rowspan}">${noCounter++}</td>`;
                        tableBody += `<td class="text-center" rowspan="${row.rowspan}">${row.picture ? '<img src="' + row.picture + '" style="max-width: 80px; max-height: 35px;">' : ''}</td>`;
                        tableBody += `<td class="text-center" rowspan="${row.rowspan}">${row.name ?? ''}</td>`;
                        tableBody += `<td class="text-center" rowspan="${row.rowspan}">${row.icao ?? ''}</td>`;
                        tableBody += `<td class="text-center" rowspan="${row.rowspan}">${row.iata ?? ''}</td>`;
                    }

                    tableBody += `<td class="text-center">${row.airport}</td>`;

                    let services = @json($services);
                    services.forEach(service => {
                        tableBody += `<td class="text-center checkbox-container"><input type="checkbox" ${row['service_' + service.id] ? 'checked' : ''} disabled></td>`;
                    });

                    tableBody += '</tr>';
                });
                $('#airline_service_body').html(tableBody);

                $('#kt_table_handling_airline_service').DataTable({
                    pageLength: 500,
                    lengthMenu: [500, 1000, 2000],
                    fixedHeader: true,
                    scrollX: true,
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 4,
                    },
                    columns: [
                        { data: 'DT_RowIndex', className: 'text-center' },
                        { data: 'picture', className: 'text-center', orderable: false },
                        { data: 'name', className: 'text-center' },
                        { data: 'icao', className: 'text-center' },
                        { data: 'iata', className: 'text-center' },
                        { data: 'airport', className: 'text-center' },
                        ...services.map(service => ({ data: 'service_' + service.id, className: 'text-center checkbox-container', orderable: false }))
                    ]
                });
            },
            error: function(xhr) {
                console.error('Error fetching data:', xhr.responseText);
            }
        });
    });
</script>

@endpush



