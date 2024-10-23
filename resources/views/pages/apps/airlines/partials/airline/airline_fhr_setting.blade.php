<x-default-layout>

    @section('title')
        SLA Setting
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">FHR</a></li>
                <li><a href="#">FHR-Settings</a></li>
            </ul>
        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    <div class="card p-5">
        <div class="tabLowerTrc1 rounded p-1">

            <button class="submitButton submitButton-green w-100px" type="button" id="btnsla">Save Changes</button>
        </div>
    </div>
</x-default-layout>
