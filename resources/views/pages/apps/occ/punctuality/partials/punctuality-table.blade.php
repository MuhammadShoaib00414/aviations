<div class="BlueBg px-2 py-1 text-light">Punctuality</div>
<div class="data-table table-responsive">
    <table class="table dataTable no-footer mt-4 align-middle tableStandard">
        <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5" colspan="2">Time</th>
            <th class="text-center align-middle text-nowrap px-5">No.</th>
            <th class="text-center align-middle text-nowrap px-5">%</th>
        </tr>
        </thead>
        <tbody>
        @if(!empty($formattedData))

                @php
                    $colorMap = [
                        'On-Time' => 'bg-success',
                        'Within 15 mins' => 'bg-success bg-opacity-50',
                        'Within 30 mins' => 'bg-danger bg-opacity-25',
                        'Within 60 mins' => 'bg-danger bg-opacity-50',
                        'Above 60 mins' => 'bg-danger bg-opacity-50',
                        'Other'        => 'bg-secondary bg-opacity-50'
                    ];

                    $totalCount = 0;
                    $percentageCount = 0;
                @endphp

                @foreach ($formattedData as $row)
                    @php
                        $totalCount += $row['count'];
                        $percentageCount += $row['percentage'];

                    @endphp
                    <tr>
                        <td>
                            <div
                                class="colorBox w-60px h-20px {{ $colorMap[$row['time_category']] ?? 'bg-secondary' }}"></div>
                        </td>
                        <td class="text-start">{{ $row['time_category'] }}</td>
                        <td>{{ $row['count'] }}</td>
                        <td>{{ $row['percentage'] }}%</td>
                    </tr>
                @endforeach

                        <tr>
                            <td class="fw-bold text-start" colspan="2">Total</td>
                            <td>{{ $totalCount }}</td>
                            <td>{{$percentageCount}}%</td>
                        </tr>

            @endif
        </tbody>
    </table>
</div>
