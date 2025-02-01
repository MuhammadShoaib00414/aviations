<div class="card card-flush">
    <!--begin::Header-->
    <div class="card-header pt-0">
        <!--begin::Title-->
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold text-dark me-0">OTP By Station</span>
            <span class="text-gray-400 mt-1 fw-semibold fs-6" id="totalFlightsByStation">Total : {{$flight_count}} Flights</span>
        </h3>
        <!--end::Title-->
    </div>
    <!--end::Header-->
    <!--begin::Card body-->
    <div class="card-body d-flex  p-0">

        <div class="row">
            <div class="col px-0">
                <h4 class="ps-12">On-Time</h4>
                <div id="kt_charts_widget_38chart" class="h-150px w-200px">
                </div>

            </div>
            <div class="col px-0">
                <h4 class="ps-12">Within 30 min</h4>
                <div id="kt_charts_widget_38chart_2" class="h-150px w-200px">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col px-0">
                <h4 class="ps-12">Within 15 min</h4>
                <div id="kt_charts_widget_38chart_1" class="h-150px w-200px">
                </div>

            </div>
            <div class="col px-0">
                <h4 class="ps-12">Above 1 hr</h4>
                <div id="kt_charts_widget_38chart_3" class="h-150px w-200px">
                </div>
            </div>
        </div>
    </div>
    <!--end::Card body-->
</div>
