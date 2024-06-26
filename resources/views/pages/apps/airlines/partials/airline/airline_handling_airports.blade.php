
@php
$h_airports = \App\Models\Admin\Airport::with('airportTerminals')->select('id', 'iata_code')->where('handling_airport',1)->orderBy('iata_code','ASC')->get();
@endphp
@push('styles')
<style>
    
    table.terminalsTable tr td {
        white-space: nowrap;
        border: 1px solid #ddd !important;
        padding:4px;
    }
    
    .form-check-input[type=checkbox] {
        border-radius: 0.25em;
    }

    .form-check-input {
        --bs-form-check-bg: transparent;
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.2rem;
        vertical-align: top;
        background-color: var(--bs-form-check-bg);
        background-image: var(--bs-form-check-bg-image);
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;
        border: 1px solid var(--bs-gray-300);
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .form-check {
        margin-bottom: 0px !important;
        padding-left: 0 !important;
        margin-right: 8px !important;
/*        border-right: 1px solid #ddd !important;*/
    }
</style>
@endpush
<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_airline_handling_airports">
        <thead>
            <tr>
                <th class="text-center align-middle" style="width: 15px!important;">No</th>
                <th class="text-center align-middle py-3 px-5">Airline</th>
                @forelse($h_airports as $h_airport)
                    <th class="text-center align-middle px-5 text-nowrap">{{ $h_airport->iata_code }}</th>
                @empty
                @endforelse              
            </tr>

        </thead>
    </table>
</div>

@push('scripts')
<script>
    $('#airline_handling_airports').on('click', function () {
        if ($.fn.DataTable.isDataTable('#kt_table_airline_handling_airports')) {
            $('#kt_table_airline_handling_airports').DataTable().destroy();
        }

        DataTable = $('#kt_table_airline_handling_airports').DataTable({
            processing: true,
            serverSide: false,
            // search: {
            //     custom: true,
            //     selector: $('[name="datatables-search"]')
            // },
            enableExport: true,
            paging: false,
            reportName: "Export Airline Handling Airports",
            lengthChange: false,
            ajax: {
                url: "{{ route('admin.airline.airline_handling_airports') }}",
                // data: {
                //     filter_status: 'Y',
                // },
                type: "GET",
            },
            columns: [
                    { 
                        data: 'DT_RowIndex', searchable: false, sortable: true, class: 'fw-bold p-0',width: '15px',
                    },
                    { data: 'name', class:'text-start text-nowrap',searchable: true,sortable: true },
                
                     @foreach($h_airports as $h_airport)
                @if(isset($h_airport->airportTerminals) && count($h_airport->airportTerminals))
                    {
                        orderable: false,
                        searchable: false,
                        data: 'h_airports.{{ $loop->index }}',
                        class: 'text-center',
                        render: function(data, type, row) {
                            if (type === 'display') {
                                return $('<span/>').html(data).text();
                            }
                            return data;
                            return data ? data : '';
                        }
                    },
                @else
                    {
                        data: 'h_airports.{{ $loop->index }}',
                        name: 'h_airports.{{ $loop->index }}',
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row) {
                            if (type === 'display') {
                                return $('<span/>').html(data).text();
                            }
                            return data; 
                            return data ? data : '';
                        }
                    },
                @endif
            @endforeach
                ],
            //     columnDefs: [
            //     {
            //         targets: [1,2],
            //         render: function(data, type, row, meta) {
            //             if (type === 'display') {
            //                 return $('<div/>').html(data).text();
            //             }
            //             return data;
            //         }
            //     }
            // ],
            // order: [[0, 'ASC']]
        });

        // $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
        //     const btn = $(e.currentTarget);
        //     const filter_status = $('[name="filter_status"]');

        //     if (btn.is('.btn-filter-apply')) {
        //         DataTable.settings()[0].ajax.data.filter_status = filter_status.val();
        //     }

        //     if (btn.is('.btn-filter-reset')) {
        //         DataTable.settings()[0].ajax.data.filter_status = 'Y';
        //         filter_status.eq(1).prop('selected', true);
        //     }

        //     DataTable.ajax.reload();
        // });
            
    });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $(document).on('change','.formCheckInput',function(){

            var is_checked = 0;
            if($(this).is(':checked')) {
                var is_checked = 1;
            } 
            var airline_id = $(this).attr('airline');
            var terminal = $(this).attr('terminal')?$(this).attr('terminal'):0;
            var airport_id = $(this).val();

            $.ajax({
                    url: "{{route('admin.airline.airline_handling_airports.submit')}}",
                    method: 'POST',
                    data: {
                        is_checked:is_checked,
                        airline_id:airline_id,
                        terminal:terminal,
                        airport_id:airport_id
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("", data.message, '');
                        } else {
                            DataTable.ajax.reload();
                            // toastr.success("", data.message, '');
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("", errorMessage, '');
                    }
                });
        });
</script>
@endpush