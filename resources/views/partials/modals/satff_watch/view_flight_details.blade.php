@if (isset($sla[0]))
    <div class="row justify-content-between align-items-center">
        <div class="col-lg-3 col-sm-6">
            <div class="d-flex">
                <img style="max-width: 80px; max-height: 35px;"
                    src="{{ asset('storage/airline_img/' . $sla[0]->airline_picture) }}">
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 text-center">
            <h4 class="mb-0 text-center">{{$airport_name}}</h4>
        </div>
        <div class="col-lg-3 col-sm-6 pe-2">
            <div class="d-flex justify-content-end align-items-center h-100">
                @php
                    $logo = \App\Models\ClientConfiguration::first();
                @endphp
                <a href="{{ route('dashboard') }}" class="d-flex">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-30px mw-80px">
                </a>
                {{-- <div class="darkbluebg p-2 rounded ms-2 h-25px text-white lh-1">@php $airport=explode('|',$airport_name);  @endphp {{ $airport[0] ?? '' }}
                </div> --}}
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-12">
            <div class="row">
                <div class="col-lg-4 col-sm-6 mt-3 ">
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
                <div class="col-lg-2 col-sm-6 mt-3 ">
                    <div class="text-center">
                        Duration
                    </div>
                </div>
            </div>
            @foreach ($sla as $key => $row)
                <div class="row">
                    <div class="col-lg-4 col-sm-6 mt-2 px-1">
                        <div class="{{ $row->abbr }} p-2 text-white text-center rounded d-flex justify-content-between"
                            style="padding:0.5rem !important;">
                            <span class="d-flex">
                                <span class="IconCircle bg-white h-20px w-20px pt-0">
                                    @if ($row->departure_service > 0)
                                        D
                                    @elseif($row->arrival_service > 0)
                                        A
                                    @elseif($row->turnaround_service > 0)
                                        T
                                    @else
                                    @endif
                                </span>
                                <span class="ms-1">T-1</span>
                            </span>

                            <span>{{ $row->abbr }}-{{ ($row->dep_staff_req ?? 0) + ($row->arr_staff_req ?? 0) + ($row->turn_staff_req ?? 0) }}</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mt-2 px-1">
                        <div class="blueShade2 text-white p-1 rounded text-center h-100">
                            <h5 class="mb-0 text-white fs-7">
                                @if ($row->departure_service > 0)
                                    {{ $row->dep_report_time == 0 ? '0m' : timeformate($row->dep_report_time) }}
                                @elseif($row->arrival_service > 0)
                                    {{ $row->arr_report_time == 0 ? '0m' : timeformate($row->arr_report_time) }}
                                @elseif($row->turnaround_service > 0)
                                    {{ $row->turn_report_time == 0 ? '0m' : timeformate($row->turn_report_time) }}
                                @else
                                @endif
                                </h4>
                                <h6 class="mb-0 text-white fw-normal fs-9">
                                    @if ($row->departure_service > 0)
                                        {{ $row->dep_report_type }}
                                    @elseif($row->arrival_service > 0)
                                        {{ $row->arr_report_type }}
                                    @elseif($row->turnaround_service > 0)
                                        {{ $row->turn_report_type }}
                                    @else
                                    @endif
                                </h6>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mt-2 px-1">
                        <div class="blueShade3 text-white p-1 rounded text-center h-100">
                            <h5 class="mb-0 text-white fs-7">
                                @if ($row->departure_service > 0)
                                    {{ $row->dep_release_time == 0 ? '0m' : timeformate($row->dep_release_time) }}
                                @elseif($row->arrival_service > 0)
                                    {{ $row->arr_release_time == 0 ? '0m' : timeformate($row->arr_release_time) }}
                                @elseif($row->turnaround_service > 0)
                                    {{ $row->turn_release_time == 0 ? '0m' : timeformate($row->turn_release_time) }}
                                @else
                                @endif
                                </h4>
                                <h6 class="mb-0 text-white fw-normal fs-9">
                                    @if ($row->departure_service > 0)
                                        {{ $row->dep_release_type }}
                                    @elseif($row->arrival_service > 0)
                                        {{ $row->arr_release_type }}
                                    @elseif($row->turnaround_service > 0)
                                        {{ $row->turn_release_type }}
                                    @else
                                    @endif
                                </h6>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-2 px-1">
                        <div class="blueShade4 text-white p-1 rounded text-center h-100 pt-3">
                            <h5 class="mb-0 text-white fs-7 h-100">
                                <?php
                                if ($row->turnaround_service > 0) {
                                    if ($row->turn_release_type == 'Before Departure') {
                                        $turn_report_time = $row->turn_report_time ? $row->turn_report_time : 0;
                                        $turn_release_time = $row->turn_release_time ? $row->turn_release_time : 0;
                                        $tur_duration = $turn_report_time - $turn_release_time;
                                        echo formatMinutes($tur_duration);
                                    } else {
                                        $turn_report_time = $row->turn_report_time ? $row->turn_report_time : 0;
                                        $turn_release_time = $row->turn_release_time ? $row->turn_release_time : 0;
                                        $tur_duration = $turn_report_time + $turn_release_time;
                                        echo formatMinutes($tur_duration);
                                    }
                                }
                                if ($row->arrival_service > 0) {
                                    if ($row->arr_release_type == 'Before Arrival') {
                                        $arr_report_time = $row->arr_report_time ? $row->arr_report_time : 0;
                                        $arr_release_time = $row->arr_release_time ? $row->arr_release_time : 0;
                                        $arr_duration = abs($arr_report_time - $arr_release_time);
                                        echo formatMinutes($arr_duration);
                                    } elseif ($row->arr_release_type == 'After Arrival') {
                                        $arr_report_time = $row->arr_report_time ? $row->arr_report_time : 0;
                                        $arr_release_time = $row->arr_release_time ? $row->arr_release_time : 0;
                                        $arr_duration = abs($arr_report_time - $arr_release_time);
                                        echo formatMinutes($arr_duration);
                                    }
                                }
                                if ($row->departure_service > 0) {
                                    if ($row->dep_release_type == 'Before Departure') {
                                        $dep_report_time = $row->dep_report_time ? $row->dep_report_time : 0;
                                        $dep_release_time = $row->dep_release_time ? $row->dep_release_time : 0;
                                        $dep_duration = abs($dep_report_time - $dep_release_time);
                                        echo formatMinutes($dep_duration);
                                    } elseif ($row->dep_release_type == 'After Departure') {
                                        $dep_report_time = $row->dep_report_time ? $row->dep_report_time : 0;
                                        $dep_release_time = $row->dep_release_time ? $row->dep_release_time : 0;
                                        $dep_duration = $dep_report_time + $dep_release_time;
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
    </div>
@endif
