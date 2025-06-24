<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $airport->name }} ({{ $airport->icao_code }}) - Airport Map</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #0077b6, #0096c7);
            color: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: relative;
            z-index: 1000;
        }
        
        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }
        
        .header .subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-top: 0.25rem;
        }
        
        .map-container {
            height: calc(100vh - 80px);
            position: relative;
            background-color: #f8f9fa;
        }
        
        .loading-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fa;
            z-index: 100;
        }
        
        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid #e3f2fd;
            border-top: 4px solid #0077b6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .loading-text {
            color: #666;
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .loading-subtitle {
            color: #888;
            font-size: 0.9rem;
        }
        
        .map-iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: none;
        }
        
        .error-container {
            padding: 2rem;
            text-align: center;
            height: 100%;
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .error-icon {
            font-size: 4rem;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        
        .error-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        
        .error-description {
            color: #666;
            margin-bottom: 2rem;
            max-width: 500px;
            line-height: 1.5;
        }
        
        .error-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-primary {
            background: #0077b6;
            color: white;
        }
        
        .btn-primary:hover {
            background: #005a8b;
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .alert {
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 6px;
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            color: #1565c0;
            max-width: 600px;
        }
        
        .close-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.2rem;
            transition: background 0.2s ease;
        }
        
        .close-btn:hover {
            background: rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $airport->name }} ({{ $airport->icao_code }})</h1>
        <div class="subtitle">
            Airport Map - {{ $airport->city }}{{ $airport->country ? ', ' . $airport->country->name : '' }}
        </div>
        <button class="close-btn" onclick="window.close()" title="Close Tab">×</button>
    </div>
    
    <div class="map-container">
        <!-- Loading State -->
        <div class="loading-container" id="loadingContainer">
            <div class="spinner"></div>
            <div class="loading-text">Loading Airport Map...</div>
            <div class="loading-subtitle">Connecting to OpenAirportMap for {{ $airport->icao_code }}</div>
        </div>
        
        <!-- Map Iframe -->
        <iframe 
            id="mapIframe" 
            class="map-iframe"
            sandbox="allow-scripts allow-same-origin allow-popups allow-forms" 
            allow="fullscreen"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
        
        <!-- Error State -->
        <div class="error-container" id="errorContainer">
            <div class="error-icon">⚠️</div>
            <div class="error-title">Unable to Load Airport Map</div>
            <div class="error-description">
                The airport map for {{ $airport->icao_code }} could not be loaded. This might be due to:
                <br>• The airport is not available in OpenAirportMap database
                <br>• Network connectivity issues
                <br>• Security restrictions preventing iframe embedding
            </div>
            
            <div class="alert">
                <strong>Alternative:</strong> Many mapping services block iframe embedding for security reasons. 
                You can try opening the map directly in OpenAirportMap.
            </div>
            
            <div class="error-actions">
                <a href="https://openairportmap.org/{{ $airport->icao_code }}" 
                   target="_blank" 
                   class="btn btn-primary">
                    🗺️ Open in OpenAirportMap
                </a>
                <button onclick="location.reload()" class="btn btn-secondary">
                    🔄 Retry
                </button>
                <button onclick="window.close()" class="btn btn-secondary">
                    ✕ Close
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const icaoCode = '{{ $airport->icao_code }}';
            const loadingContainer = document.getElementById('loadingContainer');
            const mapIframe = document.getElementById('mapIframe');
            const errorContainer = document.getElementById('errorContainer');
            
            if (!icaoCode) {
                showError('No ICAO code available for this airport');
                return;
            }
            
            // API and Map URLs
            const apiUrl = `https://openairportmap.org/api/airport/${icaoCode}`;
            const mapUrl = `https://openairportmap.org/${icaoCode}`;
            
            // First, validate that the airport exists in OpenAirportMap
            fetch(apiUrl)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: Airport not found in OpenAirportMap`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data.elements || data.elements.length === 0) {
                        throw new Error('No airport data available');
                    }
                    
                    console.log(`Airport ${icaoCode} validated - found ${data.elements.length} elements`);
                    
                    // Update loading message
                    loadingContainer.querySelector('.loading-text').textContent = 'Airport Data Found!';
                    loadingContainer.querySelector('.loading-subtitle').textContent = `Loading interactive map with ${data.elements.length} elements...`;
                    
                    // Load the iframe after validation
                    setTimeout(() => {
                        loadMap(mapUrl);
                    }, 1000);
                })
                .catch(error => {
                    console.error(`API validation failed for ${icaoCode}:`, error);
                    
                    let errorMessage = 'Unable to load airport map';
                    if (error.message.includes('404') || error.message.includes('not found')) {
                        errorMessage = `Airport ${icaoCode} is not available in OpenAirportMap database`;
                    } else if (error.message.includes('No airport data')) {
                        errorMessage = `Airport ${icaoCode} exists but has no map data available`;
                    } else if (error.message.includes('NetworkError') || error.message.includes('fetch')) {
                        errorMessage = 'Unable to connect to OpenAirportMap. Please check your internet connection.';
                    }
                    
                    showError(errorMessage);
                });
            
            function loadMap(mapUrl) {
                loadingContainer.querySelector('.loading-text').textContent = 'Loading Interactive Map...';
                loadingContainer.querySelector('.loading-subtitle').textContent = `Embedding OpenAirportMap for ${icaoCode}`;
                
                // Set iframe source
                mapIframe.src = mapUrl;
                
                let iframeLoaded = false;
                let iframeErrorOccurred = false;
                
                // Handle iframe load
                mapIframe.onload = function() {
                    console.log('Iframe loaded successfully');
                    iframeLoaded = true;
                    
                    // Wait a bit to ensure content is actually loaded
                    setTimeout(() => {
                        if (!iframeErrorOccurred) {
                            showMap();
                        }
                    }, 2000);
                };
                
                // Handle iframe error
                mapIframe.onerror = function() {
                    console.error('Iframe failed to load');
                    iframeErrorOccurred = true;
                    showError('Failed to load the embedded airport map');
                };
                
                // Timeout fallback
                setTimeout(() => {
                    if (!iframeLoaded && !iframeErrorOccurred) {
                        console.warn('Iframe load timeout - likely blocked by X-Frame-Options');
                        showError('Map embedding is blocked by security restrictions');
                    } else if (iframeLoaded && mapIframe.style.display === 'none') {
                        // Force show if loaded but not visible
                        showMap();
                    }
                }, 8000);
            }
            
            function showMap() {
                loadingContainer.style.display = 'none';
                mapIframe.style.display = 'block';
                errorContainer.style.display = 'none';
            }
            
            function showError(message) {
                loadingContainer.style.display = 'none';
                mapIframe.style.display = 'none';
                errorContainer.style.display = 'flex';
                errorContainer.querySelector('.error-description').innerHTML = message;
            }
        });
    </script>
</body>
</html> 