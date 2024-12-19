{{-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light" id="exampleModalLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        {{ __('Create New Asset') }}
                    </h5>
                    <button type="button" class="w-30px rounded-circle deleteBtn mt-1" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>


                {{ Form::open(['url' => 'hr/account-assets', 'method' => 'post']) }}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="form-group">
                                {{ Form::label('employee', __('Employee Name'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::select('employee_id[]', $employeeassets, null, ['class' => 'input rounded h-25px selected', 'required' => 'required']) }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="form-group">
                                {{ Form::label('name', __('Name'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::text('name', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Asset Name')]) }}
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="form-group">
                                {{ Form::label('Attach Document', __('Attach Document'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    <input type="file" class="input rounded h-25px"/>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('vendor', __('Vendor'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::text('vendor', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Asset vendor')]) }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('purchase_date', __('Assigned Date'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::text('purchase_date', null, ['class' => 'input rounded h-25px d_week current_date datepicker', 'autocomplete' => 'off']) }}
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('supported_date', __('Support Until'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::text('supported_date', null, ['class' => 'input rounded h-25px d_week current_date datepicker', 'autocomplete' => 'off']) }}
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('asset_id', __('Asset ID'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::text('asset_id', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Asset ID')]) }}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('category', __('Category'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::text('category', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Category Name')]) }}
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('location', __('Location'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::text('location', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter location')]) }}
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('Warranty', __('warranty'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::text('warranty', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Warranty')]) }}
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('Purchase value', __('Purchase value'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::Number('Purchase value', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Purchase value')]) }}
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 mt-4">
                            <div class="form-group">
                                {{ Form::label('Current book value', __('Current book value'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::Number('Current book value', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Current book value')]) }}
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 mt-4">
                            <div class="form-group">
                                {{ Form::label('description', __('Description'), ['class' => 'form-label mb-0']) }}
                                <div class="form-icon-user">
                                    {{ Form::textarea('description', null, ['class' => 'input rounded', 'rows' => '3', 'placeholder' => __('Enter Description')]) }}
                                </div>

                            </div>
                        </div>


                    </div>
                </div>
                <div class="modal-footer pt-2">
                    <input type="button" value="Cancel" class="btn btn-light" data-bs-dismiss="modal">
                    <input type="submit" value="{{ __('Create') }}" class="submitButton submitButton-green">
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div> --}}
    <div class="card-body pt-2">
        {{-- <div class="row">
            <div class="col">
                <div class="h-100">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium  mt-4" data-bs-toggle="modal"
                        data-bs-target="#exampleModal">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span> Add Asset
                    </button>
                </div>

            </div>
            <div class="col-sm-5 mt-1 ">
                <div class="d-flex justify-content-end exportBtns pe-9">
                    <button type="button" class="btn btn-primary btn-sm mb-0  me-3" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end" fdprocessedid="9raz7">
                        <i class="ki-duotone ki-exit-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                                 Export
                    </button>
                    <div id="kt_datatable_export_menu"
                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                        data-kt-menu="true">
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                        </div>
                    </div>
                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                    <div data-kt-docs-table-toolbar="base">
                        <button type="button" class="btn btn-primary btn-sm mb-0" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end" fdprocessedid="47k6a">
                            <i class="ki-duotone ki-filter fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Filters
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                            id="kt-toolbar-filter">
                            <div class="px-7 py-5">
                                <div class="fs-4 text-dark fw-bold">Filter Options</div>
                            </div>
                            <div class="separator border-gray-200"></div>
                            <div class="px-7 py-5">
                                <section class="mb-10">
                                    <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                        <select class="form-select form-select-sm form-select-solid"
                                            name="filter_status" id="filter_status">

                                            <option selected="" value="Y">Online</option>
                                            <option value="N">Offline</option>&gt;
                                        </select>
                                    </div>
                                </section>

                                <div class="d-flex justify-content-end">
                                    <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                    <button class="btn-filter-apply btn btn-sm btn-primary"
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="table-responsive">
                    <table class="table tableStandard mt-2" id="pc-dt-simple6">
                        <thead>
                            <tr>
                                <th class="px-4 py-1"> {{ __('Name') }}</th>
                                <th class="px-4 py-1"> {{ __('Assigned Date') }}</th>
                                <th class="px-4 py-1"> {{ __('Support Until') }}</th>
                                <th class="px-4 py-1"> {{ __('Asset ID') }}</th>
                                <th class="px-4 py-1"> {{ __('Amount') }}</th>
                                <th class="px-4 py-1"> {{ __('Description') }}</th>
                                @if (Gate::check('Edit Assets') || Gate::check('Delete Assets'))
                                    <th class="px-4 py-1" width="200px">{{ __('Action') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($assets as $asset)
                                <tr>
                                    <td>{{ $asset->name }}</td>
                                    <td>{{ \Auth::user()->dateFormat($asset->purchase_date) }}
                                    </td>
                                    <td>
                                        {{ \Auth::user()->dateFormat($asset->supported_date) }}</td>
                                    <td>{{ $asset->asset_id }}</td>
                                    <td>{{ \Auth::user()->priceFormat($asset->amount) }}</td>
                                    <td>{{ $asset->description }}</td>
                                    <td class="Action">
                                        <span class="d-flex">
                                            <div class="btn-group btn-group-sx p-0">
                                                @can('Edit Assets')
                                                    <a href="#" data-size="lg"
                                                        class="editBtn text-white rounded-start ps-2 pe-1"
                                                        data-url="{{ route('hr.account-assets.edit', $asset->id) }}"
                                                        data-ajax-popup="true" data-size="md" data-bs-toggle="tooltip"
                                                        title="" data-title="{{ __('Edit Assets') }}"
                                                        data-bs-original-title="{{ __('Edit') }}"
                                                        style="padding-bottom: 0.15rem">
                                                        Edit </a>
                                                @endcan

                                                @can('Delete Assets')
                                                    {{ Form::open(['method' => 'DELETE', 'route' => ['hr.account-assets.destroy', $asset->id], 'id' => 'delete-form-' . $asset->id]) }}
                                                    <a href="#"
                                                        class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2 pb-1"
                                                        data-bs-toggle="tooltip" title="{{ __('Delete') }}"
                                                        onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this asset?')) document.getElementById('delete-form-{{ $asset->id }}').submit();">
                                                        Delete </a>
                                                    {{ Form::close() }}
                                                @endcan
                                            </div>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div> --}}
        <div class="data-table table-responsive">
            <table class="table dataTable no-footer mt-4 tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset ID</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Type</th>
                        <th class="text-center align-middle text-nowrap px-5">Asset Name</th>
                        <th class="text-center align-middle text-nowrap px-5">Warranty Expiry Date</th>
                        <th class="text-center align-middle text-nowrap px-5">Purchase Cost/Value</th>
                        <th class="text-center align-middle text-nowrap px-5">Condition </th>
                        <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                        <th class="text-center align-middle text-nowrap px-5">Assignment Date</th>
                        <th class="text-center align-middle text-nowrap px-5">Review Date </th>
                        <th class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="">1</td>
                        <td class="">A12345</td>
                        <td class="">Laptop</td>
                        <td class="">Dell Intel Core i7</td>
                        <td class="">2024-01-15</td>
                        <td class="">$1,200</td>
                        <td class="">New</td>
                        <td class="">Olevia Ostiologorm</td>
                        <td class="">2024-11-15</td>
                        <td class="">2025-06-30</td>
                        <td class="">office work</td>
                    </tr>
                    <tr>
                        <td class="">2</td>
                        <td class="">P45678</td>
                        <td class="">Smartphone</td>
                        <td class="">iPhone 15 Pro</td>
                        <td class="">2024-10-01</td>
                        <td class="">$1,300</td>
                        <td class="">New</td>
                        <td class="">Linana Dispaci</td>
                        <td class="">2024-12-11</td>
                        <td class="">2025-09-27</td>
                        <td class="">Personal Use</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
