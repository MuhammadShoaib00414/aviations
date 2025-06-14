<div class="data-table table-responsive">

    <table class="table dataTable no-footer mt-4 align-middle tableStandard">
        <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5" colspan="2">Station</th>
            @if (!empty($airportLabels))
                @foreach ($airportLabels as $airport)
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">{{ $airport }}</th>
                @endforeach
            @endif
        </tr>
        </thead>
        <tbody>
        @if (!empty($airportLabels))
            @php
                $categories = [
                    ['On-Time', 'bg-green', $onTimeData],
                    ['Within 15 mins', 'bg-blue', $within15MinData],
                    ['Within 30 mins', 'thirtyMinutes', $within30MinData],
                    ['Within 60 mins', 'sixtyMinutes', $within60MinData],
                    ['Above 60 mins', 'bg-pink', $above60MinData],
                ];
            @endphp

            @foreach ($categories as [$label, $color, $dataArray])
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px {{ $color }}"></div>
                    </td>
                    <td class="text-start">{{ $label }}</td>

                    @foreach ($dataArray as $index => $value)
                        @php

                            $airportTotal = isset($totalFlightsData[$index]) ? $totalFlightsData[$index] : 0;
                            $percentage = $airportTotal > 0 ? round(($value / $airportTotal) * 100, 2) : 0;
                        @endphp
                        <td>{{ $value }}</td>
                        <td>{{ $percentage }}%</td>
                    @endforeach
                </tr>
            @endforeach
        @endif
        </tbody>
    </table>
</div>
