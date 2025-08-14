<x-default-layout>
    @section('title')
        Roster Setting
    @endsection
    @include('pages.apps.inner-navbar')

    <div class="row">
        <div class="col-lg-3 col-sm-6 mt-6">
            <label class="fs-7 mb-0 ms-2" for="">Allowed SLA Gap</label>
            <input name="" id="" class="input rounded h-25px">
        </div>
        <div class="col-lg-3 col-sm-6 mt-6">
            <label class="fs-7 mb-0 ms-2" for="">Total Duty Hours</label>
            <input name="" id="" class="input rounded h-25px">
        </div>
        <div class="col-lg-3 col-sm-6 mt-6">
            <label class="fs-7 mb-0 ms-2" for="">Overlapping Minutes</label>
            <input name="" id="" class="input rounded h-25px">
        </div>
        <div class="col-lg-3 col-sm-6 mt-6">
            <label class="fs-7 mb-0 ms-2" for="">Extra Terminal Time</label>
            <input name="" id="" class="input rounded h-25px">
        </div>
        <div class="col-lg-3 col-sm-6 mt-6">
            <label class="fs-7 mb-0 ms-2" for="">Break Time</label>
            <input name="" id="" class="input rounded h-25px">
        </div>
        <div class="col-lg-3 col-sm-6 mt-6">
            <label class="fs-7 mb-0 ms-2" for="">Allowed Overlapping</label>
            <div class="d-flex" style="gap:15px;">
                <div class="d-flex">
                    <input class="h-25px" id="" name="contractor" type="radio" value="yes">
                    <label for="" class="form-check-label bg-transparent mt-2 ms-1 fs-5">Yes</label>
                </div>
                <div class="d-flex">
                    <input class="h-25px" id="" name="contractor" type="radio" value="no">
                    <label for="" class="form-check-label bg-transparent mt-2 ms-1 fs-5">No</label>
                </div>
            </div>
        </div>
        <div class="col mt-6">
            <div class="float-end">
                <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </div>
</x-default-layout>
