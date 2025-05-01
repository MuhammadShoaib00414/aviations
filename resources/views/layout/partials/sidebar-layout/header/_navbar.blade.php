<!--begin::Navbar-->
<div class="app-navbar flex-shrink-0">
    <div class="app-navbar-item ms-1 ms-md-4">
        <div class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px"
            id="notification-bell"
            data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
            data-kt-menu-attach="parent"
            data-kt-menu-placement="bottom-end">
            <i class="fa-solid fa-bell fs-2" style="color: gray !important">
                <span id="notification-count"
                class="badge rounded-pill bg-danger"
                style="position: absolute; top: 20px; margin-left: 10px; font-size: 10px; padding: 4px 6px; min-width: 18px; color:aliceblue; display: none;">
                0
            </span>
            </i>

            <!-- Notification Counter -->


            <span class="pulse-ring"></span>
        </div>
        @include('partials/menus/_menu-2')
    </div>
    {{-- @if (session('notifications_read'))
    <div class="alert alert-success">
        {{ session('notifications_read') }}
    </div>
@endif --}}
    <div class="app-navbar-item ms-1 ms-md-4">
        <div class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px"
            data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
            data-kt-menu-placement="bottom-end">{!! getIcon('element-11', 'fs-2') !!}</div>
        @include('partials/menus/_my-apps-menu')
    </div>
    <div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
        <div class="d-none d-md-flex flex-column align-items-end justify-content-center me-2 me-md-4">
            <span class="text-black opacity-75 fs-8 fw-semibold lh-1 mb-1">{{ Auth::user()->name }}</span>
            <span class="text-black fs-8 fw-bold lh-1">{{ Auth::user()->type ?? 'N/A' }}</span>
        </div>

        <div class="cursor-pointer symbol symbol-35px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
            data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
            @if (Auth::user()->profile_photo_url)
                <img src="{{ \Auth::user()->profile_photo_url }}" class="rounded-3" alt="user" />
            @else
                <div
                    class="symbol-label fs-3 {{ app(\App\Actions\GetThemeType::class)->handle('bg-primary text-white', Auth::user()->name) }}">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            @endif

        </div>
        @include('partials/menus/_user-account-menu')
    </div>

    <div class="app-navbar-item d-lg-none ms-2 me-n2" title="Show header menu">
        <div class="btn btn-flex btn-icon btn-active-color-primary w-30px h-30px" id="kt_app_header_menu_toggle">
            {!! getIcon('element-4', 'fs-1') !!}</div>
    </div>
</div>
<!--end::Navbar-->
<script>
    window.initialNotificationCount = {{ session('notifications_read', 0) }};
    document.addEventListener("DOMContentLoaded", function () {
    const countSpan = document.getElementById("notification-count");
    const Countnew = document.getElementById("countNewNotification");
    const pulseRing = document.querySelector(".pulse-ring");

    let initialCount = window.initialNotificationCount;

    if (initialCount > 0) {
        Countnew.textContent = `${initialCount} New`;
        countSpan.innerText = initialCount;
        countSpan.style.display = "inline-block";
        pulseRing.style.display = "inline-block";
    } else {
        countSpan.style.display = "none";
        Countnew.style.display = "none";
        pulseRing.style.display = "none";
    }
});
</script>
<script>

    // document.addEventListener("DOMContentLoaded", function () {
        function updateNotificationCount() {
            fetch("{{ route('admin.user.notifications.unread') }}")
                .then(response => response.json())
                .then(data => {
                    let countSpan = document.getElementById("notification-count");
                    let Countnew = document.getElementById("countNewNotification");
                    let pulseRing = document.querySelector(".pulse-ring");
                    if (data.unread_count > 0) {
                        Countnew.textContent = `${data.unread_count} New`;
                        countSpan.innerText = data.unread_count;
                        countSpan.style.display = "inline-block";
                        pulseRing.style.display = "inline-block"; // Show badge
                    } else {
                        countSpan.style.display = "none"; // Hide badge if no new notifications
                        Countnew.style.display = "none";
                        pulseRing.style.display = "none"; // Hide badge if no new notifications
                    }
                })
                .catch(error => console.error("Error fetching notification count:", error));
        }

        // updateNotificationCount(); // Fetch on page load

        // setInterval(updateNotificationCount, 30000); // Refresh every 30 seconds
    // });
</script>
<script>
    // document.getElementById("notification-bell").addEventListener("click", function () {
    //     fetch("{{ route('admin.notifications.markAsRead') }}", {
    //         method: "POST",
    //         headers: {
    //             "X-CSRF-TOKEN": "{{ csrf_token() }}",
    //             "Content-Type": "application/json"
    //         }
    //     }).then(() => {
    //         document.getElementById("notification-count").style.display = "none"; // Hide count
    //     });
    // });
</script>
<script>
    var initAbsoluteDropdown = function(context) {
        var dropdownMenu;

        if (!context) {
            return;
        }

        $('body').on('show.bs.dropdown', context, function(e) {
        	dropdownMenu = $(e.target).find('.dropdown-menu');
        	$('body').append(dropdownMenu.detach());
        	dropdownMenu.css('display', 'block');
        	dropdownMenu.position({
        		'my': 'right top',
        		'at': 'right bottom',
        		'of': $(e.relatedTarget),
        	});
        }).on('hide.bs.dropdown', context, function(e) {
        	$(e.target).append(dropdownMenu.detach());
        	dropdownMenu.hide();
        });
    }

    var initAbsoluteDropdowns = function() {
        $('body').on('show.bs.dropdown', function(e) {
            // e.target is always parent (contains toggler and menu)
            var $toggler = $(e.target).find("[data-attach='body']");
            if ($toggler.length === 0) {
                return;
            }
            var $dropdownMenu = $(e.target).find('.dropdown-menu');
            // save detached menu
            var $detachedDropdownMenu = $dropdownMenu.detach();
            // save reference to detached menu inside data of toggler
            $toggler.data('dropdown-menu', $detachedDropdownMenu);

            $('body').append($detachedDropdownMenu);
            $detachedDropdownMenu.css('display', 'block');
            $detachedDropdownMenu.position({
                my: 'right top',
                at: 'right bottom',
                of: $(e.relatedTarget),
            });
        });

        $('body').on('hide.bs.dropdown', function(e) {
            var $toggler = $(e.target).find("[data-attach='body']");
            if ($toggler.length === 0) {
                return;
            }
            // access to reference of detached menu from data of toggler
            var $detachedDropdownMenu = $toggler.data('dropdown-menu');
            // re-append detached menu inside parent
            $(e.target).append($detachedDropdownMenu.detach());
            // hide dropdown
            $detachedDropdownMenu.hide();
        });
    };

    return {
        init: function(settingsArray) {
            if (settingsArray) {
                settings = settingsArray;
            }

            KTApp.initComponents();
        },

        initComponents: function() {
            initScroll();
            initTooltips();
            initPopovers();
            initAlerts();
            initFileInput();
            initCards();
            initStickyCard();
            initAbsoluteDropdowns();
        },

        initTooltips: function() {
            initTooltips();
        },

        initTooltip: function(el) {
            initTooltip(el);
        },

        initPopovers: function() {
            initPopovers();
        },

        initPopover: function(el) {
            initPopover(el);
        },

        initCard: function(el, options) {
            initCard(el, options);
        },

        initCards: function() {
            initCards();
        },

        initSticky: function() {
            initSticky();
        },

        initAbsoluteDropdown: function(context) {
            initAbsoluteDropdown(context);
        }}
</script>
