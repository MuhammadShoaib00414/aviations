<div class="add-search row align-items-center mt-md-1">
    <div class="add-button px-1 col-11 ms-2 col-lg-2 text-md-start">
        <button class="rounded border-0 py-1 px-1 px-lg-4 fw-medium mt-md-1 mt-2"
            data-toggle="modal" data-target="#addnewdelaymodal">
            <span class="rounded me-1 text-white py-0 px-1"
                style="padding: 0px 4px 2px 4px !important;    background: #00a100;">+</span>
            Add New Delay
        </button>
    </div>
    <div class="col ms-4">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="form-control form-control-solid w-250px ps-15" placeholder="Search "/>
        </div>
    </div>
    <div class="col-sm-3 mt-1 ">
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                <i class="ki-solid ki-exit-down fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export Report
            </button>
            <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
            <div  data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                    <i class="ki-solid ki-filter fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Filters
                </button>
                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                    <div class="px-7 py-5">
                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <div class="px-7 py-5">
                        <section class="mb-10">
                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">
                                    <option selected value="Y">Online</option>
                                    <option value="N">Offline</option>>
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<div class="delete-data fw-medium fs-5 mt-3 align-items-center dc-mob" style="
    /* display: inline-grid; */
    /* overflow-x: scroll; */
    "><div class="col-sm-6" style="
        display: inline-flex;
    ">
    <input style="width: 1rem !important;/* margin-left: 14px; *//* display: grid; */height: 1rem !important;border: 4px solid black !important;margin-top: 22px;" class="form-check-input border border-1 border-black" type="radio" name="radioNoLabel" id="radioNoLabel1" value="" aria-label="...">
    <p style="padding-top: 18px;padding-left: 4px;">Select All</p>
    <button class="material-icons ms-4 text-danger fs-3 rounded border-1" style="border: none;background: white;padding-top: 6px;margin-left: 0 !important;">
        <svg xmlns="http://www.w3.org/2000/svg"  width="18" height="18" fill="red" viewBox="0 0 24 24" stroke-width="1.5" stroke="white" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
          </svg>

    </button></div>
    <div class="col" style="/* padding-left: 60px; */display: inline-table;">
        <label>Notification Group</label>
        <select type="text" style="width: 70%;border: none;padding: 4px 4px 6px 4px;background: #eeeeff;"></select>
        <button type="button" class="btn btn-primary btn-sm" style="color: white;padding: 5px 10px 5px 10px !important;border-radius:none;">Apply</button>
    </div>
</div>
<div class="delete-data fw-medium fs-5 mt-3 d-flex align-items-center dc-desk">
    <input
        style="width: 1rem !important;margin-left: 14px;height: 1rem !important;border: 4px solid black !important;"
        class="form-check-input border border-1 border-black" type="radio"
        name="radioNoLabel" id="radioNoLabel1" value="" aria-label="...">
    <p style="padding-top: 18px;padding-left: 4px;">Select All</p>
    <button class="material-icons ms-4 text-danger fs-3 rounded border-1"
        style="border: none;background: white;padding-top: 6px;">
        <svg xmlns="http://www.w3.org/2000/svg"  width="18" height="18" fill="red" viewBox="0 0 24 24" stroke-width="1.5" stroke="white" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
          </svg>

    </button>
    <div class="col" style="padding-left: 60px;">
        <label>Notification Group</label>
        <select type="text"
            style="width: 25%;border: none;padding: 4px 4px 6px 4px;background: #eeeeff;"></select>
        <button type="button" class="btn btn-primary btn-sm ms-5"
            style="color: white;padding: 5px 10px 5px 10px !important;border-radius:none;">Apply</button>
    </div>
</div>
<div class="data-table table-responsive align-middle">
    <table class="table table-bordered border-dark mt-4 align-middle" id="kt_table_deley_code">
        <thead class="text-center">
            <tr class="align-middle">
                <th scope="col">Sel</th>
                <th class="align-middle text-center" scope="col">No.</th>
                <th scope="col">Group</th>
                <th scope="col">Group (Local)</th>
                <th scope="col">Airline</th>



                <th scope="col" colspan="2">
                    <table class="table table-borderless text-center"
                        style="margin-bottom: 0 !important;">
                        <tbody>
                            <tr>
                            </tr>
                        </tbody>
                        <thead>
                            <tr>
                                <th colspan="2" style="text-align: center;">
                                    Code
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>

                                <td class="text-start border-top border-top-1 border-end border-end-1 border-black"
                                    style="border-color: #dddddd !important">Numeric Alpha</td>
                            <td class="text-center border-top border-top-1"
                                    style="border-color: #dddddd !important">&nbsp;Alpha
                                </td>

                            </tr>
                        </tbody>
                    </table>
                </th>



                <th scope="col">Email Notification Group</th>
                <th scope="col">Description</th>
                <th scope="col">Description<br> (Local)</th>
                <th scope="col">Explanatiom</th>
                <th scope="col">Explanatiom<br> (Local)</th>

                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- <tr>
                <td><input
                        style="width:1rem !important;height:1rem !important;border: 4px solid red !important;"
                        class="form-check-input border border-1 border-black" type="radio"
                        name="radioNoLabel" id="radioNoLabel1" value="" aria-label="...">
                </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="width: 67%;"></td>

                <td></td>
                <td></td>


                <td></td>
                <td></td>
                <td></td>
                <td></td>



                <td>
                    <div class="btn-group btn-group-sx" role="group"
                    aria-label="Basic example" style="padding: 0px;">
                    <button type="button" class="editBtn"
                        style="width: 148%;">Edit</button>


                    <button type="button" class="deleteBtn">Delete</button>
                </div>
                </td>

            </tr> --}}

        </tbody>
    </table>




</div>

@push('scripts')
    <script>
        $('#delaycode').on('click', function () {

            const TblCruddelecode = new Crud({
                search: {
                    custom: true,
                    selector: $('[name="datatables-search"]')
                },
                data: {
                    filter_status: 'Active',
                },
                enableExport: true,
                reportName: "Export Handling Deley code",
                datatables: "#kt_table_deley_code",
                pageLength: 50,
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 3,
                    rightColumns: 1
                },
                columns: [
                    { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold' },
                    { data: 'delay_id', class: 'w-100px'  },
                    { data: 'position' },
                    // { data: 'icao_code' },
                    // { data: 'city' },
                    // { data: 'country' },
                    // { data: 'timezone' },
                    // { data: 'handling_airports', class: 'text-center' },
                    // { data: 'email_fordwarding', class: 'text-center' },
                    // { data: 'actions', class: 'text-center', searchable: false, sortable: false },
                ],
                routes: {
                    index: "{{route('admin.airport-deleycode.index')}}",
                },
                order: [[1, 'ASC']]
            });
            $(this).attr('id', '');
            $(this).attr('class', 'nav-link active btn btn-active-light btn-active-color-dark fw-bold btn-filter-reset');
            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn           = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');
                if(btn.is('.btn-filter-apply')){
                    TblCruddelecode.data.filter_status   = filter_status.val();
                }
                if(btn.is('.btn-filter-reset')){
                    TblCruddelecode.data.filter_status   = 'Active';
                    filter_status.eq(1).prop('selected', true);
                }
                TblCruddelecode.refreshTable();
            });
        });
    </script>
@endpush
