<x-default-layout>
    @section('title')
        Department
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Department</a></li>
                <li><a href="#">Organisation</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 col-sm-12 mt-5">
            <div class="border scroll-y h-lg-auto mh-650px p-3">
                <h3>
                    Auto Layout Options
                </h3>
                <div class="detailBox">
                    <h5 class="mt-4">Page Fit Mode</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            None
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Page Width
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Page Height
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Fit to Page
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Print Preview
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Orientation</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Top
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Bottom
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Left
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Right
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Items Vertical Alignment</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Top
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Middle
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Bottom
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">tems Horizontal Alignment</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Auto
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Vertical
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Horizontal
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Leaves Placement</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Auto
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Normal
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Dot
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Line
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- <div class="col-lg-9 col-sm-12 ">
            <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">
                @foreach ($heads as $head)

                    <li class="mt-5">
                        @if ($head->is_head == 1)
                            <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    {{ $head->employees }} | FRA
                                </div>

                                <div class="d-flex">
                                    @if ($head->user)
                                        <img src="{{ asset('uploads/avatar/' . $head->user) }}"
                                            height="35px" class="rounded">
                                    @else
                                        <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                    @endif
                                    <span class="fs-5 text-dark ms-2 mt-2">{{ $head->name }}</span>
                                </div>
                            </div>
                        @endif

                        <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                            @foreach ($head->employees as $employee)
                                <li>
                                    <h4
                                        class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                            {{ $employee->name }} | FRA
                                        </div>
                                        <div class="d-flex">
                                            @if ($employee->user->avatar)
                                                <img src="{{ asset('uploads/avatar/' . $employee->user->avatar) }}"
                                                    height="35px" class="rounded">
                                            @else
                                                <img src="/storage/uploads/avatar/avatar.png" height="35px"
                                                    class="rounded">
                                            @endif
                                            <span
                                                class="fs-7 text-dark ms-2 mt-2">{{ $employee->position->report_to }}</span>
                                        </div>
                                    </h4>
                                </li>
                            @endforeach
                        </ol>
                    </li>
                @endforeach
            </ol>


        </div> --}}
        <div class="col-lg-9 col-sm-12">
            <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">
                @foreach ($heads as $head)
                    <li class="mt-5">
                        @if ($head->is_head == 1)
                            <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    <!-- Displaying the name of the first employee under the head -->
                                    @if ($head->employees->isNotEmpty())
                                        {{ $head->employees->first()->name }} |
                                    @endif
                                    FRA
                                </div>
                                <div class="d-flex">
                                    @if ($head->user)
                                        <img src="{{ asset('uploads/avatar/' . $head->user->avatar) }}" height="35px" class="rounded">
                                    @else
                                        <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                    @endif
                                    <span class="fs-5 text-dark ms-2 mt-2">{{ $head->name }}</span>
                                </div>
                            </div>
                        @endif
                        <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                            @foreach ($head->employees->skip(1) as $employee)
                                <li>
                                    <h4 class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                            {{ $employee->name }} | FRA
                                        </div>
                                        <div class="d-flex">
                                            @if ($employee->user->avatar)
                                                <img src="{{ asset('uploads/avatar/' . $employee->user->avatar) }}" height="35px" class="rounded">
                                            @else
                                                <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                            @endif
                                            <span class="fs-7 text-dark ms-2 mt-2">{{  $employee->position->report_to  }}</span>
                                        </div>
                                    </h4>
                                </li>
                            @endforeach
                        </ol>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- <div class="col-lg-9 col-sm-12 ">
            <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">
                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                            <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                    </ol>
                </li>
                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                            <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                    </ol>
                </li>
                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                            <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                    </ol>
                </li>
                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                            <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>
                        </li>
                    </ol>
                </li>
            </ol>
        </div> --}}
    </div>

</x-default-layout>
