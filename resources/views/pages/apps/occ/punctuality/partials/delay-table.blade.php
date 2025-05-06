<div class="BlueBg px-2 py-1 text-light">Reasons Of Delay</div>

<div class="data-table table-responsive">
    <table class="table dataTable no-footer mt-4 align-middle tableStandard" style="height: 146px">
        <thead>
        <tr>
            <th class="text-center align-middle text-nowrap px-5">Code</th>
            <th class="text-center align-middle text-nowrap px-5">Reason</th>
            <th class="text-center align-middle text-nowrap px-5">No.</th>
            <th class="text-center align-middle text-nowrap px-5">Duration</th>
            <th class="text-center align-middle text-nowrap px-5">%</th>
        </tr>
        </thead>
        <tbody>

        @if(!empty($delaySummary))
            @foreach($delaySummary as $item)
                <tr>
                    <td class="text-start ps-3 text-nowrap">{{ $item['code'] }}</td>
                    <td class="text-start text-nowrap">{{ $item['reason'] }}</td>
                    <td>{{ $item['count'] }}</td>
                    <td>{{ $item['duration'] }}</td>
                    <td>{{ $item['percentage'] }}</td>
                </tr>
            @endforeach

         @endif
        </tbody>
    </table>
</div>
