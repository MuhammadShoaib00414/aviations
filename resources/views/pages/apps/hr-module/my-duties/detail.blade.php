<x-default-layout>
    @section('title')
        My Duties
    @endsection
    @push('styles')
        <style>
            .card {
                height: 254px;
                border-radius: 20px;
                background: #f5f5f5;
                border: 2px solid #c3c6ce;
                transition: 0.5s ease-out;
                overflow: visible;
            }
            .card-details {
                gap: .5em;
                place-content: center;
            }
            .card-button {
                transform: translate(-50%, 125%);
                width: 60%;
                background-color: #008bf8;
                color: #fff;
                left: 50%;
                bottom: 0;
                opacity: 0;
                transition: 0.3s ease-out;
            }
            .text-body {
                color: rgb(134, 134, 134);
            }
            .text-title {
                font-size: 1.5em;
                font-weight: bold;
            }
            .card:hover {
                border-color: #008bf8;
                box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.25);
            }
            .card:hover .card-button {
                transform: translate(-50%, 50%);
                opacity: 1;
            }
        </style>
    @endpush
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">My Duties</a></li>
            </ul>
        </div>
    </div>
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#TodayData" aria-selected="true" role="tab" tabindex="-1">
                    Today</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="service_sla" href="#Last7Days" aria-selected="false" role="tab"
                    tabindex="-1">
                    Last 7 Days</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="report_tab" href="#Last15Days" aria-selected="false" role="tab"
                    tabindex="-1">
                    Last 15 Days
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="TodayData" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row">
                <div class="col-lg-3 col-sm-2 mt-5">
                    <div class="card position-relative p-5">
                        <div class="card-details text-dark h-100 d-grid">
                            <p class="text-title">Card title</p>
                            <p class="text-body">Here are the details of the card</p>
                        </div>
                        <button class="card-button rounded-3 fs-2 py-2 px-5 position-absolute border-0">More info</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="Last7Days" role="tabpanel" aria-labelledby="flightsTab-tab">
        </div>
        <div class="tab-pane fade tableStandard" id="Last15Days" role="tabpanel" aria-labelledby="flightsTab-tab">
        </div>
    </div>
    @push('script')
        <script></script>
    @endpush
</x-default-layout>
