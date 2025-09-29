<div class="tables-structure tabLowerTrc1 min-h-125px my-4 mx-0 ps-0">
    <div class="mt-n6 ps-1 ms-6 bg-white fs-8 w-55px">LOFO</div>
    <div class="row">
        <div class="col-6">
            <div class="form-group my-5 d-flex">
                <label class=" h-20px text-start fw-normal ps-7 w-115px">
                    STAFF</label>
                <div class="greysmallFeild  w-275px border-0 ps-2">
                    {{ isset($lastArr->lofo) ? $lastArr->lofo : '' }}</div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <div class="form-group mb-5 d-flex">
                <label class=" h-20px text-start fw-normal ps-7 w-115px">
                    RMKS</label>
                <div class="greysmallFeild  w-100 border-0 ps-2 ms-3">
                    {{ isset($lastArr->lofo_remarks) ? $lastArr->lofo_remarks : '' }}
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col d-flex">
            <div class="form-group mb-2 d-flex">
                <label class=" h-20px text-start fw-normal ps-7 w-115px">START
                    TIME</label>
                <div class="greysmallFeild  w-90px border-0 ps-2">
                    {{ isset($lastArr->start_time) ? \Carbon\Carbon::parse($lastArr->start_time)->format('H:i') : '' }}
                </div>
            </div>
            <div class="form-group mb-2 d-flex ms-2">
                <label class=" h-20px text-start fw-normal ps-5 w-90px">END
                    TIME</label>
                <div class="greysmallFeild  w-90px border-0 ps-2">
                    {{ isset($lastArr->end_time) ? \Carbon\Carbon::parse($lastArr->end_time)->format('H:i') : '' }}
                </div>
            </div>
        </div>
        <div class="col d-flex pe-1">
            <div class="form-group mb-2 d-flex">
                <label class=" h-20px text-start fw-normal ps-7 w-90px ">MHB
                    AHL </label>
                <div class="greysmallFeild  w-45px w-xxl-70px w-lg-60px me-3 border-0 ps-2">
                    {{ isset($lastArr->mhb_ahl) ? $lastArr->mhb_ahl : '' }}</div>
            </div>
            <div class="form-group mb-2 d-flex">
                <label class=" h-20px text-start fw-normal ps-7 w-60px">OHD</label>
                <div class="greysmallFeild  w-45px w-xxl-70px w-lg-60px me-3 border-0 ps-2">
                    {{ isset($lastArr->ohd) ? $lastArr->ohd : '' }}</div>
            </div>
            <div class="form-group mb-2 d-flex">
                <label class=" h-20px text-start fw-normal ps-7 w-60px">DPR</label>
                <div class="greysmallFeild  w-45px w-xxl-70px w-lg-60px me-3 border-0 ps-2">
                    {{ isset($lastArr->dpr) ? $lastArr->dpr : '' }}</div>
            </div>
        </div>
    </div>
</div>
