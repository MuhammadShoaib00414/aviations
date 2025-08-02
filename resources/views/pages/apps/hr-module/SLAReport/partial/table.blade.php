<table class="table dataTable no-footer mt-4 tableStandard" id="ServiceTable">
    <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
            <th class="text-center align-middle text-nowrap px-5">Staff</th>
            <th class="text-center align-middle text-nowrap px-5">Station</th>
            <th class="text-center align-middle text-nowrap px-5">Department</th>
            <th class="text-center align-middle text-nowrap px-5">Designation</th>
            <th class="text-center align-middle text-nowrap px-5">Airline</th>
            <th class="text-center align-middle text-nowrap px-5">Airports</th>
            @foreach ($services as $service)
                <th class="text-center align-middle text-nowrap px-5">{{ $service->abbr }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($groupedData as $index => $row)
            @foreach ($row['airport_records'] as $i => $item)
                <tr>
                    @if ($i === 0)
                        <td class="text-center align-middle">
                            {{ $index + 1 }}
                        </td>
                        <td class="text-center align-middle">
                            <a href="{{ $row['profile_link'] }}" target="_blank">{{ $row['staff_name'] }}</a>
                        </td>
                        <td class="text-center align-middle">
                            {{ $row['station'] }}
                        </td>
                        <td class="text-center align-middle">
                            {{ $row['department'] }}
                        </td>
                        <td class="text-center align-middle">
                            {{ $row['position'] }}
                        </td>
                    @else
                        <td class="text-center align-middle"></td>
                        <td class="text-center align-middle"></td>
                        <td class="text-center align-middle"></td>
                        <td class="text-center align-middle"></td>
                        <td class="text-center align-middle"></td>
                    @endif
                    <td class="text-center align-middle">
                        <div class="airline-option" style="display: inline-flex; align-items: center; gap: 3px; ">
                            <span class="airline-option-iata">{{ $item['airline_iata'] }}</span>
                            <span>|</span>
                            <span class="airline-option-icao">{{ $item['airline_icao'] }}</span>
                            <span>|</span>
                            {{-- <span>{{ $item['airline_name'] }}</span> --}}
                        </div>
                    </td>
                    <td class="text-center align-middle">{{ $item['airport_code'] }}</td>
                    @foreach ($services as $service)
                        <td class="text-center align-middle">
                            @if (in_array($service->id, array_keys(array_filter($item['services']))))
                                <div
                                    style="width: 30px; height: 30px; background-color: #4CAF50; color: white; 
                                    display: flex; align-items: center; justify-content: center;
                                    border-radius: 4px;">
                                    ✓
                                </div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
