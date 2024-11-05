<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @section('title')
    Upload Delay Codes
    @endsection
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Upload Delay Codes</a></li>
            </ul>
        </div>
    </div>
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
                    class="submitButton h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                    Upload <i class="ki-duotone ki-exit-up text-white fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </button>
            </div>
        </div>

        <h4>Template</h4>
        <div class="row tempHeader BlueBg text-Light w-100 ms-1">
            <div class="col-12">
                <h5 class="text-light mt-2 ms-2">Uploaded Staff</h5>
            </div>
        </div>
        <div class="data-table table-responsive align-middle mt-3">
        <table class="table align-middle tableStandard mt-4">
            <thead class="text-center">
                <tr class="align-middle">
                    <th class="px-5 text-nowrap">Airline (IATA)</th>
                    <th class="px-5 text-nowrap">Numeric Alpha</th>
                    <th class="px-5 text-nowrap">Alpha</th>
                    <th class="px-5 text-nowrap">Group</th>
                    <th class="px-5 text-nowrap">Description</th>
                    <th class="px-5 text-nowrap">Explanation</th>
                    <th class="px-5 text-nowrap">Group (Local)</th>
                    <th class="px-5 text-nowrap">Description (Local)</th>
                    <th class="px-5 text-nowrap">Explanation (Local)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        9U
                    </td>
                    <td>
                        75
                    </td>
                    <td>
                        DI
                    </td>
                    <td>
                        Weathers
                    </td>
                    <td>
                        DE-ICING OF AIRCRAFT
                    </td>
                    <td>
                        Removal of ice and/ or snow, frost prevention excluding serviceability of equipment
                    </td>
                    <td>
                        9U
                    </td>
                </tr>
                <tr>
                    <td>30</td>
                    <td>99</td>
                </tr>
                <tr>
                    <td>

                    </td>
                    <td>
                        75
                    </td>
                    <td>
                        DI
                    </td>
                    <td>
                        Weathers
                    </td>
                    <td>
                        DE-ICING OF AIRCRAFT
                    </td>
                    <td>
                        Removal of ice and/ or snow, frost prevention excluding serviceability of equipment
                    </td>
                    <td>
                        9U
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</x-default-layout>
