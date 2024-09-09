<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    @section('title')
    Upload Staff
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Upload Staff</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-8 d-flex mt-4 ms-4">
            <label class=" w-175px">Excel File</label>
            <div class="input-group me-6">
                <input id="file" name="file" type="file" class="rounded input w-200px">
            </div>
        </div>


        <div class="col-sm-8 d-flex mt-4">
            <button class="submitButton">Upload</button>
        </div>
    </div>
    <div class="data-table table-responsive align-middle mt-3">
        <h4>Template</h4>
        <div class="row tempHeader BlueBg text-Light w-100">
            <div class="col-11">
                <h5 class="text-light mt-2 ms-2">Uploaded Staff</h5>
            </div>
            <div class="col-1 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#fff" class="bi bi-copy cursor-pointer focus-ring focus-ring-info" viewBox="0 0 16 16" onclick="copyToClipboard('#p1')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Copy" data-kt-initialized="1">
                    <path fill-rule="evenodd" d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1h1v1a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1v1z"></path>
                </svg>
                <a href="http://127.0.0.1:8000/storage/flightScheduleDemo/flt-type.jpg" download="">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#fff" class="bi bi-download ms-5 cursor-pointer focus-ring focus-ring-info" viewBox="0 0 16 16" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Download" data-kt-initialized="1">
                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5"></path>
                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z"></path>
                    </svg>
                </a>
            </div>
        </div>
        <table class="table align-middle tableStandard mt-4">
            <thead class="text-center" id="p1">
                <tr class="align-middle">
                    <th class="px-5 text-nowrap">Staff Number</th>
                    <th class="px-5 text-nowrap">First Name</th>
                    <th class="px-5 text-nowrap">Last Name</th>
                    <th class="px-5 text-nowrap">DOB</th>
                    <th class="px-5 text-nowrap">DOJ</th>
                    <th class="px-5 text-nowrap">Cost Center</th>
                    <th class="px-5 text-nowrap">Station</th>
                    <th class="px-5 text-nowrap">Email</th>
                    <th class="px-5 text-nowrap">Department</th>
                    <th class="px-5 text-nowrap">Position</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>0001</td>
                    <td >Peter</td>
                    <td >Krause</td>
                    <td >01 01 90</td>
                    <td>01 01 15 </td>
                    <td>105</td>
                    <td>FRA</td>
                    <td>PeterKrause@gmail.com</td>
                    <td>Head Office</td>
                    <td>Finance Office</td>

                </tr>
                <tr>
                    <td>0002</td>
                    <td nowrap="nowrap">Linda John</td>
                    <td nowrap="nowrap">2024-03-31</td>
                    <td>01 01 2016</td>
                    <td>201</td>
                    <td>MUC</td>
                    <td>LindaJohn@gmail.com</td>
                    <td>Flight Operation</td>
                    <td>Captain</td>

                </tr>
            </tbody>
        </table>


    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</x-default-layout>
