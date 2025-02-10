<x-default-layout>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>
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
    #tabreports .select2-container--bootstrap5 .select2-selection__clear{
        right: 1rem !important;
    }

    .airline-option span {display: inline-block;}
    .airline-option span.airline-option-iata {width: 20px;}
    .airline-option span.airline-option-icao {width: 27px;}
    .airport-option span {display: inline-block;}
    .airport-option span.airport-option-iata {width: 35px;}
    .airport-option span.airport-option-icao {width: 30px;}
    .select2-container--bootstrap5 .select2-selection--multiple:not(.form-select-sm):not(.form-select-lg) .select2-search__field {
    margin-top: 5px;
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
                    <li><a href="#" >HR</a></li>
                    <li><a href="#" class="secondStep">Edit Staff</a></li>
                </ul>
            </div>
        </div>
@include('pages.apps.hr-module.staff-list.profile.employee-header')
</x-default-layout>
