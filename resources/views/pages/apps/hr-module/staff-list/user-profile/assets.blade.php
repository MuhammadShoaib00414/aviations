<div class="card-body pt-2">
    <div class="row">
        <div class="col">
            <div class="h-100">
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
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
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
                          
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assets as $asset)
                            <tr>
                                <td>{{ $asset->name }}</td>
                                <td>{{ \Auth::user()->dateFormat($asset->purchase_date) }}
                                </td>
                                <td>
                                    {{ \Auth::user()->dateFormat($asset->supported_date) }}
                                </td>
                                <td>{{ $asset->asset_id }}</td>
                                <td>{{ \Auth::user()->priceFormat($asset->amount) }}</td>
                                <td>{{ $asset->description }}</td>
                                <td class="Action">
                                    <span class="d-flex">
                                        <!-- <div class="btn-group btn-group-sx p-0">
                                                @can('Edit Assets')
                                                    <a href="#" data-size="lg" class="editBtn text-white rounded-start ps-2 pe-1"
                                                        data-url="{{ route('hr.account-assets.edit', $asset->id) }}"
                                                        data-ajax-popup="true" data-size="md" data-bs-toggle="tooltip" title=""
                                                        data-title="{{ __('Edit Assets') }}"
                                                        data-bs-original-title="{{ __('Edit') }}" style="padding-bottom: 0.15rem">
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
                                            </div> -->
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>