<table class="table dataTable no-footer mt-4 tableStandard" id="ServiceTable">
    <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
            <th class="text-center align-middle text-nowrap px-5">Staff</th>
            <th class="text-center align-middle text-nowrap px-5">Station</th>
            <th class="text-center align-middle text-nowrap px-5">Airline</th>
            <th class="text-center align-middle text-nowrap px-5">Airports</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($groupedData as $index => $row)
            @foreach ($row['airlines'] as $airlineIndex => $airline)
                <tr>
                    @if ($airlineIndex === 0)
                        <td class="text-center align-middle">
                            {{ $index + 1 }}
                        </td>
                        <td class="text-center align-middle">
                            <a href="{{ $row['profile_link'] }}" target="_blank">{{ $row['staff_name'] }}</a>
                        </td>
                        <td class="text-center align-middle">
                            {{ $row['station'] }}
                        </td>
                    @else
                        <td class="text-center align-middle"></td>
                        <td class="text-center align-middle"></td>
                        <td class="text-center align-middle"></td>
                    @endif
                    <td class="text-center align-middle">
                        <div class="airline-option"
                            style="display: inline-flex; align-items: center; gap: 3px; width:fit-content;">
                            <span class="airline-option-iata">{{ $airline['iata'] }}</span>
                            <span>|</span>
                            <span class="airline-option-icao">{{ $airline['icao'] }}</span>
                            <span>|</span>
                            <span>{{ $airline['name'] }}</span>
                        </div>
                    </td>
                    <td class="text-center align-middle">{{ $airline['airports'] }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
