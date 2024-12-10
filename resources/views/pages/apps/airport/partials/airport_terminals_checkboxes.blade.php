@if($airportTerminals->isNotEmpty())
    <table class="terminalsTable border-0">
        <?php
        $airlineHandlingAirport = "";
        if(isset($airline->airlineHandlingAirports)){
            $airlineHandlingAirport = $airline->airlineHandlingAirports->where('airport_id', $h_airport->id)->first();
        }
        ?>
        <tr style="background-color:transparent !important;border:0px !important"> <!-- Opening the <tr> tag -->
        @foreach($airportTerminals as $k => $airportTerminal)
            <?php
                $isChecked = "";
                if(isset($airlineHandlingAirport->airlineAirportTerminals)){
                    $terminals = $airlineHandlingAirport->airlineAirportTerminals;
                    $airportAssigned = $terminals->contains('airport_terminal_id', $airportTerminal->id);

                    $isChecked = $airportAssigned ? 'checked' : '';
                }
            ?>
            @if($k == 0 && $loop->first)
                <tr style="background-color:transparent !important;border:0px !important"> <!-- Ensuring a <tr> tag at the start of the loop -->
            @endif

            @if($isChecked != "")
                <td>
                    <div class="form-check d-flex align-items-center">
                        <label class="form-check-label" style="font-size: 14px; margin-bottom: 0px;" for="terminal_{{$airline->id.$airportTerminal->airport_id.$airportTerminal->id}}">
                            {{ $airportTerminal->terminal_name }}
                        </label>
                    </div>
                </td>
            @endif
        @endforeach
        </tr> <!-- Closing the <tr> tag after the loop -->
    </table>
@else
    -
@endif
