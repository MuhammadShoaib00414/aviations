<div class="app-sidebar-logo px-6 bg-white border-end border-3 border-bottom-0 " id="kt_app_sidebar_logo">
    @php
    use App\Models\ClientConfiguration; // Add this line
    $logo = ClientConfiguration::first();
@endphp
	<a href="{{ route('dashboard') }}" class="d-flex">
        <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}" class="mh-70px mw-150px  app-sidebar-logo-default">
        <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}" class="mh-70px mw-70px app-sidebar-logo-minimize">
	</a>
	<div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">{!! getIcon('black-left-line', 'fs-3 rotate-180 ms-1') !!}</div>
	<script type="text/javascript">
		var sidebar_toggle = document.getElementById("kt_app_sidebar_toggle");  // Get the sidebar toggle button element
		@if (isset($_COOKIE["sidebar_minimize_state"]) && $_COOKIE["sidebar_minimize_state"] === "on")
			document.body.setAttribute("data-kt-app-sidebar-minimize", "on");  // Set the 'data-kt-app-sidebar-minimize' attribute for the body tag
			sidebar_toggle.setAttribute("data-kt-toggle-state", "active");  // Set the 'data-kt-toggle-state' attribute for the sidebar toggle button
			sidebar_toggle.classList.add("active");  // Add the 'active' class to the sidebar toggle button
		@endif
	</script>
</div>
