<div class="card">
    <div class="card-body">
        <div id="sked2"></div>
        <div id="flight-watch-loading" class="text-center py-4" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading flight data...</p>
        </div>
        <div id="flight-watch-error" class="alert alert-danger" style="display: none;">
            <i class="fas fa-exclamation-triangle"></i>
            <span id="error-message">An error occurred while loading flight data.</span>
            <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="flightWatch.retryLoad()">
                <i class="fas fa-redo"></i> Retry
            </button>
        </div>
    </div>
</div>
<hr>
@include('partials/widgets/tables/_widget-16')
@push('scripts')
    <link href="//lexkrstn.github.io/jquery-sked-tape/jquery.skedTape.css" rel="stylesheet">
    <script src="//lexkrstn.github.io/jquery-sked-tape/jquery.skedTape.js"></script>
    <script>
        // Performance optimized flight watch
        class OptimizedFlightWatch {
            constructor() {
                this.cache = new Map();
                this.cacheTimeout = 5 * 60 * 1000; // 5 minutes
                this.isLoading = false;
                this.lastRequestTime = 0;
                this.retryCount = 0;
                this.maxRetries = 3;
                this.performanceStats = {
                    totalRequests: 0,
                    cacheHits: 0,
                    averageResponseTime: 0
                };
                
                this.init();
            }

            init() {
                this.loadFlightData();
                this.setupAutoRefresh();
                this.setupPerformanceMonitoring();
            }

            async loadFlightData() {
                if (this.isLoading) {
                    console.log('Flight data already loading, skipping request');
                    return;
                }

                const cacheKey = this.generateCacheKey();
                const cachedData = this.getCachedData(cacheKey);
                
                if (cachedData) {
                    this.performanceStats.cacheHits++;
                    this.renderFlightData(cachedData);
                    return;
                }

                this.isLoading = true;
                this.showLoading();
                this.hideError();
                
                const startTime = performance.now();
                
                try {
                    const response = await this.fetchFlightData();
                    const endTime = performance.now();
                    const responseTime = endTime - startTime;
                    
                    this.updatePerformanceStats(responseTime);
                    this.cacheData(cacheKey, response);
                    this.renderFlightData(response);
                    this.retryCount = 0;
                    
                } catch (error) {
                    console.error('Error loading flight data:', error);
                    this.handleError(error);
                } finally {
                    this.isLoading = false;
                    this.hideLoading();
                }
            }

            generateCacheKey() {
                const params = new URLSearchParams(window.location.search);
                return `flight_watch_${params.get('start_date') || ''}_${params.get('end_date') || ''}_${params.get('airline') || ''}_${params.get('airport') || ''}`;
            }

            getCachedData(key) {
                const cached = this.cache.get(key);
                if (cached && (Date.now() - cached.timestamp) < this.cacheTimeout) {
                    return cached.data;
                }
                this.cache.delete(key);
                return null;
            }

            cacheData(key, data) {
                this.cache.set(key, {
                    data: data,
                    timestamp: Date.now()
                });
            }

            async fetchFlightData() {
                const params = new URLSearchParams(window.location.search);
                const url = `/api/flight-watch/optimized-flights?${params.toString()}`;
                
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }

                return await response.json();
            }

            renderFlightData(data) {
                if (!data.success || !data.flightTables) {
                    throw new Error('Invalid data format received');
                }

                // Update timeline data
                this.updateTimeline(data.flightTables);
                
                // Update table data
                this.updateTables(data.flightTables);
                
                // Show performance indicator if cached
                if (data.cached) {
                    this.showCacheIndicator();
                }
            }

            updateTimeline(flightTables) {
                const timelineData = this.prepareTimelineData(flightTables);
                
                if (window.skedTape) {
                    window.skedTape.destroy();
                }
                
                window.skedTape = new SkedTape('#sked2', {
                    data: timelineData,
                    startTime: '00:00',
                    endTime: '23:59',
                    showCurrentTime: true,
                    showLegend: true,
                    legend: {
                        show: true,
                        position: 'top'
                    }
                });
            }

            prepareTimelineData(flightTables) {
                const data = [];
                
                // Process departure flights
                if (flightTables.DEPARTURE) {
                    flightTables.DEPARTURE.forEach(flight => {
                        data.push({
                            id: flight.flight_id,
                            name: flight.fltflt_no,
                            start: flight.departure_date,
                            end: flight.arrival_date,
                            color: this.getFlightColor(flight),
                            data: flight
                        });
                    });
                }
                
                // Process arrival flights
                if (flightTables.ARRIVAL) {
                    flightTables.ARRIVAL.forEach(flight => {
                        data.push({
                            id: flight.flight_id,
                            name: flight.fltflt_no,
                            start: flight.departure_date,
                            end: flight.arrival_date,
                            color: this.getFlightColor(flight),
                            data: flight
                        });
                    });
                }
                
                return data;
            }

            getFlightColor(flight) {
                if (flight.notes === 'Cancelled') return '#dc3545';
                if (flight.flight_delays) return '#ffc107';
                return '#28a745';
            }

            updateTables(flightTables) {
                // Update departure table
                if (window.departureTable && flightTables.DEPARTURE) {
                    window.departureTable.clear().rows.add(flightTables.DEPARTURE).draw();
                }
                
                // Update arrival table
                if (window.arrivalTable && flightTables.ARRIVAL) {
                    window.arrivalTable.clear().rows.add(flightTables.ARRIVAL).draw();
                }
                
                // Update all flights table
                if (window.allFlightsTable && flightTables.ALL) {
                    window.allFlightsTable.clear().rows.add(flightTables.ALL).draw();
                }
            }

            showLoading() {
                document.getElementById('flight-watch-loading').style.display = 'block';
            }

            hideLoading() {
                document.getElementById('flight-watch-loading').style.display = 'none';
            }

            showError(message) {
                const errorDiv = document.getElementById('flight-watch-error');
                const errorMessage = document.getElementById('error-message');
                errorMessage.textContent = message;
                errorDiv.style.display = 'block';
            }

            hideError() {
                document.getElementById('flight-watch-error').style.display = 'none';
            }

            handleError(error) {
                this.retryCount++;
                
                if (this.retryCount <= this.maxRetries) {
                    this.showError(`Loading failed (attempt ${this.retryCount}/${this.maxRetries}). Retrying...`);
                    setTimeout(() => this.loadFlightData(), 2000 * this.retryCount);
                } else {
                    this.showError(`Failed to load flight data after ${this.maxRetries} attempts. Please check your connection and try again.`);
                }
            }

            retryLoad() {
                this.retryCount = 0;
                this.loadFlightData();
            }

            setupAutoRefresh() {
                // Auto refresh every 5 minutes
                setInterval(() => {
                    this.loadFlightData();
                }, 5 * 60 * 1000);
            }

            setupPerformanceMonitoring() {
                // Send performance stats every 10 minutes
                setInterval(() => {
                    this.sendPerformanceStats();
                }, 10 * 60 * 1000);
            }

            updatePerformanceStats(responseTime) {
                this.performanceStats.totalRequests++;
                this.performanceStats.averageResponseTime = 
                    (this.performanceStats.averageResponseTime * (this.performanceStats.totalRequests - 1) + responseTime) / 
                    this.performanceStats.totalRequests;
            }

            async sendPerformanceStats() {
                try {
                    await fetch('/api/flight-watch/performance-stats', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(this.performanceStats)
                    });
                } catch (error) {
                    console.warn('Failed to send performance stats:', error);
                }
            }

            showCacheIndicator() {
                // Show a subtle indicator that data is cached
                const indicator = document.createElement('div');
                indicator.className = 'cache-indicator';
                indicator.innerHTML = '<i class="fas fa-bolt"></i> Cached';
                indicator.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: rgba(40, 167, 69, 0.9);
                    color: white;
                    padding: 8px 12px;
                    border-radius: 4px;
                    font-size: 12px;
                    z-index: 9999;
                    animation: fadeOut 3s forwards;
                `;
                
                document.body.appendChild(indicator);
                
                setTimeout(() => {
                    if (indicator.parentNode) {
                        indicator.parentNode.removeChild(indicator);
                    }
                }, 3000);
            }

            // Public methods for external access
            refresh() {
                this.cache.clear();
                this.loadFlightData();
            }

            getStats() {
                return {
                    ...this.performanceStats,
                    cacheSize: this.cache.size,
                    cacheHitRate: this.performanceStats.totalRequests > 0 ? 
                        (this.performanceStats.cacheHits / this.performanceStats.totalRequests * 100).toFixed(2) + '%' : '0%'
                };
            }
        }

        // Initialize the optimized flight watch
        const flightWatch = new OptimizedFlightWatch();

        // Add CSS for cache indicator animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeOut {
                0% { opacity: 1; }
                70% { opacity: 1; }
                100% { opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        // Expose for debugging
        window.flightWatch = flightWatch;
    </script>
@endpush
