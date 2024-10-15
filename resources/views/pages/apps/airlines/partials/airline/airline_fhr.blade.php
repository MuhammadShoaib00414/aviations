<style>
    label {
        display: inline-block;
        max-width: 100%;
        margin-bottom: 5px;
        margin-top: 0.15rem;
        font-weight: 500;
    }

    .input:focus~label,
    input:valid~label,
    select:valid~label,
    textarea:valid~label {
        display: inline-block !important;
        max-width: 100% !important;
        font-weight: 500 !important;
        color: black;
        transform: translateY(0%) scale(0.8);
    }

    .mt-1-3 {
        margin-top: 0.35rem
    }

    .card {
        --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
    }
</style>
<div class="add-button px-1 col-12 col-lg-12 text-center text-md-start desk">
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px">Airport</label>

                    <select class="input rounded h-25px" name="airport_id">
                        @forelse($airport1 as $airport)
                            <option value="{{ $airport->id }}">
                                {{ $airport->icao_code }}  | {{ $airport->iata_code }}
                        </option> @empty
                            <option value="" disabled>No airports available</option>
                        @endforelse
                    </select>
                </div>
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <input class="datepicker  input  rounded h-25px ms-2  ">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4  ">

                </div>
                <div class="col mx-4 mt-4  ">

                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="row">
                <div class="col-lg-6 col-sm-6 ps-lg-8">
                    <a href="{{ url('/fhr_setting') }}"
                        class=" submitButton submitButton-green w-90px pt-4 me-0 ps-3">FHR Setting</a>
                </div>
                <div class="col-lg-6 col-sm-6 ">
                    <div class="row w-100 justify-content-end">
                        <div class="col-lg-2 col-sm-6 mt-1 px-1 me-4">
                            <button type="submit" class="submitButton mx-0 submitButton-orange">
                                Reset
                            </button>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-1 px-1">
                            <button type="submit" class="submitButton mx-0">
                                Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">

    </div>
</div>
<div class="row mt-2">
    <div class="col searchCol ps-14">
        <div class="d-flex align-items-center position-relative">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch" name="datatables-search"
                class="input rounded py-2 w-250px ps-15" placeholder="Search" fdprocessedid="1ijwd">
        </div>
    </div>
    <div class="col-sm-5 mt-1 pe-10">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm  me-5" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end" fdprocessedid="5ytvr9">
                <i class="ki-duotone ki-exit-down fs-2">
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
                <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end" fdprocessedid="6e9sr">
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

<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle">
        <thead class="text-center">
            <tr class="align-middle">

                <th rowspan="2" class="text-nowrap px-5">Date</th>
                <th rowspan="2" class="text-nowrap px-5">Station</th>
                <th rowspan="2" class="text-nowrap px-5">DEP FLT NO.</th>


                <th rowspan="2" class="text-nowrap px-5">To</th>
                <th rowspan="2" class="text-nowrap px-5">STD</th>
                <th rowspan="2" class="text-nowrap px-5">ARR FLT NO.</th>
                <th rowspan="2" class="text-nowrap px-5">From</th>
                <th rowspan="2" class="text-nowrap px-5">STA</th>
                <th rowspan="2" class="text-nowrap px-5">A/C Reg</th>
                <th rowspan="2" class="text-nowrap px-5">A/C Type</th>
                <th rowspan="2" class="text-nowrap px-5">ATA</th>
                <th rowspan="2" class="text-nowrap px-5">ATD</th>
                <th colspan="2" class="text-nowrap px-5">DL Code</th>
                <th colspan="6" class="text-nowrap px-5">PAX</th>
                <th rowspan="2" class="text-nowrap px-5">FHR</th>
            <tr>
                <th class="px-5">Code</th>
                <th class="px-5">Time</th>
                <th class="px-5">IN </th>
                <th class="px-5">INF</th>
                <th class="px-5">TRA</th>
                <th class="px-5">INF </th>
                <th class="px-5"> OUT</th>
                <th class="px-5">INF</th>
            </tr>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>

                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>

                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>


                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <a href="{{ url('/FHR-Report') }}">
                        FHR
                    </a>
                </td>

            </tr>

        </tbody>
    </table>
</div>
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>

    <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
    <script>
        jQuery(document).ready(function() {
            // 'use strict';

            jQuery('#from_date, #to_date').datetimepicker({
                format: 'Y-m-d',
                timepicker: true
            });
        });
    </script>
@endpush
