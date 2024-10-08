@php
    $services = \App\Models\Admin\Service::select('id', 'abbr')->get();
@endphp

<div class="data-table table-responsive align-middle">

    {{-- <table class="table mt-4 align-middle" id="kt_table_handling_airline_service">
        <thead>
            <tr>
                <th class="text-center align-middle py-3 px-5">No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5 p-0" onclick="sortTableByLogo()">
                    Airline
                </th>
                <th class="text-center align-middle py-3 px-5">Name</th>
                <th class="text-center align-middle py-3 px-5">ICAO</th>
                <th class="text-center align-middle py-3 px-5">IATA</th>
                @forelse($services as $service)
                    <th class="text-center align-middle px-5 text-nowrap">{{ $service->abbr }}</th>
                @empty
                @endforelse
            </tr>

        </thead>
    </table> --}}
    <table class="table mt-4 align-middle">
        <thead>
            <tr>
                <th class="text-center align-middle py-3 px-5">No</th>
                <th class="text-center text-nowrap align-middle py-3 px-5 p-0" onclick="sortTableByLogo()">
                    Airline
                </th>
                <th class="text-center align-middle py-3 px-5">Name</th>
                {{-- <th class="text-center align-middle py-3 px-5">Airport</th> --}}
                <th class="text-center align-middle py-3 px-5">ICAO</th>
                <th class="text-center align-middle py-3 px-5">IATA</th>
                <th class="text-center align-middle py-3 px-5">Airport</th>
                @forelse($services as $service)
                    <th class="text-center align-middle px-5 text-nowrap">{{ $service->abbr }}</th>
                @empty
                @endforelse
            </tr>

        </thead>
        <tbody>
            <tr class="odd">
                <td rowspan="3">1</td>
                <td class="p-0" rowspan="3">
                    <div class="btn-group btn-group-sm my-2" role="group">
                        <a target="_blank"><img src="http://ams.test/storage/airline_img/A3.png" alt="Aegean Airlines"
                                style="max-width: 80px; max-height: 35px;"></a>
                    </div>
                </td>
                <td class="text-start text-nowrap" rowspan="3">
                    <a target="_blank">Aegean Airlines</a>
                </td>
                <td rowspan="3"><a target="_blank">AEE</a></td>
                <td rowspan="3"><a target="_blank">A3</a></td>
                <td><a target="_blank" class="d-flex"><p class="w-35px mb-0">EDDF</p> | FRA</a></td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>

                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>

            </tr>
            <tr>
                <td><a target="_blank" class="d-flex"><p class="w-35px mb-0">EDDL</p> | DUS</a></td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
            </tr>
            <tr>
                <td><a target="_blank" class="d-flex"><p class="w-35px mb-0">EDDH</p> | HAM</a></td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
            </tr>
            <tr class="even">
                <td rowspan="4">2</td>
                <td class="p-0"rowspan="4">
                    <div class="btn-group btn-group-sm my-2" role="group">
                        <a target="_blank" href=""><img src="http://ams.test/storage/airline_img/EI.png"
                                alt="Aer Lingus" style="max-width: 80px; max-height: 35px;"></a>
                    </div>
                </td>
                <td class="text-start text-nowrap" rowspan="4"><a target="_blank" href="">Aer Lingus</a>
                </td>
                <td rowspan="4"><a target="_blank" href="">EIN</a></td>
                <td rowspan="4"><a target="_blank" href="">EI</a></td>
                <td><a target="_blank" href="" class="d-flex"><p class="w-35px mb-0">EDDF</p> | FRA</a></td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
            </tr>
            <tr>
                <td><a target="_blank" class="d-flex"><p class="w-35px mb-0">EDDH</p> | HAM</a></td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
            </tr>
            <tr>
                <td><a target="_blank" class="d-flex"><p class="w-35px mb-0">EDDL</p> | DUS</a></td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
            </tr>
            <tr>
                <td><a target="_blank" class="d-flex"><p class="w-35px mb-0">EDDM</p> | MUC</a></td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" checked=""
                            style="background-color: #3498db; border: 2px solid #3498db;" aria-disabled="true"
                            disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
                <td>
                    <div class="checkbox-container"><input class="disableInput" type="checkbox" style=""
                            aria-disabled="true" disabled=""></div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        $('#airline_service').on('click', function() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_service')) {
                $('#kt_table_handling_airline_service').DataTable().destroy();
            }

            Airline_services_tables = $('#kt_table_handling_airline_service').DataTable({
                processing: true,
                serverSide: true,
                search: {
                    custom: true,
                    selector: $('[name="datatables-search"]')
                },
                enableExport: true,
                paging: false,
                reportName: "Export Handling Airlines services",
                lengthChange: false,
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3,
                },
                ajax: {
                    url: "{{ route('admin.airline-service.index') }}",
                    data: {
                        filter_status: 'Y',
                    },
                    type: "GET",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold p-0'
                    },
                    {
                        data: 'picture',
                        render: function(data, type, row) {
                            if (type === 'sort') {
                                return row.picture; // Ensure this is sortable
                            }
                            return data; // Let DataTables handle the HTML rendering
                        },
                        class: 'p-0',
                        orderable: true
                    },

                    {
                        data: 'name',
                        class: 'text-start text-nowrap'
                    },
                    {
                        data: 'icao'
                    },
                    {
                        data: 'iata'
                    },
                    @forelse($services as $service)
                        {
                            data: 'sla.{{ $loop->index }}',
                            name: 'sla.{{ $loop->index }}',
                            render: function(data, type, row) {
                                if (type === 'display') {
                                    return $('<div/>').html(data).text();
                                }
                                return data;
                            }
                        },
                    @empty
                    @endforelse
                ],
                columnDefs: [{
                    targets: 1, // Target the "Logo" column (picture)
                    orderable: true,
                    type: 'alt-text', // Ensure this is correct
                }],

                order: [
                    [2, 'asc']
                ]
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');

                if (btn.is('.btn-filter-apply')) {
                    Airline_services_tables.settings()[0].ajax.data.filter_status = filter_status.val();
                }

                if (btn.is('.btn-filter-reset')) {
                    Airline_services_tables.settings()[0].ajax.data.filter_status = 'Y';
                    filter_status.eq(1).prop('selected', true);
                }

                Airline_services_tables.ajax.reload();
            });
        });
    </script>
@endpush
