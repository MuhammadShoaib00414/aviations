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

        input.form-check-input.hidden {
            display: none;
        }
    </style>
            <div class="row card">

                <div class="col-xl-12">

                    <div id="my_leave_information">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12">


                                        <div class="table-responsive">
                                            <table class="table" id="pc-dt-simple">
                                                <thead class="text-center navsitck">
                                                    <tr>
                                                        <th class="">No</th>
                                                        <th class="">Preferences</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Airport</td>
                                                        <td class="text-primary text-start">FRA</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Airline</td>
                                                        <td class="text-primary text-start">LOT, BT, PC</td>

                                                    </tr>
                                                </tbody>
                                            </table>

                                            {{-- <div class="modal-footer pr-0">
                                                {{ Form::submit(__('Update Service'), ['class' => 'btn  btn-primary']) }}
                                            </div> --}}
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

        $(document).ready(function() {
            $('.form-check-input').change(function() {
                var isChecked = $(this).prop('checked');
                var airlineId = $(this).data('airline-id');
                var serviceId = $(this).data('service-id');
                var airportId = $(this).data('airport-id');
                var userId = $(this).data('user-id');

                $.ajax({
                    type: 'POST',
                    url: '/store-staff-service',
                    data: {
                        isChecked: isChecked,
                        airline_id: airlineId,
                        service_id: serviceId,
                        airport_id: airportId,
                        staff_id: userId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response);
                        show_toastr('Success', response.message, 'success');
                    },
                    error: function(xhr, status, error) {
                        var errors = JSON.parse(xhr.responseText).errors;
                        var airportErrors = errors && errors.airport_id ? errors.airport_id : [];
                        airportErrors.forEach(function(message) {
                            show_toastr('Error', message, 'error');
                        });
                    }
                });
            });
        });
    </script>
@endpush
<style>
    .dataTable-sorter::before, .dataTable-sorter::after {
    content: "";
    height: 0;
    width: 0;
    position: absolute;
    right: -14px!important;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    opacity: 0.2;
}
</style>
