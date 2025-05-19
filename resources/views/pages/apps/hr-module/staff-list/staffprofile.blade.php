<x-default-layout>

    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">
    <script  src="{{ asset('assets/js/custom/cropper/cropper.min.js') }}"></script>
    <script  src="{{ asset('assets/js/custom/cropper/ua-parser.min.js') }}"></script>
    <script  src="{{ asset('assets/js/custom/cropper/utils.js') }}"></script>
    <script  src="{{ asset('assets/js/custom/intTellinput/intlTelInput.min.js') }}"></script>
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    <style>
        .select2-results__option {
            font-size: 12px
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            padding-left: 3px !important;
        }

        .ms-options-wrap {
            display: flex;
            justify-content: center
        }

        #tabreports .select2-container--bootstrap5 .select2-selection__clear {
            right: 1rem !important;
        }
    </style>
    @php
        $profile = \App\Models\Utility::get_file('uploads/avatar/');
    @endphp
    @section('title')
        Edit Staff
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Edit Staff</a></li>
            </ul>
        </div>
    </div>
    @include('pages.apps.hr-module.staff-list.profile.employee-header')
</x-default-layout>
