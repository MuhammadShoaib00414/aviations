<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-staff.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Bootstrap CSS -->
    {{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> --}}
    <!-- intl-tel-input CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">


    <!-- Include intl-tel-input JS and utils.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>
    @php
        // $profile = asset(Storage::url('uploads/avatar/'));
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    @push('script-page')
        <script>
            var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                target: '#useradd-sidenav',
                offset: 300
            })
        </script>
    @endpush
    <style>

    </style>
    @section('title')
        Edit Staff
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Create Staff</a></li>
            </ul>
        </div>
    </div>



    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
    <?php

    ?>
    <div class="row">
        <div class="col-xl-12">
            {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
            @csrf
            @include('pages.apps.hr-module.staff-list.profile.employee-header')

            <div class="card-body">
                <div class="row">
                    <div class="col-xl-12">

                        <div class="card-header card-body table-border-style">

                            {{-- <h5></h5> --}}
                            <div class="table-responsive ">
                                <table class="table tableStandard" id="pc-dt-simple">
                                    <thead class="">
                                        <tr>

                                            <th class="px-4 py-1">{{ __('No') }}</th>
                                            <th class="px-4 py-1">{{ __('Name') }}</th>
                                            <th class="px-4 py-1">{{ __('Airline') }}</th>
                                            <th class="px-4 py-1">{{ __('Created') }}</th>
                                            <th class="px-4 py-1" nowrap="nowrap">{{ __('Last Viewed') }}</th>
                                            <th class="px-4 py-1">{{ __('Actions') }}</th>
                                            <th class="px-4 py-1" nowrap="nowrap">{{ __('Viewed & Signed') }}</th>
                                            <th class="px-4 py-1"></th>

                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td class="text-nowrap text-start"><a href="">ITA Aieways - HBAG
                                                    Procedure</a></td>
                                            <td></td>
                                            <td class="text-nowrap">2024-02-08 15:48</td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td>
                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button "
                                                        class="editBtn rounded-start btn btn-warning btn-sm btn btn-warning btn-sm">View</button>
                                                    <button type="button"
                                                        class="blueBtn rounded-end btn btn-primary btn-sm btn btn btn-primary btn-sm">Download</button>
                                                </div>
                                            </td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td class="text-start">
                                                <div class="text-danger text-nowrap">
                                                    Please view or download the document and then sign it.
                                                </div>
                                                <div class="input-group my-2 d-flex">
                                                    <input
                                                        class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                        type="checkbox">
                                                    <span class="ms-2 w-250px">Check here to indicate that you have read
                                                        and signed
                                                        the
                                                        document</span>
                                                </div>

                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start rounded">Confirm</button>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td class="text-nowrap text-start"><a href="">Gate Reports</a></td>
                                            <td></td>
                                            <td class="text-nowrap">2024-02-08 15:48</td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td>
                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded-start ">View</button>
                                                    <button type="button" class="blueBtn rounded-end">Download</button>
                                                </div>
                                            </td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td class="text-start">
                                                <div class="text-danger text-nowrap">
                                                    Please view or download the document and then sign it.
                                                </div>

                                                <div class="input-group my-2 d-flex">
                                                    <input
                                                        class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                        type="checkbox">
                                                    <span class="ms-2 w-250px">Check here to indicate that you have
                                                        read
                                                        and signed
                                                        the
                                                        document</span>
                                                </div>

                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start rounded">Confirm</button>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td class="text-nowrap text-start"><a href="">GOSA24-001 - TUI
                                                    Airline -
                                                    Ground Operations Safety Bulletin January 2024</a></td>
                                            <td></td>
                                            <td class="text-nowrap">2024-02-08 15:48</td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td>
                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="editBtn rounded-start ">View</button>
                                                    <button type="button"
                                                        class="blueBtn rounded-end">Download</button>
                                                </div>
                                            </td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td class="text-start">
                                                <div class="text-danger text-nowrap">
                                                    Please view or download the document and then sign it.
                                                </div>

                                                <div class="input-group my-2 d-flex">
                                                    <input
                                                        class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                        type="checkbox">
                                                    <span class="ms-2 w-250px">Check here to indicate that you have
                                                        read
                                                        and signed
                                                        the
                                                        document</span>
                                                </div>

                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start rounded">Confirm</button>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td class="text-nowrap text-start"><a href="">Pegasus Lucky
                                                    Passengers</a>
                                            </td>
                                            <td></td>
                                            <td class="text-nowrap">2024-02-08 15:48</td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td>
                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="editBtn rounded-start ">View</button>
                                                    <button type="button"
                                                        class="blueBtn rounded-end">Download</button>
                                                </div>
                                            </td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td class="text-start">
                                                <div class="text-danger text-nowrap">
                                                    Please view or download the document and then sign it.
                                                </div>

                                                <div class="input-group my-2 d-flex">
                                                    <input
                                                        class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                        type="checkbox">
                                                    <span class="ms-2 w-250px">Check here to indicate that you have
                                                        read
                                                        and signed
                                                        the
                                                        document</span>
                                                </div>

                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start rounded">Confirm</button>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>5</td>
                                            <td class="text-nowrap text-start"><a href="">ITA Aieways - HBAG
                                                    Procedure</a></td>
                                            <td></td>
                                            <td class="text-nowrap">2024-02-08 15:48</td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td>
                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="editBtn rounded-start ">View</button>
                                                    <button type="button"
                                                        class="blueBtn rounded-end">Download</button>
                                                </div>
                                            </td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td class="text-start">
                                                <div class="text-danger text-nowrap">
                                                    Please view or download the document and then sign it.
                                                </div>

                                                <div class="input-group my-2 d-flex">
                                                    <input
                                                        class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                        type="checkbox">
                                                    <span class="ms-2 w-250px">Check here to indicate that you have
                                                        read
                                                        and signed
                                                        the
                                                        document</span>
                                                </div>

                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start rounded">Confirm</button>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>6</td>
                                            <td class="text-nowrap text-start"><a href="">ITA Aieways - HBAG
                                                    Procedure</a></td>
                                            <td></td>
                                            <td class="text-nowrap">2024-02-08 15:48</td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td>
                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="editBtn rounded-start ">View</button>
                                                    <button type="button"
                                                        class="blueBtn rounded-end">Download</button>
                                                </div>
                                            </td>
                                            <td><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                    </path>
                                                </svg></td>
                                            <td class="text-start">
                                                <div class="text-danger text-nowrap">
                                                    Please view or download the document and then sign it.
                                                </div>

                                                <div class="input-group my-2 d-flex">
                                                    <input
                                                        class="form-check-input h-20px w-20px rounded-start rounded-end"
                                                        type="checkbox">
                                                    <span class="ms-2 w-250px">Check here to indicate that you have
                                                        read
                                                        and signed
                                                        the
                                                        document</span>
                                                </div>

                                                <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start rounded">Confirm</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>

                            </div>


                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

</x-default-layout>
