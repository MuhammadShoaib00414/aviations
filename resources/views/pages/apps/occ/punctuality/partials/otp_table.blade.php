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
                        ['On-Time', 'bg-success', $onTimeData],
                        ['Within 15 mins', 'bg-success bg-opacity-50', $within15MinData],
                        ['Within 30 mins', 'bg-danger bg-opacity-25', $within30MinData],
                        ['Within 60 mins', 'bg-danger bg-opacity-50', $within60MinData],
                        ['Above 60 mins', 'bg-danger', $above60MinData],
                    ];
                @endphp

                @foreach ($categories as [$label, $color, $dataArray])
                    <tr>
                        <td>
                            <div class="colorBox w-60px h-20px {{ $color }}"></div>
                        </td>
                        <td class="text-start">{{ $label }}</td>
                        {{-- @foreach ($dataArray as $index => $value)
                            <td>{{ $value }}</td>
                             <td>{{ $value > 0 ? round(($value / array_sum($onTimeData)) * 100, 2) : 0 }}%</td> 

                            @php $total = array_sum($onTimeData); @endphp
                            <td>{{ $total > 0 ? round(($value / $total) * 100, 2) : 0 }}%</td>
                        @endforeach --}}
                        @php
                            $total = array_sum($dataArray);
                        @endphp

                        @foreach ($dataArray as $index => $value)
                            <td>{{ $value }}</td>
                            <td>{{ $total > 0 ? round(($value / $total) * 100, 2) : 0 }}%</td>
                        @endforeach

                    </tr>
                @endforeach
        </tbody>
        @endif
    </table>
</div>
