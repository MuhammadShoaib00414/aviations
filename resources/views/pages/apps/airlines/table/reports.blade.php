<table class="table mt-4 align-middle tableStandard" id="report_table">
    <thead>
        <tr>
            <th class="text-center px-3 align-middle text-nowrap">No.</th>
            <th class="text-center px-3 align-middle text-nowrap">Airline</th>
            <th class="text-center px-3 align-middle text-nowrap">IATA</th>
            <th class="text-center px-3 align-middle text-nowrap">ICAO</th>
            @if($groupByAirport)
                @foreach($headers as $header)
                    <th class="text-center px-3 align-middle text-nowrap">{{ ($header == 'Total')?' ':$header }}</th>
                @endforeach
            @else
                <th class="text-center px-3 align-middle text-nowrap">Total Flights</th>
                @foreach($headers as $header)
                    <th class="text-center px-3 align-middle text-nowrap">{{ $header }}</th>
                @endforeach
            @endif

        </tr>
    </thead>
    <tbody>
    @if(isset($records) && count($records) > 0)
        @foreach($records as $k => $record)
        <tr>
            <td class="text-center">{{ ($k + 1) }}</td>
            <td class="text-center">{!! $record['name'] !!}</td>
            <td class="text-center">{!! $record['iata'] !!}</td>
            <td class="text-center">{!! $record['icao'] !!}</td>

            @if($groupByAirport)
                @foreach ($headers as $header)
                    <td class="text-center">{!! $record[$header] ?? '0' !!}</td>
                @endforeach
            @else
                <td class="text-center">{!! $record['flights_count'] !!}</td>
                @foreach ($headers as $header)
                    <td class="text-center">{!! $record[$header] ?? '0' !!}</td>
                @endforeach
            @endif
        </tr>
        @endforeach
    @endif
    </tbody>
</table>
