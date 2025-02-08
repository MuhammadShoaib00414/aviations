<x-default-layout>
    @section('title')
        Setting
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Setting</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#DashboardTab" data-bs-toggle="tab"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                tabindex="-1">Dashboard
                <span class="underline"></span>
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="DashboardTab" role="tabpanel">
            <div class="add-button  col-11  col-lg-2  text-md-start">
                <a href="{{url('/create-setting')}}">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Setup
                    </button>
                </a>
            </div>
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard" id="dashboardTable">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Role</th>
                            <th class="text-center align-middle text-nowrap px-5">Template</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="w-75">Super Admin</td>
                            <td class="text-center">
                                New Template
                            </td>
                                    <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="w-75">HR</td>
                            <td class="text-center">
                                New Template
                            </td>
                                    <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">3</td>
                            <td class="w-75">roaster</td>
                            <td class="text-center">
                                New Template
                            </td>
                                    <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">4</td>
                            <td class="w-75">user</td>
                            <td class="text-center">
                                New Template
                            </td>
                                    <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">5</td>
                            <td class="w-75">Station Manager</td>
                            <td class="text-center">
                                New Template
                            </td>
                                    <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">6</td>
                            <td class="w-75">Supervisor</td>
                            <td class="text-center">
                                New Template
                            </td>
                                    <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">7</td>
                            <td class="w-75">Master Admin</td>
                            <td class="text-center">
                                New Template
                            </td>
                                    <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-default-layout>
