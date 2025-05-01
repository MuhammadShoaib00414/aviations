<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {!! printHtmlAttributes('html') !!}>

<head>
    <base href="" />
    <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8" />
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <script>
        var baseUrl = "{{ url('/') }}";
    </script>
    {!! includeFavicon() !!}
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
    <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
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
        } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
        import {
            getMessaging,
            getToken,
            onMessage
        } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-messaging.js";

        // Firebase Configuration
        const firebaseConfig = {
            apiKey: "AIzaSyA6nyamlB7Nu6AdoVdfnpxRQjayuohOTpI",
            authDomain: "ams1-a8312.firebaseapp.com",
            projectId: "ams1-a8312",
            storageBucket: "ams1-a8312.firebasestorage.app",
            messagingSenderId: "677566375356",
            appId: "1:677566375356:web:f68410a01a0ae08059b7b9",
            measurementId: "G-8V7NZ7KZQY"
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
                    vapidKey: "BOhZfnUqgl3aJKb_iHmtLhGP0i_aBP3A1T7TFf8M2lAQOqqMTbf-0RegTrV9QxLlpCTyVwy0DVBo8Nm8q-C-11E"
                });

                if (token) {
                    // Check if token is already saved (prevent duplicate API calls)
                    const lastSavedToken = localStorage.getItem('fcmToken');
                    // console.log(token);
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


            renderFlasher(
                'success', // Type (success/error/warning/info)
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
            updateNotificationCount();
            fetchNotifications();
        });
    </script>
    <script>
        // let inactivityTime = function() {
        //     if (window.location.pathname === '/login') return;

        //     let timer;
        //     const INACTIVITY_LIMIT = 30 * 60 * 1000; // 30 mins

        //     const modal = document.getElementById('inactivityModal');
        //     const loginBtn = document.getElementById('loginAgain');
        //     const channel = new BroadcastChannel('inactivity_channel');

        //     function showModal() {
        //         modal.style.display = 'flex';
        //         clearTimeout(timer);
        //         localStorage.setItem('inactivityExpired', 'true');
        //     }

        //     function logout() {
        //         sessionStorage.setItem('lastVisited', window.location.pathname);
        //         localStorage.removeItem('inactivityExpired');

        //         fetch("{{ route('autoLogout') }}", {
        //             method: "POST",
        //             headers: {
        //                 "X-CSRF-TOKEN": '{{ csrf_token() }}',
        //                 "Accept": "application/json",
        //                 "Content-Type": "application/json"
        //             },
        //         }).then(() => {
        //             window.location.href = "{{ route('login') }}";
        //         });
        //     }

        //     function resetTimer() {
        //         clearTimeout(timer);
        //         localStorage.removeItem('inactivityExpired');
        //         timer = setTimeout(showModal, INACTIVITY_LIMIT);
        //         localStorage.setItem('lastActivity', Date.now());
        //     }

        //     // On page load, check if modal should reappear
        //     window.onload = function() {
        //         if (localStorage.getItem('inactivityExpired') === 'true') {
        //             showModal();
        //         } else {
        //             resetTimer();
        //         }
        //     };

        //     // Cross-tab sync
        //     window.addEventListener('storage', function(e) {
        //         if (e.key === 'lastActivity') {
        //             resetTimer();
        //         }
        //     });

        //     channel.onmessage = (event) => {
        //         if (event.data === 'activity') {
        //             resetTimer();
        //         }
        //     };

        //     function reportActivity() {
        //         if (localStorage.getItem('inactivityExpired') === 'true')
        //             return; // Don't reset if modal is already showing
        //         localStorage.setItem('lastActivity', Date.now());
        //         channel.postMessage('activity');
        //         resetTimer();
        //     }

        //     loginBtn.addEventListener('click', logout);

        //     // User events
        //     ['mousemove', 'keypress', 'click', 'scroll'].forEach((event) => {
        //         document.addEventListener(event, reportActivity);
        //     });
        // };

        // inactivityTime();
        //     let inactivityTime = function () {
        //     if (window.location.pathname === '/login') return;

        //     let timer;
        //     const INACTIVITY_LIMIT = 30 * 60 * 1000; // 15 minutes

        //     const modal = document.getElementById('inactivityModal');
        //     const loginBtn = document.getElementById('loginAgain');

        //     const channel = new BroadcastChannel('inactivity_channel');

        //     function showModal() {
        //         modal.style.display = 'flex';
        //         clearTimeout(timer); // stop further timers
        //     }

        //     function logout() {
        //         sessionStorage.setItem('lastVisited', window.location.pathname);
        //         if (window.location.pathname === '/login') {
        //         sessionStorage.removeItem('lastVisited');
        //     }

        //         fetch("{{ route('autoLogout') }}", {
        //             method: "POST",
        //             headers: {
        //                 "X-CSRF-TOKEN": '{{ csrf_token() }}',
        //                 "Accept": "application/json",
        //                 "Content-Type": "application/json"
        //             },
        //         }).then(() => {
        //             window.location.href = "{{ route('login') }}";
        //         });
        //     }

        //     function resetTimer() {
        //         clearTimeout(timer);
        //         timer = setTimeout(showModal, INACTIVITY_LIMIT);
        //         localStorage.setItem('lastActivity', Date.now());
        //     }

        //     // Cross-tab sync
        //     window.addEventListener('storage', function (e) {
        //         if (e.key === 'lastActivity') {
        //             resetTimer();
        //         }
        //     });

        //     channel.onmessage = (event) => {
        //         if (event.data === 'activity') {
        //             resetTimer();
        //         }
        //     };

        //     function reportActivity() {
        //         localStorage.setItem('lastActivity', Date.now());
        //         channel.postMessage('activity');
        //         resetTimer();
        //     }

        //     // 🔘 Event listeners
        //     loginBtn.addEventListener('click', logout);

        //     // User actions
        //     ['mousemove', 'keypress', 'click', 'scroll'].forEach((event) => {
        //         document.addEventListener(event, reportActivity);
        //     });

        //     // Initialize
        //     resetTimer();
        // };

        // inactivityTime();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/ua-parser-js@0.7.28/src/ua-parser.min.js"></script>
    <script>
        const parser = new UAParser();
        const result = parser.getResult();
        console.log(result);
        const fullDeviceInfo = {
            browser: parser.getResult().browser,
            os: parser.getResult().os,
            engine: parser.getResult().engine,
            device: parser.getResult().device,
            cpu: parser.getResult().cpu,
            screen: {
                width: screen.width,
                height: screen.height
            },
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
            language: navigator.language,
            platform: navigator.platform
        };
        console.log(fullDeviceInfo);

        // send result.device, result.browser, result.os to your backend
    </script>

    {{-- <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
        import {
            getMessaging,
            getToken,
            onMessage
        } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-messaging.js";

        // Firebase Configuration
        const firebaseConfig = {
            apiKey: "AIzaSyA6nyamlB7Nu6AdoVdfnpxRQjayuohOTpI",
            authDomain: "ams1-a8312.firebaseapp.com",
            projectId: "ams1-a8312",
            storageBucket: "ams1-a8312.firebasestorage.app",
            messagingSenderId: "677566375356",
            appId: "1:677566375356:web:f68410a01a0ae08059b7b9",
            measurementId: "G-8V7NZ7KZQY"
        };

        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        // Request permission and get the token
        async function requestPermission() {
            try {
                const token = await getToken(messaging, {
                    vapidKey: "BOhZfnUqgl3aJKb_iHmtLhGP0i_aBP3A1T7TFf8M2lAQOqqMTbf-0RegTrV9QxLlpCTyVwy0DVBo8Nm8q-C-11E"
                });

                fetch("/update-fcm-token", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"), // CSRF Token
                        },
                        credentials: "include",
                        body: JSON.stringify({
                            fcm_token: token
                        }),
                    })
                    .then(response => response.json())
                    .then(data => console.log("FCM Token Updated:", data))
                    .catch(error => console.error("Error:", error));
                console.log("FCM Token:", token);
            } catch (err) {
                console.error("Error getting FCM token:", err);
            }
        }


        requestPermission();

        // Listen for messages
        onMessage(messaging, (payload) => {
            console.log("New message received:", payload.notification);
            toastr.success(payload.notification.body, payload.notification.title);
        });
    </script> --}}
    <script>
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



        //     document.addEventListener('DOMContentLoaded', function() {
        //     let activityTimeout;
        //     const inactivityTime = 30 * 60 * 1000;
        //     let lastActivityTime = new Date().getTime();

        //     // Create modal elements
        //     const modalDiv = document.createElement('div');
        //     modalDiv.style.cssText = `
    //         display: none;
    //         position: fixed;
    //         top: 0;
    //         left: 0;
    //         width: 100%;
    //         height: 100%;
    //         background-color: rgba(0, 0, 0, 0.5);
    //         z-index: 1000;
    //     `;

        //     const modalContent = document.createElement('div');
        //     modalContent.style.cssText = `
    //         position: fixed;
    //         top: 50%;
    //         left: 50%;
    //         transform: translate(-50%, -50%);
    //         background-color: white;
    //         padding: 20px;
    //         border-radius: 5px;
    //         box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    //         width: 300px;
    //     `;

        //     const title = document.createElement('h3');
        //     title.textContent = 'Inactivity Alert';
        //     title.style.marginBottom = '15px';

        //     const message = document.createElement('p');
        //     message.textContent = 'You have been inactive for 30 minutes.';
        //     message.style.marginBottom = '20px';

        //     const buttonContainer = document.createElement('div');
        //     buttonContainer.style.cssText = `
    //         display: flex;
    //         justify-content: flex-end;
    //         gap: 10px;
    //     `;

        //     const closeButton = document.createElement('button');
        //     closeButton.textContent = 'Close';
        //     closeButton.style.cssText = `
    //         padding: 8px 16px;
    //         border: 1px solid #ddd;
    //         background-color: #f8f9fa;
    //         border-radius: 4px;
    //         cursor: pointer;
    //     `;

        //     const continueButton = document.createElement('button');
        //     continueButton.textContent = 'Continue Session';
        //     continueButton.style.cssText = `
    //         padding: 8px 16px;
    //         background-color: #007bff;
    //         color: white;
    //         border: none;
    //         border-radius: 4px;
    //         cursor: pointer;
    //     `;

        //     // Assemble modal
        //     buttonContainer.appendChild(closeButton);
        //     buttonContainer.appendChild(continueButton);
        //     modalContent.appendChild(title);
        //     modalContent.appendChild(message);
        //     modalContent.appendChild(buttonContainer);
        //     modalDiv.appendChild(modalContent);
        //     document.body.appendChild(modalDiv);

        //     // Modal functions
        //     function showModal() {
        //         modalDiv.style.display = 'block';
        //         localStorage.setItem('lastVisitedURL', window.location.href);

        //     }

        //     function hideModal() {
        //         // modalDiv.style.display = 'none';
        //          location.reload();
        //     }

        //     // Button event listeners
        //     closeButton.addEventListener('click', hideModal);
        //     continueButton.addEventListener('click', function() {
        //         hideModal();
        //         resetActivityTimer();
        //     });

        //     function resetActivityTimer() {
        //         clearTimeout(activityTimeout);
        //         lastActivityTime = new Date().getTime();

        //         activityTimeout = setTimeout(function() {
        //             const currentTime = new Date().getTime();
        //             if (currentTime - lastActivityTime >= inactivityTime) {
        //                 showModal();

        //                 // Optional: Still ping the server to update activity
        //                 fetch('/update-activity', {
        //                     method: 'POST',
        //                     headers: {
        //                         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        //                         'Accept': 'application/json',
        //                     }
        //                 });
        //             }
        //         }, inactivityTime);
        //     }

        //     // Reset timer on specific user activities only
        //     ['click', 'keypress', 'scroll', 'touchstart'].forEach(event => {
        //         document.addEventListener(event, function() {
        //             // Only reset if enough time has passed since last reset (e.g., 1 minute)
        //             if (new Date().getTime() - lastActivityTime >= 60000) {
        //                 resetActivityTimer();
        //             }
        //         });
        //     });

        //     // Close modal when clicking outside
        //     modalDiv.addEventListener('click', function(event) {
        //         if (event.target === modalDiv) {
        //             hideModal();
        //         }
        //     });

        //     // Initial setup
        //     resetActivityTimer();
        // });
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
