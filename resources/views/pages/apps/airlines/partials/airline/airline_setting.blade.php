<x-default-layout>

    @section('title')
        Airline Setting
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Airline Details</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    <div class="card p-5">
        <div class="row">
            <div class="col-12">
                <textarea rows="5" class="input rounded"></textarea>
            </div>
            <div class="col-1">
                <button class="submitButton">
                    save
                </button>
            </div>
        </div>
    </div>
</x-default-layout>
