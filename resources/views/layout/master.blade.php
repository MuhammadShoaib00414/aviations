<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {!! printHtmlAttributes('html') !!}>
<head>
    <base href=""/>
    <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8"/>
    <meta name="description" content=""/>
    <meta name="keywords" content=""/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <script> var baseUrl = "{{url('/')}}"; </script>
    {!! includeFavicon() !!}
    {!! includeFonts() !!}
    @foreach(getGlobalAssets('css') as $path)
        {!! sprintf('<link rel="stylesheet" href="%s">', asset($path)) !!}
    @endforeach
    @foreach(getVendors('css') as $path)
        {!! sprintf('<link rel="stylesheet" href="%s">', asset($path)) !!}
    @endforeach
    @foreach(getCustomCss() as $path)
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
@foreach(getGlobalAssets() as $path)
    {!! sprintf('<script src="%s"></script>', asset($path)) !!}
@endforeach
@foreach(getVendors('js') as $path)
    {!! sprintf('<script src="%s"></script>', asset($path)) !!}
@endforeach
@foreach(getCustomJs() as $path)
    {!! sprintf('<script src="%s"></script>', asset($path)) !!}
@endforeach
<script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

@stack('scripts')

 <script>
            $(document).ready(function(){
        $(".modal .modal-content").draggable({
            handle: ".modal-header"
        });

        // Reset modal position when it is opened
        $('.modal').on('show.bs.modal', function () {
            $(this).find('.modal-content').css({
                top: '',
                left: ''
            });
        });
    });
    $('.datepicker').datetimepicker({
        format:'Y-m-d',
        timepicker:false
    });

    $(".datetimepicker").datetimepicker({
        format:'Y-m-d H:i',
        step:5,
    });
    function initDateTimePicker() {
        $(".datetimepicker-input").datetimepicker({
            format:'Y-m-d H:i',
            step: 5,
            closeOnDateSelect: true,
            onChangeDateTime: function(ct, $i) {
                var formattedDate = moment(ct).format("DD H:mm");
                if (formattedDate !== "Invalid date") {
                    $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                }
                $(this).parent().find('.datetimepicker-view.active').css({'display':'flex','align-items':'center'});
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


        document.addEventListener('DOMContentLoaded', function() {
            let activityTimeout;
            const inactivityTime = 30 * 60 * 1000; // 30 minutes in milliseconds
            let lastActivityTime = new Date().getTime();

            function resetActivityTimer() {
                clearTimeout(activityTimeout);
                lastActivityTime = new Date().getTime();
                
                activityTimeout = setTimeout(function() {
                    const currentTime = new Date().getTime();
                    if (currentTime - lastActivityTime >= inactivityTime) {
                        // Only logout if actually inactive for 30 minutes
                        fetch('/update-activity', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            }
                        }).then(response => {
                            if (!response.ok) {
                                window.location.href = "{{ route('logout') }}";
                            }
                        });
                    }
                }, inactivityTime);
            }

            // Reset timer on specific user activities only
            ['click', 'keypress', 'scroll', 'touchstart'].forEach(event => {
                document.addEventListener(event, function() {
                    // Only reset if enough time has passed since last reset (e.g., 1 minute)
                    if (new Date().getTime() - lastActivityTime >= 60000) {
                        resetActivityTimer();
                    }
                });
            });

            // Initial setup
            resetActivityTimer();
        });
</script>

@livewireScripts
</body>
</html>
