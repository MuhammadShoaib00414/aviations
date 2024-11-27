<div class="row">
    <div class="col-2 d-flex justify-content-between flex-column align-items-center">
        <div class="staff-img d-flex align-items-start">
            <img src="/storage/uploads/avatar/avatar.png" height="70px" class="align-self-start rounded">
        </div>
        <div class="oceanBg text-light mt-2 rounded w-55px text-center">
            {{ explode('|',$employee_name)[0] }}
            <input type="hidden" class="airport_name" value="{{ $airport_name }}">
        </div>

    </div>

    <div class="col-10">
        <div class="row">
            <div class="col-lg-7 col-sm-6 ps-2">
                <div class="fs-7 fw-bold text-start text-wrap">
                    <p class="mb-0">{{ $employee_name }}</p>
                    Max Weekly:
                    <span class="oceanText fw-bold">{{ $employeeDetails->max_hours/4 }}h</span><br>
                    Shifts:
                    <span class="oceanText fw-bold">3</span>
                    <p class="mb-0 text-start">{{ $employeeDetails->position->name??'' }}
                    </p>
                </div>
            </div>
            <div class="col-lg-5 col-sm-6">
                <div class="d-flex flex-column align-items-end w-100">
                    <div class="d-flex">
                        <div class="w-125px h-40px fs-7 fw-bold me-2">
                            Max Monthly:
                            <div class="oceanText fw-bold">{{ $employeeDetails->max_hours??0 }}h</div>
                        </div>
                        <div class="w-60px h-40px fs-7 fw-bold ps-1">
                            Actual:
                            <div class="oceanText fw-bold">{{ formatMinutes($actual_minuts??0) }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-column mt-3 w-190">
                        <div
                            class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-190 mt-auto mb-2 fs-7 fw-bold">
                            <span>Monthly Progress</span>
                            <span> @php( $total=($actual_minuts/(($employeeDetails->max_hours)*60))*100) {{ round($total, 2) }}%</span>
                        </div>
                        <div class="h-8px w-190 bg-dark bg-opacity-25 rounded">
                            @if($total>100) @php($total=100) @endif
                            <div class="oceanBg rounded h-8px" role="progressbar" style="width: {{ $total }}%;"
                                aria-valuenow="10.2" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="row my-3">
    <div class="col-12">
        <input type="hidden" value="{{ $airport_id }}" class="airport_id">
        <select class="form-select fs-8 h-25px input rounded airline"  data-close-on-select="true"  data-control="select2" data-placeholder="Select Airline">
            @foreach ($airlines as $airline)
                <option value="{{ $airline->id }}">{{ $airline->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="airlineData"></div>
<hr>
@php($rosterServices=getRosterServices($roster->id??0, null, $employee_id))
@if($rosterServices)
    <div class="row">
        {{-- <h4 class="mb-0"> Selected Services (05hr 15mins)</h4> --}}
        <h4 class="mb-0"> Selected Services</h4>
        @foreach ($rosterServices as $rosterService)
        <div class="col-lg-3 col-sm-6 mt-3 text-center">
            <h5 class="mb-0">{{dateTimeFormate($rosterService->sla_time_in,'H:i')}} - {{ dateTimeFormate($rosterService->sla_time_out,'H:i') }}</h5>
            <div class="{{ $rosterService->service->sla_service->abbr }} p-2 text-white text-center rounded d-flex justify-content-between"  style="min-width: max-content; padding:0.5rem !important;">
                <span class="d-flex">
                    <span class="IconCircle h-20px w-20px pt-0">@if($rosterService->dep_service > 0) D @elseif($rosterService->arr_service > 0) A @elseif($rosterService->turn_around_service > 0) T @else @endif</span>
                    <span class="ms-1">T-1</span>
                </span>

                <span class="px-1">{{ $rosterService->service->flight->flight_info }} - {{ $rosterService->service->sla_service->abbr }}</span>
            </div>
            <p class="mb-0 fs-8">{{ timeformate(timeDiff($rosterService->sla_time_in,$rosterService->sla_time_out), false) }}</p>
        </div>
        @endforeach
    </div>
@endif

{{-- <div class="calendar mt-4">
    <iframe src="https://calendar.google.com/calendar/embed?height=400&wkst=1&ctz=UTC&showPrint=0&showTitle=0&title=aviation&src=amFuYWtoYW4xNDM0QGdtYWlsLmNvbQ&color=%23039BE5" style="border-width:0" width="640" height="300" frameborder="0" scrolling="no"></iframe>
</div> --}}



























{{-- 

<div class="row">
    <div class="col-2 d-flex justify-content-between flex-column align-items-center">
        <div class="staff-img d-flex align-items-start">
            <img src="/storage/uploads/avatar/avatar.png" height="70px" class="align-self-start rounded">
        </div>
        <div class="oceanBg text-light mt-2 rounded w-55px text-center">
            STR
        </div>

    </div>

    <div class="col-10">
        <div class="row">
            <div class="col-lg-7 col-sm-6 ps-2">
                <div class="fs-7 fw-bold text-start text-wrap">
                    <p class="mb-0">Birgit BrÃ¤ckle</p>
                    Max Weekly:
                    <div class="oceanText fw-bold">20 Hrs</div>
                    Shifts:
                    <span class="oceanText fw-bold">3</span>
                    <p class="mb-0 text-start"> Passenger Handling - Passenger Service Agent
                    </p>
                </div>
            </div>
            <div class="col-lg-5 col-sm-6">
                <div class="d-flex flex-column align-items-end w-100">
                    <div class="d-flex">
                        <div class="w-125px h-40px fs-7 fw-bold me-2">
                            Max Monthly:
                            <div class="oceanText fw-bold">80:00
                            </div>
                        </div>
                        <div class="w-45px h-40px fs-7 fw-bold ps-1">
                            Actual:
                            <div class="oceanText fw-bold">00:00</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-column mt-3 w-175px">
                        <div
                            class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-175px mt-auto mb-2 fs-7 fw-bold">
                            <span>Monthly Progress</span>
                            <span>10.2%</span>
                        </div>
                        <div class="h-8px w-175px bg-dark bg-opacity-25 rounded">
                            <div class="oceanBg rounded h-8px" role="progressbar" style="width: 10.2%;"
                                aria-valuenow="10.2" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="row my-3">
    <div class="col-12">
        <select class=" fs-8 h-25px input rounded">
            <option>Select Airline</option>
        </select>
    </div>
</div>
<div class="row">
    <h4 class="mb-0"> Authorized Services</h4>
    <div class="col-lg-3 col-sm-6 mt-3 ">
        <div class="darkbluebg text-white w-95 p-1 rounded text-center">
            CKIN
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ">
        <div class="darkbluebg text-white w-95 p-1 rounded text-center">
            GATE
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ">
        <div class="darkbluebg text-white w-95 p-1 rounded text-center">
            ADMN
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ">
        <div class="darkbluebg text-white w-95 p-1 rounded text-center">
            SPVR
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ">
        <div class="darkbluebg text-white w-95 p-1 rounded text-center">
            TRC
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-3 ">
        <div class="darkbluebg text-white w-95 p-1 rounded text-center">
            SECS
        </div>
    </div>
</div>
<hr>

@php($rosterServices=getRosterServices($roster->id??0, null, $employee_id))
@if($rosterServices)
    <div class="row">
        <h4 class="mb-0"> Selected Services (05hr 15mins)</h4>
        @foreach ($rosterServices as $rosterService)
        <div class="col-lg-3 col-sm-6 mt-3 text-center">
            <h5 class="mb-0">{{dateTimeFormate($rosterService->sla_time_in,'H:i')}} - {{ dateTimeFormate($rosterService->sla_time_out,'H:i') }}</h5>
            <div class="oceanBg p-2 text-white text-center rounded d-flex justify-content-between">
                <span class="d-flex">
                    <span class="IconCircle h-20px w-20px pt-0">@if($rosterService->dep_service > 0) D @elseif($rosterService->arr_service > 0) A @elseif($rosterService->turn_around_service > 0) T @else @endif</span>
                    <span class="ms-1">T-1</span>
                </span>

                <span>{{ $rosterService->service->flight->flight_info }} - {{ $rosterService->service->sla_service->abbr }}</span>
            </div>
            <p class="mb-0 fs-8">2hr 30min</p>
        </div>
        @endforeach
    </div>
@endif
<div class="row">
    <h4 class="mb-0"> Selected Services (05hr 15mins)</h4>
    <div class="col-lg-3 col-sm-6 mt-3 text-center">
        <h5 class="mb-0">06:00 - 08:30</h5>
        <div class="oceanBg p-2 text-white text-center rounded d-flex justify-content-between">
            <span class="d-flex">
                <span class="IconCircle h-20px w-20px pt-0">D</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>EY 126-CKIN</span>
        </div>
        <p class="mb-0 fs-8">2hr 30min</p>

    </div>
    <div class="col-lg-3 col-sm-6 mt-3 text-center">
        <h5 class="mb-0">08:40 - 10:25</h5>
        <div class="oceanBg p-2 text-white text-center rounded d-flex justify-content-between">
            <span class="d-flex">
                <span class="IconCircle h-20px w-20px pt-0">D</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>IB 1332-CKIN</span>
        </div>
        <p class="mb-0 fs-8">1hr 45mins</p>

    </div>
    <div class="col-lg-3 col-sm-6 mt-3 text-center">
        <h5 class="mb-0">10:25 - 11:10</h5>
        <div class="oceanBg p-2 text-white text-center rounded d-flex justify-content-between">
            <span class="d-flex">
                <span class="IconCircle h-20px w-20px pt-0">D</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>A3 531-TKGT</span>
        </div>
        <p class="mb-0 fs-8">0hr 45mins</p>

    </div>
    <div class="col-lg-3 col-sm-6 mt-3 text-center">
        <h5 class="mb-0">11:10 - 11:25</h5>
        <div class="oceanBg p-2 text-white text-center rounded d-flex justify-content-between">
            <span class="d-flex">
                <span class="IconCircle h-20px w-20px pt-0">D</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>EY 126-GATE</span>
        </div>
        <p class="mb-0 fs-8">(2hr 30mins)</p>

    </div>
</div>
<div class="calendar mt-4">
    <iframe src="https://calendar.google.com/calendar/embed?height=400&wkst=1&ctz=UTC&showPrint=0&showTitle=0&title=aviation&src=amFuYWtoYW4xNDM0QGdtYWlsLmNvbQ&color=%23039BE5" style="border-width:0" width="640" height="300" frameborder="0" scrolling="no"></iframe>
</div> --}}



<script>
    $(document).ready(function () {
        $('.airline').on('change', function () {
            $('#loader').show()
            let airline_id = $(this).val()
            let airport_id = $('.airport_id').val()
            let airport_name = $('.airport_name').val()
            $.ajax({
                // url: "{{url('api/staff-watch/get-airline-details')}}",
                // method: 'GET',
                // data: {
                //     'airline_id' : airline_id,
                //     'airport_id' : airport_id
                // },
                url: "{{url('api/staff-watch/view-flight-details')}}",
                    method: 'GET',
                    data: {
                        'airline_id': airline_id,
                        'airport_id': airport_id,
                        'airport_name': airport_name
                    },
                success: function(data) {
                    $('#loader').hide();
                    $(".airlineData").html(data);
                },
                error: function(xhr, status, error) {
                    $('#loader').hide();
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to add Flight No ";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        });
    });
</script>