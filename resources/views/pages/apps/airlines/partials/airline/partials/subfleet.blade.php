<style>
    .dataTables_wrapper {
        overflow: visible !important;
    }
    #kt_table_handling_subfleet_wrapper .dataTables_scrollHead tr:first-child th:nth-of-type(2) {
        position: sticky;
        left: 40px;
        z-index: 3;
        background: #fff;
    }
</style>

<div class="row">
    <div class="col mt-1 m-t-1">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-exit-up fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export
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
        </div>
    </div>
</div>
<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_handling_subfleet">
        <thead class="text-center h-20px">
            <tr>
                <th rowspan="2" class="px-1 align-middle">Id</th>
                <th rowspan="1" class="px-5 align-middle" colspan="3">Aircraft Type</th>
                <th rowspan="1" class="px-5 align-middle" colspan="3">Airline</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sub Fleet</th>
                <th colspan="{{ count($symbols) ?: 1 }}" class="text-center align-middle px-5 text-nowrap">Configuration
                </th>
                <th colspan="2" class="px-5 align-middle" nowrap="nowrap">FCM Requirements</th>
                <th colspan="2" class="px-5 align-middle" nowrap="nowrap">CCM Requirements</th>
                <th colspan="2" class="px-5 align-middle" nowrap="nowrap"> Configuration</th>
                <th rowspan="1" class="px-5 align-middle" colspan="5">Specialization</th>
            </tr>
            <tr>
                <th class="px-5 align-middle" nowrap="nowrap">Name</th>
                <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                <th class="px-5 align-middle" nowrap="nowrap">Airline</th>
                <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>
                @forelse($symbols as $item)
                    <th class="px-5 align-middle" nowrap="nowrap">{{ $item['symbol'] }}</th>
                @empty
                    <th class="px-5 align-middle" nowrap="nowrap">-</th>
                @endforelse
                <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                <th class="px-5 align-middle" nowrap="nowrap">Minimum</th>
                <th class="px-5 align-middle" nowrap="nowrap">Policy</th>
                <th class="px-5 align-middle" nowrap="nowrap">Crew</th>
                <th class="px-5 align-middle" nowrap="nowrap">passenger</th>
                <th class="px-5 align-middle" nowrap="nowrap">Speed</th>
                <th class="px-5 align-middle" nowrap="nowrap">Ceiling</th>
                <th class="px-5 align-middle" nowrap="nowrap">Range</th>
                <th class="px-5 align-middle" nowrap="nowrap">MTOW</th>
                <th class="px-5 align-middle" nowrap="nowrap">Landing Weight</th>

            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            function updateAircraftHeader() {
                let table = $('#kt_table_handling_subfleet');
                let idWidth = table.find('.dataTables_scrollHead tr:first-child th:first-of-type').outerWidth();

                // Move the "Aircraft Type" group header
                table.find('.dataTables_scrollHead tr:first-child th:nth-of-type(2)')
                    .css('left', idWidth + 'px');
            }

            $(window).on('resize', updateAircraftHeader);
            setTimeout(updateAircraftHeader, 500);

        });
    </script>
@endpush
