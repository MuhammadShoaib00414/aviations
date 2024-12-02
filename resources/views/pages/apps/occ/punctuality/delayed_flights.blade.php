<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="optnetworkTable">
        <thead class="text-center">
            <tr>
                <th style="line-height:2" class="text-dark px-3">No</th>
                <th style="line-height:2" class="text-dark px-5">Airline</th>
                <th style="line-height:2" class="text-dark px-5" nowrap="nowrap">Date</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Flight Number</th>
                <th style="line-height:2" class="text-dark px-5">Note</th>
                <th style="line-height:2" class="text-dark px-5">From</th>
                <th style="line-height:2" class="text-dark px-5">To</th>
                <th style="line-height:2" class="text-dark px-5">AC</th>
                <th style="line-height:2" class="text-dark px-5">AC Type</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">STD</th>
                <th style="line-height:2" class="text-dark px-5">PTD</th>
                <th style="line-height:2" class="text-dark px-5">ETD</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ABN</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">STA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">PTA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ETA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ATA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TDN</th>

            </tr>

        </thead>
        <tbody>

        </tbody>
    </table>
</div>
<div class="data-table table-responsive" style="display:none;">
    <table class="table  dataTable mt-4 tableStandard">
        <thead>
            <tr>
                <th class="px-4">No</th>
                <th class="px-4">Airline</th>
                <th class="px-4">Date</th>
                <th class="px-4 text-nowrap">Flight Number</th>
                <th class="px-4">Note</th>
                <th class="px-4">From</th>
                <th class="px-4">To</th>
                <th class="px-4">AC</th>
                <th class="px-4 text-nowrap">AC Type</th>
                <th class="px-4">STD</th>
                <th class="px-4">PTD</th>
                <th class="px-4">ETD</th>
                <th class="px-4">ATD</th>
                <th class="px-4">ABN</th>
                <th class="px-4">DL</th>
                <th class="px-4">TIME</th>
                <th class="px-4">DL</th>
                <th class="px-4">TIME</th>
                <th class="px-4">DL</th>
                <th class="px-4">TIME</th>
                <th class="px-4">STA</th>
                <th class="px-4">PTA</th>
                <th class="px-4">ETA</th>
                <th class="px-4">ATA</th>
                <th class="px-4">TDN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>
            @php
                $i = 1;
            @endphp

            @foreach ($delayFlights as $data)
                    @if($data->airline)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>
                                    @php

                                        $image_path = ($data->airline->picture) ? asset('storage/airline_img/' . $data->airline->picture) : asset('storage/airline_img/no_logo.png');
                                    @endphp
                                    <a target="_blank" href="#">
                                        <img src="{{$image_path}}" alt="{{$data->name}}" style="max-width: 60px; max-height: 40px;" />
                                    </a>
                                </td>
                                <td class="text-nowrap">
                                    {{ $flight->flight_datetime ? \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-y H:i') : 'N/A' }}
                                </td>
                                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                                <td></td>
                                <td>DUS</td>
                                <td>DUB</td>
                                <td class="text-nowrap">IE-DEP</td>
                                <td>A320</td>
                                <td class="text-nowrap">01-Sep-23 08:25</td>
                                <td>08:25</td>
                                <td>---</td>
                                <td>08:39</td>
                                <td>08:46</td>
                                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                                </td>
                                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-nowrap">01-Sep-23 10:20</td>
                                <td>10:20</td>
                                <td>10:15</td>
                                <td>10:15</td>
                                <td>10:22</td>
                            </tr>
                    @endif
            @endforeach

        </tbody>
    </table>
</div>

<div class="data-table table-responsive ">
    <table class="table  dataTable mt-4 tableStandard">
        <thead>
            <tr>
                <th class="px-4">No</th>
                <th class="px-4">Airline</th>
                <th class="px-4">Date</th>
                <th class="px-4 text-nowrap">Flight Number</th>
                <th class="px-4">Note</th>
                <th class="px-4">From</th>
                <th class="px-4">To</th>
                <th class="px-4">AC</th>
                <th class="px-4 text-nowrap">AC Type</th>
                <th class="px-4">STD</th>
                <th class="px-4">PTD</th>
                <th class="px-4">ETD</th>
                <th class="px-4">ATD</th>
                <th class="px-4">ABN</th>
                <th class="px-4">DL</th>
                <th class="px-4">TIME</th>
                <th class="px-4">DL</th>
                <th class="px-4">TIME</th>
                <th class="px-4">DL</th>
                <th class="px-4">TIME</th>
                <th class="px-4">STA</th>
                <th class="px-4">PTA</th>
                <th class="px-4">ETA</th>
                <th class="px-4">ATA</th>
                <th class="px-4">TDN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>2</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>3</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>4</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>5</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>6</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>7</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>8</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>9</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>10</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>11</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>

            <tr>
                <td>12</td>
                <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                <td class="text-nowrap">01-Sep-23</td>
                <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                <td></td>
                <td>DUS</td>
                <td>DUB</td>
                <td class="text-nowrap">IE-DEP</td>
                <td>A320</td>
                <td class="text-nowrap">01-Sep-23 08:25</td>
                <td>08:25</td>
                <td>---</td>
                <td>08:39</td>
                <td>08:46</td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                </td>
                <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                <td></td>
                <td></td>
                <td class="text-nowrap">01-Sep-23 10:20</td>
                <td>10:20</td>
                <td>10:15</td>
                <td>10:15</td>
                <td>10:22</td>
            </tr>
        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        $(document).ready(function () {
            var staffList = $('#optnetworkTable').DataTable({
                processing: true,
                serverSide: false,
                paging: true,
                pageLength: 100,
                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4,
                },
                ajax: {
                    url: "{{ url('get-opt-data') }}",
                    type: "GET",
                },
                columns: [
                    { data: 'no', orderable: false, searchable: false },
                    {
                        data: 'airline',
                        render: function (data) {
                            return `
                                    <div class="d-flex align-items-center">
                                        ${data.logo_url ? `<img src="/storage/airline_img/${data.logo_url}" alt="${data.name}" class="me-2" style="max-width: 60px; max-height: 40px;">` : ''}

                                    </div>
                                `;
                        },
                        orderable: false,
                        searchable: true
                    },
                    { data: 'date' },
                    {
                        data: 'flight_number',
                        render: function (data) {
                            // Replace "#" with the desired URL or dynamic link
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        },
                        orderable: true,
                        searchable: true
                    },
                    { data: 'note' },
                    { data: 'from' },
                    { data: 'to' },
                    { data: 'ac' },
                    { data: 'ac_type' },
                    { data: 'std' },
                    { data: 'ptd' },
                    { data: 'etd' },
                    { data: 'abn' },
                    { data: 'dl1' },
                    { data: 'time1' },
                    { data: 'dl2' },
                    { data: 'time2' },
                    { data: 'dl3' },
                    { data: 'time3' },
                    { data: 'sta' },
                    { data: 'pta' },
                    { data: 'eta' },
                    { data: 'ata' },
                    { data: 'tdn' },
                ],
            });

            $('#search-input').on('keyup', function () {
                staffList.search($(this).val()).draw();
            });
        });

    </script>
@endpush