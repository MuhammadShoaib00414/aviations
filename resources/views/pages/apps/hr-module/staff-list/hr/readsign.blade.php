@extends('layouts.admin')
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


@section('page-title pb-3')
    {{ __('Edit Staff') }}
@endsection

@section('breadcrumb pb-5')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ url('employee') }}">{{ __('Staff') }}</a></li>
    <li class="breadcrumb-item">{{ __('Edit Staff') }}</li>
@endsection

@section('content')
    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
            <div class="row card">
                @include('user.profile.employee-header')
                <div class="col-xl-12">

                    <div id="my_leave_information">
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
                                                                <button type="button " class="editBtn rounded-start btn btn-warning btn-sm btn btn-warning btn-sm">View</button>
                                                                <button type="button" class="blueBtn rounded-end btn btn-primary btn-sm btn btn btn-primary btn-sm">Download</button>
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
                                                                <input class="form-check-input h-20px w-20px rounded-start rounded-end"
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
                                                                <input class="form-check-input h-20px w-20px rounded-start rounded-end"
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
                                                        <td>3</td>
                                                        <td class="text-nowrap text-start"><a href="">GOSA24-001 - TUI Airline -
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
                                                                <input class="form-check-input h-20px w-20px rounded-start rounded-end"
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
                                                        <td>4</td>
                                                        <td class="text-nowrap text-start"><a href="">Pegasus Lucky Passengers</a>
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
                                                                <input class="form-check-input h-20px w-20px rounded-start rounded-end"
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
                                                                <input class="form-check-input h-20px w-20px rounded-start rounded-end"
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
                                                                <input class="form-check-input h-20px w-20px rounded-start rounded-end"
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
                                                </tbody>

                                            </table>

                                        </div>


                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Add more sections as needed -->
                </div>
                {{-- <div class="col-xl-12">
                    <div id="useradd-Readnsign">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">{{ __('Personal Information') }}</h5>
                                <small> {{ __('Details about your personal information') }}</small>
                            </div>
                            General Info
                        </div>
                    </div>
                </div> --}}
            </div>
@endsection

@push('script-page')
    <script type="text/javascript">
        function getDesignation(did) {

            $.ajax({
                url: '{{ route('employee.json') }}',
                type: 'POST',
                data: {
                    "department_id": did,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {
                    $('.designation_id').empty();
                    // var emp_selct = ` <select class="form-control  designation_id" name="designation_id" id="choices-multiple"
                //                         placeholder="Select Designation" >
                //                         </select>`;
                    var emp_selct = `<select class="form-control designation_id" name="designation_id"
                                                 placeholder="Select Designation" required>
                                            </select>`;
                    $('.designation_div').html(emp_selct);
                    $('.designation_id').append('<option value="">{{ __('Select Designation') }}</option>');
                    $.each(data, function(key, value) {
                        var select = '';
                        if (key == '{{ $employee->designation_id }}') {
                            select = 'selected';
                        }

                        $('.designation_id').append('<option value="' + key + '"  ' + select + '>' +
                            value + '</option>');
                    });
                    new Choices('#choices-multiple', {
                        removeItemButton: true,
                    });
                }
            });
        }

        function getdepartment(bid) {

            $.ajax({
                url: '{{ route('employee.getdepartment') }}',
                type: 'POST',
                data: {
                    "branch_id": bid,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {
                    $('#department_id').empty();
                    // var emp_selct = ` <select class="form-control department_id" name="department_id" id="choices-multiple"
                //                         placeholder="Select Department" >
                //                         </select>`;
                    var emp_selct = `<select class="form-control select department_id" name="department_id"
                                            id="department_id" placeholder="Select Department" required>
                                        </select>`;
                    $('.department_div').html(emp_selct);
                    $('.department_id').append('<option value="">{{ __('Select Department') }}</option>');
                    $.each(data, function(key, value) {
                        var select = '';
                        if (key == '{{ $employee->department_id }}') {
                            select = 'selected';
                        }

                        $('.department_id').append('<option value="' + key + '"  ' + select + '>' +
                            value + '</option>');
                    });
                    new Choices('#choices-multiple', {
                        removeItemButton: true,
                    });
                }
            });
        }

        $(document).ready(function() {
            var d_id = $('#department_id').val();
            var designation_id = '{{ $employee->designation_id }}';
            getDesignation(d_id);
        });

        $(document).on('change', 'select[name=department_id]', function() {
            var department_id = $(this).val();
            getDesignation(department_id);
        });

        $(document).ready(function() {
            var b_id = $('#branch_id').val();
            var department_id = '{{ $employee->department_id }}';
            getdepartment(b_id);
        });

        $(document).on('change', 'select[name=branch_id]', function() {
            var branch_id = $(this).val();
            getdepartment(branch_id);
        });
    </script>
@endpush
