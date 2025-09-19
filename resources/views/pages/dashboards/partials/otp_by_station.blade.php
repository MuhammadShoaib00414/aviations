<div class="card card-flush">
    <!--begin::Header-->
    <div class="card-header pt-3 px-5 min-h-30px">
        <!--begin::Title-->
        <h3 class="d-flex align-items-start justify-content-between w-100">
            <div>
                <p class="card-label fw-bold text-dark me-0 fs-xxl-4 fs-lg-6 mb-0">OTP By Station</p>
                <p class="text-gray-600 mt-1 fw-semibold fs-7 mb-0" id="totalFlightsByStation"> </p>
            </div>
            <span class=" text-gray-600 mt-1 fw-semibold fs-7" id="flightDateRange"></span>
        </h3>
        <!--end::Title-->
    </div>
    <!--end::Header-->
    <!--begin::Card body-->
    <div class="card-body d-flex  py-0 px-3">

        <div class="row">
            <div class="col px-0">
                <h4 class="ps-5">On-Time</h4>
                <div id="kt_charts_widget_38chart" class="h-150px w-325px">
                </div>

            </div>
            <div class="col px-0">
                <h4 class="ps-5">Within 30 min</h4>
                <div id="kt_charts_widget_38chart_2" class="h-150px w-325px">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col px-0">
                <h4 class="ps-5">Within 15 min</h4>
                <div id="kt_charts_widget_38chart_1" class="h-150px w-325px">
                </div>

            </div>
            <div class="col px-0">
                <h4 class="ps-5">Above 1 hr</h4>
                <div id="kt_charts_widget_38chart_3" class="h-150px w-325px">
                </div>
            </div>
        </div>
    </div>
    <!--end::Card body-->
</div>
