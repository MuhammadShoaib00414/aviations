@if($airportTerminals->isNotEmpty())
    <table class="terminalsTable border-0">
        <tr style="background-color:transparent !important;border:0px !important"> <!-- Start the first row -->
        @foreach($airportTerminals as $k => $airportTerminal)
            @if($k == 0 && $loop->first) <!-- Ensure it opens the row only once -->
                <tr style="background-color:transparent !important;border:0px !important">
            @endif
                <td>{{ $airportTerminal->terminal_name }}</td>
            @if($loop->last) <!-- Close the row after the last item -->
                </tr>
            @endif
        @endforeach
    </table>
@else
    -
@endif
