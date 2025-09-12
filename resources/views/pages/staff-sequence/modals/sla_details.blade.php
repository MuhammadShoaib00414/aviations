<style>
    table {
        transition: opacity 0.5s ease;
    }

    #table1,
    #table2 {
        opacity: 1;
    }

    #table1.hidden,
    #table2.hidden {
        opacity: 0;
    }

    table.terminalsTable {
        margin-left: auto;
        margin-right: auto;
    }

    table.terminalsTable tr td {
        white-space: nowrap;
        padding: 2px !important;
    }

    table.terminalsTable tr {
        background-color: transparent !important;
        border: 0px !important;
    }

    .form-check-input:checked {
        background-color: #0075ff !important;
        border-color: #0075ff !important;
    }

    .form-check {
        margin-bottom: 0px !important;
        padding-left: 0 !important;
        margin-right: 8px !important;
        margin-left: 7px !important;
    }

    #kt_table_handling_airline_service_1 tr,
    #kt_table_handling_airline_service_2 tr {
        background-color: white !important;
        height: 33px;
    }
    .unchecked_data {
        display: none;
    }
    .sla-modal-checkbox-container input:disabled:checked {
        display: none;
    }

    .sla-modal-checkbox-container:has(> input:disabled:checked)::before {
        width: 15px;
        height: 15px;
        display: inline-block;
        color: white;
        line-height: 15px;
        position: relative;
        content: "✔";
        text-align: center;
        background: green;
        border-radius: 3px;
    }
</style>
<h3>{{ $userDetail->first_name }} {{ $userDetail->last_name }}</h3>
<div class="data-table table-responsive align-middle"  id="service_table_view">
    <div class="table-responsive">
        <table class="table mt-2 align-middle table tableStandard" id="kt_table_handling_airline_service_1">
            <thead>
                <tr>
                    <th class="text-center text-nowrap align-middle px-2">No</th>
                    <th class="text-center text-nowrap align-middle px-2">Airline</th>
                    <th class="text-center text-nowrap align-middle px-2">Name</th>
                    <th class="text-center text-nowrap align-middle px-2">IATA</th>
                    <th class="text-center text-nowrap align-middle px-2">ICAO</th>
                    <th class="text-center text-nowrap align-middle px-2">Authorized Airport</th>
                    @foreach($services as $service)
                        <th class="text-center text-nowrap align-middle px-2">{{ $service->abbr }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach($airlines as  $airline)
                    @if (in_array($airline->id, $staffairlineIds))
                        @php  
                            $airports=staffAirports($employee_id, $airline->id);
                            $image_path = $airline->picture? asset('storage/airline_img/' . $airline->picture): asset('storage/airline_img/no_logo.png');
                        @endphp
                        
                        @foreach ($airports as $airport)
                            <tr>
                                <td class="text-center text-nowrap">{{ $i++ }}</td>
                                <td class="text-center">
                                    <img src="{{ $image_path }}" alt="{{ $airline->name }}"style="max-width: 80px; max-height: 35px;" />
                                </td>
                                <td>
                                    <a href="{{ route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit']) }}" target="_blank">{{ $airline->name ?? '' }}</a>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit']) }}" target="_blank">{{ $airline->iata ?? '' }}</a>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit']) }}" target="_blank">{{ $airline->icao ?? '' }}</a>
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <p class="mb-0 w-30px">{{ $airport->iata_code }}</p> | {{ $airport->icao_code }}
                                    </div>
                                </td>

                                @foreach ($services as $service)
                                    @php
                                        $isServiceAssigned = $airline->airlineSlas->contains('service_id', $service->id);
                                        $isChecked = $userDetail->staffAirlineServices
                                            ->where('service_id', $service->id)
                                            ->where('airline_id', $airline->id)
                                            ->where('airport_id', $airport->id)
                                            ->isNotEmpty() ? 'checked' : '';

                                        $filteredServicedata = DB::table('airline_sla')
                                            ->where('airline_id', $airline->id)
                                            ->where('airport_id', $airport->id)
                                            ->where('service_id', $service->id)
                                            ->first();
                                    @endphp
                                    <td class="text-center sla-modal-checkbox-container">
                                        @if ($filteredServicedata?->airport_id == $airport->id)
                                            <input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox {{ !$isChecked ? 'unchecked_data' : '' }}"
                                                data-airline-id="{{ $airline->id }}"
                                                data-service-id="{{ $service->id }}"
                                                data-airport-id="{{ $airport->id }}"
                                                data-user-id="{{ $userDetail->user->id }}"
                                                type="checkbox" {{ $isChecked }} {{ !$isServiceAssigned ? 'disabled' : '' }}
                                                style="border-radius: 3px !important;" disabled/>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endif
                @endforeach

            </tbody>
        </table>
    </div>
</div>