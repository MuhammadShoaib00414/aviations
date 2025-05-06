@extends('layout.flight_master')

@section('content')
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <div class="flex-column flex-row-fluid" id="kt_app_wrapper">
                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_content" class="app-content flex-column-fluid">
                            <div id="kt_app_content_container" class="app-container container-fluid">
                                {{ $slot }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('partials/_scrolltop')

    
    <script>
    
const currentUrl = window.location.href;
const pathWasRewritten = localStorage.getItem("pathWasRewritten");

if (!pathWasRewritten) {
  localStorage.setItem("originalUrl", currentUrl);
  localStorage.setItem("pathWasRewritten", "true");

  history.pushState(null, "", "/");
} else if (location.pathname === "/") {
  const originalUrl = localStorage.getItem("originalUrl");

  if (originalUrl && originalUrl !== window.location.href) {
    localStorage.removeItem("originalUrl");
    localStorage.removeItem("pathWasRewritten");

    window.location.replace(originalUrl);
  }
}

    </script>

@endsection
