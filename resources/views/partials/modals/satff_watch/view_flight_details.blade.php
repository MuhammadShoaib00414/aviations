<div class="row justify-content-between">
    <div class="col-lg-8 col-sm-6">
        <div class="d-flex">
            <img class="w-90px" src="{{ asset('storage/airline_img/'.$flights[0]->airline_picture) }}">
            <div class="d-flex flex-column">
                <h4 class="mb-0">{{ $flights[0]->airline_name }}</h4>
                <h6 class="mb-0 fw-normal fs-7">{{ $flights[0]->airline_icao }} | {{ $flights[0]->airline_iata }}</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-sm-6">
        <div class="d-flex justify-content-center align-items-center h-100">
            <b>Station:</b> <div class="darkbluebg p-2 rounded ms-2 h-25px text-white lh-1">@php $airport=explode('|',$airport_name);  @endphp {{ $airport[0]??'' }}</div>
        </div>
    </div>
</div>
<div class="row mt-4">
    <div class="col-12">
    <div class="row">
        <h4 class="mb-0">Service Level Agreement</h4>
        <div class="col-lg-3 col-sm-6 mt-3 ">
            <div class="text-center">
                SLA
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 mt-3 ">
            <div class="text-center">
                Start Time
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 mt-3 ">
            <div class="text-center">
                End Time
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 mt-3 ">
            <div class="text-center">
            Duration 
            </div>
        </div>
    </div>
    @foreach ($flights as $key => $row)
          
        <div class="row">
            <div class="col-lg-3 col-sm-6 mt-2 px-1">
                <div class="{{ $row->abbr }} p-2 text-white text-center rounded d-flex justify-content-between" style="padding:0.5rem !important;">
                    <span class="d-flex">
                        <span class="IconCircle bg-white h-20px w-20px pt-0">@if($row->departure_service > 0) D @elseif($row->arrival_service > 0) A @elseif($row->turnaround_service > 0) T @else @endif</span>
                        <span class="ms-1">T-1</span>
                    </span>

                    <span>{{ $row->abbr }}-{{ ($row->dep_staff_req??0) + ($row->arr_staff_req??0) + ($row->turn_staff_req??0) }}</span>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 mt-2 px-1">
                <div class="blueShade2 text-white p-1 rounded text-center h-100">
                    <h5 class="mb-0 text-white fs-7">@if($row->departure_service > 0) {{ timeformate($row->dep_report_time) }} @elseif($row->arrival_service > 0) {{ timeformate($row->arr_report_time) }} @elseif($row->turnaround_service > 0) {{ timeformate($row->turn_report_time) }} @else @endif  </h4>
                    <h6 class="mb-0 text-white fw-normal fs-9">@if($row->departure_service > 0) {{ $row->dep_report_type }} @elseif($row->arrival_service > 0) {{ $row->arr_report_type }} @elseif($row->turnaround_service > 0) {{ $row->turn_report_type }} @else  @endif  </h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 mt-2 px-1">
                <div class="blueShade3 text-white p-1 rounded text-center h-100">
                    <h5 class="mb-0 text-white fs-7">@if($row->departure_service > 0) {{ timeformate($row->dep_release_time) }} @elseif($row->arrival_service > 0) {{ timeformate($row->arr_release_time) }} @elseif($row->turnaround_service > 0) {{ timeformate($row->turn_release_time) }} @else @endif</h4>
                        <h6 class="mb-0 text-white fw-normal fs-9">@if($row->departure_service > 0) {{ $row->dep_release_type }} @elseif($row->arrival_service > 0) {{ $row->arr_release_type }} @elseif($row->turnaround_service > 0) {{ $row->turn_release_type }} @else  @endif </h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 mt-2 px-1">
                <div class="blueShade4 text-white p-1 rounded text-center h-100 pt-3">
                    <h5 class="mb-0 text-white fs-7 h-100">
                        <?php
                        if($row->turnaround_service > 0){
                            if($row->turn_release_type == "Before Departure") {
                                $turn_report_time = $row->turn_report_time ? $row->turn_report_time : 0;
                                $turn_release_time = $row->turn_release_time ? $row->turn_release_time : 0;
                                $tur_duration =  ($turn_report_time - $turn_release_time);
                                echo formatMinutes($tur_duration);
                            }else
                            {
                                $turn_report_time = $row->turn_report_time ? $row->turn_report_time : 0;
                                $turn_release_time = $row->turn_release_time ? $row->turn_release_time : 0;
                                $tur_duration = ($turn_report_time + $turn_release_time);
                                echo formatMinutes($tur_duration);
                            }

                        }
                        if($row->arrival_service > 0){
                            if($row->arr_release_type == "Before Arrival") {
                                $arr_report_time = $row->arr_report_time ? $row->arr_report_time : 0;
                                $arr_release_time = $row->arr_release_time ? $row->arr_release_time : 0;
                                $arr_duration = ($arr_report_time - $arr_release_time);
                                echo formatMinutes($arr_duration);
                            }elseif($row->arr_release_type == "After Arrival") {
                                $arr_report_time = $row->arr_report_time ? $row->arr_report_time : 0;
                                $arr_release_time = $row->arr_release_time ? $row->arr_release_time : 0;
                                $arr_duration = ($arr_report_time + $arr_release_time);
                                echo formatMinutes($arr_duration);
                            }
                        }
                        if($row->departure_service > 0){
                            if($row->dep_release_type == "Before Departure") {
                                $dep_report_time = $row->dep_report_time ? $row->dep_report_time : 0;
                                $dep_release_time = $row->dep_release_time ? $row->dep_release_time : 0;
                                $dep_duration =  ($dep_report_time - $dep_release_time);
                                echo formatMinutes($dep_duration);
                            }elseif($row->dep_release_type == "After Departure") {
                                $dep_report_time = $row->dep_report_time ? $row->dep_report_time : 0;
                                $dep_release_time = $row->dep_release_time ? $row->dep_release_time : 0;
                                $dep_duration =  ($dep_report_time + $dep_release_time);
                                echo formatMinutes($dep_duration);
                            }
                        }
                    ?>
                    </h4>
                </div>
            </div>
        </div>
    @endforeach
    </div>
    {{-- <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="CKIN p-2 text-white text-center rounded d-flex justify-content-between" style="padding:0.5rem !important">
            <span class="d-flex">
                <span class="IconCircle bg-white h-20px w-20px pt-0">D</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>CKIN-3</span>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade2 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">2 h 30 m</h4>
            <h6 class="mb-0 text-white fw-normal fs-9">Before Departure</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade3 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">45 m</h4>
                <h6 class="mb-0 text-white fw-normal fs-9">Before Departure</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade4 text-white p-1 rounded text-center h-100 pt-3">
            <h5 class="mb-0 text-white fs-7 h-100">3 h 15 m</h4>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="ADMN p-2 text-white text-center rounded d-flex justify-content-between" style="padding:0.5rem !important">
            <span class="d-flex">
                <span class="IconCircle bg-white h-20px w-20px pt-0">D</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>ADMN-2</span>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade2 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">1 h 30 m</h4>
            <h6 class="mb-0 text-white fw-normal fs-9">Before Departure</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade3 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">30 m</h4>
                <h6 class="mb-0 text-white fw-normal fs-9">After Departure</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade4 text-white p-1 rounded text-center h-100 pt-3">
            <h5 class="mb-0 text-white fs-7 h-100">2 h</h4>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="GATE p-2 text-white text-center rounded d-flex justify-content-between" style="padding:0.5rem !important">
            <span class="d-flex">
                <span class="IconCircle bg-white h-20px w-20px pt-0">D</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>GATE-2</span>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade2 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">1 h</h4>
            <h6 class="mb-0 text-white fw-normal fs-9">Before Departure</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade3 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">0 m</h4>
                <h6 class="mb-0 text-white fw-normal fs-9">After Departure</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade4 text-white p-1 rounded text-center h-100 pt-3">
            <h5 class="mb-0 text-white fs-7 h-100">1 h</h4>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="TRC p-2 text-white text-center rounded d-flex justify-content-between" style="padding:0.5rem !important">
            <span class="d-flex">
                <span class="IconCircle bg-white h-20px w-20px pt-0">A</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>TRC-2</span>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade2 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">45 m</h4>
            <h6 class="mb-0 text-white fw-normal fs-9">Before Arrival</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade3 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">0 m</h4>
                <h6 class="mb-0 text-white fw-normal fs-9">After Arrival</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade4 text-white p-1 rounded text-center h-100 pt-3">
            <h5 class="mb-0 text-white fs-7 h-100">45 m</h4>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="LOFO p-2 text-white text-center rounded d-flex justify-content-between" style="padding:0.5rem !important">
            <span class="d-flex">
                <span class="IconCircle bg-white h-20px w-20px pt-0">A</span>
                <span class="ms-1">T-1</span>
            </span>

             <span>LOFO-2</span>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade2 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">20 m</h4>
            <h6 class="mb-0 text-white fw-normal fs-9">After Arrival</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade3 text-white p-1 rounded text-center">
            <h5 class="mb-0 text-white fs-7">1h 20 m</h4>
                <h6 class="mb-0 text-white fw-normal fs-9">After Arrival</h6>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mt-2 px-1">
        <div class="blueShade4 text-white p-1 rounded text-center h-100 pt-3">
            <h5 class="mb-0 text-white fs-7 h-100">1 h 40 m</h4>
        </div>
    </div> --}}
</div>