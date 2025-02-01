<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{asset('multiselect/jquery.multiselect.css')}}">
<style>
        .ms-options-wrap {
        display: flex;
        justify-content: center
    }
    .select2-results__option {
            font-size: 12px
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            margin-top: 2px !important;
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
    .airport-option span.airport-option-icao {width: 35px;}
</style>

    @section('title')
    OTP-Network
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" aria-current="page">OTP</a></li>
                <li><a href="#">Network</a></li>
            </ul>
        </div>
    </div>

    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            @can('Airline')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#handlingairport" aria-selected="true" role="tab" tabindex="-1">
                    Dashboard</button>
            </li>
            @endCan
            @can('Services')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="service_sla" href="#tabstaffloc" aria-selected="false" role="tab"
                    tabindex="-1">
                    Delayed Flights</button>
            </li>
            @endCan
        </ul>
    </div>
    @include('pages.apps.occ.punctuality.otp-filter-criteria')
    <div class="card-body py-3 px-5">
        <div class="row p-5">
            <div class="tab-content">

                <div class="tab-pane fade show active tableStandard" id="handlingairport" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    @include('pages.apps.occ.punctuality.punctuality')
                </div>
                <!-- ------------services tab----------- -->
                <div class="tab-pane fade tableStandard" id="tabstaffloc" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    @include('pages.apps.occ.punctuality.delayed_flights')
                </div>

            </div>
        </div>
    </div>


    @push('script')
        <script>
            // Remove this block if it's unnecessary
            $(document).ready(function () {
                $("a[data-toggle='tab']").on('shown.bs.tab', function (e) {
                    var target = $(e.target).attr("href"); // Get the current tab's href
                    $(target).css('display', 'block').addClass('active'); // Show the target tab's content
                    $('.tab-content > .tab-pane').not(target).css('display', 'none').removeClass('active'); // Hide other tab contents
                });
            });
        </script>


    @endpush
    <style scoped>
        .tab-pane {
            visibility: hidden;
            position: absolute;
            top: 0;
            width: 100%;
        }

        .tab-pane.active {
            visibility: visible;
            position: relative;
        }
    </style>

</x-default-layout>
