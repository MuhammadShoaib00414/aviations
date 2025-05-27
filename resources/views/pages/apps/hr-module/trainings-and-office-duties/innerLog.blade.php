<x-default-layout>
    @section('title')
        Trainings And Office Duties Log
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="w-250px">Trainings Office Duties</a></li>
                <li><a href="#" class="">Log</a></li>
            </ul>
        </div>
    </div>
    <h2 class="my-3">Wiliam Smith</h2>
    <div class="row mt-2">
        <div class="col searchCol ps-12">
            <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 h-30px w-250px ps-4" placeholder="Search">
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
    <div class="table-responsive">
        <table class="table mt-1 tableStandard">
            <thead class="text-center h-20px">
                <tr>
                    <th class="px-5 align-middle text-center" rowspan="2">No.</th>
                    <th class="px-5 align-middle text-center" rowspan="2">Duty Name</th>
                    <th class="px-5 align-middle text-center" rowspan="2">Previous Values</th>
                    <th class="px-5 align-middle text-center" rowspan="2">New Values</th>
                    <th class="px-5 align-middle text-center" rowspan="2">Action</th>
                    <th class="px-5 align-middle text-center" colspan="2">Created / Updated</th>
                </tr>
                <tr>
                    <th class="px-5 align-middle text-center">User</th>
                    <th class="px-5 align-middle text-center">Time</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Ops Duty</td>
                    <td>
                        CONDITION FROM: 14-May-25<br>
                        CONDITION TO: 14-May-25
                    </td>
                    <td>
                        CONDITION FROM: 14-May-25<br>
                        CONDITION TO: 14-May-25
                    </td>
                    <td class="text-info">Updated</td>
                    <td>John Smith</td>
                    <td>2025-05-27 10:00</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Admin Duty</td>
                    <td>
                        CONDITION FROM: 25-Apr-25<br>
                        CONDITION TO: 25-Apr-25
                    </td>
                    <td>
                        CONDITION FROM: 25-Apr-25<br>
                        CONDITION TO: 25-Apr-25
                    </td>
                    <td class="text-info">Updated</td>
                    <td>Sarah Johnson</td>
                    <td>2025-05-27 10:01</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Finance Duty</td>
                    <td>

                    </td>
                    <td>
                        CONDITION: TRAINING<br>
                        AIRLINE: Removed<br>
                        CONDITION FROM: 05-May-25<br>
                        CONDITION TO: 05-May-25<br>
                        NOTES: airport college
                    </td>
                    <td class="text-success">Created</td>
                    <td>Carsten Folker</td>
                    <td>2025-05-27 10:02</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Ground Service</td>
                    <td>

                    </td>
                    <td>
                        CONDITION: TRAINING<br>
                        AIRLINE: Removed<br>
                        CONDITION FROM: 18-Apr-25<br>
                        CONDITION TO: 18-Apr-25<br>
                        NOTES: DGR9/10
                    </td>
                    <td class="text-success">Created</td>
                    <td>Anjaleena Baburaj</td>
                    <td>2025-05-27 10:03</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Ramp Duty</td>
                    <td>

                    </td>
                    <td>
                        CONDITION: TRAINING<br>
                        AIRLINE: Removed<br>
                        CONDITION FROM: 17-Apr-25<br>
                        CONDITION TO: 17-Apr-25<br>
                        NOTES: 11.2.6/SMS
                    </td>
                    <td class="text-success">Created</td>
                    <td>Raza Hussain</td>
                    <td>2025-05-27 10:04</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>CKIN Duty</td>
                    <td>

                    </td>
                    <td>
                        CONDITION: TRAINING<br>
                        AIRLINE: Removed<br>
                        CONDITION FROM: 16-Apr-25<br>
                        CONDITION TO: 16-Apr-25<br>
                        NOTES: 11.2.3.8
                    </td>
                    <td class="text-success">Created</td>
                    <td>Wajiha Siddiqui</td>
                    <td>2025-05-27 10:05</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>TRC Duty</td>
                    <td>

                    </td>
                    <td>
                        CONDITION: TRAINING<br>
                        AIRLINE: Removed<br>
                        CONDITION FROM: 24-Apr-25<br>
                        CONDITION TO: 24-Apr-25<br>
                        NOTES: BA training Dennis
                    </td>
                    <td class="text-success">Created</td>
                    <td>Faraz Noor</td>
                    <td>2025-05-27 10:06</td>
                </tr>


            </tbody>
        </table>
    </div>
</x-default-layout>
