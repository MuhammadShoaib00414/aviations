@if($airportTerminals->isNotEmpty())
    <table class="terminalsTable">
        @foreach($airportTerminals as $k => $airportTerminal)
            @if($k == 0)
                </tr> <!-- Close the previous row -->
            @endif
            {{-- 
            @if($k % 3 == 0)
                @if($k != 0)
                    </tr> <!-- Close the previous row -->
                @endif
                <tr> <!-- Start a new row -->
            @endif
            --}}
                <td>{{ $airportTerminal->terminal_name }}</td>
        @endforeach
        </tr> <!-- Close the last row if necessary -->
    </table>
@else
    -
@endif