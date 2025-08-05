@if($airportTerminals->isNotEmpty())
    <table class="terminalsTable border-0">
        <tr style="background-color:transparent !important;border:0px !important"> <!-- Start the first row -->
            @foreach($airportTerminals as $k => $airportTerminal)
                <td>
                    {{ $airportTerminal->terminal_name }}
                    @if (!$loop->last)
                        |
                    @endif
                </td>
        @endforeach
    </table>
@else
    -
@endif
