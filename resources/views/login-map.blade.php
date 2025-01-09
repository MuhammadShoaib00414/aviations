<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <style>
        #map { height: 500px; }
        .legend {
            padding: 10px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        .legend i {
            width: 18px;
            height: 18px;
            float: left;
            margin-right: 8px;
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div id="map"></div>
    
    <script>
        var loginLocations = @json($loginLocations);

        var map = L.map('map').setView([0, 0], 2);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        // Group locations by user and get only the latest entry
        var userLatestLocations = {};
        loginLocations.forEach(function(location) {
            if (!userLatestLocations[location.user_name] || 
                new Date(location.created_at) > new Date(userLatestLocations[location.user_name].created_at)) {
                userLatestLocations[location.user_name] = location;
            }
        });

        var greenIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        var redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        // Add markers for latest location of each user
        Object.values(userLatestLocations).forEach(function(location) {
            var isLoggedIn = location.last_event === 'login';
            
            L.marker([location.latitude, location.longitude], {
                icon: isLoggedIn ? greenIcon : redIcon
            })
            .bindPopup(
                '<b>User:</b> ' + location.user_name + 
                '<br><b>Status:</b> ' + (isLoggedIn ? 'Online' : 'Offline') +
                '<br><b>Last Activity:</b> ' + location.created_at +
                '<br><b>Last Event:</b> ' + location.last_event
            )
            .addTo(map);
        });

        // Add legend
        var legend = L.control({position: 'bottomright'});
        legend.onAdd = function(map) {
            var div = L.DomUtil.create('div', 'legend');
            div.innerHTML = 
                '<i style="background: #72b026"></i> Online Users<br>' +
                '<i style="background: #d43e2a"></i> Offline Users';
            return div;
        };
        legend.addTo(map);

        // Auto-center map
        if (loginLocations.length > 0) {
            var bounds = L.latLngBounds(loginLocations.map(loc => [loc.latitude, loc.longitude]));
            map.fitBounds(bounds);
        }
    </script>
</body>
</html>