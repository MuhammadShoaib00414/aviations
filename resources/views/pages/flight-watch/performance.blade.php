@extends('layout.app')

@section('title', 'Flight Watch Performance')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tachometer-alt"></i>
                        Flight Watch Performance Dashboard
                    </h3>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="refreshStats()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCache()">
                            <i class="fas fa-trash"></i> Clear Cache
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Performance Overview -->
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title">Performance Overview</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="text-center">
                                                <h4 id="total-requests">0</h4>
                                                <small class="text-muted">Total Requests</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center">
                                                <h4 id="avg-response-time">0ms</h4>
                                                <small class="text-muted">Avg Response Time</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6">
                                            <div class="text-center">
                                                <h4 id="cache-hit-rate">0%</h4>
                                                <small class="text-muted">Cache Hit Rate</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center">
                                                <h4 id="cache-size">0</h4>
                                                <small class="text-muted">Cache Size</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cache Statistics -->
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title">Cache Statistics</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="text-center">
                                                <h4 id="cache-hits">0</h4>
                                                <small class="text-muted">Cache Hits</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-center">
                                                <h4 id="cache-misses">0</h4>
                                                <small class="text-muted">Cache Misses</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="progress">
                                                <div id="cache-progress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                            </div>
                                            <small class="text-muted">Cache Efficiency</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Endpoint Performance -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Endpoint Performance</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="endpoint-table">
                                            <thead>
                                                <tr>
                                                    <th>Endpoint</th>
                                                    <th>Requests</th>
                                                    <th>Avg Response Time</th>
                                                    <th>Last Accessed</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Data will be populated by JavaScript -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Charts -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Response Time Trend</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="responseTimeChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Request Volume</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="requestVolumeChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let responseTimeChart, requestVolumeChart;

document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
    loadPerformanceStats();
    setInterval(loadPerformanceStats, 30000); // Refresh every 30 seconds
});

function initializeCharts() {
    // Response Time Chart
    const responseTimeCtx = document.getElementById('responseTimeChart').getContext('2d');
    responseTimeChart = new Chart(responseTimeCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Response Time (ms)',
                data: [],
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Request Volume Chart
    const requestVolumeCtx = document.getElementById('requestVolumeChart').getContext('2d');
    requestVolumeChart = new Chart(requestVolumeCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Requests',
                data: [],
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

async function loadPerformanceStats() {
    try {
        const response = await fetch('/api/flight-watch/performance-stats');
        const data = await response.json();
        
        if (data.success) {
            updateDashboard(data.stats);
            updateEndpointTable();
            updateCharts();
        }
    } catch (error) {
        console.error('Failed to load performance stats:', error);
    }
}

function updateDashboard(stats) {
    document.getElementById('total-requests').textContent = stats.total_requests || 0;
    document.getElementById('avg-response-time').textContent = Math.round(stats.average_response_time || 0) + 'ms';
    document.getElementById('cache-hit-rate').textContent = stats.cache_hit_rate || '0%';
    document.getElementById('cache-size').textContent = stats.cache_size || 0;
    document.getElementById('cache-hits').textContent = stats.cache_hits || 0;
    document.getElementById('cache-misses').textContent = stats.cache_misses || 0;
    
    // Update cache progress bar
    const hitRate = parseFloat(stats.cache_hit_rate || '0');
    const progressBar = document.getElementById('cache-progress');
    progressBar.style.width = hitRate + '%';
    progressBar.textContent = hitRate + '%';
    
    // Color coding for cache efficiency
    if (hitRate >= 80) {
        progressBar.className = 'progress-bar bg-success';
    } else if (hitRate >= 60) {
        progressBar.className = 'progress-bar bg-warning';
    } else {
        progressBar.className = 'progress-bar bg-danger';
    }
}

async function updateEndpointTable() {
    try {
        const response = await fetch('/api/flight-watch/endpoint-stats');
        const data = await response.json();
        
        if (data.success) {
            const tbody = document.querySelector('#endpoint-table tbody');
            tbody.innerHTML = '';
            
            Object.entries(data.endpoints).forEach(([endpoint, stats]) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${endpoint}</td>
                    <td>${stats.count}</td>
                    <td>${Math.round(stats.avg_response_time)}ms</td>
                    <td>${new Date(stats.last_accessed).toLocaleString()}</td>
                    <td>
                        <span class="badge ${stats.avg_response_time < 1000 ? 'bg-success' : stats.avg_response_time < 2000 ? 'bg-warning' : 'bg-danger'}">
                            ${stats.avg_response_time < 1000 ? 'Fast' : stats.avg_response_time < 2000 ? 'Medium' : 'Slow'}
                        </span>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }
    } catch (error) {
        console.error('Failed to load endpoint stats:', error);
    }
}

function updateCharts() {
    // Add current timestamp and data to charts
    const now = new Date().toLocaleTimeString();
    
    // Update response time chart
    responseTimeChart.data.labels.push(now);
    responseTimeChart.data.datasets[0].data.push(
        parseFloat(document.getElementById('avg-response-time').textContent)
    );
    
    // Keep only last 20 data points
    if (responseTimeChart.data.labels.length > 20) {
        responseTimeChart.data.labels.shift();
        responseTimeChart.data.datasets[0].data.shift();
    }
    
    // Update request volume chart
    requestVolumeChart.data.labels.push(now);
    requestVolumeChart.data.datasets[0].data.push(
        parseInt(document.getElementById('total-requests').textContent)
    );
    
    // Keep only last 20 data points
    if (requestVolumeChart.data.labels.length > 20) {
        requestVolumeChart.data.labels.shift();
        requestVolumeChart.data.datasets[0].data.shift();
    }
    
    responseTimeChart.update();
    requestVolumeChart.update();
}

async function clearCache() {
    if (!confirm('Are you sure you want to clear the flight watch cache? This will temporarily slow down the next few requests.')) {
        return;
    }
    
    try {
        const response = await fetch('/api/flight-watch/clear-cache', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Cache cleared successfully!');
            loadPerformanceStats();
        } else {
            alert('Failed to clear cache: ' + data.message);
        }
    } catch (error) {
        console.error('Failed to clear cache:', error);
        alert('Failed to clear cache. Please try again.');
    }
}

function refreshStats() {
    loadPerformanceStats();
    updateEndpointTable();
}
</script>
@endpush
@endsection

