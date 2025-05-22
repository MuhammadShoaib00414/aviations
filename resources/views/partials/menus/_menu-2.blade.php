<!--begin::Dropdown-->
<style>
    .notification-unread {
        background-color: rgba(0, 123, 255, 0.05);
        /* Light blue background */
        border-left: 3px solid #007bff;
        /* Blue accent bar */
        padding-left: 8px;
    }

    .notification-unread .text-hover-primary {
        font-weight: 700 !important;
    }
</style>

{{-- <div class="menu menu-sub menu-sub-dropdown menu-column w-100 w-sm-350px" data-kt-menu="true">
    <form>
        <div class="d-flex flex-column pt-4 pb-2 bgi-size-cover bgi-no-repeat rounded-top"
        style="background-image: url('{{ asset('storage/uploads/sample/bg-1.jpg') }}');">

            <h4 class="d-flex align-items-center justify-content-between px-6 rounded-top">
                <span class="text-white">Notifications</span>
                <span id="countNewNotification" class="btn btn-text btn-success btn-sm font-weight-bold btn-font-md ml-2 ms-3">No Notification</span>
            </h4>
        </div>
        <div><button>General</button><button>Flights</button></div>
        <div id="user-notifications">
            <div class="scroll-y pr-7 mr-n7 ps" data-scroll="true" data-height="300" data-mobile-height="200"
                style="height: 300px; overflow-y: auto;">
                <!-- Notifications will be loaded here -->
            </div>
            <div class="d-flex flex-center pt-7 pb-3">
                <a href="{{ url('/notifications') }}" class="submitButton submitButton-info text-center pt-3">
                    See All
                </a>
            </div>
        </div>
    </form>
</div> --}}
<div class="menu menu-sub menu-sub-dropdown menu-column w-100 w-sm-350px" data-kt-menu="true">
    <form>
        <div class="d-flex flex-column pt-4 pb-2 bgi-size-cover bgi-no-repeat rounded-top"
            style="background-image: url('{{ asset('storage/uploads/sample/bg-1.jpg') }}');">

            <h4 class="d-flex align-items-center justify-content-between px-6 rounded-top">
                <span class="text-white">Notifications</span>
                <span id="countNewNotification"
                    class="btn btn-text btn-success btn-sm font-weight-bold btn-font-md ml-2 ms-3">No Notification</span>
            </h4>
        </div>


        <ul class="nav nav-tabs nav-line-tabs ms-3 mb-3" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 active"
                    data-bs-toggle="tab" href="#general-tab" role="tab">General</a>
            </li>
            <li class="nav-item-inner ms-2" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0"
                    data-bs-toggle="tab" href="#flights-tab" role="tab">Flights</a>
            </li>
        </ul>


        <div class="tab-content" id="user-notifications">
            <!-- General Notifications -->
            <div class="tab-pane fade show active" id="general-tab" role="tabpanel">
                <div class="scroll-y pr-7 mr-n7 ps" data-scroll="true" data-height="300" data-mobile-height="200"
                    style="height: 300px; overflow-y: auto;">
                    <!-- General notifications will be loaded here -->
                    <div class="text-muted text-center">No General Notifications Yet.</div>

                </div>
            </div>

            <!-- Flights Notifications -->
            <div class="tab-pane fade" id="flights-tab" role="tabpanel">
                <div class="scroll-y pr-7 mr-n7 ps" data-scroll="true" data-height="300" data-mobile-height="200"
                    style="height: 300px; overflow-y: auto;">
                    <!-- Flights notifications will be loaded here -->
                    <div class="text-muted text-center">No Flight Notifications Yet.</div>

                </div>
            </div>

            <div class="d-flex flex-center pt-7 pb-3">
                <a href="{{ url('/notifications') }}" class="submitButton submitButton-info text-center pt-3" target="_blank">
                    See All
                </a>
            </div>
        </div>
    </form>
</div>
<!--end::Dropdown-->
{{-- @php
    $macAddress = exec('getmac');
    $macAddress = explode(' ',trim($macAddress))[0];
    $uuid = (string) Str::uuid();
    $os = php_uname();
    echo  "Operating System: $uuid";
@endphp --}}
{{-- <script>
    window.initialNotifications = @json(session('new_notifications', []));
    window.initialNotifications = @json(session('flight_notifications', []));
</script> --}}
<script>
    window.initialGeneralNotifications = @json(session('general_notifications', []));
    window.initialFlightNotifications = @json(session('flight_notifications', []));
    console.log('General Notifications:', window.initialGeneralNotifications);
    console.log('Flight Notifications:', window.initialFlightNotifications);

    //     document.addEventListener("DOMContentLoaded", function() {
    //         fetch("{{ route('admin.user.notifications') }}")
    //             .then(response => response.json())
    //             .then(data => {
    //                 let container = document.querySelector("#user-notifications .scroll");
    //                 container.innerHTML = ""; // Clear previous content

    //                 if (data.length === 0) {
    //                     container.innerHTML = "<p class='text-center text-muted'>No notifications</p>";
    //                 } else {
    //                     data.forEach(notification => {
    //                         container.innerHTML += `
    //                             <div class="d-flex align-items-center mb-4">
    //                                 <div class="symbol symbol-40 symbol-light-primary mr-5">
    //                                     <span class="symbol-label">
    //                                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
    //                                             <path d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z"
    //                                                 fill="#000000"></path>
    //                                             <rect fill="#000000" opacity="0.3"
    //                                                 transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519)"
    //                                                 x="16.3255682" y="2.94551858" width="3" height="18" rx="1">
    //                                             </rect>
    //                                         </svg>
    //                                     </span>
    //                                 </div>
    // <div class="d-flex flex-column font-weight-bold">
    //     <div class="d-flex align-items-center justify-content-between mb-1">
    //         <a href="${notification.url ? notification.url : '#'}" class="text-dark text-hover-primary font-size-lg">
    //             ${notification.title}
    //         </a>
    //         <span class="text-muted ml-2 small">${formatNotificationDate(notification.created_at)}</span>
    //     </div>
    //     <span class="${notification.read_at ? 'text-muted' : 'text-dark font-weight-bold'} small">
    //         ${notification.notification}
    //     </span>
    //     </div>
    //                             </div>
    //                         `;
    //                     });
    //                 }
    //             })
    //             .catch(error => console.error("Error fetching notifications:", error));
    //     });
    // let lastNotificationId = 0;

    // Step 1: Render initial session notifications
    // if (window.initialNotifications?.length) {
    //     renderNotifications(window.initialNotifications);
    //     lastNotificationId = window.initialNotifications[0]?.id || 0;
    // }
    // if (window.initialGeneralNotifications?.length) {
    //     renderNotifications(window.initialGeneralNotifications, 'general-notifications');
    // }
    // if (window.initialFlightNotifications?.length) {
    //     renderNotifications(window.initialFlightNotifications, 'flight-notifications');
    // }


    let lastGeneralId = 0;
    let lastFlightId = 0;

    // Render initial general notifications
    if (window.initialGeneralNotifications?.length) {
        renderNotifications(window.initialGeneralNotifications, '#general-tab');
        lastGeneralId = window.initialGeneralNotifications[0]?.id || 0;
    }

    // Render initial flight notifications
    if (window.initialFlightNotifications?.length) {
        renderNotifications(window.initialFlightNotifications, '#flights-tab');
        lastFlightId = window.initialFlightNotifications[0]?.id || 0;
    }
    async function fetchNotifications() {
        console.log('sss')
        try {
            const response = await fetch("{{ route('admin.user.notifications') }}");
            const data = await response.json();

            // Check and render general notifications
            if (data.general && data.general.length > 0) {
                const latestGeneralId = data.general[0].id;
                console.log(latestGeneralId, lastGeneralId);

                if (latestGeneralId !== lastGeneralId) {
                    renderNotifications(data.general, '#general-tab');
                    lastGeneralId = latestGeneralId;
                    console.log(lastGeneralId);
                }
            }

            // Check and render flight notifications
            if (data.flights && data.flights.length > 0) {
                const latestFlightId = data.flights[0].id;
                if (latestFlightId !== lastFlightId) {
                    renderNotifications(data.flights, '#flights-tab');
                    lastFlightId = latestFlightId;
                }
            }

        } catch (error) {
            console.error("Error fetching notifications:", error);
        }
    }

    // Function to render notifications into a tab
    function renderNotifications(notifications, tabSelector) {
        const container = document.querySelector(`${tabSelector} .scroll-y`);
        container.innerHTML = "";

        if (notifications.length === 0) {
            container.innerHTML = `<p class="text-center text-muted">No notifications</p>`;
            return;
        }

        notifications.forEach(notification => {
            container.innerHTML += createNotificationHTML(notification);
        });
    }
    // Separate rendering function
    // function renderNotifications(notifications) {
    //     const container = document.querySelector("#user-notifications .scroll-y");
    //     container.innerHTML = "";

    //     if (notifications.length === 0) {
    //         container.innerHTML = "<p class='text-center text-muted'>No notifications</p>";
    //         return;
    //     }

    //     notifications.forEach(notification => {
    //         container.innerHTML += createNotificationHTML(notification);
    //     });
    // }

    // Create notification HTML template
    function createNotificationHTML(notification) {
        return `
        <div class="d-flex align-items-center pb-1 pt-1 mb-4 notification-item px-5"
             style="${notification.read_at ? '' : 'background-color: #E3F2FD;'}"
             data-notification-id="${notification.id}"
             onclick="handleNotificationClick(${notification.id}, '${notification.url || '#'}')">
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
            <div class="d-flex flex-column font-weight-bold ms-3">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <a href="#" class="${notification.read_at ? 'text-dark' : 'text-dark font-weight-bolder'} text-dark text-hover-primary font-size-lg">
                        ${notification.title}
                    </a>
                    <span class="text-muted ml-2 small">${formatNotificationDate(notification.created_at)}</span>
                </div>
                <span class="${notification.read_at ? 'text-muted' : 'text-dark font-weight-bold'} small">
                    ${notification.notification}
                </span>
            </div>
        </div>`;
    }




    function handleNotificationClick(notificationId, url) {
        // Mark as read via API
        fetch(`/notifications/${notificationId}/mark-as-read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }

        });
        window.open(url, '_blank');

        // Navigate to URL
        // window.location.href = url;
    }

    function formatNotificationDate(createdAt) {
        const now = new Date();
        const notificationDate = new Date(createdAt);
        const diffInHours = Math.abs(now - notificationDate) / (1000 * 60 * 60);
        const diffInDays = Math.floor(diffInHours / 24);

        // Within 1 hour
        if (diffInHours < 1) {
            const minutes = Math.floor(diffInHours * 60);
            return `${minutes} ${minutes === 1 ? 'minute' : 'minutes'} ago`;
        }

        // Today
        if (notificationDate.toDateString() === now.toDateString()) {
            return `Today ${notificationDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}`;
        }

        // Yesterday
        if (diffInDays === 1) {
            return `Yesterday ${notificationDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}`;
        }

        // This week
        if (diffInDays < 7) {
            return notificationDate.toLocaleDateString([], {
                weekday: 'long'
            });
        }

        // This year
        if (notificationDate.getFullYear() === now.getFullYear()) {
            return notificationDate.toLocaleDateString([], {
                month: 'short',
                day: 'numeric'
            });
        }

        // Older than current year
        return notificationDate.toLocaleDateString([], {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
    }
</script>
