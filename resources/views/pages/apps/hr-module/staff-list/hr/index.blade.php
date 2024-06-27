<x-default-layout>
    @php
        // $profile = asset(Storage::url('uploads/avatar/'));
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp

    @section('page-title')
        {{ __('Staff List') }}
    @endsection
    @section('breadcrumb')
        <div class=" d-flex align-items-start mt-2">
            <div aria-label="Breadcrumb" class="steps rounded">
                <ul class="d-flex mb-0 list-style-none ps-0">
                    <li><a href="{{ url('dashboard') }}">Home</a></li>
                    <li><a href="#" aria-current="page">HR</a></li>
                    <li><a href="#">Staff List</a></li>
                </ul>
            </div>
        </div>
    @endsection




    @section('content')
        <div class="row pt-3">
            <div class="col mb-3">
                @can('Create Employee')
                    <a class="rounded border-0 py-2 px-3 fw-semibold text-dark bg-body-secondary"
                        href="{{ url('staff.create') }}" data-bs-original-title="{{ __('Create') }}">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add New Staff
                    </a>
                @endcan
            </div>
            <div class="col">
                <div class="d-flex justify-content-end">
                    <a href="{{ url('staff.export') }}" data-bs-toggle="tooltip" data-bs-placement="top"
                        data-bs-original-title="{{ __('Export') }}" class="btn btn-sm btn-primary">
                        <i class="ti ti-file-export"></i> Export Report
                    </a>
                    <a href="#" data-url="{{ url('staff.file.import') }}" data-ajax-popup="true"
                        data-title="{{ __('Import  Staff CSV File') }}" data-bs-toggle="tooltip" title=""
                        class="btn btn-sm btn-primary ms-1" data-bs-original-title="{{ __('Import') }}">
                        <i class="ti ti-file"></i> Import Report
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header card-body table-border-style">
                        {{-- <h5></h5> --}}

                        <div class="table-responsive">
                            <table class="table tableStandard" id="pc-dt-simple">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-1">{{ __('No') }}</th>
                                        <th class="px-4 py-1">{{ __('Picture') }}</th>
                                        <th class="px-4 py-1">{{ __('First Name') }}</th>
                                        <th class="px-4 py-1">{{ __('Last Name') }}</th>
                                        <th class="px-4 py-1">{{ __('Station') }}</th>
                                        <th class="px-4 py-1">{{ __('Company') }}</th>
                                        <th class="px-4 py-1">{{ __('Department') }}</th>
                                        <th class="px-4 py-1">{{ __('Position') }}</th>
                                        <th class="px-4 py-1">{{ __('Staff No') }}</th>
                                        <th class="px-4 py-1">{{ __('Email') }}</th>
                                        <th class="px-4 py-1">{{ __('Date Of Joining') }}</th>
                                        <th class="px-4 py-1">{{ __('Min Hrs') }}</th>
                                        <th class="px-4 py-1">{{ __('Max Hrs') }}</th>
                                        <th class="px-4 py-1">{{ __('Annual Leave') }}</th>
                                        @if (Gate::check('Edit Employee') || Gate::check('Delete Employee'))
                                            <th class="px-4 py-1">{{ __('Action') }}</th>
                                        @endif
                                    </tr>
                                </thead>
                            </table>
                        </div>


                </div>
            </div>
        </div>

    </div>
</x-default-layout>
@section('scripts')
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#pc-dt-simple').DataTable({
            processing: true,
            serverSide: true,

            ajax: "{{ route('admin.staff.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'avatar', name: 'avatar', orderable: false, searchable: false },
                { data: 'first_name', name: 'first_name' },
                { data: 'last_name', name: 'last_name' },
                { data: 'branch', name: 'branch' },
                { data: 'company', name: 'company' },
                { data: 'department', name: 'department' },
                { data: 'position', name: 'position' },
                { data: 'staff_no', name: 'staff_no' },
                { data: 'email', name: 'email' },
                { data: 'date_of_joining', name: 'date_of_joining' },
                { data: 'min_hrs', name: 'min_hrs' },
                { data: 'max_hrs', name: 'max_hrs' },
                { data: 'annual_leave', name: 'annual_leave' },
                @if (Gate::check('Edit Employee') || Gate::check('Delete Employee'))
                { data: 'action', name: 'action', orderable: false, searchable: false },
                @endif
            ]
        });
    });
</script>
@endsection
