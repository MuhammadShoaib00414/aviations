<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        OTP-By Station
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" aria-current="page">OTP</a></li>
                <li><a href="#">By Station</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-2 col-sm-6 mt-4 d-flex">
            <label class="w-75px">Airline</label>
            <select class="input rounded h-25px">
                <option value="" disabled="" selected="">Select Airline</option>
                <option value="airline1">Airline 1</option>
                <option value="airline2">Airline 2</option>
                <option value="airline3">Airline 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4  d-flex">
            <label class="w-75px">Airport</label>
            <select class="input rounded h-25px">
                <option value="" disabled="" selected="">Select Airport</option>
                <option value="airline1">Airport 1</option>
                <option value="airline2">Airport 2</option>
                <option value="airline3">Airport 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4  d-flex">
            <label class="w-75px">Type</label>
            <select class="input rounded h-25px">
                <option value="" disabled="" selected="">Select Type</option>
                <option value="airline1">Type 1</option>
                <option value="airline2">Type 2</option>
                <option value="airline3">Type 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4  d-flex">
            <input class="form-check-input w-20px h-15px mt-1" type="radio">
            <label class="w-55px mt-4 fs-5">Sector</label>
            <select class="input rounded h-25px">
                <option value="" disabled="" selected="">Select Sector</option>
                <option value="airline1">Sector 1</option>
                <option value="airline2">Sector 2</option>
                <option value="airline3">Sector 3</option>
            </select>
        </div>
        <div class="col-lg-3 col-sm-6 mt-4  d-flex">
            <input class="form-check-input w-20px h-15px mt-1" type="radio">
            <label class="w-175px mt-4 fs-5">Flight Number</label>
            <select class="input rounded h-25px">
                <option value="" disabled="" selected="">Select Flight Number</option>
                <option value="airline1">Flight Number 1</option>
                <option value="airline2">Flight Number 2</option>
                <option value="airline3">Flight Number 3</option>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-2 col-sm-6 mt-4 d-flex pe-2">
            <input class="form-check-input w-20px h-15px mt-1" type="radio">
            <label class="w-55px mt-4 fs-5">From</label>
            <input type="date" class=" input rounded h-25px" placeholder="">
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 d-flex  ">
            <label class="w-75px">To </label>
            <input type="date" placeholder="" class="input rounded h-25px" id="input4">
        </div>
        <div class="col-lg-2 col-sm-6 mt-4  d-flex ">
            <input class="form-check-input w-20px h-15px mt-1" type="radio">
            <label class="w-75px mt-4 fs-5">Period</label>
            <select class="input rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">1</option>
                <option value="flight2">2</option>
                <option value="flight3">3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4  d-flex">
            <label class="w-75px">Month</label>

            <select class="input rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">Jan</option>
                <option value="flight2">Feb</option>
                <option value="flight3">Mar</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4  d-flex">
            <label class="w-75px">Year</label>

            <select class="input rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">2023</option>
                <option value="flight2">2022</option>
                <option value="flight3">2021</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-1 d-flex justify-content-end">
            <button type="submit" class="submitButton">
                Submit
            </button>
        </div>
    </div>
    <div class="darkbluebg px-2 py-1 text-light">Punctuality By Station</div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Station</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">FRA</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">HAM</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">DUS</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">MUC</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">STR</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-success"></div>
                    </td>
                    <td class="text-start">On-Time</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-success bg-opacity-50"></div>
                    </td>
                    <td class="text-start">Within 15 mins</td>
                    <td>4</td>
                    <td>70%</td>
                    <td>6</td>
                    <td>73%</td>
                    <td>1</td>
                    <td>50%</td>
                    <td>5</td>
                    <td>82%</td>
                    <td>1</td>
                    <td>100%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-25"></div>
                    </td>
                    <td class="text-start">Within 30 mins</td>
                    <td>4</td>
                    <td>70%</td>
                    <td>6</td>
                    <td>73%</td>
                    <td>1</td>
                    <td>50%</td>
                    <td>5</td>
                    <td>82%</td>
                    <td>1</td>
                    <td>100%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-50"></div>
                    </td>
                    <td class="text-start">Within 60 mins</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger"></div>
                    </td>
                    <td class="text-start">Above 60 mins</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">On-Time</h4>
                <div id="kt_charts_widget_27"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 15 mins</h4>
                <div id="kt_charts_widget_27_1"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 30 mins</h4>
                <div id="kt_charts_widget_27_2"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 60 mins</h4>
                <div id="kt_charts_widget_27_3"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col px-1">
            <div class="card py-4 ps-0 pe-2">
                <h4 class="ps-4 mb-0">Above 60 mins</h4>
                <div id="kt_charts_widget_27_4"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
    </div>
</x-default-layout>
