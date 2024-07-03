
<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle"  id="kt_table_handling_airports">
        {{-- <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle" id="kt_table_handling_airports"> --}}
        <thead class="text-center">
            <tr>
                <th class="text-dark px-5">No</th>
                <th class="text-dark px-5">Picture</th>
                <th class="text-dark px-5" nowrap="nowrap">First Name</th>
                <th nowrap="nowrap" class="text-dark px-5">Last Name</th>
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
                                class="text-white rounded-start ps-2 pe-1"
                                data-bs-original-title="{{ __('Edit') }}">
                                <img id="blah" width="35"
                                    src="{{ isset($employee->user) && !empty($employee->user->avatar) ? asset('uploads/avatar/'.$employee->user->avatar)  : $profile . 'avatar.png' }}" />
                        </span>
                        </a>
                    </td>
                    <td class="text-start text-nowrap">
                        <a href="{{ route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                            class="text-black rounded-start ps-2 pe-1"
                            data-bs-original-title="{{ __('Edit') }}">
                            {{ $employee->first_name }}
                        </a>
                    </td>
                    <td class="text-start text-nowrap">
                        <a href="{{ route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                            class="text-black rounded-start ps-2 pe-1"
                            data-bs-original-title="{{ __('Edit') }}">
                            {{ $employee->last_name }}
                        </a>
                    </td>

                    <td class="text-start text-nowrap">
                        {{ !empty($employee->branch_id) ? $employee->branch->name : '' }}
                    </td>
                    <td class="text-start text-nowrap">
                        @if ($employee->contractor && isset($employee->staffcompany))

                        @else
                            {{ $employee->company }}
                        @endif
                    </td>
                    <td class="text-start text-nowrap">

                    </td>
                    <td class="text-start text-nowrap">
                        Passenger Handling - Passenger Services Agent
                    </td>
                    <td class="text-start text-nowrap px-5">
                        #EMP000000{{ $employee->employee_id }}
                    </td>
                    <td class="text-start text-nowrap">
                        {{ $employee->email }}
                        <br>
                        <div>
                            <a href="{{ route('hr.user.admin.impersonate', $employee->user_id) }}"
                                target="_blank"
                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end ">Login as
                                user</a>

                        </div>


                    </td>
                    <td class="text-start text-nowrap">
                        {{ $employee->company_doj }}
                    </td>
                    <td>
                        {{ $employee->user->max_hours ?? 0 }}

                    </td>
                    <td>
                        {{ $employee->user->min_hours ?? 0 }}
                    </td>
                    <td>
                        {{ $employee->annual_leave ?? 0 }}
                    </td>
                    {{-- <td>
                        {{$employee->unpaid_leave ?? 0}}
                    </td> --}}
                    @if (Gate::check('Edit Employee') || Gate::check('Delete Employee'))
                        <td class="Action">

                            @if ($employee->user->is_active == 1 && $employee->user->is_disable == 1)
                                <span>
                                    <div class="btn-group btn-group-sx p-0" role="group"
                                        aria-label="Basic example">
                                        @can('Edit Employee')
                                        {{$employee->id}}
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

                                            <div class="">
                                                {!! Form::open([
                                                    'method' => 'DELETE',
                                                    'route' => ['hr.staff.destroy', $employee->id],
                                                    'id' => 'delete-form-' . $employee->id,
                                                ]) !!}
                                                <button href="#"
                                                    class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2 "
                                                    data-bs-toggle="tooltip" title=""
                                                    data-bs-original-title="Delete"
                                                    aria-label="Delete">Delete</button>
                                                </form>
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

