<x-default-layout>
    @section('title')
    Organisation
    @endsection
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="/departments" aria-current="page">Settings</a></li>
                <li><a href="{{ url('department-organisation') }}">Organisation</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-5 d-flex mt-4">
            <label class="w-125px">Select Department</label>
            <div class="input-group w-150px">
                <select name="department_id" id="department-select" class="input rounded w-150px">
                    <option value="">Select</option>
                    <option value="all" @if ($id === 'all') selected @endif>All</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @if ($department->id == $id) selected @endif>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>&nbsp;&nbsp;
            <a href="#" id="positions-link">
                <button type="button" class="submitButton mt-0 h-25px">Submit</button>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 col-sm-12 mt-5">
            <div class="border scroll-y h-lg-auto mh-650px p-3" style="display: none;">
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
        <div class="col-lg-12 col-sm-12 ">
            <ol class="level-2-wrapper">
                <li>
                    <div class="level-2  bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2 mx-auto ">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                  <ol class="level-3-wrapper">
                    <li>
                        <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                John Albert | FRA
                            </div>
                            <div class="d-flex ">
                                <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                              <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                            </div>
                        </div>
                      <ol class="level-4-wrapper">
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                      </ol>
                    </li>
                    <li>
                        <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                John Albert | FRA
                            </div>
                            <div class="d-flex ">
                                <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                              <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                            </div>
                        </div>
                      <ol class="level-4-wrapper">
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                      </ol>
                    </li>
                  </ol>
                </li>
                <li>
                    <div class="level-2  bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2 mx-auto ">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                  <ol class="level-3-wrapper">
                    <li>
                        <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                John Albert | FRA
                            </div>
                            <div class="d-flex ">
                                <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                              <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                            </div>
                        </div>
                      <ol class="level-4-wrapper">
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                      </ol>
                    </li>
                    <li>
                        <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                John Albert | FRA
                            </div>
                            <div class="d-flex ">
                                <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                              <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                            </div>
                        </div>
                      <ol class="level-4-wrapper">
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                        <li class="level-4">
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    John Albert | FRA
                                </div>
                                <div class="d-flex ">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                  <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                </div>
                            </div>
                        </li>
                      </ol>
                    </li>
                  </ol>
                </li>
              </ol>
            {{-- <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">

                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2 mx-auto w-25">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper">
                        <li class="level-4">
                            <h4 class="fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                                <div class="d-flex">
                                    <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                    <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                </div>
                            </h4>

                            <!-- Level 5 (Vertical under Level 4) -->
                            <ol class="level-5-wrapper">
                                <li class="level-5">
                                    <div class="fw-normal bg-light bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                            Alex Doe | FRA
                                        </div>
                                        <div class="d-flex">
                                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                            <span class="fs-7 text-dark ms-2 mt-2">Intern</span>
                                        </div>
                                    </div>
                                </li>
                                <li class="level-5">
                                    <div class="fw-normal bg-light bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                            Sarah Smith | FRA
                                        </div>
                                        <div class="d-flex">
                                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                            <span class="fs-7 text-dark ms-2 mt-2">Junior Agent</span>
                                        </div>
                                    </div>
                                </li>
                            </ol>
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
                    <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2 mx-auto w-25">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 mx-auto list-style-none ps-0">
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
            </ol> --}}
        </div>

        <div class="col-lg-9 col-sm-12" style="display:none">
            <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">
                @foreach ($heads as $head)
                    <li class="mt-5">
                        @if ($head->is_head == 1)
                            <div class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2 mx-auto w-25">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    <!-- Displaying the name of the first employee under the head -->
                                    @if ($head->employees->isNotEmpty())
                                        {{ $head->employees->first()->name }} |
                                    @endif
                                    FRA
                                </div>
                                <div class="d-flex">
                                    @if ($head->user)
                                        <img src="{{ asset('uploads/avatar/' . $head->user->avatar) }}" height="35px"
                                            class="rounded">
                                    @else
                                        <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                    @endif
                                    <span class="fs-5 text-dark ms-2 mt-2">{{ $head->name }}</span>
                                </div>
                            </div>
                        @endif

                        <ol class="level-4-wrapper position-relative w-75 mx-auto list-style-none ps-0">
                            @foreach ($others as $head)
                                @foreach ($head->employees->skip(1) as $employee)
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                {{ $employee->name }} | FRA
                                            </div>
                                            <div class="d-flex">
                                                @if ($employee->user->avatar)
                                                    <img src="{{ asset('uploads/avatar/' . $employee->user->avatar) }}" height="35px"
                                                        class="rounded">
                                                @else
                                                    <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                                @endif
                                                <span class="fs-7 text-dark ms-2 mt-2">{{ $employee->position->report_to }}</span>
                                            </div>
                                        </h4>
                                    </li>
                                @endforeach
                            @endforeach
                        </ol>


                    </li>
                @endforeach
            </ol>
        </div>


    </div>

</x-default-layout>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const departmentSelect = document.getElementById('department-select');
        const positionsLink = document.getElementById('positions-link');

        departmentSelect.addEventListener('change', function () {
            const selectedDepartmentId = this.value;
            if (selectedDepartmentId) {
                positionsLink.href = `/organisation-department/${selectedDepartmentId}`;
            } else {
                positionsLink.href = '#';
            }
        });

        // Set the positions link href initially based on the selected department
        const selectedDepartmentId = departmentSelect.value;
        if (selectedDepartmentId) {
            positionsLink.href = `/organisation-department/${selectedDepartmentId}`;
        } else {
            positionsLink.href = '#';
        }
    });
</script>
