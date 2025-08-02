<x-default-layout>
    @section('title')
        Security Dashboard
    @endsection
    <?php
    // dd($loginLocations);
    ?>
    <style>
        .card-primary.card-outline {
            border-top: 3px solid #007bff;
        }

        .card-danger.card-outline {
            border-top: 3px solid #dc3545;
        }

        .card-success.card-outline {
            border-top: 3px solid #28a745;
        }

        .card-warning.card-outline {
            border-top: 3px solid #ffc107;
        }

        .bg-info {
            background-color: #17a2b8 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }

        .bg-success {
            background-color: #28a745 !important;
        }

        .bg-warning {
            background-color: #ffc107 !important;
        }

        .info-box {
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            border-radius: .25rem;
            background-color: #fff;
            display: -ms-flexbox;
            display: flex;
            margin-bottom: 1rem;
            min-height: 80px;
            padding: .5rem;
            position: relative;
            width: 100%;
        }

        .callout.callout-info {
            border-left-color: #117a8b;
        }

        .callout {
            border-left: 5px solid #e9ecef;
        }

        .btn-xs {
            padding: .125rem .25rem;
            font-size: .75rem;
            line-height: 1.5;
        }

        .btn-primary {
            color: #fff;
            background-color: #007bff !important;
            border-color: #007bff !important;
            box-shadow: none;
        }

        .small-box {
            border-radius: .25rem;
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            display: block;
            margin-bottom: 20px;
            color: white;
            position: relative;
        }

        .small-box > .inner {
            padding: 10px;
        }

        .small-box .icon > i.fa,
        .small-box .icon > i.fab,
        .small-box .icon > i.fad,
        .small-box .icon > i.fal,
        .small-box .icon > i.far,
        .small-box .icon > i.fas,
        .small-box .icon > i.ion {
            font-size: 70px;
            top: 20px;
        }

        .small-box .icon > i {
            font-size: 90px;
            position: absolute;
            right: 15px;
            top: 15px;
            color: #fff
        }

        .fa-solid,
        .fas {
            font-weight: 900;
        }

        .small-box > .small-box-footer {
            background-color: rgba(0, 0, 0, .1);
            color: rgba(255, 255, 255, .8);
            display: block;
            padding: 3px 0;
            position: relative;
            text-align: center;
            text-decoration: none;
            z-index: 10;
        }

        #map {
            height: 500px;
        }

        .legend {
            padding: 10px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .legend i {
            width: 18px;
            height: 18px;
            float: left;
            margin-right: 8px;
            opacity: 0.7;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Security</a></li>
                <li><a href="#" class="secondStep w-225px">Security Dashboard</a></li>
            </ul>
        </div>
    </div>
    <div class="container-fluid"><br>
        <h4 class="card-title">Today's Stats</h4><br>
        <div class="row">

            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3 class="text-white">2</h3>
                        <p>Successful login</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-regular fa-circle-check"></i>
                    </div>
                    <a href="sqli-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3 class="text-white">0</h3>
                        <p>Failed login</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-regular fa-circle-xmark"></i>
                    </div>
                    <a href="badbot-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3 class="text-white">0</h3>
                        <p>Proxies</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <a href="proxy-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3 class="text-white">0</h3>
                        <p>Blocked ips</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-solid fa-ban"></i>
                    </div>
                    <a href="spammer-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
        </div>

        <br>
        <h4 class="card-title">Overall Statistics</h4><br>

        <div class="row">
            <div class="col-12">
                <div id="map"></div>
            </div>
        </div>

        <div class="card card-primary card-outline mt-5">
            <div class="card-header">
                <h3 class="card-title">Recent Login</h3>
            </div>
            <div class="card-body">
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard" id="login-table">
                        <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Username</th>
                            <th class="text-center align-middle text-nowrap px-5">IP Address</th>
                            <th class="text-center align-middle text-nowrap px-5">Date & Time</th>
                            <th class="text-center align-middle text-nowrap px-5">Login Status</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card-primary card-outline mt-5">
            <div class="card-header">
                <h3 class="card-title">Recent Logout</h3>
            </div>
            <div class="card-body">
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard" id="logout-table">
                        <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Username</th>
                            <th class="text-center align-middle text-nowrap px-5">IP Address</th>
                            <th class="text-center align-middle text-nowrap px-5">Date & Time</th>
                            <th class="text-center align-middle text-nowrap px-5">Logout Status</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>


    </div>
    @push('scripts')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"/>
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
        <script>
            $('#login-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.security.login-data') }}",
                columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                    {
                        data: 'user_name',
                        name: 'user_name'
                    },
                    {
                        data: 'ip_address',
                        name: 'ip_address'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'login_status',
                        name: 'login_status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#logout-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.security.logout-data') }}",
                columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                    {
                        data: 'user_name',
                        name: 'user_name'
                    },
                    {
                        data: 'ip_address',
                        name: 'ip_address'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'logout_status',
                        name: 'logout_status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            {{--var loginLocations = @json($loginLocations);--}}
            {{--var map = L.map('map').setView([0, 0], 2);--}}
            {{--L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);--}}

            {{--var greenIcon = L.icon({--}}
            {{--    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',--}}
            {{--    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',--}}
            {{--    iconSize: [25, 41],--}}
            {{--    iconAnchor: [12, 41],--}}
            {{--    popupAnchor: [1, -34],--}}
            {{--    shadowSize: [41, 41]--}}
            {{--});--}}

            {{--var redIcon = L.icon({--}}
            {{--    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',--}}
            {{--    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',--}}
            {{--    iconSize: [25, 41],--}}
            {{--    iconAnchor: [12, 41],--}}
            {{--    popupAnchor: [1, -34],--}}
            {{--    shadowSize: [41, 41]--}}
            {{--});--}}

            {{--// Group locations by user and get only the latest entry--}}
            {{--var userLatestLocations = {};--}}
            {{--var markers = {};--}}

            {{--loginLocations.forEach(function(location) {--}}
            {{--    var locationDate = new Date(location.created_at);--}}

            {{--    if (!userLatestLocations[location.user_name] ||--}}
            {{--        locationDate > new Date(userLatestLocations[location.user_name].created_at)) {--}}
            {{--        userLatestLocations[location.user_name] = location;--}}
            {{--    }--}}
            {{--});--}}

            {{--// Add markers for latest location of each user--}}
            {{--Object.values(userLatestLocations).forEach(function(location) {--}}
            {{--    var isLoggedIn = location.last_event === 'login';--}}

            {{--    var marker = L.marker([location.latitude, location.longitude], {--}}
            {{--            icon: isLoggedIn ? greenIcon : redIcon--}}
            {{--        })--}}
            {{--        .bindPopup(--}}
            {{--            '<b>User:</b> ' + location.user_name +--}}
            {{--            '<br><b>Status:</b> ' + (isLoggedIn ? 'Online' : 'Offline') +--}}
            {{--            '<br><b>Last Activity:</b> ' + new Date(location.created_at).toLocaleString() +--}}
            {{--            '<br><b>Last Event:</b> ' + location.last_event--}}
            {{--        )--}}
            {{--        .addTo(map);--}}

            {{--    markers[location.user_name] = {--}}
            {{--        marker: marker,--}}
            {{--        timestamp: new Date(location.created_at),--}}
            {{--        status: location.last_event--}}
            {{--    };--}}
            {{--});--}}

            {{--// Add legend--}}
            {{--var legend = L.control({--}}
            {{--    position: 'bottomright'--}}
            {{--});--}}
            {{--legend.onAdd = function(map) {--}}
            {{--    var div = L.DomUtil.create('div', 'legend');--}}
            {{--    div.innerHTML =--}}
            {{--        '<i style="background: #72b026"></i> Online Users<br>' +--}}
            {{--        '<i style="background: #d43e2a"></i> Offline Users (Last 30 min)';--}}
            {{--    return div;--}}
            {{--};--}}
            {{--legend.addTo(map);--}}

            {{--// Auto-center map--}}
            {{--if (Object.keys(userLatestLocations).length > 0) {--}}
            {{--    var bounds = L.latLngBounds(Object.values(userLatestLocations).map(loc => [loc.latitude, loc.longitude]));--}}
            {{--    map.fitBounds(bounds);--}}
            {{--}--}}

            {{--// Remove offline markers after 30 minutes--}}
            {{--setInterval(function() {--}}
            {{--    var now = new Date();--}}
            {{--    var thirtyMinutesAgo = new Date(now.getTime() - (30 * 60 * 1000));--}}

            {{--    Object.entries(markers).forEach(function([username, data]) {--}}
            {{--        if (data.status === 'logout' && data.timestamp < thirtyMinutesAgo) {--}}
            {{--            map.removeLayer(data.marker);--}}
            {{--            delete markers[username];--}}
            {{--        }--}}
            {{--    });--}}
            {{--}, 60000); // Check every minute--}}
        </script>

        {{--            <script>--}}
        {{--                // Get data from Laravel--}}
        {{--                var loginLocations = @json($loginLocations);--}}

        {{--                // Initialize map--}}
        {{--                var map = L.map('map').setView([30.3753, 69.3451], 6);--}}
        {{--                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);--}}

        {{--                var onlineIcon = L.icon({--}}
        {{--                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',--}}
        {{--                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',--}}
        {{--                    iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]--}}
        {{--                });--}}

        {{--                var offlineIcon = L.icon({--}}
        {{--                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',--}}
        {{--                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',--}}
        {{--                    iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]--}}
        {{--                });--}}

        {{--                var markers = [];--}}
        {{--                var userLatestLocations = {};--}}

        {{--                function processData() {--}}
        {{--                    // Clear markers--}}
        {{--                    markers.forEach(marker => map.removeLayer(marker));--}}
        {{--                    markers = [];--}}
        {{--                    userLatestLocations = {};--}}

        {{--                    // Get latest location per user--}}
        {{--                    loginLocations.forEach(location => {--}}
        {{--                        var locationDate = new Date(location.created_at);--}}
        {{--                        if (!userLatestLocations[location.user_name] ||--}}
        {{--                            locationDate > new Date(userLatestLocations[location.user_name].created_at)) {--}}
        {{--                            userLatestLocations[location.user_name] = location;--}}
        {{--                        }--}}
        {{--                    });--}}

        {{--                    // Add markers--}}
        {{--                    Object.values(userLatestLocations).forEach(location => {--}}
        {{--                        var isOnline = location.last_event === 'login';--}}
        {{--                        var marker = L.marker([location.latitude, location.longitude], {--}}
        {{--                            icon: isOnline ? onlineIcon : offlineIcon--}}
        {{--                        }).bindPopup(`--}}
        {{--                    <b>${location.user_name}</b><br>--}}
        {{--                    Status: ${isOnline ? 'Online' : 'Offline'}<br>--}}
        {{--                    Location: ${location.city}, ${location.country}<br>--}}
        {{--                    Time: ${new Date(location.created_at).toLocaleString()}<br>--}}
        {{--                    IP: ${location.ip_address}--}}
        {{--                `).addTo(map);--}}
        {{--                        markers.push(marker);--}}
        {{--                    });--}}

        {{--                    // Fit map bounds--}}
        {{--                    if (markers.length > 0) {--}}
        {{--                        var group = new L.featureGroup(markers);--}}
        {{--                        map.fitBounds(group.getBounds().pad(0.1));--}}
        {{--                    }--}}

        {{--                    updateStats();--}}
        {{--                    updateTable();--}}
        {{--                }--}}

        {{--                function updateStats() {--}}
        {{--                    var total = Object.keys(userLatestLocations).length;--}}
        {{--                    var online = Object.values(userLatestLocations).filter(u => u.last_event === 'login').length;--}}
        {{--                    document.getElementById('totalUsers').textContent = total;--}}
        {{--                    document.getElementById('onlineUsers').textContent = online;--}}
        {{--                    document.getElementById('offlineUsers').textContent = total - online;--}}
        {{--                }--}}

        {{--                function updateTable() {--}}
        {{--                    var tbody = document.getElementById('userTableBody');--}}
        {{--                    tbody.innerHTML = '';--}}
        {{--                    Object.values(userLatestLocations).forEach(user => {--}}
        {{--                        var row = tbody.insertRow();--}}
        {{--                        var isOnline = user.last_event === 'login';--}}
        {{--                        row.innerHTML = `--}}
        {{--                    <td>${user.user_name}</td>--}}
        {{--                    <td class="${isOnline ? 'status-online' : 'status-offline'}">${isOnline ? 'Online' : 'Offline'}</td>--}}
        {{--                    <td>${new Date(user.created_at).toLocaleString()}</td>--}}
        {{--                    <td>${user.city}, ${user.country}</td>--}}
        {{--                    <td>${user.ip_address}</td>--}}
        {{--                `;--}}
        {{--                    });--}}
        {{--                }--}}

        {{--                // Initialize--}}
        {{--                processData();--}}

        {{--                // Auto refresh every 5 minutes--}}
        {{--                setInterval(refreshData, 300000);--}}
        {{--            </script>--}}

        <script>
            var loginLocations = @json($loginLocations);

            var map = L.map('map').setView([30.3753, 69.3451], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

            var onlineIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            });

            var offlineIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            });

            var markers = [];

            // === Add this function at the top of your script ===
            function jitterCoords(lat, lng, index) {
                const offset = 0.0003 * index; // adjust offset if needed
                return [lat + offset, lng + offset];
            }

            // === Your processData function follows ===
            function processData() {
                var coordCounts = {};
                markers.forEach(marker => map.removeLayer(marker));
                markers = [];

                var userLatestLocations = {};

                loginLocations.forEach(location => {
                    userLatestLocations[location.user_name] = location;
                });

                Object.values(userLatestLocations).forEach(location => {
                    const isOnline = location.event === 'login';
                    const coordKey = `${location.latitude}_${location.longitude}`;

                    if (!coordCounts[coordKey]) coordCounts[coordKey] = 0;
                    coordCounts[coordKey]++;

                    const jitteredCoords = jitterCoords(location.latitude, location.longitude, coordCounts[coordKey]);

                    const marker = L.marker(jitteredCoords, {
                        icon: isOnline ? onlineIcon : offlineIcon
                    }).bindPopup(`
                        <b>${location.user_name}</b><br>
                        Status: ${isOnline ? 'Online' : 'Offline'}<br>
                        Location: ${location.city}, ${location.country}<br>
                        Time: ${new Date(location.created_at).toLocaleString()}<br>
                        IP: ${location.ip_address}
                    `).addTo(map);

                    markers.push(marker);
                });

                if (markers.length > 0) {
                    var group = new L.featureGroup(markers);
                    map.fitBounds(group.getBounds().pad(0.1));
                }

                updateStats(userLatestLocations);
                updateTable(userLatestLocations);
            }


            function updateStats(users) {
                var total = Object.keys(users).length;
                var online = Object.values(users).filter(u => u.event === 'login').length;
                document.getElementById('totalUsers').textContent = total;
                document.getElementById('onlineUsers').textContent = online;
                document.getElementById('offlineUsers').textContent = total - online;
            }

            // Init
            processData();

            // Optional: Refresh every 5 mins
            function refreshData() {
                location.reload(); // reload page to re-fetch updated data
            }

            setInterval(refreshData, 300000); // 5 min = 300000 ms
        </script>

    @endpush
</x-default-layout>
