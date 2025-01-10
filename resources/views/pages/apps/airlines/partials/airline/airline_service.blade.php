@php
    $services = \App\Models\Admin\Service::select('id', 'abbr')->get();
@endphp
<style>
    #kt_table_handling_airline_service tr {
        background-color: white !important
    }
</style>
<div class="row mt-2">
    <div class="col searchCol ">
        <div class="d-flex align-items-center position-relative">
            <i>
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch" name="datatables-search"
                class="input rounded py-2 w-250px ps-4" placeholder="Search">
        </div>
    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            @can('Airline Operator Export')
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
            @endCan
            @can('Airline Operator Clipboard')
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                    </div>
                </div>
            @endCan
            <div id="kt_datatable_export_buttons" class="d-none"></div>
            @can('Airline Operator Fillter')
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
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
            @endCan
        </div>
    </div>
</div>
<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_handling_airline_service">
        <thead>
            <tr>
                <th class="text-center text-nowrap align-middle px-2">No</th>
                <th class="text-center text-nowrap align-middle px-2">Airline</th>
                <th class="text-center text-nowrap align-middle px-2">Name</th>
                <th class="text-center text-nowrap align-middle px-2">IATA</th>
                <th class="text-center text-nowrap align-middle px-2">ICAO</th>
                <th class="text-center text-nowrap align-middle px-2">Airport</th>
                @foreach ($services as $service)
                    <th class="text-center text-nowrap align-middle px-2">{{ $service->abbr }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody id="airline_service_body"></tbody>
    </table>
</div>

@push('scripts')
    <script>
        $(document).on('click','#airline_service',function(){
            if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_service')) {
                $('#kt_table_handling_airline_service').DataTable().destroy();
            }

            $.ajax({
                url: "{{ route('admin.airline-service.index') }}",
                method: "GET",
                success: function(data) {
                    let tableBody = '';
                    let noCounter = 1;

                    data.forEach((row, index) => {
                        tableBody += '<tr class="h-30px">';

                        if (row.rowspan > 0) {
                            tableBody +=
                                `<td class="text-center" rowspan="${row.rowspan}">${noCounter++}</td>`;

                            tableBody += `<td class="text-center" rowspan="${row.rowspan}">
                                    <a href="${row.picture_link}" target="_blank">
                                        ${row.picture ? '<img src="' + row.picture + '" style="max-width: 80px; max-height: 35px;">' : ''}
                                    </a>
                                </td>`;

                            tableBody +=
                                `<td class="" rowspan="${row.rowspan}"><a href="${row.name_link}" target="_blank">${row.name ?? ''}</a></td>`;

                            tableBody +=
                                `<td class="text-center" rowspan="${row.rowspan}"><a href="${row.iata_link}" target="_blank">${row.iata ?? ''}</a></td>`;
                            tableBody +=
                                `<td class="text-center" rowspan="${row.rowspan}"><a href="${row.icao_link}" target="_blank">${row.icao ?? ''}</a></td>`;

                        }


                        tableBody += `<td class="d-flex text-start">${row.airport}</td>`;

                        let services = @json($services);
                        services.forEach(service => {
                            tableBody +=
                                `<td class="text-center checkbox-container"><input type="checkbox" ${row['service_' + service.id] ? 'checked' : ''} disabled></td>`;
                        });

                        tableBody += '</tr>';
                    });
                    $('#airline_service_body').html(tableBody);

                    $('#kt_table_handling_airline_service').DataTable({
                        processing: true,
                        serverSide: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        scrollX: true,
                        fixedColumns: {
                            leftColumns: 4,
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                className: 'text-center'
                            },
                            {
                                data: 'picture',
                                className: 'text-center',
                                orderable: false
                            },
                            {
                                data: 'name',
                            },
                            {
                                data: 'iata',
                                className: 'text-center'
                            },
                            {
                                data: 'icao',
                                className: 'text-center'
                            },
                            {
                                data: 'airport',
                                className: 'text-center'
                            },
                            ...services.map(service => ({
                                data: 'service_' + service.id,
                                className: 'text-center checkbox-container',
                                orderable: false
                            }))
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
