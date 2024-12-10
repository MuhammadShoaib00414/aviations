@if($airportTerminals->isNotEmpty())
    <table class="terminalsTable  border-0">
        <?php
        $airlineHandlingAirport = "";
        if (isset($airline->airlineHandlingAirports)) {
            $airlineHandlingAirport = $airline->airlineHandlingAirports->where('airport_id', $h_airport->id)->first();
        }
        ?>
        @foreach($airportTerminals as $k => $airportTerminal)
            <?php
            $isChecked = "";
            if (isset($airlineHandlingAirport->airlineAirportTerminals)) {
                $terminals = $airlineHandlingAirport->airlineAirportTerminals;
                $airportAssigned = $terminals->contains('airport_terminal_id', $airportTerminal->id);

                $isChecked = $airportAssigned ? 'checked' : '';
            }
            ?>
            @if($k == 0)
                <tr style="background-color:transparent !important;border:0px !important">
            @endif
                <td>
                    <div class="form-check d-flex align-items-center">
                        <label class="form-check-label" style="font-size: 14px; margin-bottom: 0px;" for="terminal_{{$airline->id.$airportTerminal->airport_id.$airportTerminal->id}}">
                            {{ $airportTerminal->terminal_name }}
                        </label>
                        <input type="checkbox" {{ $isChecked }} id="terminal_{{$airline->id.$airportTerminal->airport_id.$airportTerminal->id}}" class="formCheckInput"
                               style="width:1.25rem; height: 1.25rem; margin-right: 0.5rem; margin-left: 4px;"
                               terminal="{{ $airportTerminal->id }}" airline="{{ $airline->id }}"
                               value="{{ $airportTerminal->airport_id }}">
                    </div>
                </td>
        @endforeach
            </tr>
    </table>
@else
    -
@endif
