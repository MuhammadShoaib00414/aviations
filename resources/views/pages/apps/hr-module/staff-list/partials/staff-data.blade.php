<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle staffListTable"
           id="employeeTable">
        {{-- <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle" id="kt_table_handling_airports"> --}}
        <thead class="text-center">
            <tr>
                <th class="text-dark px-5">No</th>
                <th class="text-dark px-5">Picture</th>
                <th class="text-dark px-5" nowrap="nowrap">First Name</th>
                <th nowrap="nowrap" class="text-dark px-5">Last Name</th>
                <th class="text-dark px-5">Location</th>
                <th class="text-dark px-5">Station</th>
                <th class="text-dark px-5">Company</th>
                <th class="text-dark px-5">Department</th>
                <th class="text-dark px-5">Position</th>
                <th nowrap="nowrap" class="text-dark px-5">Staff No</th>
                <th class="text-dark px-5">Email</th>
                <th class="text-dark px-5">DOJ</th>
                <th nowrap="nowrap" class="text-dark px-5">Min Hrs</th>
                <th nowrap="nowrap" class="text-dark px-5">Max Hrs</th>
                <th nowrap="nowrap" class="text-dark px-5">Annual Leave</th>
                <th class="text-dark px-5">Actions</th>
            </tr>

        </thead>
        <tbody>
            @php
                $no = 1;
            @endphp

            @foreach ($employees as $employee)
                <tr>
                    <td>
                        {{ $no++ }}
                    </td>

                    <td><span class="theme-avtar">
                            <a href="{{ route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                                class="text-white rounded-start ps-2 pe-1" data-bs-original-title="{{ __('Edit') }}">
                                <img id="blah" width="35"
                                    src="{{ isset($employee->user) && !empty($employee->user->avatar) ? asset('uploads/avatar/' . $employee->user->avatar) : $profile . 'avatar.png' }}" />
                        </span>
                        </a>
                    </td>
                    <td class="text-start text-nowrap">
                        <a href="{{ route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                            class="text-black rounded-start ps-2 pe-1" data-bs-original-title="{{ __('Edit') }}">
                            {{ $employee->first_name }}
                        </a>
                    </td>
                    <td class="text-start text-nowrap">
                        <a href="{{ route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                            class="text-black rounded-start ps-2 pe-1" data-bs-original-title="{{ __('Edit') }}">
                            {{ $employee->last_name }}
                        </a>
                    </td>

                    <td class="text-start text-nowrap">

                        {{ $employee ? $employee->branch_id : 'N/A' }}
                    </td>
                    <td class="text-start text-nowrap">

                        @php
                            $airport_name = DB::table('airports')
                                ->where('id', $employee->user?->airport_id)
                                ->first();

                            if ($airport_name) {
                                echo $airport_name->iata_code; // Assuming 'iata_code' is the field you want to display
                            } else {
                                echo 'N/A';
                            }

                        @endphp
                    </td>


                    <td class="text-start text-nowrap">
                        @if ($employee->contractor && isset($employee->staffcompany))
                            @php
                                $company = DB::table('companies')
                                    ->where('id', $employee->company_id)
                                    ->first();
                            @endphp

                            {{ $company ? $company->name : 'N/A' }}
                        @else
                            {{ $employee ? $employee->company : 'N/A' }}
                        @endif
                    </td>

                    <td class="text-start text-nowrap">
                        @php
                            $department = DB::table('departments')
                                ->where('id', $employee->department_id)
                                ->first();
                        @endphp
                        {{ $department ? $department->name : 'N/A' }}
                    </td>
                    <td class="text-start text-nowrap">
                        @php
                            $positions = DB::table('positions')
                                ->where('id', $employee->designation_id)
                                ->first();
                        @endphp
                        {{ $positions ? $positions->name : 'N/A' }}
                    </td>
                    <td class="text-start text-nowrap px-5">
                        #EMP00{{ $employee->id }}
                    </td>
                    <td class="text-start text-nowrap">
                        {{ $employee->user?->email }}
                        <br>
                        <div>
                            <a href="{{ route('hr.user.admin.impersonate', $employee->user_id) }}" target="_blank"
                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end ">Login as
                                user</a>
                        </div>
                    </td>
                    <td class="text-start text-nowrap">
                        {{ $employee->company_doj }}
                    </td>
                    <td>
                        {{ $employee->min_hours ?? 0 }}
                    </td>
                    <td>
                        {{ $employee->max_hours ?? 0 }}

                    </td>

                    <td>
                        {{ $employee->annual_leave ?? 0 }}
                    </td>
                    {{-- <td>
                        {{$employee->unpaid_leave ?? 0}}
                    </td> --}}
                    @if (Gate::check('Edit Employee') || Gate::check('Delete Employee'))
                        <td class="Action">

                            @if ($employee->user?->is_active == 1 && $employee->user?->is_disable == 1)
                                <span>
                                    <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                        @can('Edit Employee')
                                            <a href="{{ route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                                                class="editBtn text-white rounded-start ps-2 pe-1"
                                                data-bs-original-title="{{ __('Edit') }}">Edit
                                            </a>
                                        @endcan

                                        @can('Delete Employee')
                                            {{-- {!! Form::open([
                                                'method' => 'DELETE',
                                                'route' => ['employee.destroy', $employee->id],
                                                'id' => 'delete-form-' . $employee->id,
                                            ]) !!}
                                            <a href="#"
                                                class="deleteBtn text-white rounded-end ps-1 pe-2 pb-1-1"
                                                data-bs-toggle="tooltip" title=""
                                                data-bs-original-title="Delete" aria-label="Delete">Delete</a>
                                            </form> --}}

                                            <div>
                                                {!! Form::open([
                                                    'method' => 'DELETE',
                                                    'route' => ['hr.staff.destroy', $employee->id],
                                                    'id' => 'delete-form-' . $employee->id,
                                                ]) !!}
                                                <button type="button"
                                                    class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2"
                                                    data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                    data-form-id="{{ $employee->id }}" data-bs-original-title="Delete"
                                                    aria-label="Delete">Delete</button>
                                                {!! Form::close() !!}
                                            </div>
                                        @endcan
                                    </div>
                                </span>
                            @else
                                <i class="ti ti-lock"></i>
                            @endif

                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<!-- Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Are you sure?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                This action cannot be undone. Do you want to continue?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const confirmDeleteModal = document.getElementById('confirmDeleteModal');
        const confirmDeleteButton = document.getElementById('confirmDeleteButton');
        let formId;

        confirmDeleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            formId = button.getAttribute('data-form-id');
        });

        confirmDeleteButton.addEventListener('click', function() {
            document.getElementById('delete-form-' + formId).submit();
        });
    });

    document.getElementById('search-input').addEventListener('keyup', function () {
        let input = document.getElementById('search-input').value.toLowerCase();
        let table = document.getElementById('employeeTable');
        let rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {  // Start at 1 to skip the table header
            let cells = rows[i].getElementsByTagName('td');
            let rowContainsSearchTerm = false;

            for (let j = 0; j < cells.length; j++) {
                let cellText = cells[j].textContent.toLowerCase();
                if (cellText.indexOf(input) > -1) {
                    rowContainsSearchTerm = true;
                    break;
                }
            }

            rows[i].style.display = rowContainsSearchTerm ? '' : 'none';
        }
    });

</script>
