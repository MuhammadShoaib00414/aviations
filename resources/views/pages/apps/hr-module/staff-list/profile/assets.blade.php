
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">


    <br>
    @php
        $employees = \App\Models\HRM\Employee::where('created_by', '=', \Auth::user()->id)->first();
        $leavetypes = \App\Models\HRM\LeaveType::get();
    @endphp

    <div class="tab-pane fade" id="assets" role="tabpanel" aria-labelledby="flightsTab-tab">
        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Asset ID</th>
                    <th>Assigned Date</th>
                    <th>Assignee</th>
                    <th>Action</th>


                </tr>
            </thead>
            <tbody>

                <tr>
                    <td>1</td>
                    <td><img src="assets/media/products/1.png" height="50px" alt="Watch Image">Watch</td>
                    <td>AST - 001</td>
                    <td>22 Nov, 2022 10:32AM</td>
                    <td class="text-nowrap">John Paul Ra john@dreamguystech.com</td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">


                            <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal"
                                data-target="#assetsDetails">View</button>

                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td><img src="assets/media/products/2.png" height="50px" alt="Asset Image">Headset</td>
                    <td>AST - 001</td>
                    <td>22 Nov, 2022 10:32AM</td>
                    <td class="text-nowrap">Vinod Selvara vinod.s@dreamguystech.com</td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal"
                                data-target="#assetsDetails">View</button>

                        </div>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td><img src="assets/media/products/15.png" height="50px" alt="Asset Image">Harika</td>
                    <td>AST - 001</td>
                    <td>22 Nov, 2022 10:32AM</td>
                    <td class="text-nowrap">Harika harika.v@dreamguystech.com</td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal"
                                data-target="#assetsDetails">View</button>

                        </div>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td><img src="assets/media/products/21.png" height="50px" alt="Asset Image">AirPods</td>
                    <td>AST - 001</td>
                    <td>22 Nov, 2022 10:32AM</td>
                    <td class="text-nowrap">Mythili mythili@dreamguystech.com</td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal"
                                data-target="#assetsDetails">View</button>

                        </div>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td><img src="assets/media/products/1.png" height="50px" alt="Watch Image">Watch</td>
                    <td>AST - 001</td>
                    <td>22 Nov, 2022 10:32AM</td>
                    <td class="text-nowrap">John Paul Ra john@dreamguystech.com</td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal"
                                data-target="#assetsDetails">View</button>

                        </div>
                    </td>
                </tr>
                <tr>
                    <td>6</td>
                    <td><img src="assets/media/products/2.png" height="50px" alt="Asset Image">Headset</td>
                    <td>AST - 001</td>
                    <td>22 Nov, 2022 10:32AM</td>
                    <td class="text-nowrap">Vinod Selvara vinod.s@dreamguystech.com</td>
                    <td>
                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                            <button type="button" class="editBtn rounded-start rounded-end" data-toggle="modal"
                                data-target="#assetsDetails">View</button>

                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="6">Showing 6 To 6 entries</td>
                </tr>
            </tbody>
        </table>
        <div class="modal fade modal-lg" id="assetsDetails" tabindex="-1" role="dialog"
            aria-labelledby="assetsDetailsLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white px-2 py-0">
                            <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                Assets
                            </h5>
                            <button type="button" class="close w-30px rounded-circle deleteBtn" data-dismiss="modal"
                                aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="card asset-box">
                            <div class="card-body pb-2">
                                <div class="row">
                                    <div class="col-lg-7">
                                        <h5>Asset Info</h5>
                                        <div class="asset-info">
                                            <div class="asset-info-det">
                                                <h6>Wired Keyboard</h6>
                                                <p>SE5214 - 2022 2022 2022 </p>
                                                <ul class="list-unstyled">
                                                    <li>Type <span>Keybaord</span></li>
                                                    <li>Serial Number <span>3647952145678</span>
                                                    </li>
                                                    <li>Brand <span>Dell</span></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="assets-image">
                                            <h5>Asset Images</h5>
                                            <ul class="d-flex list-unstyled">
                                                <li>

                                                    <img src="assets/media/products/1.png" height="70px"
                                                        alt="Keyboard Image">
                                                </li>
                                                <li>
                                                    <img src="assets/media/products/2.png" height="70px"
                                                        alt="Asset Image">
                                                </li>
                                                <li>
                                                    <img src="assets/media/products/15.png" height="70px"
                                                        alt="Asset Image">
                                                </li>
                                                <li>
                                                    <img src="assets/media/products/21.png" height="70px"
                                                        alt="Asset Image">
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="asset-history">
                                            <ul class=" list-unstyled">
                                                {{-- <li class="d-flex">
                                                <div class="mx-4">
                                                    <i class="bi bi-hash fs-1"></i>

                                                </div>
                                                <div class="asset-inf">
                                                    <h6>Vendor</h6>
                                                    <p>Compusoft Systems Ltd.,</p>
                                                </div>
                                            </li> --}}
                                                <li class="d-flex">
                                                    <div class="mx-4">
                                                        <i class="bi bi-laptop fs-1"></i>

                                                    </div>
                                                    <div class="asset-inf">
                                                        <h6>Category</h6>
                                                        <p>Computer</p>
                                                    </div>
                                                </li>
                                                <li class="d-flex">
                                                    <div class="mx-4">
                                                        <i class="bi bi-currency-dollar fs-1"></i>

                                                    </div>
                                                    <div class="asset-inf">
                                                        <h6>Cost</h6>
                                                        <p>$ 1,200</p>
                                                    </div>
                                                </li>
                                                <li class="d-flex">
                                                    <div class="mx-4">
                                                        <i class="bi bi-geo-alt-fill fs-1"></i>

                                                    </div>
                                                    <div class="asset-inf">
                                                        <h6>Location</h6>
                                                        <p>123 Street, Vivekanandhar Road,
                                                            Coimbatore - 32</p>
                                                    </div>
                                                </li>
                                                <li class="d-flex">
                                                    <div class="mx-4">
                                                        <i class="bi bi-calendar-date-fill fs-1"></i>

                                                    </div>
                                                    <div class="asset-inf">
                                                        <h6>Warranty</h6>
                                                        <p>From 11-12-2022 - To 11-12-2022</p>
                                                    </div>
                                                </li>
                                                <li class="d-flex">
                                                    <div class="mx-4">
                                                        <i class="bi bi-info-circle"></i>
                                                    </div>
                                                    <div class="asset-inf">
                                                        <h6>Warranty Provider</h6>
                                                        <div>Snowdrop Kahlani</div>
                                                        <div>0302032030</div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="modal-footer">

                        </div> --}}
                </div>
            </div>
        </div>
    </div>



    <script>
        $(document).ready(function() {
            var now = new Date();
            var month = (now.getMonth() + 1);
            var day = now.getDate();
            if (month < 10) month = "0" + month;
            if (day < 10) day = "0" + day;
            var today = now.getFullYear() + '-' + month + '-' + day;
            $('.current_date').val(today);
        });
        $(document).ready(function() {
            setTimeout(() => {
                var employee_id = $('#employee_id').val();
                if (employee_id) {
                    $('#employee_id').trigger('change');
                }
            }, 100);
        });
        $(document).ready(function() {
            function calculateTotalDays() {
                var startDate = $('#start_date').val();
                var endDate = $('#end_date').val();

                if (startDate && endDate) {
                    var start = new Date(startDate);
                    var end = new Date(endDate);
                    if (startDate > endDate) {
                        alert(
                            "The start date cannot be later than the end date. Please choose a valid date range."
                        );
                    } else {
                        // Optionally, you can add code here if the dates are valid (e.g., submit a form)
                        // alert("Dates are valid!");
                    }


                    if (!isNaN(start) && !isNaN(end)) {
                        var timeDiff = end - start;
                        var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) +
                            1; // Add 1 to include the end date in the count
                        $('#total_days').val(daysDiff);
                    } else {
                        $('#total_days').val('');
                    }
                } else {
                    $('#total_days').val('');
                }
            }

            $('#start_date, #end_date , #modal-body').click(function() {
                console.log('ds');
                calculateTotalDays();
            });
        });
    </script>

