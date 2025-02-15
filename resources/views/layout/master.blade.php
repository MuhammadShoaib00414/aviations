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
    


//     document.addEventListener('DOMContentLoaded', function() {
//     let activityTimeout;
//     const inactivityTime = 30 * 60 * 1000;
//     let lastActivityTime = new Date().getTime();
    
//     // Create modal elements
//     const modalDiv = document.createElement('div');
//     modalDiv.style.cssText = `
//         display: none;
//         position: fixed;
//         top: 0;
//         left: 0;
//         width: 100%;
//         height: 100%;
//         background-color: rgba(0, 0, 0, 0.5);
//         z-index: 1000;
//     `;

//     const modalContent = document.createElement('div');
//     modalContent.style.cssText = `
//         position: fixed;
//         top: 50%;
//         left: 50%;
//         transform: translate(-50%, -50%);
//         background-color: white;
//         padding: 20px;
//         border-radius: 5px;
//         box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
//         width: 300px;
//     `;

//     const title = document.createElement('h3');
//     title.textContent = 'Inactivity Alert';
//     title.style.marginBottom = '15px';

//     const message = document.createElement('p');
//     message.textContent = 'You have been inactive for 30 minutes.';
//     message.style.marginBottom = '20px';

//     const buttonContainer = document.createElement('div');
//     buttonContainer.style.cssText = `
//         display: flex;
//         justify-content: flex-end;
//         gap: 10px;
//     `;

//     const closeButton = document.createElement('button');
//     closeButton.textContent = 'Close';
//     closeButton.style.cssText = `
//         padding: 8px 16px;
//         border: 1px solid #ddd;
//         background-color: #f8f9fa;
//         border-radius: 4px;
//         cursor: pointer;
//     `;

//     const continueButton = document.createElement('button');
//     continueButton.textContent = 'Continue Session';
//     continueButton.style.cssText = `
//         padding: 8px 16px;
//         background-color: #007bff;
//         color: white;
//         border: none;
//         border-radius: 4px;
//         cursor: pointer;
//     `;

//     // Assemble modal
//     buttonContainer.appendChild(closeButton);
//     buttonContainer.appendChild(continueButton);
//     modalContent.appendChild(title);
//     modalContent.appendChild(message);
//     modalContent.appendChild(buttonContainer);
//     modalDiv.appendChild(modalContent);
//     document.body.appendChild(modalDiv);

//     // Modal functions
//     function showModal() {
//         modalDiv.style.display = 'block';
//         localStorage.setItem('lastVisitedURL', window.location.href);

//     }

//     function hideModal() {
//         // modalDiv.style.display = 'none';
//          location.reload();
//     }

//     // Button event listeners
//     closeButton.addEventListener('click', hideModal);
//     continueButton.addEventListener('click', function() {
//         hideModal();
//         resetActivityTimer();
//     });

//     function resetActivityTimer() {
//         clearTimeout(activityTimeout);
//         lastActivityTime = new Date().getTime();
        
//         activityTimeout = setTimeout(function() {
//             const currentTime = new Date().getTime();
//             if (currentTime - lastActivityTime >= inactivityTime) {
//                 showModal();
                
//                 // Optional: Still ping the server to update activity
//                 fetch('/update-activity', {
//                     method: 'POST',
//                     headers: {
//                         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
//                         'Accept': 'application/json',
//                     }
//                 });
//             }
//         }, inactivityTime);
//     }

//     // Reset timer on specific user activities only
//     ['click', 'keypress', 'scroll', 'touchstart'].forEach(event => {
//         document.addEventListener(event, function() {
//             // Only reset if enough time has passed since last reset (e.g., 1 minute)
//             if (new Date().getTime() - lastActivityTime >= 60000) {
//                 resetActivityTimer();
//             }
//         });
//     });

//     // Close modal when clicking outside
//     modalDiv.addEventListener('click', function(event) {
//         if (event.target === modalDiv) {
//             hideModal();
//         }
//     });

//     // Initial setup
//     resetActivityTimer();
// });
</script>
@livewireScripts
</body>
</html>
