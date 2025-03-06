
{{--<div class="data-table table-responsive  ">--}}
{{--    <table class="table  dataTable no-footer mt-4 align-middle tableStandard">--}}
{{--        <thead>--}}
{{--        <tr>--}}
{{--            <th class="text-center align-middle text-nowrap px-5" colspan="2">Station</th>--}}
{{--            <th class="text-center align-middle text-nowrap px-5" colspan="2">FRA</th>--}}
{{--            <th class="text-center align-middle text-nowrap px-5" colspan="2">HAM</th>--}}
{{--            <th class="text-center align-middle text-nowrap px-5" colspan="2">DUS</th>--}}
{{--            <th class="text-center align-middle text-nowrap px-5" colspan="2">MUC</th>--}}
{{--            <th class="text-center align-middle text-nowrap px-5" colspan="2">STR</th>--}}
{{--        </tr>--}}
{{--        </thead>--}}
{{--        <tbody>--}}
{{--        <tr>--}}
{{--            <td>--}}
{{--                <div class="colorBox w-60px h-20px bg-success"></div>--}}
{{--            </td>--}}
{{--            <td class="text-start">On-Time</td>--}}
{{--            <td>12</td>--}}
{{--            <td>52%</td>--}}
{{--            <td>2</td>--}}
{{--            <td>18%</td>--}}
{{--            <td>5</td>--}}
{{--            <td>42%</td>--}}
{{--            <td>13</td>--}}
{{--            <td>59%</td>--}}
{{--            <td>2</td>--}}
{{--            <td>67%</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>--}}
{{--                <div class="colorBox w-60px h-20px bg-success bg-opacity-50"></div>--}}
{{--            </td>--}}
{{--            <td class="text-start">Within 15 mins</td>--}}
{{--            <td>4</td>--}}
{{--            <td>70%</td>--}}
{{--            <td>6</td>--}}
{{--            <td>73%</td>--}}
{{--            <td>1</td>--}}
{{--            <td>50%</td>--}}
{{--            <td>5</td>--}}
{{--            <td>82%</td>--}}
{{--            <td>1</td>--}}
{{--            <td>100%</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>--}}
{{--                <div class="colorBox w-60px h-20px bg-danger bg-opacity-25"></div>--}}
{{--            </td>--}}
{{--            <td class="text-start">Within 30 mins</td>--}}
{{--            <td>4</td>--}}
{{--            <td>70%</td>--}}
{{--            <td>6</td>--}}
{{--            <td>73%</td>--}}
{{--            <td>1</td>--}}
{{--            <td>50%</td>--}}
{{--            <td>5</td>--}}
{{--            <td>82%</td>--}}
{{--            <td>1</td>--}}
{{--            <td>100%</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>--}}
{{--                <div class="colorBox w-60px h-20px bg-danger bg-opacity-50"></div>--}}
{{--            </td>--}}
{{--            <td class="text-start">Within 60 mins</td>--}}
{{--            <td>12</td>--}}
{{--            <td>52%</td>--}}
{{--            <td>2</td>--}}
{{--            <td>18%</td>--}}
{{--            <td>5</td>--}}
{{--            <td>42%</td>--}}
{{--            <td>13</td>--}}
{{--            <td>59%</td>--}}
{{--            <td>2</td>--}}
{{--            <td>67%</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>--}}
{{--                <div class="colorBox w-60px h-20px bg-danger"></div>--}}
{{--            </td>--}}
{{--            <td class="text-start">Above 60 mins</td>--}}
{{--            <td>12</td>--}}
{{--            <td>52%</td>--}}
{{--            <td>2</td>--}}
{{--            <td>18%</td>--}}
{{--            <td>5</td>--}}
{{--            <td>42%</td>--}}
{{--            <td>13</td>--}}
{{--            <td>59%</td>--}}
{{--            <td>2</td>--}}
{{--            <td>67%</td>--}}
{{--        </tr>--}}
{{--        </tbody>--}}
{{--    </table>--}}
{{--</div>--}}


<div class="data-table table-responsive">
    <table class="table dataTable no-footer mt-4 align-middle tableStandard">
        <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5" colspan="2">Station</th>
            @if(!empty($airportLabels))

                @foreach ($airportLabels as $airport)
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">{{ $airport }}</th>
                @endforeach
            @endif
        </tr>
        </thead>
        <tbody>
            @if(!empty($airportLabels))
            @php
                $categories = [
                    ['On-Time', 'bg-success', $onTimeData],
                    ['Within 15 mins', 'bg-success bg-opacity-50', $within15MinData],
                    ['Within 30 mins', 'bg-danger bg-opacity-25', $within30MinData],
                    ['Above 60 mins', 'bg-danger', $above60MinData]
                ];
            @endphp

            @foreach ($categories as [$label, $color, $dataArray])
                <tr>
                    <td><div class="colorBox w-60px h-20px {{ $color }}"></div></td>
                    <td class="text-start">{{ $label }}</td>
                    @foreach ($dataArray as $index => $value)
                        <td>{{ $value }}</td>
                        <td>{{ $value > 0 ? round(($value / array_sum($onTimeData)) * 100, 2) : 0 }}%</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
        @endif
    </table>
</div>
