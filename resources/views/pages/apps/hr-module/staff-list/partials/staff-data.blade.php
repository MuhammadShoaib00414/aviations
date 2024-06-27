
<div class="data-table table-responsive  ">

        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle" id="kt_table_handling_airports">
        <thead>
            <tr>
                <th>{{ __('No') }}</th>
                <th>{{ __('Picture') }}</th>
                <th>{{ __('First Name') }}</th>
                <th>{{ __('Last Name') }}</th>
                <th>{{ __('Station') }}</th>
                <th>{{ __('Company') }}</th>
                <th>{{ __('Department') }}</th>
                <th>{{ __('Position') }}</th>
                <th>{{ __('Staff No') }}</th>
                <th>{{ __('Email') }}</th>
                <th>{{ __('Date Of Joining') }}</th>
                <th>{{ __('Min Hrs') }}</th>
                <th>{{ __('Max Hrs') }}</th>
                <th>{{ __('Annual Leave') }}</th>
                @if (Gate::check('Edit Employee') || Gate::check('Delete Employee'))
                <th>{{ __('Action') }}</th>
                @endif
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
                                    src="{{ isset($employee->user) && !empty($employee->user->avatar) ? $profile . $employee->user->avatar : $profile . 'avatar.png' }}" />
                        </span>
                        </a>
                    </td>
                    <td class="text-start">
                        <a href="{{ route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                            class="text-black rounded-start ps-2 pe-1"
                            data-bs-original-title="{{ __('Edit') }}">
                            {{ $employee->first_name }}
                        </a>
                    </td>
                    <td class="text-start">
                        <a href="{{ route('hr.staff.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                            class="text-black rounded-start ps-2 pe-1"
                            data-bs-original-title="{{ __('Edit') }}">
                            {{ $employee->last_name }}
                        </a>
                    </td>

                    <td class="text-start">
                        {{ !empty($employee->branch_id) ? $employee->branch->name : '' }}
                    </td>
                    <td class="text-start">
                        @if ($employee->contractor && isset($employee->staffcompany))
                            {{ isset($employee->staffcompany) ? $employee->staffcompany->name : '' }}
                        @else
                            {{ $employee->company }}
                        @endif
                    </td>
                    <td class="text-start">
                        {{ !empty($employee->department_id) ? $employee->department->name : '-' }}
                    </td>
                    <td class="text-start">
                        Passenger Handling - Passenger Services Agent
                    </td>
                    <td class="text-start">
                        #EMP000000{{ $employee->employee_id }}
                    </td>
                    <td class="text-start">
                        {{ $employee->email }}
                        <br>
                        <div>
                            <a href="{{ route('hr.user.admin.impersonate', $employee->user_id) }}"
                                target="_blank"
                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end ">Login as
                                user</a>

                        </div>


                    </td>
                    <td class="text-start">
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
                                                <a href="#"
                                                    class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2 pb-1-1"
                                                    data-bs-toggle="tooltip" title=""
                                                    data-bs-original-title="Delete"
                                                    aria-label="Delete">Delete</a>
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

