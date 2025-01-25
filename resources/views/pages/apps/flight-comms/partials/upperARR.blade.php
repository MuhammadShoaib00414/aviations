<div class="container tabLowerTrc1 px-2 rounded py-2 mt-5">
    <div class="row">
        <div class="col-6">
            <div class="form-group mb-5 d-flex">
                <label class=" h-20px text-start ps-2 w-100px">LOFO
                    STAFF</label>
                <div class="greysmallFeild  w-275px border-0 ps-2">
                    {{ isset($lastArr->lofo) ? $lastArr->lofo : '' }}</div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <div class="form-group mb-5 d-flex">
                <label class=" h-20px text-start ps-2 w-100px">LOFO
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
                <label class=" h-20px text-start ps-2 w-100px">START
                    TIME</label>
                <div class="greysmallFeild  w-90px border-0 ps-2">
                    {{ isset($lastArr->start_time) ? $lastArr->start_time : '' }}</div>
            </div>
            <div class="form-group mb-2 d-flex ms-2">
                <label class=" h-20px text-start ps-2 w-80px">END
                    TIME</label>
                <div class="greysmallFeild  w-90px border-0 ps-2">
                    {{ isset($lastArr->end_time) ? $lastArr->end_time : '' }}</div>
            </div>
        </div>
        <div class="col d-flex pe-1">
            <div class="form-group mb-2 d-flex">
                <label class=" h-20px text-start ps-2 w-75px ">MHB
                    AHL </label>
                <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                    {{ isset($lastArr->mhb_ahl) ? $lastArr->mhb_ahl : '' }}</div>
            </div>
            <div class="form-group mb-2 d-flex">
                <label class=" h-20px text-start ps-2 w-75px">OHD</label>
                <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                    {{ isset($lastArr->ohd) ? $lastArr->ohd : '' }}</div>
            </div>
            <div class="form-group mb-2 d-flex">
                <label class=" h-20px text-start ps-2 w-75px">DPR</label>
                <div class="greysmallFeild  w-45px me-3 border-0 ps-2">
                    {{ isset($lastArr->dpr) ? $lastArr->dpr : '' }}</div>
            </div>
        </div>
    </div>
</div>
