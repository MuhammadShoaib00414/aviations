
<x-default-layout>
    @section('title')
        Leave Report
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep w-225px">Leave Report</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col-lg-2 me-4 mt-4  ">
                    <label class="ms-2 mb-0">Employee</label>
                    <select class="input  rounded h-25px">
                    </select>
                </div>
                <div class="col-lg-2 mx-4 mt-4  ">
                    <label class="ms-2 mb-0">Department</label>
                    <select class="input  rounded h-25px">
                    </select>
                </div>
                <div class="col-lg-2 mx-4 mt-4  ">
                    <label class="ms-2 mb-0">Position</label>
                    <select class="input  rounded h-25px">
                    </select>
                </div>
                <div class="col-lg-2 mx-4 mt-4  ">
                    <label class="ms-2 mb-0">Station</label>
                    <select class="input  rounded h-25px">
                    </select>
                </div>
                <div class="col-lg-2 mx-4 mt-4  ">
                    <label class="ms-2 mb-0">Status</label>
                    <select class="input  rounded h-25px">
                    </select>
                </div>
                <div class="col-lg-2 me-4 mt-4  ">
                    <label class="ms-2 mb-0">Leave Type</label>
                    <select class="input  rounded h-25px">
                    </select>
                </div>
                <div class="col-lg-2 mx-4 mt-4  ">
                    <label class="ms-2 mb-0">Period</label>
                    <select class="input  rounded h-25px">
                    </select>
                </div>
                <div class="col-lg-2 mx-4 mt-4   ">
                    <label class="my-0 ms-2">From </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col-lg-2 mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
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
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input"  class="input rounded py-2 w-250px ps-4" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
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
                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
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
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Leave Type</th>
                            <th colspan="3" class="text-center align-middle text-nowrap px-5">Leave Applied</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Status</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">From</th>
                            <th class="text-center align-middle text-nowrap px-5">To</th>
                            <th class="text-center align-middle text-nowrap px-5">Total Days</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">55</td>
                            <td>Aswani Kodali</td>
                            <td>Passenger Handling</td>
                            <td>Passenger Service Agent</td>
                            <td>FRA</td>
                            <td>Annual Leave</td>
                            <td>2025-04-06</td>
                            <td>2025-04-10</td>
                            <td>5</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="label-warning-PlnStaff text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Approved</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">56</td>
                            <td>Aswathy Asokan</td>
                            <td>Passenger Handling</td>
                            <td>Passenger Service Agent</td>
                            <td>MUC</td>
                            <td>Sick Leave</td>
                            <td>2025-04-12</td>
                            <td>2025-04-17</td>
                            <td>6</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="editBtn text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Pending</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">57</td>
                            <td>Atiqullah Arsalah</td>
                            <td>Security Services (SEC)</td>
                            <td>Security Agent</td>
                            <td>FRA</td>
                            <td>Casual Leave</td>
                            <td>2025-04-03</td>
                            <td>2025-04-08</td>
                            <td>6</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="label-red text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Rejected</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">58</td>
                            <td>Aysem Cöner</td>
                            <td>Operations Control Center (OCC)</td>
                            <td>Operation Control Center - Controller</td>
                            <td>OCC</td>
                            <td>Annual Leave</td>
                            <td>2025-04-19</td>
                            <td>2025-04-22</td>
                            <td>4</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="label-warning-PlnStaff text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Approved</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">59</td>
                            <td>Babar Ahmed</td>
                            <td>Passenger Handling</td>
                            <td>Passenger Service Agent</td>
                            <td>DUS</td>
                            <td>Casual Leave</td>
                            <td>2025-04-10</td>
                            <td>2025-04-14</td>
                            <td>5</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="editBtn text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Pending</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">60</td>
                            <td>Bahattin Furuncu</td>
                            <td>Passenger Handling</td>
                            <td>Turnaround Coordinator</td>
                            <td>OCC</td>
                            <td>Annual Leave</td>
                            <td>2025-04-01</td>
                            <td>2025-04-04</td>
                            <td>4</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="label-warning-PlnStaff text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Approved</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">61</td>
                            <td>Banu Kurul</td>
                            <td>Passenger Handling</td>
                            <td>Passenger Service Agent</td>
                            <td>HAM</td>
                            <td>Sick Leave</td>
                            <td>2025-04-14</td>
                            <td>2025-04-19</td>
                            <td>6</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="label-red text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Rejected</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">62</td>
                            <td>Berke Aksoy</td>
                            <td>Passenger Handling</td>
                            <td>Passenger Service Agent</td>
                            <td>DUS</td>
                            <td>Casual Leave</td>
                            <td>2025-04-08</td>
                            <td>2025-04-11</td>
                            <td>4</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="editBtn text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Pending</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">63</td>
                            <td>Bibi Fernandez</td>
                            <td>Passenger Handling</td>
                            <td>Passenger Service Agent</td>
                            <td>FRA</td>
                            <td>Annual Leave</td>
                            <td>2025-04-16</td>
                            <td>2025-04-22</td>
                            <td>7</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="label-warning-PlnStaff text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Approved</p>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">64</td>
                            <td>Bilal Memon</td>
                            <td>Passenger Handling</td>
                            <td>Passenger Service Agent</td>
                            <td>FRA</td>
                            <td>Sick Leave</td>
                            <td>2025-04-04</td>
                            <td>2025-04-06</td>
                            <td>3</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p class="editBtn text-light text-center rounded w-65px fs-8 me-2 px-2 h-20px mb-0 lh-lg">Pending</p>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>
</x-default-layout>
