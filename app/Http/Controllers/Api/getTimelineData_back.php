public function getTimelineData(Request $request)
    {
        /*$flag = true;
        while ($flag) {
            $sequence_flag = 0;
            $sf = SequenceFlag::select('sequence_flag')->first();
            if (!empty($sf) && $sf->sequence_flag == 1) {
                $flag = false;
            }
        }*/
        $h_airports             = Airport::where('handling_airport', 1)->pluck('id')->toArray();
        $currentDate            = Carbon::now();
        $startOfDay             = $currentDate->startOfDay();
        $endOfDay               = $currentDate->copy()->endOfDay();
        $startDate              = Carbon::parse($request->get('start_date', $startOfDay));
        $endDate                = Carbon::parse($request->get('end_date', $endOfDay));
        $airline_id             = $request->get('airline');
        $airport_id             = $request->get('airport');
        $data                   = [];
        $departure_flights_all  = [];
        $arrival_flights_all    = [];
        $flights_all            = [];

        $flightSchedules        = FlightSequences::with('departureAirport', 'arrivalAirport', 'airline', 'aircraft', 'aircraft.aircraftType:id,icao')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('scheduled_arrival_time', '>=', $startDate)
                    ->where('scheduled_departure_time', '<=', $endDate);
            });
        if ($airport_id) {
            $flightSchedules    = $flightSchedules->where(function ($query) use ($airport_id) {
                $query->whereIn('departure_airport_id', $airport_id)
                    ->orWhereIn('arrival_airport_id', $airport_id);
            });
        }

        $flightSchedules        = $flightSchedules
            ->orderBy('airline_id', 'ASC')
            ->orderBy('row', 'ASC')
            ->orderBy('column', 'ASC')
            ->get();
            dd("Wor");

        foreach ($flightSchedules as $schedule) {

            $flightDatetime = Carbon::parse($schedule->flight->flight_datetime);
            $departureTime  = Carbon::parse($schedule->scheduled_departure_time);
            $arrivalTime    = Carbon::parse($schedule->scheduled_arrival_time);

            $start_datetime = [
                (string)$departureTime->year,
                $departureTime->month - 1,
                (string)$departureTime->day,
                (string)$departureTime->hour,
                $departureTime->minute,
                0
            ];
            $end_datetime   = [
                (string)$arrivalTime->year,
                $arrivalTime->month - 1,
                (string)$arrivalTime->day,
                (string)$arrivalTime->hour,
                $arrivalTime->minute,
                0
            ];

            $departureAirport       = $schedule->departureAirport?->iata_code;
            $arrivalAirport         = $schedule->arrivalAirport?->iata_code ?? '';
            $flight_info            = $schedule->flight_info;
            $aircraft_regisration   = $schedule->flight->aircraft?->name;
            $aircraft_type_icao     = $schedule->flight->aircraftType?->icao ? '(' . $schedule->flight->aircraftType?->icao . ')' : '&nbsp;';
            $departure_class        = '';
            $arrival_class          = '';
            $HAFirstLetter          = '';

            $depBlueBlink           =   "";
            $arrBlueBlink           =   "";

            if ($schedule->flight?->update_atd) {
                $depBlueBlink  =   "&nbsp;<div class='custom-spinner' role='status'><span class='visually-hidden'>Loading...</span></div>";
            }

            if ($schedule->flight?->update_ata) {
                $arrBlueBlink  =   "<div class='custom-spinner' role='status'><span class='visually-hidden'>Loading...</span></div>&nbsp;";
            }

            if ($schedule->departureAirport?->handling_airport === 1) {
                $departure_class    = 'handling_station';
                $HAFirstLetter      = $departureAirport;
            }
            if ($schedule->arrivalAirport?->handling_airport === 1) {
                $arrival_class      = 'handling_station';
                $HAFirstLetter      = $arrivalAirport;
            }

            $temp_airline = substr($flight_info, 0, 2);

            if ($temp_airline === 'EZ') {
                $temp_airline = 'U2';
            }
            if ($temp_airline === 'EJ') {
                $temp_airline = 'EC';
            }

            if (!empty($airline_id)) {
                $airline            = Airline::where('iata', $temp_airline)->whereIn('id', $airline_id)
                    ->where('active', 'Y')->first();
            } else {
                $airline            = Airline::where('iata', $temp_airline)->where('active', 'Y')->first();
            }

            if (empty($airline)) {
                continue;
            }

            $airline_picture        = $airline_name = '';
            if ($airline) {
                $airline_picture    = $airline->picture ?? '';
                $airline_name       = $airline->name ?? '';
            }

            if ($schedule->flight?->created_by_email == 1) {
                $className = 'created_by_email'; //blue
            } elseif ($schedule->flight?->created_by_email == 13) {
                $className = 'edited_by_email'; // brown
            } elseif ($schedule->flight?->created_by_email == 2) {
                $className = 'manually_created'; // orange
            } elseif ($schedule->flight?->created_by_email == 0) {
                $className = 'available'; // black
            } elseif ($schedule->flight?->created_by_email == 3) {
                $className = 'edited'; // purple
            } elseif ($schedule->flight?->created_by_email == 4) {
                $className = 'on_time'; // both on green
            } elseif ($schedule->flight?->created_by_email == 5) {
                $className = 'delayed'; // both delayed red
            } elseif ($schedule->flight?->created_by_email == 6) {
                $className = 'et_delayed'; // both delayed light_brown
            } elseif ($schedule->flight?->created_by_email == 7) {
                $className = 'on_time-delayed'; // green - red
            } elseif ($schedule->flight?->created_by_email == 8) {
                $className = 'on_time-et_delayed'; // green - light_brown
            } elseif ($schedule->flight?->created_by_email == 9) {
                $className = 'delayed-on_time'; // red - green
            } elseif ($schedule->flight?->created_by_email == 10) {
                $className = 'et_delayed-on_time'; // light_brown - green
            } elseif ($schedule->flight?->created_by_email == 11) {
                $className = 'et_delayed-available'; // brown - black
            } elseif ($schedule->flight?->created_by_email == 12) {
                $className = 'available-et_delayed'; // black - brown
            } elseif ($schedule->flight?->created_by_email == 14) {
                $className = 'available-on_time'; // black - green
            } elseif ($schedule->flight?->created_by_email == 15) {
                $className = 'on_time-available'; // green - black
            } elseif ($schedule->flight?->created_by_email == 16) {
                $className = 'et_delayed-on_time';
            } elseif ($schedule->flight?->created_by_email == 17) {
                $className = 'on_time-et_delayed';
            } elseif ($schedule->flight?->created_by_email == 18) {
                $className = 'available-delayed';
            } elseif ($schedule->flight?->created_by_email == 19) {
                $className = 'delayed-available';
            } elseif ($schedule->flight?->created_by_email == 20) {
                $className = 'on_time-edited_by_email';
            } elseif ($schedule->flight?->created_by_email == 21) {
                $className = 'edited_by_email-on_time';
            } elseif ($schedule->flight?->created_by_email == 22) {
                $className = 'delayed-edited_by_email';
            } elseif ($schedule->flight?->created_by_email == 23) {
                $className = 'edited_by_email-delayed';
            } elseif ($schedule->flight?->created_by_email == 24) {
                $className = 'delayed-et_on_time';
            } elseif ($schedule->flight?->created_by_email == 25) {
                $className = 'et_on_time-delayed';
            } elseif ($schedule->flight?->created_by_email == 26) {
                $className = 'diversion';
            } elseif ($schedule->flight?->status == 'Cancelled') {
                $className = 'cancelled'; // light_brown - green
            } else {
                $className = 'created_by_email';
            }

            if ($schedule->flight?->status == 'Cancelled' and $schedule->flight?->cancellation_reason == 'By Crawler') {
                $className = $className . ' cross-background ';
            }

            $sort_order             = $HAFirstLetter . $schedule->row;

            $delayTime              =   "";
            $tooltip_timings_dep    =   '';
            $delay_color            =   "";
            $tooltip_timings_arr    =   '';

            $tooltip_timings        =   "";
            if (in_array($schedule->flight?->departure_airport_id, $h_airports)) {
                if(isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                    $tooltip_timings .= 'STD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->std)['day_time'] . '</span> ';
                }

                if(isset($schedule->flight?->atd) and !empty($schedule->flight?->atd) and $schedule->flight?->atd != "--") {
                    $text_clr_class = "";
                    if (isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                        $stdC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->std)['time']);
                        $atdC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->atd)['time']);
                        if ($atdC->greaterThan($stdC)) {
                            $delayTime = $stdC->diff($atdC)->format('%H:%I');
                            $delay_color = "text-danger";
                            $text_clr_class = "text-danger";
                        } elseif($atdC->lessThan($stdC)){
                            $delay_color = "text-success";
                            $text_clr_class = "text-success";
                            $delayTime = $stdC->diff($atdC)->format('%H:%I');
                        }
                    }
                    $tooltip_timings .= '| <span class="'.$text_clr_class.'">ATD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->atd)['day_time'] . '</span></span>';
                }elseif(isset($schedule->flight?->etd) and !empty($schedule->flight?->etd) and $schedule->flight?->etd != "--") {
                    $text_clr_class = "text-warning";
                    $tooltip_timings .= '| <span class="'.$text_clr_class.'">ETD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->etd)['day_time'] . '</span></span>';
                }elseif(isset($schedule->flight?->ptd) and !empty($schedule->flight?->ptd) and $schedule->flight?->ptd != "--") {
                    $tooltip_timings .= '| PTD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->ptd)['day_time'] . '</span>';
                } elseif(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                    $tooltip_timings .= '| STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['day_time'] . '</span>';
                }
                // elseif(isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                //     $tooltip_timings .= '| STD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->std)['day_time'] . '</span>';
                // }

                //Delay Code Begin
                $flight_delays_master   = FlightDelays::where('flight_id', '=', $schedule->flight?->id)->get();
                $delays_html            = "";
                if($flight_delays_master->isNotEmpty()) {
                    $delay_code_array = [];
                    if (count($flight_delays_master) > 1) {
                        $flight_delays  =   "";
                        foreach ($flight_delays_master as $key => $flight_delay) {
                            if ($key == 0) {
                                $flight_delays .= $flight_delay->delay_type;
                            }
                            if (!in_array($flight_delay->delay_code, $delay_code_array) && count($delay_code_array) < 3) {
                                $delay_code_array[] = $flight_delay->delay_code;
                                $flight_delays .= '/'.$flight_delay->delay_code;
                            }

                        }
                        if (!empty($delayTime)) {
                            $delayTime = "<span> ".$delayTime."</span>";
                        }
                        $delays_html    .= '<div class="text-danger">'.$flight_delays.$delayTime.'</div>';
                    } else {
                        if (!empty($delayTime)) {
                            $delayTime = "<span> ".$delayTime."</span>";
                        }
                        foreach ($flight_delays_master as $flight_delay) {
                            $delays_html    .= '<div class="text-danger">'.$flight_delay->delay_type.$flight_delay->delay_code.'/'.$flight_delay->delay_date.$delayTime.'</div>';
                        }
                    }

                }
                //Delay Code End
            } elseif (in_array($schedule->flight?->arrival_airport_id, $h_airports)) {
                if(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                    $tooltip_timings .= 'STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['day_time'] . '</span> ';
                }

                if(isset($schedule->flight?->ata) and !empty($schedule->flight?->ata) and $schedule->flight?->ata != "--") {
                    $text_clr_class = "";
                    if (isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                        $staC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->sta)['time']);
                        $ataC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->ata)['time']);
                        $delayTime = $staC->diff($ataC)->format('%H:%I');

                        if ($ataC->greaterThan($staC)) {
                            $delay_color = 'text-danger';
                            $text_clr_class =   'text-danger';
                        } else {
                            if ($delayTime != '00:00') {
                                $delay_color = 'text-success';
                                $text_clr_class =   'text-success';
                            } else {
                                $delayTime = '';
                            }
                        }
                    }

                    $tooltip_timings .= '| <span class="'.$text_clr_class.'">ATA <span style="font-size: 10px">' . formatTimestamps($schedule->flight?->ata)['day_time'] . '</span></span>';

                }elseif(isset($schedule->flight?->eta) and !empty($schedule->flight?->eta) and $schedule->flight?->eta != "--") {
                    $text_clr_class = "text-warning";
                    if (isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                        $staC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->sta)['time']);
                        $etaC = \Carbon\Carbon::createFromTimeString(formatTimestamps($schedule->flight?->eta)['time']);
                        $delayTime = $staC->diff($etaC)->format('%H:%I');

                        if ($etaC->greaterThan($staC)) {
                            $delay_color = 'text-danger';
                        } else {
                            if ($delayTime != '00:00') {
                                $delay_color = 'text-success';
                            } else {
                                $delayTime = '';
                            }
                        }
                    }

                    $tooltip_timings .= '| <span class="'.$text_clr_class.'">ETA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->eta)['day_time'] . '</span></span>';
                }elseif(isset($schedule->flight?->pta) and !empty($schedule->flight?->pta) and $schedule->flight?->pta != "--") {
                    $tooltip_timings .= '| PTA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->pta)['day_time'] . '</span>';
                } else {
                    $tooltip_timings = "";
                    if(isset($schedule->flight?->std) and !empty($schedule->flight?->std) and $schedule->flight?->std != "--") {
                        $tooltip_timings .= 'STD <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->std)['day_time'] . '</span> ';
                    }

                    if(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                        $tooltip_timings .= '| STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['day_time'] . '</span>';
                    }
                }
                // elseif(isset($schedule->flight?->sta) and !empty($schedule->flight?->sta) and $schedule->flight?->sta != "--") {
                //     $tooltip_timings .= '| STA <span style="color: black; font-size: 10px">' . formatTimestamps($schedule->flight?->sta)['day_time'] . '</span>';
                // }

                //Delay Code Begin
                $flight_delays_master   = FlightDelays::where('flight_id', '=', $schedule->flight?->id)->get();
                $delays_html            = "";
                if($flight_delays_master->isNotEmpty()) {
                    $delay_code_array = [];
                    if (count($flight_delays_master) > 1) {
                        $flight_delays  =   "";
                        foreach ($flight_delays_master as $key => $flight_delay) {
                            if ($key == 0) {
                                $flight_delays .= $flight_delay->delay_type;
                            }
                            if (!in_array($flight_delay->delay_code, $delay_code_array) && count($delay_code_array) < 3) {
                                $delay_code_array[] = $flight_delay->delay_code;
                                $flight_delays .= '/'.$flight_delay->delay_code;
                            }

                        }
                        if (!empty($delayTime)) {
                            $delayTime = '<span class="'.$delay_color.'"> '.$delayTime."</span>";
                        }
                        $delays_html    .= '<div class="text-danger">'.$flight_delays.$delayTime.'</div>';
                    } else {
                        if (!empty($delayTime)) {
                            $delayTime = "<span> ".$delayTime."</span>";
                        }
                        foreach ($flight_delays_master as $flight_delay) {
                            $delays_html    .= '<div class="text-danger">'.$flight_delay->delay_type.$flight_delay->delay_code.$delayTime.'</div>';
                        }
                    }

                }
                //Delay Code End
            }

            $pax_tooltip    = '';
            $total_value    = 0;
            $total_bags     = 0;
            if (!empty($schedule->flight?->sector_ldm) && $schedule->flight?->sector_ldm != '-') {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $total_value += is_numeric($item->pax_a_actual) ? $item->pax_a_actual : 0;
                    $total_value += is_numeric($item->pax_c_actual) ? $item->pax_c_actual : 0;
                    $total_value += is_numeric($item->pax_w_actual) ? $item->pax_w_actual : 0;
                    $total_value += is_numeric($item->pax_y_actual) ? $item->pax_y_actual : 0;
                    $total_bags += is_numeric($item->baggage_pcs) ? $item->baggage_pcs : 0;
                }
            }
            $total_value += is_numeric($schedule->flight?->pax_a_actual) ? $schedule->flight?->pax_a_actual : 0;
            $total_value += is_numeric($schedule->flight?->pax_c_actual) ? $schedule->flight?->pax_c_actual : 0;
            $total_value += is_numeric($schedule->flight?->pax_w_actual) ? $schedule->flight?->pax_w_actual : 0;
            $total_value += is_numeric($schedule->flight?->pax_y_actual) ? $schedule->flight?->pax_y_actual : 0;
            $total_bags += is_numeric($schedule->flight?->baggage_pcs) ? $schedule->flight?->baggage_pcs : 0;

            $total_value_inf = 0;
            if (!empty($schedule->flight?->sector_ldm) && $schedule->flight?->sector_ldm != '-') {
                foreach ($schedule->flight?->sector_ldm as $item) {
                    $total_value_inf += is_numeric($item->pax_inf_actual) ? $item->pax_inf_actual : 0;
                }
            }
            $total_value_inf += is_numeric($schedule->flight?->pax_inf_actual) ? $schedule->flight?->pax_inf_actual : 0;

            if ($schedule->flight?->airline?->flag_mvt_ldm == 1) {
                $pax_tooltip = 'PAX: ' . $schedule->flight?->pax_mvt_total . ' + ' . $schedule->flight?->pax_inf_actual . 'INF';
            } else {
                if ($total_value == 0 and $total_value_inf == 0) {
                } else {
                    $pax_tooltip = 'PAX: ' . $total_value;
                    if ($total_value_inf) {
                        $pax_tooltip .= ' + ' . $total_value_inf . ' INF';
                    } else {
                        $pax_tooltip .= ' + 0 INF';
                    }
                }
            }

            $tooltip_html = '<div class="fs-8 pt-0"><img src="' . asset('storage/airline_img/' . $airline_picture) . '" class="w-60px mt-n1 mb-2" alt="" /><br>
                                <div class="w-150px ms-2">' . $flight_info . ' | ' . ($schedule->flight?->call_sign ?? '-') . '</div>
                                <div class="w-150px ms-2"> ' . $departureAirport . '<img src="' . asset('assets/media/1.png') . '" class="w-20px mx-3" alt="" /> ' . $arrivalAirport . '</div>
                                ' . ($aircraft_regisration ? $aircraft_regisration . " | " : "") . (str_replace(['(', ')'], ['', ''], $aircraft_type_icao)) . '
                                <br>' . $tooltip_timings . '<br>' . $delays_html . '
                                <div class="text-nowrap">' . $pax_tooltip . '<br>' . (!empty($total_bags) ? 'BAGS: ' . $total_bags . ' PCs' : '') . '</div>
                                <!--PCL : 1WCHS | 1VIP | 1UMNR-->
                              </div>';

            $data[] = [
                'start_date'    => $start_datetime,
                'end_date'      => $end_datetime,
                'group'         => "<a data-airline='{$airline_name}' data-num='{$sort_order}' target='_blank' href='".route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit'])."'><img class='fleetwatch-airline-logo' src='" . asset('storage/airline_img/' . $airline_picture) . "' alt='{$airline_name}'/></a>",
                'className'     => $className,
                'content'       => "<div id='flight-{$schedule->flight->id}' class='row fw-flight-item context-menu-one' onclick='openModal({$schedule->flight->id}) ' data-bs-toggle='tooltip' data-bs-html='true' title='" . $tooltip_html . "'>
                                    <div class='col-sm-12 flightStandard'>
                                        <span class='flight_number_box_left {$departure_class}'>$departureAirport$depBlueBlink</span>
                                        <span class='flight_number_box_center'><div class='flight_info_top'>{$flight_info}</div>
                                            <div class='flight_info_bottom'>{$aircraft_regisration}{$aircraft_type_icao}</div>
                                        </span>
                                        <span class='flight_number_box_right {$arrival_class}'>$arrBlueBlink$arrivalAirport</span>
                                    </div>
                                 </div>",
                'std'           => formatTimestamps($schedule->flight?->std),
                'ptd'           => formatTimestamps($schedule->flight?->ptd),
                'etd'           => formatTimestamps($schedule->flight?->etd),
                'atd'           => formatTimestamps($schedule->flight?->atd),
                'etot'          => formatTimestamps($schedule->flight?->etot),
                'sta'           => formatTimestamps($schedule->flight?->sta),
                'pta'           => formatTimestamps($schedule->flight?->pta),
                'eta'           => formatTimestamps($schedule->flight?->eta),
                'ata'           => formatTimestamps($schedule->flight?->ata),
                'abn'           => formatTimestamps($schedule->flight?->abn),
                'tdn'           => formatTimestamps($schedule->flight?->tdn)
            ];
        }

        $jsonData['jsonData']       = $data;
        $jsonData['success']        = true;
        return response()->json($jsonData);

    }