let inactivityTime = function () {
    if (window.location.pathname === '/login') return;

    let timer;
    const INACTIVITY_LIMIT = 60 * 60 * 1000; // 60 mins 

    const modal = document.getElementById('inactivityModal');
    const loginBtn = document.getElementById('loginAgain');
    const channel = new BroadcastChannel('inactivity_channel');

    function showModal() {
        modal.style.display = 'flex';
        clearTimeout(timer);
        localStorage.setItem('inactivityExpired', 'true');
    }

    function logout() {
        sessionStorage.setItem('lastVisited', window.location.pathname);
        localStorage.removeItem('inactivityExpired');

        fetch(window.appRoutes.autoLogout, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": window.appRoutes.csrfToken,
                "Accept": "application/json",
                "Content-Type": "application/json"
            },
        }).then(() => {
            window.location.href = window.appRoutes.login;
        });
    }

    function resetTimer() {
        clearTimeout(timer);
        localStorage.removeItem('inactivityExpired');
        timer = setTimeout(showModal, INACTIVITY_LIMIT);
        localStorage.setItem('lastActivity', Date.now());
    }

    // On page load, check if modal should reappear
    window.onload = function () {
        if (localStorage.getItem('inactivityExpired') === 'true') {
            showModal();
        } else {
            resetTimer();
        }
        // Cleanup sessionRestored
        if (localStorage.getItem('sessionRestored')) {
            console.log('[AutoLogout] Session was restored, removing flag');
            localStorage.removeItem('sessionRestored');
        }
    };

    // Cross-tab sync
    window.addEventListener('storage', function (e) {
        if (e.key === 'lastActivity') {
            resetTimer();
        }
        // ✅ Detect login restored from another tab
        if (e.key === 'sessionRestored') {
                        console.log('[AutoLogout] Detected sessionRestored via localStorage');

            if (window.location.pathname !== '/login') {
                localStorage.removeItem('inactivityExpired');
                                console.log('[AutoLogout] Reloading page due to session restore');

                location.reload(); // Reload current tab to refresh session
            }
        }
    });

    channel.onmessage = (event) => {
                console.log('[AutoLogout] Message from other tab:', event.data);

        if (event.data === 'activity') {
            resetTimer();
        }
         if (event.data === 'sessionRestored') {
            console.log('[AutoLogout] Session restored via BroadcastChannel');
            if (window.location.pathname !== '/login') {
                localStorage.removeItem('inactivityExpired');
                console.log('[AutoLogout] Reloading due to session restored');
                location.reload();
            }
        }
    };

    function reportActivity() {
        if (localStorage.getItem('inactivityExpired') === 'true')
            return; // Don't reset if modal is already showing
        localStorage.setItem('lastActivity', Date.now());
        channel.postMessage('activity');
        resetTimer();
    }

    loginBtn.addEventListener('click', logout);

    // User events
    ['mousemove', 'keypress', 'click', 'scroll'].forEach((event) => {
        document.addEventListener(event, reportActivity);
    });
};

inactivityTime();