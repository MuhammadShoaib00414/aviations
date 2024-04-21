<!-- Delete selected schedule -->
    <div class="col-sm-1 d-flex mt-2">
        <div class="input-group w-25px">
            <input required="" type="checkbox" name="text" autocomplete="off" class="input rounded h-20px w-20px"
            value="">
        </div>
        <label class="ms-3 w-125px">Select All</label>
    </div>

    <div class="add-button px-0 col-11 ms-0 col-lg-6  text-md-start d-flex mb-4">
        <a>
            <button class="rounded deleteBtn border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" >
                Delete Selected Schedule
            </button>
        </a>
    </div>
<!-- Delete selected schedule -->

<!-- Search & Export -->
    <div class="row mb-4">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search">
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
<!-- Search & Export -->

<div class="data-table table-responsive align-middle">
    <table class="table align-middle dataTable tableStandard" id="kt_table_handling_active_flights_schedules">
        <thead class="text-center">
            <tr class="align-middle">
                <th  nowrap="nowrap" class="px-3" rowspan="2">Sel</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">No</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">FLT No </th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">EFF Date</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">End Date</th>
                <th  nowrap="nowrap" class="px-3" colspan="7">Days</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">Flights Count</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">Origin</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">DEP Time (UTC)</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">DESTN</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">ARR Time (UTC)</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">A/C Type</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">A/C REGN</th>
                <th  colspan="2">Last Updated</th>
                <th  nowrap="nowrap" class="px-3" rowspan="2">Action</th>
            </tr>
            <tr class="align-middle">
                <th  nowrap="nowrap" class="px-3" >M </th>
                <th  nowrap="nowrap" class="px-3" >T </th>
                <th  nowrap="nowrap" class="px-3" >W </th>
                <th  nowrap="nowrap" class="px-3" >T </th>
                <th  nowrap="nowrap" class="px-3" >F </th>
                <th  nowrap="nowrap" class="px-3" >S </th>
                <th  nowrap="nowrap" class="px-3" >S </th>
                <th  nowrap="nowrap" class="px-3" >User </th>
                <th  nowrap="nowrap" class="px-3" >Date</th>
            </tr>
        </thead>
        <tbody>
            {{-- 
            @if(isset($import_flight_schedule_details) && count($import_flight_schedule_details) > 0)
                @foreach($import_flight_schedule_details AS $import_flight_schedule_detail)

                @php
                    $schedule_days_arry  =   explode(',', $import_flight_schedule_detail->schedule_days);
                @endphp
                <tr>
                    <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox"></td>
                    <td  nowrap="nowrap">{{$loop->iteration}}</td>
                    <td  nowrap="nowrap">{{$import_flight_schedule_detail->Flight?$import_flight_schedule_detail->Flight->flight_info:'-'}}</td>
                    <td  nowrap="nowrap">{{$import_flight_schedule_detail->from_date}}</td>
                    <td  nowrap="nowrap">{{$import_flight_schedule_detail->to_date}}</td>
                    
                    
                    @for($i = 1; $i <= 7; $i++)
                        <td  nowrap="nowrap"><input type="checkbox" class="select-checkbox" name="{{$i}}" {{in_array($i, $schedule_days_arry)?'checked':''}}></td>
                    @endfor


                    <td  nowrap="nowrap">{{$import_flight_schedule_detail->temp_flight_schedules_count}}</td>
                    
                    <td  nowrap="nowrap">{{$import_flight_schedule_detail->Origin?$import_flight_schedule_detail->Origin->iata_code:'-'}}</td>
                    <td  nowrap="nowrap">{{$import_flight_schedule_detail->departure_time}}</td>
                    <td  nowrap="nowrap">{{$import_flight_schedule_detail->Destination?$import_flight_schedule_detail->Destination->iata_code:'-'}}</td>
                    <td  nowrap="nowrap">{{$import_flight_schedule_detail->arrival_time}}</td>
                    <td  nowrap="nowrap"></td>
                    <td  nowrap="nowrap"></td>

                    @if(!empty($import_flight_schedule_detail->UpdatedBy))
                        <td  nowrap="nowrap">{{$import_flight_schedule_detail->UpdatedBy->name}}</td>
                        <td  nowrap="nowrap">{{$import_flight_schedule_detail->updated_at}}</td>
                    @else
                        <td  nowrap="nowrap">{{$import_flight_schedule->CreatedBy?$import_flight_schedule->CreatedBy->name:'-'}}</td>
                        <td  nowrap="nowrap">{{$import_flight_schedule_detail->created_at}}</td>
                    @endif

                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button class="blueBtn rounded-start w-125px editSchedule" data-id="{{$import_flight_schedule_detail->id}}">Edit Schedule</button>

                            <button class="deleteBtn w-125px">Delete Flight</button>
                            <button class="editBtn rounded-end w-125px">Delete Schedule</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            @endif
            --}}

        </tbody>
    </table>
</div>

@push('scripts')
<script>
    $(window).on('load', function() {
        loadActiveFlightSchedules();
    });

    function loadActiveFlightSchedules(){
        if ($.fn.DataTable.isDataTable('#kt_table_handling_active_flights_schedules')) {
            $('#kt_table_handling_active_flights_schedules').DataTable().destroy();
        }
            
        Operatortables = $('#kt_table_handling_active_flights_schedules').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            enableExport: true,
            paging: false,
            reportName: "Active Flight Schedule",
            lengthChange: false,
            ajax: {
                url: "{{ route('occ.sinlgeFlightDetails',$import_flight_schedule->id) }}",
                type: "GET",
                data: function (d) {
                    // d.status    =   "Approved";
                    // d.filter_status = $('[name="filter_status"]').val();
                }
            },
            columns: [
                { data: 'sel', searchable: false, sortable: false, class: 'fw-bold' },
                { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold' },
                { data: 'flight_number' },
                { data: 'from_date' },
                { data: 'to_date' },
                { data: 'monday' },
                { data: 'tuesday' },
                { data: 'wednesday' },
                { data: 'thursday' },
                { data: 'friday' },
                { data: 'saturday' },
                { data: 'sunday' },
                { data: 'flight_count' },
                { data: 'origin' },
                { data: 'departure_time' },
                { data: 'destination' },
                { data: 'arrival_time' },
                { data: 'aircraft_type' },
                { data: 'aircraft' },
                { data: 'actions' },
            ]
        });

        $('.btn-filter-reset, .btn-filter-apply').on('click', function(e) {
            const btn = $(e.currentTarget);
            const filter_status = $('[name="filter_status"]');
            
            if (btn.is('.btn-filter-apply')) {
                Operatortables.settings()[0].ajax.data.filter_status = filter_status.val();
            }

            if (btn.is('.btn-filter-reset')) {
                Operatortables.settings()[0].ajax.data.filter_status = 'Y';
                filter_status.eq(1).prop('selected', true);
            }

            Operatortables.ajax.reload();
        });
    }

    $(document).on('click','#activeFlightSchedule',function(){
        loadActiveFlightSchedules();
    });

</script>
@endpush