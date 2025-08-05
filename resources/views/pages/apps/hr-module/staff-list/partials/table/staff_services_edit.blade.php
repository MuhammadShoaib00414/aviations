<table class="table mt-4 align-middle tableStandard" id="kt_table_handling_airline_service">
    <thead>
        <tr>
            <th class="text-center px-3 align-middle">Sel</th>
            <th class="text-center px-3 align-middle">No.</th>
            <th class="text-center px-3 align-middle">Airline</th>
            {{-- <th class="text-center px-3 align-middle">Name</th> --}}
            <th class="text-center px-3 align-middle">IATA</th>
            <th class="text-center px-3 align-middle">ICAO</th>
            <th class="text-center px-3 align-middle">Airport</th>
            @foreach ($services as $service)
                <th class="text-center px-3 align-middle">{{ $service->abbr }}</th>
            @endforeach

        </tr>
    </thead>
    <tbody>
        @if (isset($records) && count($records) > 0)
            @foreach ($records as $k => $record)
                <tr>
                    <td class="text-center"><input type="checkbox" class="all-service-check"></td>
                    <td class="text-center">{{ $record['DT_RowIndex'] }}</td>
                    <td class="text-center" data-sort="{{ $record['name'] }}">
                        @if (!empty($record['picture']))
                            <a href="{{ route('admin.airline-list.index', ['id' => $record['id'], 'mode' => 'edit']) }}"
                                target="_blank">
                                <img src="{{ $record['picture'] }}" style="max-width: 80px; max-height: 28px;"
                                    data-bs-toggle="tooltip" data-bs-placement="right"
                                    data-bs-custom-class="custom-tooltip" data-bs-title="{{ $record['name'] }}">
                            </a>
                        @endif
                    </td>
                    {{-- <td class="text-start">
                @if (!empty($record['name']))
                <a href="{{route('admin.airline-list.index',$record['id'])}}" target="_blank">
                {{ $record['name'] }}</a>
                @endif
            </td> --}}
                    <td class="text-center">{!! $record['iata'] !!}</td>
                    <td class="text-center">{!! $record['icao'] !!}</td>
                    <td class="">{!! $record['airport'] !!}</td>

                    @foreach ($services as $service)
                        <td class="text-center checkbox-container" data-sort="{{ $record['service_' . $service->id] }}">
                            {{-- <input type="checkbox" class="airline-service-checkbox"
                                name="services[{{ $record['id'] }}][{{ $service->id }}]"
                                data-airline-id="{{ $record['id'] }}" data-service-id="{{ $service->id }}"
                                data-airport-id="{{ $record['airport_id'] }}"
                                {{ $record['service_' . $service->id] ? 'checked' : '' }}> --}}
                            <input type="checkbox" name="services[{{ $record['id'] }}][{{ $service->id }}]"
                                data-airline-id="{{ $record['id'] }}" data-service-id="{{ $service->id }}"
                                data-airport-id="{{ $record['airport_id'] }}"
                                class="airline-service-checkbox {{ !$record['editable_' . $service->id] ? 'disabled-checkbox' : '' }}"
                                {{ $record['service_' . $service->id] ? 'checked' : '' }}
                                {{ !$record['editable_' . $service->id] ? 'disabled' : '' }}>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        @endif
    </tbody>
</table>

<script>
    $(document).ready(function() {
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>
