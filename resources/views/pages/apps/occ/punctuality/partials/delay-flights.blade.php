<div class="row mt-2">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i>
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                   class="input rounded py-2 w-250px ps-4" placeholder="Search">
        </div>
    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns pe-9">
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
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
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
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
                            <button
                                class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="reset">Reset
                            </button>
                            <button class="btn-filter-apply btn btn-sm btn-primary"
                                    data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="data-table table-responsive  ">
    <table class="table  dataTable mt-4 tableStandard">
        <thead>
        <tr>
            <th class="px-4">No</th>
            <th class="px-4">Airline</th>
            <th class="px-4">Date</th>
            <th class="px-4 text-nowrap">Flight Number</th>
            <th class="px-4">Note</th>
            <th class="px-4">From</th>
            <th class="px-4">To</th>
            <th class="px-4">AC</th>
            <th class="px-4 text-nowrap">AC Type</th>
            <th class="px-4">STD</th>
            <th class="px-4">PTD</th>
            <th class="px-4">ETD</th>
            <th class="px-4">ATD</th>
            <th class="px-4">ABN</th>
            <th class="px-4">DL</th>
            <th class="px-4">TIME</th>
            <th class="px-4">DL</th>
            <th class="px-4">TIME</th>
            <th class="px-4">DL</th>
            <th class="px-4">TIME</th>
            <th class="px-4">STA</th>
            <th class="px-4">PTA</th>
            <th class="px-4">ETA</th>
            <th class="px-4">ATA</th>
            <th class="px-4">TDN</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>1</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>2</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>3</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>4</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>5</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>6</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>7</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>8</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>9</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>10</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>11</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>

        <tr>
            <td>12</td>
            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
            <td class="text-nowrap">01-Sep-23</td>
            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
            <td></td>
            <td>DUS</td>
            <td>DUB</td>
            <td class="text-nowrap">IE-DEP</td>
            <td>A320</td>
            <td class="text-nowrap">01-Sep-23 08:25</td>
            <td>08:25</td>
            <td>---</td>
            <td>08:39</td>
            <td>08:46</td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
            </td>
            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
            <td></td>
            <td></td>
            <td class="text-nowrap">01-Sep-23 10:20</td>
            <td>10:20</td>
            <td>10:15</td>
            <td>10:15</td>
            <td>10:22</td>
        </tr>
        </tbody>
    </table>
</div>
