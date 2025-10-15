<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
    rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Flight data from backend
        const flightsData = {!! json_encode($flights) !!};

        // Function to initialize Select2
        function initializeFlightSelector(selector) {
            $(selector).select2({
                theme: 'bootstrap-5',
                placeholder: 'Search and select a flight...',
                allowClear: true,
                width: '100%'
            });
        }

        // Function to handle flight selection
        function handleFlightChange(selectedFlightId) {
            if (!selectedFlightId) {
                return;
            }

            // Check if this flight is already loaded to prevent infinite refresh
            const urlParams = new URLSearchParams(window.location.search);
            const currentFlightId = urlParams.get('flight_id');

            if (currentFlightId === selectedFlightId) {
                return; // Already loaded, no need to reload
            }

            // Show loader
            const noFlightMessage = document.getElementById('noFlightMessage');
            const mainLoader = document.getElementById('mainLoader');
            const cargoVisualization = document.querySelector('.table-responsive');

            if (noFlightMessage) noFlightMessage.classList.add('d-none');
            if (cargoVisualization) cargoVisualization.style.display = 'none';
            if (mainLoader) mainLoader.classList.remove('d-none');

            // Find selected flight data
            const selectedFlight = flightsData.find(flight => flight.id == selectedFlightId);

            if (selectedFlight) {
                // Reload page with selected flight data after showing loader
                setTimeout(() => {
                    window.location.href = window.location.pathname + '?flight_id=' + selectedFlightId;
                }, 1000);
            } else {
                // Hide loader and show error
                if (mainLoader) mainLoader.classList.add('d-none');
                alert('Flight not found');
            }
        }

        // Initialize both Select2 dropdowns
        initializeFlightSelector('#flightSelectHome');
        initializeFlightSelector('#flightSelect');

        // Handle change events for both dropdowns
        $('#flightSelectHome').on('change', function () {
            const selectedFlightId = this.value;
            handleFlightChange(selectedFlightId);
        });

        $('#flightSelect').on('change', function () {
            const selectedFlightId = this.value;
            handleFlightChange(selectedFlightId);
        });

        // Handle LDM tab click
        const ldmTab = document.querySelector('a[href="#LDM"]');
        const ldmLoader = document.getElementById('ldmLoader');
        const ldmContent = document.getElementById('ldmContent');

        if (ldmTab) {
            ldmTab.addEventListener('shown.bs.tab', function () {
                if (ldmLoader) ldmLoader.classList.remove('d-none');
                if (ldmContent) ldmContent.classList.add('d-none');

                setTimeout(() => {
                    if (ldmLoader) ldmLoader.classList.add('d-none');
                    if (ldmContent) ldmContent.classList.remove('d-none');
                }, 2000);
            });
        }

        // Handle UCM tab click
        const ucmTab = document.querySelector('a[href="#UCM"]');
        const ucmLoader = document.getElementById('ucmLoader');
        const ucmContent = document.getElementById('ucmContent');

        if (ucmTab) {
            ucmTab.addEventListener('shown.bs.tab', function () {
                if (ucmLoader) ucmLoader.classList.remove('d-none');
                if (ucmContent) ucmContent.classList.add('d-none');

                setTimeout(() => {
                    if (ucmLoader) ucmLoader.classList.add('d-none');
                    if (ucmContent) ucmContent.classList.remove('d-none');
                }, 2000);
            });
        }

        // Handle cabin detail modal
        document.querySelectorAll('.cabin-detail-trigger').forEach(function (trigger) {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();

                // Get data attributes
                const position = this.getAttribute('data-position');
                const container = this.getAttribute('data-container');
                const weight = this.getAttribute('data-weight');
                const compartment = this.getAttribute('data-compartment');
                const type = this.getAttribute('data-type');
                const status = this.getAttribute('data-status');

                // Pair data (if exists)
                const pairPosition = this.getAttribute('data-pair-position');
                const pairContainer = this.getAttribute('data-pair-container');
                const pairWeight = this.getAttribute('data-pair-weight');
                const pairCompartment = this.getAttribute('data-pair-compartment');

                // Update modal content
                document.getElementById('modal-position').textContent = position || '-';
                document.getElementById('modal-container').textContent = container || '-';
                document.getElementById('modal-weight').textContent = weight ? weight + ' KGs' : 'N';
                document.getElementById('modal-compartment').textContent = compartment || '-';
                document.getElementById('modal-type').textContent = type || '-';
                document.getElementById('modal-status').textContent = status || '-';

                // Handle pair information
                const pairInfo = document.getElementById('pair-info');
                if (pairPosition && pairPosition !== '') {
                    pairInfo.style.display = 'block';
                    document.getElementById('modal-pair-position').textContent = pairPosition;
                    document.getElementById('modal-pair-container').textContent = pairContainer || '-';
                    document.getElementById('modal-pair-weight').textContent = pairWeight ? pairWeight + ' KGs' : 'N';
                    document.getElementById('modal-pair-compartment').textContent = pairCompartment || '-';
                } else {
                    pairInfo.style.display = 'none';
                }
            });
        });
    });
</script>

