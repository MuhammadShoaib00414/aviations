<x-default-layout>
    @section('title')
        Leave Report
    @endsection
    <style>
        .AnnualLeave {
            background-color: rgb(78, 182, 78) !important
        }
        .CasualLeave {
            background-color:rgb(96, 143, 223) !important
        }
        .SickLeave {
            background-color: orange !important
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep w-225px">Leave Report</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#ListView" data-bs-toggle="tab"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active"
                tabindex="-1">List
                <span class="underline"></span>
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#dashboardView" data-bs-toggle="tab" id="airline_info"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                tabindex="-1">
                Dashboard
                <span class="underline"></span>
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="ListView" role="tabpanel">
            <div class="card my-2">
                <div class="card-body py-3 px-5">
                    <div class="row">
                        <h4 class="text-muted">Filter Criteria</h4>
                        <hr class="m-0">
                        <div class="col-lg-2 me-4 mt-4  ">
                            <label class="ms-2 mb-0">Department</label>
                            <select class="input  rounded h-25px">
                            </select>
                        </div>
                        <div class="col-lg-2 mx-4 mt-4  ">
                            <label class="ms-2 mb-0">Station</label>
                            <select class="input  rounded h-25px">
                            </select>
                        </div>
                        <div class="col-lg-2 mx-4 mt-4">
                            <div>
                                <label class="fs-7 my-0 ms-lg-9">From</label>
                            </div>
                            <div class="d-flex">
                                <input class="form-check-input w-17px h-15px mt-1 radio-filter" type="radio">
                                <input value="" id="fromDate" name="fromDate"
                                    class="datepicker input rounded h-25px ms-2">
                            </div>
                        </div>
                        <div class="col-lg-2 mx-4 mt-4   ">
                            <label class="my-0 ms-2">To </label>
                            <input class="datepicker input  rounded h-25px" id="input4">
                        </div>
                        <div class="col-lg-2 mx-4 mt-4   ">
                        </div>
                        <div class="col-lg-2 me-4 mt-4  ">
                            <label class="ms-2 mb-0">Year</label>
                            <select class="input  rounded h-25px">
                            </select>
                        </div>
                        <div class="col-lg-2 mx-4 mt-4  ">
                            <label class="ms-2 mb-0">Month</label>
                            <select class="input  rounded h-25px">
                            </select>
                        </div>
                        <div class="col-lg-2 mx-4 mt-4  ">
                            <label class="fs-7 my-0 ms-lg-9">Period</label>
                            <div class="d-flex">
                                <input class="form-check-input w-17px h-15px mt-1 me-2 radio-filter" type="radio">
                                <select class="input  rounded h-25px">
                                    <option>Monthly</option>
                                    <option>Weekly</option>
                                    <option>Daily</option>
                                </select>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="card-footer p-3">
                    <div class="col-sm-12 mt-1 ">
                        <div class="d-flex justify-content-end pe-3">
                            <button type="submit"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                                fdprocessedid="nkv37y">
                                Reset
                                <i class="fa-refresh  fa-solid"></i> </button>
                            <button type="submit"
                                class="submitButton h-30px d-flex justify-content-between align-items-center w-95px ms-0"
                                fdprocessedid="unnfva">
                                Search <i class="fa-search  fa-solid"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="nav nav-tabs nav-line-tabs ps-5" role="tablist"><button
                    class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 month-button" role="tab" aria-selected="true"
                    href="#january" data-bs-toggle="tab">
                    January 2025
                </button><button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 month-button" drole="tab"
                    aria-selected="false" href="#Febraury" data-bs-toggle="tab">
                    February 2025
                </button><button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 month-button" role="tab"
                    aria-selected="false" href="#March" data-bs-toggle="tab">
                    March 2025
                </button><button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 month-button" role="tab"
                    aria-selected="false" href="#April" data-bs-toggle="tab">
                    April 2025
                </button></div>
            <div class="tab-contant">
                <div class="tab-pane fade show active" id="january">
                    <div class="row mt-2">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 ">
                            <div class="d-flex justify-content-end exportBtns">
                                <button type="button" class="btn btn-primary btn-sm w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                    <i class="ki-duotone ki-exit-up fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Export
                                </button>
                                <div id="kt_datatable_export_menu"
                                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                    data-kt-menu="true">
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="data-table table-responsive">
                        <table class="table dataTable no-footer mt-4 tableStandard">
                            <thead class="h-25px">
                                <tr>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Employee</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Wed
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Thu
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Fri
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Sat
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Sun
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Mon
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Tue
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Wed
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Thu
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Fri
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Sat
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Sun
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Mon
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Tue
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Wed
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Thu
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Fri
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Sat
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Sun
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Mon
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Tue
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Wed
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Thu
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Fri
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Sat
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Sun
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Mon
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Tue
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Wed
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Thu
                                    </th>
                                    <th colspan="1" class="text-center align-middle text-nowrap px-2 w-40px">Fri
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-success"
                                        style="background-color: rgb(78, 182, 78) !important">Total Annual Leave Days
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-info"
                                        style="background-color: rgb(96, 143, 223) !important">Total Casual Leave Days
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange"
                                        style="background-color: orange !important">Total Sick Leave Days
                                    </th>
                                    <th rowspan="2"
                                        class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                                        style="background-color: rgb(0, 136, 255) !important">Leave Balance
                                    </th>
                                </tr>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">1</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">2</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">3</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">4</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">5</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">6</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">7</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">8</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">9</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">10</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">11</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">12</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">13</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">14</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">15</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">16</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">17</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">18</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">19</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">20</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">21</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">22</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">23</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">24</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">25</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">26</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">27</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">28</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">29</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">30</th>
                                    <th class="text-center align-middle text-nowrap px-2 w-40px">31</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tbody>
                                    <tr>
                                      <td class="text-center">55</td>
                                      <td>Aswani Kodali</td>
                                      <td>Passenger Handling</td>
                                      <td>Passenger Service Agent</td>
                                      <td>FRA</td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="SickLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>

                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="SickLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td class="text-center">5</td>
                                      <td class="text-center">2</td>
                                      <td class="text-center">2</td>
                                      <td class="text-center">10</td>
                                    </tr>

                                    <tr>
                                      <td class="text-center">56</td>
                                      <td>Aswathy Asokan</td>
                                      <td>Passenger Handling</td>
                                      <td>Passenger Service Agent</td>
                                      <td>MUC</td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="SickLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td><div class="SickLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td class="text-center">4</td>
                                      <td class="text-center">4</td>
                                      <td class="text-center">2</td>
                                      <td class="text-center">9</td>
                                    </tr>

                                    <tr>
                                      <td class="text-center">57</td>
                                      <td>Atiqullah Arsalah</td>
                                      <td>Security Services (SEC)</td>
                                      <td>Security Agent</td>
                                      <td>FRA</td>
                                      <td></td>
                                      <td><div class="SickLeave w-35px h-25px"></div></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="SickLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="CasualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="SickLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td><div class="AnnualLeave w-35px h-25px"></div></td>
                                      <td class="text-center">5</td>
                                      <td class="text-center">3</td>
                                      <td class="text-center">3</td>
                                      <td class="text-center">6</td>
                                    </tr>

                                    <!-- You can copy and customize the pattern above for the remaining 7 employees -->



                                <tr>
                                    <td class="text-center">58</td>
                                    <td>Aysem Cöner</td>
                                    <td>Operations Control Center (OCC)</td>
                                    <td>Operation Control Center - Controller</td>
                                    <td>OCC</td>
                                </tr>
                                <tr>
                                    <td class="text-center">59</td>
                                    <td>Babar Ahmed</td>
                                    <td>Passenger Handling</td>
                                    <td>Passenger Service Agent</td>
                                    <td>DUS</td>
                                </tr>
                                <tr>
                                    <td class="text-center">60</td>
                                    <td>Bahattin Furuncu</td>
                                    <td>Passenger Handling</td>
                                    <td>Turnaround Coordinator</td>
                                    <td>OCC</td>
                                </tr>
                                <tr>
                                    <td class="text-center">61</td>
                                    <td>Banu Kurul</td>
                                    <td>Passenger Handling</td>
                                    <td>Passenger Service Agent</td>
                                    <td>HAM</td>
                                </tr>
                                <tr>
                                    <td class="text-center">62</td>
                                    <td>Berke Aksoy</td>
                                    <td>Passenger Handling</td>
                                    <td>Passenger Service Agent</td>
                                    <td>DUS</td>
                                </tr>
                                <tr>
                                    <td class="text-center">63</td>
                                    <td>Bibi Fernandez</td>
                                    <td>Passenger Handling</td>
                                    <td>Passenger Service Agent</td>
                                    <td>FRA</td>
                                <tr>
                                    <td class="text-center">64</td>
                                    <td>Bilal Memon</td>
                                    <td>Passenger Handling</td>
                                    <td>Passenger Service Agent</td>
                                    <td>FRA</td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="Febraury" role="tabpanel">

                </div>
                <div class="tab-pane fade" id="March" role="tabpanel">

                </div>
                <div class="tab-pane fade" id="April" role="tabpanel">

                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="dashboardView" role="tabpanel">

        </div>
    </div>
</x-default-layout>
