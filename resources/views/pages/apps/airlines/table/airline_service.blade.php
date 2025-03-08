<table class="table mt-4 align-middle tableStandard" id="kt_table_handling_airline_service">
    <thead>
        <tr>
            <th class="text-center px-3 align-middle">No.</th>
            <th class="text-center px-3 align-middle">Airline</th>
            {{-- <th class="text-center px-3 align-middle">Name</th> --}}
            <th class="text-center px-3 align-middle">IATA</th>
            <th class="text-center px-3 align-middle">ICAO</th>
            <th class="text-center px-3 align-middle">Airport</th>
            @foreach($services as $service)
                <th class="text-center px-3 align-middle">{{ $service->abbr }}</th>
            @endforeach

        </tr>
    </thead>
    <tbody>
    @if(isset($records) && count($records) > 0)
        @php
            $prevAirlineId = null; // Track the previous airline ID
        @endphp
        @foreach($records as $k => $record)
        <tr data-group="{{ $record['id'] }}">
            <td class="text-center">
                @if($prevAirlineId !== $record['id'])
                    {{ $record['DT_RowIndex'] }}
                @endif
            </td>
            <td class="text-center" data-sort="{{ $record['name'] }}">
                @if($prevAirlineId !== $record['id'])
                    @if(!empty($record['picture']))
                    <a href="{{route('admin.airline-list.index',$record['id'])}}" target="_blank">
                        <img src="{{$record['picture']}}" 
                        style="max-width: 80px; max-height: 35px;" 
                        data-bs-toggle="tooltip" 
                        data-bs-placement="right" 
                        data-bs-custom-class="custom-tooltip" 
                        data-bs-title="{{$record['name']}}">
                    </a>
                    @endif
                @endif
            </td>
            <td class="text-center">{!! $record['iata'] !!}</td>
            <td class="text-center">{!! $record['icao'] !!}</td>
            <td class="">{!! $record['airport'] !!}</td>
            @foreach($services as $service)
                <td class="text-center checkbox-container">
                    <input type="checkbox" {{ $record['service_' . $service->id] ? 'checked' : 'hidden'}} disabled>
                </td>
            @endforeach
        </tr>
        @php
            $prevAirlineId = $record['id']; // Update the previous airline ID
        @endphp
        @endforeach
    @endif
</tbody>
</table>

<script>
    $(document).ready(function() {
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>
