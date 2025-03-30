<!--begin::Dropdown-->
<div class="menu menu-sub menu-sub-dropdown menu-column w-100 w-sm-350px" data-kt-menu="true">
    <form>
        <!--begin::Header-->
        <div class="d-flex flex-column pt-6 pb-4 bgi-size-cover bgi-no-repeat rounded-top"
        style="background-image: url('{{ asset('storage/uploads/sample/bg-1.jpg') }}');">
   
            <!--begin::Title-->
            <h4 class="d-flex flex-center rounded-top">
                <span class="text-white">User Notifications</span>
                <span class="btn btn-text btn-success btn-sm font-weight-bold btn-font-md ml-2 ms-3">23 new</span>
            </h4>
        </div>
        <!--end::Title-->
        {{-- <ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#topbar_notifications_notifications" data-bs-toggle="tab"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                        tabindex="-1">Alerts
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#topbar_notifications_events" data-bs-toggle="tab" id="airline_info"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                        tabindex="-1">Events
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-3" role="presentation">
                    <a role="tab" aria-selected="false" href="#topbar_notifications_logs" data-bs-toggle="tab"
                        id="airline_service"
                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                        tabindex="-1">Logs
                        <span class="underline"></span>
                    </a>
                </li>
            </ul> --}}

        <!--end::Header-->

        <!--begin::Content-->
        <!--begin::Tabpane-->

        <div id="user-notifications">
            <div class="scroll pr-7 mr-n7 ps" data-scroll="true" data-height="300" data-mobile-height="200"
                style="height: 300px; overflow-y: auto;">
                <!-- Notifications will be loaded here -->
            </div>
            <div class="d-flex flex-center pt-7">
                <a href="{{ url('/notifications') }}" class="submitButton text-center pt-3">
                    See All
                </a>
            </div>
        </div>
        <!--end::Tabpane-->

        <!--begin::Tabpane-->
        {{-- <div class="tab-pane p-8" id="topbar_notifications_events" role="tabpanel">
                <!--begin::Nav-->
                <div class="nav nav-hover scroll my-4 ps" data-scroll="true" data-height="300"
                    data-mobile-height="200" style="height: 300px; overflow: hidden;">
                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-line-chart text-success"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    New report has been received
                                </div>
                                <div class="text-muted">
                                    23 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-paper-plane text-danger"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    Finance report has been generated
                                </div>
                                <div class="text-muted">
                                    25 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-user flaticon-line- text-success"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    New order has been received
                                </div>
                                <div class="text-muted">
                                    2 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-pin text-primary"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    New customer is registered
                                </div>
                                <div class="text-muted">
                                    3 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-sms text-danger"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    Application has been approved
                                </div>
                                <div class="text-muted">
                                    3 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-pie-chart-3 text-warning"></i>
                            </div>
                            <div class="navnavnav-text">
                                <div class="font-weight-bold">
                                    New file has been uploaded
                                </div>
                                <div class="text-muted">
                                    5 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-pie-chart-1 text-info"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    New user feedback received
                                </div>
                                <div class="text-muted">
                                    8 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-settings text-success"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    System reboot has been successfully completed
                                </div>
                                <div class="text-muted">
                                    12 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-safe-shield-protection text-primary"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    New order has been placed
                                </div>
                                <div class="text-muted">
                                    15 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-notification text-primary"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    Company meeting canceled
                                </div>
                                <div class="text-muted">
                                    19 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-fax text-success"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    New report has been received
                                </div>
                                <div class="text-muted">
                                    23 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-download-1 text-danger"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    Finance report has been generated
                                </div>
                                <div class="text-muted">
                                    25 hrs ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-security text-warning"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    New customer comment recieved
                                </div>
                                <div class="text-muted">
                                    2 days ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->

                    <!--begin::Item-->
                    <a href="#" class="nav-item">
                        <div class="nav-link">
                            <div class="nav-icon mr-2">
                                <i class="flaticon-analytics-1 text-success"></i>
                            </div>
                            <div class="nav-text">
                                <div class="font-weight-bold">
                                    New customer is registered
                                </div>
                                <div class="text-muted">
                                    3 days ago
                                </div>
                            </div>
                        </div>
                    </a>
                    <!--end::Item-->
                    <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                        <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                    </div>
                    <div class="ps__rail-y" style="top: 0px; right: 0px;">
                        <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
                    </div>
                </div>
                <!--end::Nav-->
            </div>
            <!--end::Tabpane-->

            <!--begin::Tabpane-->
            <div class="tab-pane p-8" id="topbar_notifications_logs" role="tabpanel">
                <!--begin::Nav-->
                <div class="d-flex flex-center text-center text-muted min-h-200px">
                    All caught up!
                    <br>
                    No new notifications.
                </div>
                <!--end::Nav-->
            </div> --}}
        <!--end::Tabpane-->
        <!--end::Content-->
    </form>
</div>
<!--end::Dropdown-->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        fetch("{{ route('admin.user.notifications') }}")
            .then(response => response.json())
            .then(data => {
                let container = document.querySelector("#user-notifications .scroll");
                container.innerHTML = ""; // Clear previous content

                if (data.length === 0) {
                    container.innerHTML = "<p class='text-center text-muted'>No notifications</p>";
                } else {
                    data.forEach(notification => {
                        container.innerHTML += `
                            <div class="d-flex align-items-center mb-4">
                                <div class="symbol symbol-40 symbol-light-primary mr-5">
                                    <span class="symbol-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                            <path d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z"
                                                fill="#000000"></path>
                                            <rect fill="#000000" opacity="0.3"
                                                transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519)"
                                                x="16.3255682" y="2.94551858" width="3" height="18" rx="1">
                                            </rect>
                                        </svg>
                                    </span>
                                </div>
                                <div class="d-flex flex-column font-weight-bold">
                                    <a href="#" class="text-dark text-hover-primary mb-1 font-size-lg">${notification.title}</a>
                                    <span class="text-muted">${notification.notification}</span>
                                </div>
                            </div>
                        `;
                    });
                }
            })
            .catch(error => console.error("Error fetching notifications:", error));
    });
</script>