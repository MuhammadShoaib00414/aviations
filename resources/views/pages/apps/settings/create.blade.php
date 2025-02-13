<x-default-layout>
    @section('title')
        Setting
    @endsection
    <style>
        #dashboardTable tr {
            background: white !important
        }

        #dashboardTable td {
            border: 1px solid #ddd !important
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Setting</a></li>
            </ul>
        </div>
    </div>

    <div class="row align-items-center">
        <div class="col-lg-3 col-sm-6 mt-3">
            <div class="d-flex">
                <label class="w-115px text-end pe-3">Template Name</label>
                <input type="text" class="input rounded w-150px">
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 mt-3">
            <div class="d-flex">
                <label class="w-100px text-end pe-3">Select Role</label>
                <select type="text" class="input rounded w-150px"></select>

            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-3">
            <div class="d-flex justify-content-end">
                <button type="submit"
                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center px-1">Save<i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="dashboardTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Title</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="">1</td>
                    <td class="w-75">Safety & Security</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">2</td>
                    <td class="w-75">Read & Sign</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="w-75">License / Approval</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">4</td>
                    <td class="w-75">OTP By Station</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">5</td>
                    <td class="w-75">Attendence</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">6</td>
                    <td class="w-75">OTP By Airline - Departure</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">7</td>
                    <td class="w-75">Total Searched Flights</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">8</td>
                    <td class="w-75">Current Affairs</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">9</td>
                    <td class="w-75">Quick Links</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">10</td>
                    <td class="w-75">Today Tasks</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">11</td>
                    <td class="w-75">Today's Announcement</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
                <tr>
                    <td class="">12</td>
                    <td class="w-75">Calender</td>
                    <td class="text-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch"
                                id="flexSwitchCheckDefault">
                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                style="transform: none !important">On</label>
                        </div>
                    </td>
                    <td class="text-center"><input class="input rounded w-100px"></td>
                </tr>
            </tbody>
        </table>
    </div>

</x-default-layout>
