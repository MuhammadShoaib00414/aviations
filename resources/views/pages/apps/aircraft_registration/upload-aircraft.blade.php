<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @section('title')
        Upload Aircraft Data
    @endsection
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px"> Upload Aircraft Data</a></li>
            </ul>
        </div>
    </div>
    <form>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <div class="row">
            <div class="col-sm-8 d-flex mt-4 ms-4 align-items-center">
                <label class="w-175px">Excel File</label>
                <div class="input-group me-6">
                    <input id="file" name="file" type="file" accept=".xlsx, .xls"
                           class="rounded input w-200px">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <button type="submit"
                        class="submitButton uploadButton h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                    Upload <i class="ki-duotone ki-exit-up text-white fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </button>
            </div>
        </div>
    </form>

    <h4>Template</h4>
    <div class="row tempHeader BlueBg text-Light w-100 ms-1">
        <div class="col-12">
            <h5 class="text-light mt-2 ms-2">Upload Aircraft Data</h5>
        </div>
    </div>
    <div class="data-table table-responsive align-middle mt-3">
        <table class="table align-middle tableStandard mt-4">
            <thead class="text-center">
            <tr class="align-middle">
                <th class="px-5 text-nowrap">A/C REG</th>
                <th class="px-5 text-nowrap">Type ICAO</th>
                <th class="px-5 text-nowrap">Type IATA</th>
                <th class="px-5 text-nowrap">Sub Fleet</th>
                <th class="px-5 text-nowrap">A/C Class</th>
                <th class="px-5 text-nowrap">Body Type</th>
                <th class="px-5 text-nowrap">ICAO 24/ HEX</th>
                <th class="px-5 text-nowrap">A/C Model</th>
                <th class="px-5 text-nowrap">A/C Technical</th>
                <th class="px-5 text-nowrap">Cabin Type</th>
                <th class="px-5 text-nowrap">Cabin Configuration</th>
                <th class="px-5 text-nowrap">Engine Models
                <th class="px-5 text-nowrap">Date Registered</th>
                <th class="px-5 text-nowrap">MSN</th>
                <th class="px-5 text-nowrap">ACARS</th>
                <th class="px-5 text-nowrap">ADSB</th>
                <th class="px-5 text-nowrap">Built</th>
                <th class="px-5 text-nowrap">WTC</th>
                <th class="px-5 text-nowrap">Approach Category</th>

            </tr>
            </thead>
            <tbody id="aircraftTableBody">

            </tbody>
        </table>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function () {
                $('.uploadButton').on('click', function (e) {

                    e.preventDefault();
                    let formData = new FormData();
                    let file = $('#file')[0].files[0];


                    if (!file) {
                        alert('Please choose an Excel file!');
                        return;
                    }

                    formData.append('file', file);
                    console.log (formData);

                    $.ajax({
                        url: "{{ url('/aircraft-imports') }}",
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            // Clear existing table rows
                            $('#aircraftTableBody').empty();

                            // Append data from response to table
                            response.data.forEach(function (row) {
                                $('#aircraftTableBody').append(
                                    `<tr>
                                        <td>${row.name}</td>
                                        <td>${row.iata}</td>
                                        <td>${row.icao}</td>
                                        <td>${row.subfleet}</td>
                                        <td>${row.aircraft_class}</td>
                                        <td>${row.body_type}</td>
                                        <td>${row.hex_code}</td>
                                        <td>${row.aircraft_model}</td>
                                        <td>${row.aircraft_technical}</td>
                                        <td>${row.airline}</td>
                                        <td>${row.cabin_type}</td>
                                        <td>${row.cabin_configuration}</td>
                                        <td>${row.engine}</td>
                                        <td>${row.data_registered}</td>
                                        <td>${row.msn}</td>
                                        <td>${row.acars}</td>
                                        <td>${row.adsb}</td>
                                        <td>${row.built}</td>
                                        <td>${row.wtc}</td>
                                        <td>${row.approach_category}</td>
                                    </tr>`
                                );
                            });
                        },
                        error: function (err) {
                            alert(err.responseJSON ? err.responseJSON.error : 'Error uploading file.');
                        }
                    });
                });
            });

        </script>
    @endpush

</x-default-layout>




