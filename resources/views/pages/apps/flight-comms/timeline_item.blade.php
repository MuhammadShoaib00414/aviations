@php
    $aircraft_aircraft_gate = '';

    if (!empty($item->aircraftType?->icao)) {
        $aircraft_aircraft_gate .= '| ' . "{$item->aircraftType?->icao}";
    }

    if (!empty($item->aircraft?->name)) {
        $aircraft_aircraft_gate .= ' | ' . $item->aircraft?->name;
    }

    $flight_delays = '';
    $delay_code_array = [];
    if (isset($item->flightDelays) && count($item->flightDelays) > 0) {
        if (count($item->flightDelays) > 1) {
            foreach ($item->flightDelays as $key => $delay) {
                if ($key == 0) {
                    $flight_delays .= $delay->delay_type;
                }
                if (!in_array($delay->delay_code, $delay_code_array) && count($delay_code_array) < 2) {
                    $delay_code_array[] = $delay->delay_code;
                    $flight_delays .= '/' . $delay->delay_code;
                }
            }
        } else {
            // foreach ($item->flightDelays as $key => $delay) {
            //     $flight_delays .= $delay->delay_type . $delay->delay_code . '/' . $delay->delay_date . ' | ';
            // }

            foreach ($item->flightDelays as $key => $delay) {
                $flight_delays .= $delay->delay_type . $delay->delay_code;
                $delay_date_arrays = explode('/', $delay->delay_date);
                foreach ($delay_date_arrays as $key => $delay_date) {
                    if (!in_array($delay_date, $delay_code_array) && count($delay_code_array) < 2) {
                        $delay_code_array[] = $delay_date;
                        $flight_delays .= '/' . $delay_date;
                    }
                }
            }
        }
    }

    $flight_delays = trim($flight_delays, '/');
@endphp

@php
    $leftLine = 'defaultLine';
    if ($item->chats_count > 0) {
        $leftLine = 'lightGrayLine';
    }

    $outbound = '';
    $outbound_html = '';
    $inbound = '';
    $inbound_html = '';

    if (in_array($item['departure_airport_id'], $h_airports)) {
        $outbound = 1;
        $delayTime = '';
        $std = (isset($item->std) and !empty($item->std) and $item->std != '--') ? formatTimestamps($item->std) : '';
        $atd = (isset($item->atd) and !empty($item->atd) and $item->atd != '--') ? formatTimestamps($item->atd) : '';
        $etd = (isset($item->etd) and !empty($item->etd) and $item->etd != '--') ? formatTimestamps($item->etd) : '';
        $sta = (isset($item->sta) and !empty($item->sta) and $item->sta != '--') ? formatTimestamps($item->sta) : '';
        if (isset($std) and !empty($std)) {
            $outbound_html .=
                '<div class="text-dark w-28px align-items"><div class="badge lightBlueBtn">STD</div></div>
                    <div class="ps-2 text-dark fs-xxl-6 fs-7 w-75px fw-semibold time-position"><span class="time-span-position">' .
                $std['day_time'] .
                '</span></div>';
        } else {
            $outbound_html .= '<div class="text-dark align-items" style="width:104px!important">&nbsp;</div>';
        }

        $obo_title = '';
        $obo_time = '';
        $obo_color = 'lightBlueBtn';
        $delay_color = '';
        if (isset($atd) and !empty($atd)) {
            $obo_title = 'ATD';
            $obo_time = $atd['day_time'];
            if (isset($std) and !empty($std)) {
                $stdC = \Carbon\Carbon::createFromTimeString($std['time']);
                $atdC = \Carbon\Carbon::createFromTimeString($atd['time']);
                if ($atdC->greaterThan($stdC)) {
                    $leftLine = 'redLine';
                    $obo_color = 'redBtn';
                    $delayTime = $stdC->diff($atdC)->format('%H:%I');
                    $delay_color = 'text-danger';
                } elseif ($atdC->lessThan($stdC)) {
                    $delay_color = 'text-success';
                    $leftLine = 'greenLine';
                    $obo_color = 'greenBtn';
                    $delayTime = $stdC->diff($atdC)->format('%H:%I');
                } else {
                    $leftLine = 'greenLine';
                    $obo_color = 'greenBtn';
                }
            }
        } elseif (isset($etd) and !empty($etd) and $etd != '--') {
            $obo_title = 'ETD';
            $obo_time = $etd['day_time'];
            $obo_color = 'yellowBtn';
        } elseif (isset($sta) and !empty($sta)) {
            $obo_title = 'STA';
            $obo_time = $sta['day_time'];
        }
        // elseif ((isset($std) and !empty($std))) {
        //     $obo_title = 'STD';
        //     $obo_time = $std['day_time'];
        // }

        $outbound_html .=
            '<div class="text-dark w-28px align-items"><div class="badge h-15px ' .
            $obo_color .
            '">' .
            $obo_title .
            '</div></div><div class="ps-2 text-dark fs-7 fs-xxl-6 w-75px fw-semibold time-position"><span class="time-span-position">' .
            $obo_time .
            '</span></div>';

        $outbound_html .=
            '<div class="text-danger fw-semibold fs-7 fs-xxl-6 align-items ms-2"><span style="position:absolute;bottom:2px">' .
            $flight_delays .
            '</span></div>';

        if (!empty($delayTime)) {
            $outbound_html .=
                '<div class="' .
                $delay_color .
                ' fw-semibold fs-7 fs-xxl-6 align-items" style="width: 36px;position:absolute;right:13px;bottom:0"><span style="position:absolute;bottom:2px;margin-left: 7px;">' .
                $delayTime .
                '</span></div>';
        }
    } elseif (in_array($item['arrival_airport_id'], $h_airports)) {
        $inbound = 1;
        $delay = '';
        $delay_title = '';
        $delay_color = '';

        $sta = (isset($item->sta) and !empty($item->sta) and $item->sta != '--') ? formatTimestamps($item->sta) : '';
        $ata = (isset($item->ata) and !empty($item->ata) and $item->ata != '--') ? formatTimestamps($item->ata) : '';
        $eta = (isset($item->eta) and !empty($item->eta) and $item->eta != '--') ? formatTimestamps($item->eta) : '';
        $std = (isset($item->std) and !empty($item->std) and $item->std != '--') ? formatTimestamps($item->std) : '';
        if (isset($sta) && !empty($sta)) {
            $inbound_html .=
                '<div class="text-dark w-28px align-items"><div class="badge lightBlueBtn">STA</div></div>
                    <div class="ps-2 text-dark fs-7 fs-xxl-6 w-75px fw-semibold time-position"><span class="time-span-position">' .
                $sta['day_time'] .
                '</span></div>';
        } else {
            $inbound_html .= '<div class="text-dark align-items" style="width:104px!important">&nbsp;</div>';
        }

        $ibo_title = '';
        $ibo_time = '';
        $ibo_color = 'lightBlueBtn';
        if (!empty($ata)) {
            $ibo_title = 'ATA';
            $ibo_time = $ata['day_time'];
            if (isset($sta) and !empty($sta)) {
                $staC = \Carbon\Carbon::createFromTimeString($sta['time']);
                $ataC = \Carbon\Carbon::createFromTimeString($ata['time']);
                $delay = $staC->diff($ataC)->format('%H:%I');
                // $delay = $staC->diffInMinutes($ataC);
                // $delay = $delay->format('%H:%I');
                if ($ataC->greaterThan($staC)) {
                    $delay_color = 'text-danger';
                    $delay_title = 'LIB';
                    $delay = $delay;
                    $ibo_color = 'redBtn';
                    $leftLine = 'redLine';
                } else {
                    if ($delay != '00:00') {
                        $delay_title = 'EIB';
                        $delay = $delay;
                        $delay_color = 'text-success';
                    } else {
                        $delay = '';
                    }
                    $ibo_color = 'greenBtn';
                    $leftLine = 'greenLine';
                }
            }
        } elseif (!empty($eta)) {
            $ibo_title = 'ETA';
            $ibo_time = $eta['day_time'];
            if (isset($sta) and !empty($sta)) {
                $staC = \Carbon\Carbon::createFromTimeString($sta['time']);
                $etaC = \Carbon\Carbon::createFromTimeString($eta['time']);
                $delay = $staC->diff($etaC)->format('%H:%I');
                if ($etaC->greaterThan($staC)) {
                    $delay_color = 'text-danger';
                    $delay = $delay;
                    $delay_title = 'LIB';
                } else {
                    if ($delay != '00:00') {
                        $delay = $delay;
                        $delay_title = 'EIB';
                        $delay_color = 'text-success';
                    } else {
                        $delay = '';
                    }
                }
            }
            $ibo_color = 'yellowBtn';
        } else {
            if (isset($std) && !empty($std)) {
                $inbound_html =
                    '<div class="text-dark w-28px align-items"><div class="badge lightBlueBtn">STD</div></div>
                        <div class="ps-2 text-dark fs-7 fs-xxl-6 w-75px fw-semibold time-position"><span class="time-span-position">' .
                    $std['day_time'] .
                    '</span></div>';
            } else {
                $inbound_html = '<div class="text-dark align-items" style="width:104px!important">&nbsp;</div>';
            }

            if (isset($sta) && !empty($sta)) {
                $ibo_title = 'STA';
                $ibo_time = $sta['day_time'];
            }
        }
        // elseif(isset($sta) && !empty($sta)) {
        //     $ibo_title = 'STA';
        //     $ibo_time = $sta['day_time'];
        // }

        $inbound_html .=
            '<div class="text-dark w-28px align-items"><div class="badge h-15px ' .
            $ibo_color .
            '">' .
            $ibo_title .
            '</div></div><div class="ps-2 text-dark fs-7 fs-xxl-6 w-75px fw-semibold time-position"><span class="time-span-position">' .
            $ibo_time .
            '</span></div>';

        // $inbound_html .= '<div class="'.$delay_color.' fw-semibold fs-7  align-items ms-2"><span style="position:absolute;bottom:2px">'.$delay_title.'</span></div>';

        if (!empty($delay)) {
            if ($delay_color == 'text-danger') {
                $inbound_html .=
                    '<div class="text-danger fw-semibold fs-7 fs-xxl-6  align-items ms-2"><span style="position:absolute;bottom:2px">' .
                    $flight_delays .
                    '</span></div>';
            }

            $inbound_html .=
                '<div class="' .
                $delay_color .
                ' fw-semibold fs-7 fs-xxl-6 align-items" style="width: 36px;position:absolute;right:13px;bottom:0"><span style="position:absolute;bottom:2px;margin-left: 7px;">' .
                $delay .
                '</span></div>';

            // $inbound_html .=
            //     '<div class="delaycode ' .
            //     $delay_color .
            //     ' fw-semibold fs-7 ps-4" style="padding-left:0.75rem !important;width:80px;"><span style="position: absolute;bottom: 5px;">' .
            //     $delay .
            //     '</span></div>';
        }
    }
@endphp
<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<a href="javascript:void(0);" onClick="hit_me({{ $item->id }})" id="{{ $item->id }}">
    <div
        class="timeline-item d-flex flex-column {{ $item->chats_count > 0 ? 'leftPanelItem' : '' }} {{ $flight_id == $item->id ? 'leftPanelItemActive' : '' }} {{ $item->status == 'Cancelled' ? 'min-h-65px cancelled-cross' : 'min-h-45px' }} pb-1">
        @if ($item->status == 'Cancelled')
            <!-- <div class="cancel-badge  redBtn2 ms-12 ps-2 mt-1">
                FLIGHT CANCELLED
            </div> -->
        @endif
        <div class="d-flex">
            <div class="departureIcon ps-3 pe-2 d-flex justify-content-center align-items-center h-45px">
                @if ($outbound)
                    <img class="mh-25px mw-30px" src="{{ asset('assets/media/logo/icon/outbound.png') }}">
                @else
                    <img class="mh-25px mw-30px" src="{{ asset('assets/media/logo/icon/inbound.png') }}">
                @endif
            </div>

            <div
                class="timeline-desc mt-1 w-370px {{ $item->status == 'Cancelled' ? 'cancelled' : '' }} {{ $leftLine }}">
                <div class="favorite-icon"
                data-id="{{ $item->id }}"
                onclick="toggleFavorite(this)"
                style="position: absolute; top: 8px; right: 8px; cursor: pointer; z-index: 10;">
               @if ($item->is_favorite)
                   <i class="bi bi-star-fill text-warning fs-5" style="color: #ffc107 !important;"></i>
               @else
                   <i class="bi bi-star text-muted fs-5" style="color: #6c757d !important;"></i>
               @endif
           </div>
                <div class="m-0 d-flex">
                    <div class="w-70px">
                        <img src="{{ asset('storage/airline_img/' . $item->airline?->picture) }}"
                            class="w-65px mh-21px">
                    </div>
                    <div class="two fs-xxl-7 fs-8 text-dark fw-bold ps-1 w-65px inline-flex">{{ $item->flight_info }}
                    </div>
                    <div class="two fs-xxl-7 fs-8 text-dark fw-bold ps-1 w-80px inline-flex">|
                        {{ $item->departureAirport->iata_code ?? '' }}-{{ $item->arrivalAirport->iata_code ?? '' }}
                    </div>
                    <div class="one fs-xxl-8 fs-9 text-dark ps-1 inline-flex">{{ $aircraft_aircraft_gate }}</div>

                    <div class="one fs-xxl-8 fs-9 text-dark ms-2 inline-flex cursor-pointer" 
                        id="msg-count-{{ $item->id }}"
                        onclick="window.location.href='/flight-comms?date=' + getCurrentDate() + '&flight_id={{ $item->id }}'"
                        style="height:20px;position:absolute;right: 20px;">
                        @if ($item->unseen_chats_count > 0)
                            <div class="badge badge-success "
                                style="font-size: 0.75rem;padding: 3px 6px;border-radius: 12px;">
                                {{ $item->unseen_chats_count }}</div>
                        @endif
                    </div>
                </div>

                <div class="m-0 d-flex">
                    {!! $outbound_html !!}

                    {!! $inbound_html !!}

                </div>
            </div>


        </div>
</a>

<script>
    function toggleFavorite(elem) {
    const flightId = elem.getAttribute('data-id');
    const wasFavorite = elem.innerHTML.includes('bi-star-fill');

    // Immediate UI update (optimistic update)
    elem.innerHTML = wasFavorite
        ? '<i class="bi bi-star text-muted fs-5" style="color: #6c757d !important;"></i>'
        : '<i class="bi bi-star-fill text-warning fs-5" style="color: #ffc107 !important;"></i>';

    // Disable the button during request to prevent rapid clicks
    elem.style.pointerEvents = 'none';

    fetch(`/flights/${flightId}/toggle-favorite`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
    })
    .then(async res => {
        if (!res.ok) {
            const error = await res.json();
            throw new Error(error.message || 'Failed to toggle favorite');
        }
        return res.json();
    })
    .then(data => {
        $('#flash-message-container').html(data.flasher);
        // Only update if server response differs from our optimistic update
        if ((data.status === 'added' && wasFavorite) || (data.status === 'removed' && !wasFavorite)) {
            elem.innerHTML = data.status === 'added'
                ? '<i class="bi bi-star-fill text-warning fs-5" style="color: #ffc107 !important;"></i>'
                : '<i class="bi bi-star text-muted fs-5" style="color: #6c757d !important;"></i>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // Revert to original state if error occurs
        elem.innerHTML = wasFavorite
            ? '<i class="bi bi-star-fill text-warning fs-5" style="color: #ffc107 !important;"></i>'
            : '<i class="bi bi-star text-muted fs-5" style="color: #6c757d !important;"></i>';
    })
    .finally(() => {
        elem.style.pointerEvents = 'auto';
    });
}
    // function toggleFavorite(el) {
    //     const flightId = el.getAttribute('data-id');
    //     console.log(flightId);
        // fetch(`/flights/${flightId}/toggle-favorite`, {
        //     method: 'POST',
        //     headers: {
        //         'Content-Type': 'application/json',
        //         'X-CSRF-TOKEN': '{{ csrf_token() }}'
        //     },
        // })
        // .then(res => res.json())
        // .then(data => {
        //     const icon = el.querySelector('i');
        //     if (data.is_favorite) {
        //         icon.className = 'bi bi-star-fill text-warning fs-5';
        //     } else {
        //         icon.className = 'bi bi-star text-muted fs-5';
        //     }
        // });
    // }
//     function toggleFavorite(elem) {
//     const flightId = elem.getAttribute('data-id');
//         // console.log(flightId);

//     fetch(`/flights/${flightId}/toggle-favorite`, {
//         method: 'POST',
//         headers: {
//             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
//             'Accept': 'application/json',
//             'Content-Type': 'application/json',
//         },
//     })
//     .then(res => res.json())
//     .then(data => {
//         $('#flash-message-container').html(data.flasher);

//         if (data.status === 'added') {
//             elem.innerHTML = '<i class="bi bi-star-fill text-warning fs-5" style="color: #ffc107 !important;"></i>';
//         } else {
//             elem.innerHTML = '<i class="bi bi-star text-muted fs-5" style="color: #6c757d !important;"></i>';
//         }
//     })
//     .catch(error => console.error('Error:', error));
// }

function getCurrentDate() {
    const date = new Date();
    const day = String(date.getDate()).padStart(2, '0');
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const month = monthNames[date.getMonth()];
    const year = date.getFullYear();
    return `${day}-${month}-${year}`;
}
</script>
