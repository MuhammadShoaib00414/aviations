<div class="add-search row align-items-center mt-md-1">
    @if ($mode == 'edit')
        <div class="add-button px-1 ms-2 col-lg-4 d-flex">
            <select type="text" class="border-0 w-100 h-30px bg-opacity-10 bg-primary me-3">
                <option>None Selected</option>
            </select>
            <button type="button" class="btn btn-primary btn-sm text-nowrap">Authorize
                Access</button>
        </div>
    @endif

    <div class="tab-content">
        <div class="tab-pane fade show active admin-depart-4 tableStandard" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol ">
                    <div class="d-flex align-items-center position-relative">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search" fdprocessedid="1ijwd">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 "> 
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="5ytvr9">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
                        </button>
                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                        <div data-kt-docs-table-toolbar="base">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="6e9sr">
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
                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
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


        </div>

    </div>
</div>
<div class="data-table table-responsive align-middle tableStandard">
    <table class="table  mt-4 align-middle" id="approvedstaff">
        <thead class="text-center">
            <tr class="align-middle">
                <th class="align-middle text-center" scope="col">No.</th>
                <th scope="col" class="text-nowrap px-3">Profile</th>
                <th scope="col" class="text-nowrap px-3">First Name</th>
                <th scope="col" class="text-nowrap px-3">Last Name</th>
                <th scope="col" class="text-nowrap px-3">Station</th>
                @foreach($staffapproservices as $k => $staffapproservice)
                <th scope="col" class="text-nowrap px-3">{{ $staffapproservice->abbr }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td></td>
                <td>{{ $employee->first_name }}</td>
                <td>{{ $employee->last_name }}</td>
                @php
                    if(!empty($employee->user)){
                        if(!empty($employee->user->airport)){
                            $iataCode = $employee->user->airport->iata_code;
                        } else {
                            $iataCode = 'N/A';
                        }
                    } else {
                        $iataCode = 'N/A';
                    }
                    // $staffSla = DB::table('staff_airline_slas AS sas')
                    //     ->join('airports AS a','sas.airport_id','=','a.id')
                    //     ->select('sas.staff_id', 'sas.airport_id','a.iata_code')
                    //     ->where('sas.staff_id', $employee->user->id)
                    //     ->first();

                    // if (!empty($staffSla)) {
                    //     // $airportId = $staffSla->airport_id ?? null;
                    //     // $iataCode = $airportId ? ($airportData[(int)$airportId] ?? 'N/A') : 'N/A';
                    //     $iataCode = $staffSla->iata_code;

                    // } else {
                        // $iataCode = 'N/A';
                    // }
                @endphp
                <td>{{ $iataCode }}</td>
                    @php
                        $staffSlas = DB::table('staff_airline_slas')
                            ->where('staff_id', $employee->user->id)
                            ->pluck('service_id')->toArray();
                    @endphp
                    @foreach($staffapproservices AS $staffapproservice)

                            @if(in_array($staffapproservice->id,$staffSlas))
                            <td class="text-center text-success">
                                ✔
                            </td>
                            @else
                            <td class="text-center text-danger">
                                
                            </td>
                            @endif
                    @endforeach

            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@push('scripts')
<script>

$(document).ready(function() {
    try {
        var table = $('#approvedstaff').DataTable({
            "pageLength": 500, // Set the number of records per page
            "scrollX": true,   // Enable horizontal scrolling
            "fixedHeader": true, // Enable fixed header
            "fixedColumns": {
                leftColumns: 3 // Make the first 3 columns fixed
            },
            "language": {
                "paginate": {
                    "next": 'Next',
                    "previous": 'Previous'
                },
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "lengthMenu": "Show _MENU_ entries",
                "search": "Search:"
            }
        });

        // Custom search on keyup
        $('#airlineOperatorSearch').off('keyup').on('keyup', function() {
            table.search(this.value).draw();
        });
    } catch (error) {
        console.error("DataTable Initialization Error: ", error);
    }
});



</script>
@endpush


