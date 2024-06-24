@if($airportTerminals->isNotEmpty())
    <table class="terminalsTable">
        <?php
        $airlineHandlingAirport = "";
        if(isset($airline->airlineHandlingAirports)){
            $airlineHandlingAirport = $airline->airlineHandlingAirports->where('airport_id',$h_airport->id)->first();
        }
        ?>
        @foreach($airportTerminals as $k => $airportTerminal)
            <?php
                $isChecked = "";
                if(isset($airlineHandlingAirport->airlineAirportTerminals)){
                    $terminals = $airlineHandlingAirport->airlineAirportTerminals;
                    $airportAssigned = $terminals->contains('airport_terminal_id', $airportTerminal->id);

                    $isChecked = $airportAssigned ? 'checked' : '';
                }

            ?>
            @if($k == 0)
                </tr>
            @endif
                <td>
                    <div class="form-check" style="margin-bottom: 0px;">
                        <label class="form-check-label" style="font-size: 14px;margin-bottom: 0px;" for="terminal_{{$airline->id.$airportTerminal->airport_id.$airportTerminal->id}}">
                            <input type="checkbox" {{$isChecked}} id="terminal_{{$airline->id.$airportTerminal->airport_id.$airportTerminal->id}}" class="form-check-input" terminal="{{$airportTerminal->id}}" airline="{{$airline->id}}" value="{{$airportTerminal->airport_id}}">{{ $airportTerminal->terminal_name }}
                        </label>
                    </div>
                	
				</td>
        @endforeach
        </tr>
    </table>
@else
    -
@endif