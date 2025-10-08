<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {!! printHtmlAttributes('html') !!}>

<head>
    <base href="" />
    <title>@yield('title')
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8" />
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <script>
        var baseUrl = "{{ url('/') }}";
    </script>
    {{-- {!! includeFavicon() !!} --}}
    <link rel="icon" href="{{ asset('storage/uploads/sample/favicon.png') }}" sizes="180x180" />
    {!! includeFonts() !!}
    @foreach (getGlobalAssets('css') as $path)
        {!! sprintf('<link rel="stylesheet" href="%s">', asset($path)) !!}
    @endforeach
    @foreach (getVendors('css') as $path)
        {!! sprintf('<link rel="stylesheet" href="%s">', asset($path)) !!}
    @endforeach
    @foreach (getCustomCss() as $path)
        {!! sprintf('<link rel="stylesheet" href="%s">', asset($path)) !!}
    @endforeach
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    <style>
    .modal {
              position: absolute !important; /* Make modal scroll with page */
            }

            .modal-backdrop {
              display: none !important;
            }

            body.modal-open {
              overflow: auto !important; /* Allow background scroll */
              padding-right: 0 !important; /* Force override */
            }

            .modal,
            .modal-dialog {
              overflow: visible !important;
            }

            .modal-content {
              overflow: visible !important;
            }

    </style>
    @stack('styles')
    @livewireStyles
</head>


<body {!! printHtmlClasses('body') !!} {!! printHtmlAttributes('body') !!}>
    @include('partials/theme-mode/_init')
    @yield('content')
    @foreach (getGlobalAssets() as $path)
        {!! sprintf('<script src="%s"></script>', asset($path)) !!}
    @endforeach
    @foreach (getVendors('js') as $path)
        {!! sprintf('<script src="%s"></script>', asset($path)) !!}
    @endforeach
    @foreach (getCustomJs() as $path)
        {!! sprintf('<script src="%s"></script>', asset($path)) !!}
    @endforeach
    <div id="inactivityModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:#00000080; z-index:9999; justify-content:center; align-items:center;">
        <div class="pb-4 bg-light rounded text-center w-300px">
            <div class="modal-header submitButton-orange text-white px-2 py-0 rounded-top mb-5">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Session Expired
                </h5>
            </div>
            <p>Your session has expired due to inactivity.</p>
            <button id="loginAgain" class="submitButton submitButton-orange"
                onmouseover="this.style.backgroundColor='#2563eb'" onmouseout="this.style.backgroundColor='#3b82f6'">
                Login
            </button>
        </div>
    </div>
    <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="{{ asset('assets/js/custom/autologout/autologout.js') }}"></script>
    <script src="{{ asset('assets/js/custom/cropper/cropper.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom/cropper/utils.js') }}"></script>
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
    <script src="{{ asset('assets/js/custom/intTellinput/intlTelInput.min.js') }}"></script>
    <script class="flasher-js">
        (function() {
            var rootScript = 'https://cdn.jsdelivr.net/npm/@flasher/flasher@1.3.2/dist/flasher.min.js';

            // ===== Reusable Flasher Renderer =====
            window.renderFlasher = function(type, title, message) {
                var options = {
                    envelopes: [{
                        notification: {
                            type,
                            title,
                            message,
                            options: []
                        },
                        handler: "flasher",
                        priority: 0
                    }],
                    styles: ["https://cdn.jsdelivr.net/npm/@flasher/flasher@1.3.2/dist/flasher.min.css"],
                    options: {
                        "theme.flasher": []
                    }
                };

                // Reuse existing rendering logic
                if (window.flasher) {
                    flasher.render(options);
                } else {
                    loadFlasherAndRender(options);
                }
            };

            // ===== Original Script Logic (Minimal Changes) =====
            function loadFlasherAndRender(options) {
                if (document.querySelector('script[src="' + rootScript + '"]')) return;

                var tag = document.createElement('script');
                tag.src = rootScript;
                tag.onload = function() {
                    flasher.render(options);
                };
                document.head.appendChild(tag);
            }

            // Initialize if this is the first flasher-js script
            if (document.querySelectorAll('script.flasher-js').length === 1) {
                document.addEventListener('flasher:render', function(event) {
                    if (window.flasher) flasher.render(event.detail);
                });
            }
        })();
    </script>
    @stack('scripts')
    @auth
        <script>
            const userAudio =
                "{{ auth()->user()->notification_audio ? asset(auth()->user()->notification_audio) : asset('sounds/notification.mp3') }}";
            const audio = new Audio(userAudio);
        </script>
    @endauth
    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import {
            getMessaging,
            getToken,
            onMessage
        } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-messaging.js";

        // Firebase Configuration
        {{-- const firebaseConfig = {
            apiKey: "AIzaSyBUOeOLYT_nbKCfj7yPJA23689_lkTkRGI",
            authDomain: "gsrm-44069.firebaseapp.com",
            databaseURL: "https://gsrm-44069-default-rtdb.firebaseio.com",
            projectId: "gsrm-44069",
            storageBucket: "gsrm-44069.firebasestorage.app",
            messagingSenderId: "773569883624",
            appId: "1:773569883624:web:9450d280d2f7185b21085d",
            measurementId: "G-9SFBEQ9XC4"
        }; --}}


        const firebaseConfig = {
            apiKey: "{{ config('firebase.api_key') }}",
            authDomain: "{{ config('firebase.auth_domain') }}",
            databaseURL: "{{ config('firebase.database_url') }}",
            projectId: "{{ config('firebase.project_id') }}",
            storageBucket: "{{ config('firebase.storage_bucket') }}",
            messagingSenderId: "{{ config('firebase.messaging_sender_id') }}",
            appId: "{{ config('firebase.app_id') }}"
        };
        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        // Check if user is logged in (auth check)
        const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};

        async function requestPermission() {
            try {
                if (!isLoggedIn) return;

                // Skip if not logged in or token already exists
                // if (!isLoggedIn || localStorage.getItem('fcmTokenSent')) {
                //     return;
                // }
                const token = await getToken(messaging, {
                    vapidKey: "{{ config('firebase.web_push_certificates') }}"
                });

                if (token) {
                    // Check if token is already saved (prevent duplicate API calls)
                    const lastSavedToken = localStorage.getItem('fcmToken');
                    if (lastSavedToken === token) {
                        return;
                    }

                    // Send to backend
                    const response = await fetch("/update-fcm-token", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            fcm_token: token
                        }),
                    });

                    if (response.ok) {
                        localStorage.setItem('fcmToken', token); // Store token locally
                        localStorage.setItem('fcmTokenSent', 'true'); // Mark as sent
                        // console.log("FCM Token saved successfully.");
                    }
                }
            } catch (err) {
                console.error("FCM Error:", err);
            }
        }

        // Run only if logged in
        if (isLoggedIn) {
            requestPermission();
        }

        document.addEventListener('click', () => {
            window.hasInteracted = true;
        });
        // Handle incoming messages (works on all pages)
        onMessage(messaging, (payload) => {
            // console.log("Message received:", payload);
            // toastr.success(payload.notification.body, payload.notification.title);
            let type = 'success';

            // Check if the notification title matches 'License Expiry' to set the type as 'warning'
            if (payload.notification.title === 'License Expiry') {
                type = 'warning';
            }

            renderFlasher(
                type, // Type (success/error/warning/info)
                payload.notification.title, // Title
                payload.notification.body // Message
            );
            const audio = new Audio(userAudio);

            if (window.hasInteracted) {
                audio.play();
            }
            console.log(audio, userAudio);
            audio.muted = false;
            audio.play().catch(e => {
                console.warn('Autoplay prevented:', e);
            });
            // updateNotificationCount();
            fetchNotifications();
        });
    </script>
    <script>
        if (localStorage.getItem('inactivityExpired') === 'auth') {
            console.log('[SessionRestore] Detected expired session, marking sessionRestored');
            localStorage.removeItem('inactivityExpired');
            localStorage.setItem('sessionRestored', Date.now());

            const channel = new BroadcastChannel('inactivity_channel');
            channel.postMessage('sessionRestored');
        }
    </script>
    <script>
        window.appRoutes = {
            autoLogout: "{{ route('autoLogout') }}",
            login: "{{ route('login') }}",
            csrfToken: "{{ csrf_token() }}"
        };
    </script>
    <script src="{{ asset('assets/js/custom/cropper/ua-parser.min.js') }}"></script>
    <script>
        $(document).on('show.bs.modal', '.modal', function () {
                var scrollTop = $(window).scrollTop();
                $(this).css('top', scrollTop + 50 + 'px');
            });
            $(document).on('hidden.bs.modal', function () {
                if ($('.modal.show').length > 0) {
                    $('body').addClass('modal-open');
                }
            });
        $(document).ready(function() {
            $(".modal .modal-content").draggable({
                handle: ".modal-header"
            });

            // Reset modal position when it is opened
            $('.modal').on('show.bs.modal', function() {
                $(this).find('.modal-content').css({
                    top: '',
                    left: ''
                });
            });
        });

document.addEventListener('DOMContentLoaded', function () {
  const scrollTopBtn  = document.getElementById('kt_scrolltop');
  const scrollDownBtn = document.getElementById('kt_scrolldown');
  const buttons = [scrollTopBtn, scrollDownBtn];

  // The actual scroller for the page (works cross-browser)
  const scroller = document.scrollingElement || document.documentElement;

  function setButtonsVisible(visible) {
    const v = visible ? 'flex' : 'none';
    buttons.forEach(b => { if (b) b.style.display = v; });
  }

  function isWindowScrollable() {
    // >1 avoids off-by-one due to rounding
    return (scroller.scrollHeight - scroller.clientHeight) > 1;
  }

  function updateButtons() {
    setButtonsVisible(isWindowScrollable());
  }

  // Initial checks (run twice: after DOM ready and after full load)
  updateButtons();
  window.addEventListener('load', updateButtons);

  // Recalculate on viewport changes
  window.addEventListener('resize', updateButtons);
  window.addEventListener('orientationchange', updateButtons);

  // If you use Bootstrap tabs, re-check on tab switch
  document.addEventListener('shown.bs.tab', updateButtons);
  document.addEventListener('hidden.bs.tab', updateButtons);

  // Watch for content size changes (expanding/collapsing sections, AJAX, tab swaps)
  const ro = new ResizeObserver(updateButtons);
  ro.observe(document.body);

  // (Optional) If your app injects/removes DOM nodes, this catches structure changes
  const mo = new MutationObserver(updateButtons);
  mo.observe(document.body, { childList: true, subtree: true, attributes: true, characterData: false });

  // Scroll handlers
  scrollDownBtn?.addEventListener('click', function () {
    window.scrollTo({ top: scroller.scrollHeight, behavior: 'smooth' });
  });
  scrollTopBtn?.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
});



        $('.datepicker').datetimepicker({
            format: 'Y-m-d',
            timepicker: false
        });

        $(".datetimepicker").datetimepicker({
            format: 'Y-m-d H:i',
            step: 5,
        });

        function initDateTimePicker() {
            $(".datetimepicker-input").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
                closeOnDateSelect: true,
                onChangeDateTime: function(ct, $i) {
                    var formattedDate = moment(ct).format("DD H:mm");
                    if (formattedDate !== "Invalid date") {
                        $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                    }
                    $(this).parent().find('.datetimepicker-view.active').css({
                        'display': 'flex',
                        'align-items': 'center'
                    });
                    $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                    $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                }
            });
        }
        initDateTimePicker();
        document.addEventListener('livewire:load', () => {
            Livewire.on('success', (message) => {
                toastr.success(message);
            });
            Livewire.on('error', (message) => {
                toastr.error(message);
            });
            Livewire.on('swal', (message, icon, confirmButtonText) => {
                if (typeof icon === 'undefined') {
                    icon = 'success';
                }
                if (typeof confirmButtonText === 'undefined') {
                    confirmButtonText = 'Ok, got it!';
                }
                Swal.fire({
                    text: message,
                    icon: icon,
                    buttonsStyling: false,
                    confirmButtonText: confirmButtonText,
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    }
                });
            });
        });



        function enableHorizontalScrollOnDrag($wrapper) {
            let isDragging = false;
            let startX;
            let scrollLeft;

            $wrapper.on('mousedown', function(e) {
                isDragging = true;
                startX = e.pageX - $wrapper.offset().left;
                scrollLeft = $wrapper.scrollLeft();
                $wrapper.addClass('dragging');
            });

            $(document).on('mouseup', function() {
                isDragging = false;
                $wrapper.removeClass('dragging');
            });

            $(document).on('mousemove', function(e) {
                if (!isDragging) return;
                e.preventDefault();
                const x = e.pageX - $wrapper.offset().left;
                const walk = (x - startX) * 1.5;
                $wrapper.scrollLeft(scrollLeft - walk);
            });
        }
    </script>
    @livewireScripts
</body>

</html>
