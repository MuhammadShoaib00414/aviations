<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {!! printHtmlAttributes('html') !!}>

<head>
    <base href="" />
    <title>@yield('title')
        {{-- - {{ config('app.name', 'Laravel') }} --}}
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8" />
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script>
        //For flight watch left side grouping
        var fwGroupsWidth = "100px";
        const FW_STATION = "{{config('settings.FW_STATION')}}";
        if(FW_STATION){
            fwGroupsWidth = "105px";
        }
        //For flight watch left side grouping


        var timeline_range = 24;
        var $timelinePeriod = 24;

        var staff_timelineAirport = 0;
        var staff_timeline_range = 12;
        var $staff_timelinePeriod = 12;

        function getCookie(name) {
            var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
            if (match) {
                return match[2];
            } else {
                return null;
            }
        }
        var timelineRangeCookie = getCookie('timelineRange');
        if (timelineRangeCookie !== null && timelineRangeCookie !== '') {
            timeline_range = parseInt(timelineRangeCookie);
        }

        var staff_timelineRangeCookie = getCookie('staff_timelineRange');
        if (staff_timelineRangeCookie !== null && staff_timelineRangeCookie !== '') {
            staff_timeline_range = parseInt(staff_timelineRangeCookie);
        }

        var staff_timelineAirport = getCookie('staff_timelineAirport');
        if (staff_timelineAirport !== null && staff_timelineAirport !== '') {
            staff_timelineAirport = parseInt(staff_timelineAirport);
        }

        if (timeline_range === 12) {
            $timelinePeriod = 12;
        } else if (timeline_range === 16) {
            $timelinePeriod = 16;
        } else if (timeline_range === 24) {
            $timelinePeriod = 24;
        }

        if (staff_timeline_range === 12) {
            $staff_timelinePeriod = 12;
        } else if (staff_timeline_range === 16) {
            $staff_timelinePeriod = 16;
        } else if (staff_timeline_range === 24) {
            $staff_timelinePeriod = 24;
        }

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
    @stack('styles')
    @livewireStyles
</head>

<body {!! printHtmlClasses('body') !!} {!! printHtmlAttributes('body') !!}>
    @yield('content')
    @foreach (getGlobalAssets() as $path)
        @if ($path != 'assets/js/widgets.bundle.js')
            {!! sprintf('<script src="%s"></script>', asset($path)) !!}
        @endif
    @endforeach
    @foreach (getVendors('js') as $path)
        {!! sprintf('<script src="%s"></script>', asset($path)) !!}
    @endforeach
    @foreach (getCustomJs() as $path)
        @if (
            $path != 'assets/js/custom/utilities/modals/users-search.js' &&
                $path != 'assets/js/custom/utilities/modals/create-app.js')
            {!! sprintf('<script src="%s"></script>', asset($path)) !!}
        @endif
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
    @stack('scripts')
    <style>
        /*For Modal*/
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
        /*For Modal*/
    </style>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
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
    <script>
        //For Modal
            $(document).on('show.bs.modal', '.modal', function () {
                var scrollTop = $(window).scrollTop();
                $(this).css('top', scrollTop + 50 + 'px');
            });
            $(document).on('hidden.bs.modal', function () {
                if ($('.modal.show').length > 0) {
                    $('body').addClass('modal-open');
                }
            });
        //For Modal

        /*$(document).on('show.bs.modal hide.bs.modal', function () {
          document.body.style.setProperty('--bs-body-padding-right', '0px');
          document.body.style.paddingRight = '0px';
        });*/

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
    </script>
    <script src="{{ asset('assets/js/custom/autologout/autologout.js') }}"></script>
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
    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import {
            getDatabase,
            ref,
            onValue
        } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-database.js";

        // Firebase config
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
        // Initialize Firebase
        const app = initializeApp(firebaseConfig);
        const database = getDatabase(app); // ✅ get Realtime DB instance

        // Listen to latest_flight changes
        const latestFlightRef = ref(database, 'latest_flight');
        let isFirstLoad = true;
        onValue(latestFlightRef, (snapshot) => {
            if (isFirstLoad) {
                isFirstLoad = false;
                return; // Skip the first time
            }
            const flight = snapshot.val();
            const today = new Date().toISOString().split('T')[0];
            if ((flight.flight_datetime === today) && window.location.href.includes("flight-watch")) {
                console.log('Latest flight:', flight);
                customMethod();
            }
        });
    </script>
    @livewireScripts
</body>

</html>
