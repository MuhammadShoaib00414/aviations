<x-default-layout>
    @section('title')
        Delay Codes
    @endsection
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
  <style>
           
           .select2-results__option {
            font-size: 12px
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            padding-left: 3px !important;
        }
        .ms-options-wrap {
        display: flex;
        justify-content: center
    }
    #tabreports .select2-container--bootstrap5 .select2-selection__clear{
        right: 1rem !important;
    }

    .airline-option span {display: inline-block;}
    .airline-option span.airline-option-iata {width: 20px;}
    .airline-option span.airline-option-icao {width: 27px;}
    .airport-option span {display: inline-block;}
    .airport-option span.airport-option-iata {width: 35px;}
    .airport-option span.airport-option-icao {width: 30px;}
    .select2-container--bootstrap5 .select2-selection--multiple:not(.form-select-sm):not(.form-select-lg) .select2-search__field {
    margin-top: 5px;
}
  </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Delay Codes</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">

                    @can('Delay Codes Create')
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                            data-bs-target="#addnewdelaymodal1" id="addNewDelayButton">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add New Delay
                        </button>
                    @endcan
                </div>
            </div>
        </div>
        <div class="col-sm-5 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
                </button>
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                            clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                            Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                            CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                            PDF</a>
                    </div>
                </div>
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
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
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">
                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset
                                </button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="delete-data fw-medium fs-5 dc-desk row">
        @can('Delay Codes Delete')
            <div class="col-sm-7 d-flex ps-4 align-items-center mt-1">
                <input class=" border border-1 border-black mt-1 me-2 select-all-checkbox h-15px w-15px " type="checkbox"
                    id="selectAllCheckbox" aria-label="Select All">
                <p class="mb-0">Select All</p>
                <button type="button" class="deleteBtn rounded fs-7 py-1 ms-2 h-25px">Delete selected Delay Codes
                </button>
            </div>
        @endcan
        @can('Delay Codes Edit')
            <div class="col-lg-5 col-sm-6">
                <div class="d-flex justify-content-end">
                    <label class="w-150px">Notification Group</label>
                    <select name="email_notification_group" class="w-150px input rounded h-30px ms-lg-2">
                        <option value="" selected>Select</option>
                        @foreach ($emailNotificationGroups as $group)
                            <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="ms-lg-2 btn btn-primary btn-sm apply-selected-btn">Apply</button>
                </div>
            </div>
        @endcan
    </div>

    <div class="data-table table-responsive align-middle">
        <table class="table mt-4 align-middle tableStandard" id="kt_table_deley1">
            <thead class="text-center">
                <tr class="align-middle">
                    <th class="px-5" scope="col">Sel</th>
                    <th class="px-5 align-middle text-center" scope="col">No.</th>
                    <th class="px-5" scope="col">Group</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Group (Local)</th>
                    <th class="px-5" scope="col">Airline</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Code - Numeric Alpha</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Code - Alpha</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Email Notification Group</th>
                    <th class="px-5" scope="col">Description</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Description (Local)</th>
                    <th class="px-5" scope="col">Explanatiom</th>
                    <th class="px-5" scope="col" nowrap="nowrap">Explanatiom (Local)</th>
                    <th class="px-5" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
    <div class="modal fade" id="addnewdelaymodal1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Delay
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">*Code (Numeric)</label>
                            <div class="input-group">
                                <input required="" type="text" id="numericCode" name="numeric_code"
                                    autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Code (Alpha)</label>
                            <div class="input-group">
                                <input required="" id="alphaCode" name="alpha_code" name="numeric_code"
                                    autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Description</label>
                            <div class="input-group">
                                <input required="" id="description" name="description" name="numeric_code"
                                    autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Description (Local)</label>
                            <div class="input-group">
                                <input required="" id="descriptionLocal" name="description_local"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Explanation</label>
                            <div class="input-group">
                                <input required="" type="text" id="explanation" name="explanation"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Explanation (Local)</label>
                            <div class="input-group">
                                <input required="" type="text" id="explanationLocal" name="explanation_local"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Airline</label>
                            <div class="input-group">
                                {{-- <input list="airlineDatalistdelay" name="airlines_delay" id="airlines_delay"
                                    class="input rounded" placeholder="Select Airline" />
                                <datalist id="airlineDatalistdelay">
                                    @foreach ($airlines as $airline)
                                        <option data-id="{{ $airline->id }}">
                                            {{ $airline->iata . ' | ' . $airline->icao . ' | ' . $airline->name }}
                                        </option>
                                    @endforeach
                                </datalist> --}}
                                <select class="input rounded h-25px" id="airlines_delay" name="airlines_delay">
                                    <option value="" selected disabled>Select airline</option>
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                            data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                            {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Delay Codes</label>
                            <div class="input-group">
                                <select id="delayCodeGroupsDropdown" name="delay_code_group" type="text"
                                    class="input rounded h-25px">
                                    <option value="">Select Delay Codes</option>
                                    @foreach ($delayCodeGroups as $group)
<option value="{{ $group->id }}">{{ $group->group_name }}</option>
@endforeach
                        </select>

                    </div>
                </div> -->
                        <div class="col-sm-12 d-flex mt-2">
                            <label style="width:217px">Delay Codes</label>
                            <div class="input-group d-flex">
                                <select id="delayCodeGroupsDropdown" name="delay_code_group_id"
                                    class="input rounded h-25px">
                                    <option value="">Select Delay Codes</option>
                                    @foreach ($delayCodeGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex align-items-center">
                                <a class="button ms-1" id="openNewGroupModal">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon ">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <!-- <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">New Group</label>
                            <div class="input-group">
                                <input required="" type="text" id="newGroup" name="new_group"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">New Group (Local)</label>
                            <div class="input-group">
                                <input required="" type="text" id="newGroupLocal" name="new_group_local"
                                    name="numeric_code" autocomplete="off" class="input rounded">

                            </div>
                        </div> -->

                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Email Notification</label>
                            <div class="input-group">
                                <select id="emailNotificationGroupsDropdown" name="email_notification_group_id"
                                    type="text" class="input rounded h-25px">
                                    <option value="" disabled selected>Select Email Notification</option>
                                    @foreach ($emailNotificationGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                    @endforeach
                                </select>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="add-btn"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade edit-modal" id="Editnewdelaymodal" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Delay
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-2">
                            <label class="w-200px">*Code (Numeric)</label>
                            <div class="input-group">
                                <input required="" type="text" id="editnumericCode" name="editnumeric_code"
                                    autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <!-- Code (Alpha) Field -->
                        <div class="col-sm-12 d-flex mt-2">
                            <label class="w-200px">Code (Alpha)</label>
                            <div class="input-group">
                                <input required="" type="text" id="editalphaCode" name="editalpha_code"
                                    autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <!-- Description Field -->
                        <div class="col-sm-12 d-flex mt-2">
                            <label class="w-200px">Description</label>
                            <div class="input-group">
                                <input required="" type="text" id="editdescription" name="editdescription"
                                    autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <!-- Description (Local) Field -->
                        <div class="col-sm-12 d-flex mt-2">
                            <label class="w-200px">Description (Local)</label>
                            <div class="input-group">
                                <input required="" type="text" id="editdescriptionLocal"
                                    name="editdescription_local" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <!-- Explanation Field -->
                        <div class="col-sm-12 d-flex mt-2">
                            <label class="w-200px">Explanation</label>
                            <div class="input-group">
                                <input required="" type="text" id="editexplanation" name="editexplanation"
                                    autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <!-- Explanation (Local) Field -->
                        <div class="col-sm-12 d-flex mt-2">
                            <label class="w-200px">Explanation (Local)</label>
                            <div class="input-group">
                                <input required="" type="text" id="editexplanationLocal"
                                    name="editexplanation_local" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-200px">Airline</label>
                            <div class="input-group" class="input rounded h-25px">
                                {{-- <input list="airlineDatalistdelay2" name="airlines_delay2" id="airlines_delay2"
                                    class="input rounded" placeholder="Select Airline">
                                <datalist id="airlineDatalistdelay2">
                                    @foreach ($airlines as $airline)
                                        <option data-id="{{ $airline->id }}">{{ $airline->iata }} |
                                            {{ $airline->icao }} | {{ $airline->name }}</option>
                                    @endforeach
                                </datalist> --}}
                                <select class="input rounded h-25px" id="airlines_delay2" name="airlines_delay2">
                                    <option value="" selected disabled>Select airline</option>
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                            data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                            {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Delay Codes Dropdown -->
                        <div class="col-sm-12 d-flex mt-2">
                            <label style="width:217px">Delay Codes</label>
                            <div class="input-group">
                                <select id="editdelayCodeGroupsDropdown" name="editdelay_code_group"
                                    class="input rounded h-25px">
                                    <option value="">Select Delay Codes</option>
                                    @foreach ($delayCodeGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex align-items-center">
                                <a class="button ms-1" id="openNewGroupModalEdit">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon ">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <!-- Email Notification Group Dropdown -->
                        <div class="col-sm-12 d-flex mt-2">
                            <label class="w-200px">Email Notification</label>
                            <div class="input-group">
                                <select id="editemailNotificationGroupsDropdown"
                                    name="editemail_notification_group_id" class="input rounded h-25px">
                                    <option value="" disabled selected>Select Email Notification</option>
                                    @foreach ($emailNotificationGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" id="edit-btndelay"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">
                        Save Changes
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- New Group Modal -->
    <div class="modal fade" id="newGroupModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Group
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group d-flex">
                        <label class="w-200px " for="newGroupName">Group Name</label>
                        <input type="text" id="newGroupName" class="input rounded">
                    </div>
                    <div class="form-group d-flex mt-3">
                        <label class="w-200px " for="newGroupLocalName">Group Name (Local)</label>
                        <input type="text" id="newGroupLocalName" class="input rounded">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="saveNewGroupBtn"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        {{-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> --}}
        <script>
               $(document).ready(function() {
        $('#airlines_delay').select2({
            minimumResultsForSearch: Infinity,
            dropdownAutoWidth: true,
            templateResult: formatOption, // Customize option appearance
            templateSelection: formatSelection // Customize selected item
        });

        // Format options with minimized spacing
        function formatOption(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return $(
                `<div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
            );
        }

        // Format the selected option
        function formatSelection(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return `${iata} | ${icao} | ${name}`;
        }


        $('#airlines_delay2').select2({
            minimumResultsForSearch: Infinity,
            dropdownAutoWidth: true,
            templateResult: formatOption, // Customize option appearance
            templateSelection: formatSelection // Customize selected item
        });

        // Format options with minimized spacing
        function formatOption(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return $(
                `<div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
            );
        }

        // Format the selected option
        function formatSelection(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return `${iata} | ${icao} | ${name}`;
        }
    });
            $(document).ready(function() {
                $('#editnewGroup').prop('disabled', true);

                $('#editdelayCodeGroupsDropdown').change(function() {
                    var selectedGroupId = $(this).val();
                    if (selectedGroupId) {
                        $('#editnewGroup').prop('disabled', true);
                    } else {
                        $('#editnewGroup').prop('disabled', false);
                    }
                });

                $('#editnewGroup').on('input', function() {
                    var newGroupValue = $(this).val();
                    if (newGroupValue) {
                        $('#editdelayCodeGroupsDropdown').prop('disabled', true);
                    } else {
                        $('#editdelayCodeGroupsDropdown').prop('disabled', false);
                    }
                });


            });


            function clearFormFields() {
                $('#numericCode').val('');
                $('#alphaCode').val('');
                $('#description').val('');
                $('#descriptionLocal').val('');
                $('#explanation').val('');
                $('#explanationLocal').val('');
                $('#delayCodeGroupsDropdown').val('');
                $('#newGroup').val('');
                $('#newGroupLocal').val('');
                $('#emailNotificationGroupsDropdown').val('');
            }


            $(document).ready(function() {
                $('#editdelayCodeGroupsDropdown, #editnewGroup').prop('disabled', false);

                $('#editdelayCodeGroupsDropdown').on('change', function() {
                    var editselectedGroup = $(this).val();
                    $('#editnewGroup').prop('disabled', editselectedGroup !== '');
                });

                $('#editnewGroup').on('input', function() {
                    var newGroupValue = $(this).val();
                    $('#editdelayCodeGroupsDropdown').prop('disabled', newGroupValue !== '');
                });

                $('#addNewDelayButton').on('click', function() {
                    // autofillActiveAirline();
                    clearFormFields();
                });


                var airlineId = window.location.pathname.split('/').pop();
                var delayTable = $('#kt_table_deley1').DataTable({
                    processing: true,
                    serverSide: false,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    reportName: "Export Airline Handling Airports",
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 3,
                    },
                    ajax: {
                        url: "{{ route('admin.airline.admindelaycodes.index') }}",
                        data: {
                            airline_id: airlineId
                        },
                        data1: function(d) {
                            d.airline_id = airlineId;

                        },
                        type: "GET",
                    },
                    columns: [{
                            data: 'sel',
                            name: 'sel',
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                            render: function(data, type, full, meta) {
                                return '<input type="checkbox" class="select-checkbox" data-id="' +
                                    data + '';
                            }
                        },
                        {
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'group',
                            name: 'group',
                            class: 'text-nowrap',
                            render: function(data, type, row) {
                                return data !== '' ? data : '-';
                            }
                        },
                        {
                            data: 'group_local',
                            name: 'group_local',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'airline',
                            name: 'airline',
                            class: 'text-nowrap',
                            defaultContent: '-'
                        },
                        {
                            data: 'numeric_code',
                            name: 'numeric_code',
                            defaultContent: '-'
                        },
                        {
                            data: 'alpha_code',
                            name: 'alpha_code',
                            class: 'text-nowrap',
                            defaultContent: '-'
                        },
                        {
                            data: 'email_notification_group',
                            name: 'email_notification_group',
                        },
                        {
                            data: 'description',
                            class: 'text-nowrap',
                            name: 'description',
                            defaultContent: '-'
                        },
                        {
                            data: 'description_local',
                            name: 'description_local',
                            defaultContent: '-'
                        },
                        {
                            data: 'explanation',
                            name: 'explanation',
                            class: 'text-nowrap',
                            defaultContent: '-'
                        },
                        {
                            data: 'explanation_local',
                            name: 'explanation_local',
                            defaultContent: '-'
                        },
                        {
                            data: null,
                            name: 'Actions',
                            class: 'text-nowrap',
                            render: function(data, type, row) {
                                var actions = '';
                                var canEdit = @json(auth()->user()->can('Delay Codes Edit'));
                                var canDelete = @json(auth()->user()->can('Delay Codes Delete'));
                                var editUrl = "{{ route('admin.airline.delaycodes.update', ':id') }}"
                                    .replace(':id', row.id);
                                if (canEdit) {
                                    actions +=
                                        '<button  class="editBtn rounded-start w-45px" id="edit-delay" data-toggle="modal" data-target="#Editnewdelaymodal" data-id="' +
                                        row.id + '">Edit</button>';
                                }
                                if (canDelete) {
                                    actions += '<button id="delaydlt-btn_' + row.id +
                                        '" class="deleteBtn rounded-end w-45px" data-id="' + row.id +
                                        '">Delete</button>';
                                }
                                return actions;
                            }
                        }

                    ],
                    // select: {
                    //     style: 'single',
                    // },
                    createdRow: function(row, data, dataIndex) {
                        $('td:eq(1)', row).html(dataIndex + 1);
                    },
                });
                $(document).on('click', '#add-btn', function() {

                    var numericCode = $('input[name="numeric_code"]').val();
                    var alphaCode = $('input[name="alpha_code"]').val();
                    var description = $('input[name="description"]').val();
                    var descriptionLocal = $('input[name="description_local"]').val();
                    var explanation = $('input[name="explanation"]').val();
                    var explanationLocal = $('input[name="explanation_local"]').val();
                    var airlineInput = $('select[name="airlines_delay"]');
                    // console.log(airlineInput.val())
                    // var selectedAirlineId = getSelectedAirlineId(airlineInput, '#airlineDatalistdelay');

                    // function getSelectedAirlineId(inputElement, datalistId) {
                    //     var enteredValue = inputElement.val().trim().toLowerCase();
                    //     var matchingOption = $(datalistId + ' option').filter(function() {
                    //         return $(this).val().trim().toLowerCase() === enteredValue;
                    //     });

                    //     if (matchingOption.length > 0) {
                    //         var selectedAirlineId = matchingOption.data('id');
                    //         console.log("Selected Airline ID: " + selectedAirlineId);
                    //         return selectedAirlineId;
                    //     } else {
                    //         return null;
                    //     }
                    // }

                    var selectedGroup = $('#delayCodeGroupsDropdown').val();
                    var newGroup = $('input[name="new_group"]').val();
                    var newGroupLocal = $('input[name="new_group_local"]').val();
                    var emailNotificationGroupId = $('#emailNotificationGroupsDropdown').val();
                    var groupValue = selectedGroup !== '' ? selectedGroup : newGroup;
                    $.ajax({
                        url: "{{ route('admin.airline.delaycodes.aminDelayCodeStore') }}",
                        type: "POST",
                        data: {
                            numeric_code: numericCode,
                            alpha_code: alphaCode,
                            description: description,
                            description_local: descriptionLocal,
                            explanation: explanation,
                            explanation_local: explanationLocal,
                            airline: airlineInput.val(),
                            group: groupValue,
                            group_local: newGroupLocal,
                            email_notification_group_id: emailNotificationGroupId,
                            _token: "{{ csrf_token() }}",
                        },
                        success: function(data) {
                            if (data.success) {
                                delayTable.ajax.reload();
                                $('#addnewdelaymodal1').modal('hide');
                            }
                            // Display the Flasher message on success
                            $('body').append(data.flasher);
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            $('body').append(
                                "<div class='flasher-message'>Mock Error Message for Testing</div>"
                            );

                            // Check if the response has a Flasher message
                            if (xhr.responseJSON && xhr.responseJSON.flasher) {
                                // Append the Flasher message to the body to display it
                                $('body').append(xhr.responseJSON.flasher);
                            } else {
                                // Fallback for unexpected errors
                                Flasher.add('error',
                                    'An unexpected error occurred. Please try again.');
                                Flasher.render();
                            }
                        }
                    });

                });

                $(document).on('click', '#edit-delay', function() {
                    var airlines_delay2 = {!! json_encode($airlines) !!};
                    // console.log(airlines_delay2);

                    // function populateairlineDatalistdelay(datalist, airlines) {
                    //     $(datalist).empty();
                    //
                    //     $.each(airlines, function (index, airline) {
                    //         var optionText = airline.icao + ' | ' + airline.iata + ' | ' + airline.name;
                    //         $(datalist).append('<option data-id="' + airline.id + '">' + optionText +
                    //             '</option>');
                    //     });
                    // }

                    // function populateairlineDatalistdelay(datalist, airlines) {
                    //     $(datalist).empty();
                    //     $.each(airlines, function(index, airline) {
                    //         var optionText = airline.icao + '|' + airline.iata + '|' + airline.name;
                    //         $(datalist).append('<option data-id="' + airline.id + '">' + optionText +
                    //             '</option>');
                    //     });
                    // }

                    var editId = $(this).data('id');

                    $.ajax({
                        url: "{{ route('admin.airline.delaycodes.fetchData') }}",
                        type: "GET",
                        data: {
                            id: editId
                        },
                        success: function(data) {
                            console.log('Fetched data for editing:', data);
                            $('#editnumericCode').val(data.numeric_code);
                            $('#editalphaCode').val(data.alpha_code);
                            $('#editdescription').val(data.description);
                            $('#editdescriptionLocal').val(data.description_local);
                            $('#editexplanation').val(data.explanation);
                            $('#editexplanationLocal').val(data.explanation_local);


                            // $('#airlineDatalistdelay2 option').each(function() {
                            //     if ($(this).data('id') == data.airline) {
                            //         $('#airlines_delay2').val($(this).text());
                            //         return false;
                            //     }
                            // });

                            // populateairlineDatalistdelay('#airlineDatalistdelay2', airlines_delay2);
                            // $('#airlines_delay2').attr('list', 'airlineDatalistdelay2');
                            $('#airlines_delay2').val(data.airline).trigger(
                                'change');
                            $('#editdelayCodeGroupsDropdown').val(data.delay_code_group_id).trigger(
                                'change');
                            $('#editnewGroupLocal').val(data.group_local);
                            $('#editemailNotificationGroupsDropdown').val(data
                                .email_notification_group).trigger('change');
                            $('#edit-btndelay').data('edit-id', editId);
                            $('#Editnewdelaymodal').modal('show');

                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred. Please try again.',
                            });
                        }
                    });
                });


                $(document).on('click', '#edit-btndelay', function() {
                    var editId = $('#edit-btndelay').data('edit-id');
                    var selectedGroup = $('#editdelayCodeGroupsDropdown').val();
                    var newGroup = $('#editnewGroup').val();
                    var groupValue = selectedGroup !== '' ? selectedGroup : newGroup;

                    var airlineInput = $('select[name="airlines_delay2"]').val();
                    // var selectedAirlineId = getSelectedAirlineId(airlineInput, '#airlineDatalistdelay2');

                    // function getSelectedAirlineId(inputElement, datalistId) {
                    //     var enteredValue = inputElement.val().trim().toLowerCase();
                    //     var matchingOption = $(datalistId + ' option').filter(function() {
                    //         return $(this).val().trim().toLowerCase() === enteredValue;
                    //     });

                    //     if (matchingOption.length > 0) {
                    //         var selectedAirlineId = matchingOption.data('id');
                    //         console.log("Selected Airline ID: " + selectedAirlineId);
                    //         return selectedAirlineId;
                    //     } else {
                    //         return null;
                    //     }
                    // }

                    $.ajax({
                        url: "{{ route('admin.airline.delaycodes.update', ['id' => ':id']) }}".replace(
                            ':id', editId),
                        type: "POST",
                        data: {
                            id: editId,
                            editnumeric_code: $('#editnumericCode').val(),
                            editalpha_code: $('#editalphaCode').val(),
                            editdescription: $('#editdescription').val(),
                            editdescription_local: $('#editdescriptionLocal').val(),
                            editexplanation: $('#editexplanation').val(),
                            editexplanation_local: $('#editexplanationLocal').val(),
                            editairline: airlineInput,
                            editgroup: groupValue,
                            editnew_group_local: $('#editnewGroupLocal').val(),
                            editemail_notification_group_id: $('#editemailNotificationGroupsDropdown')
                                .val(),
                            _token: "{{ csrf_token() }}",
                        },
                        success: function(data) {
                            var newGroupId = data.delay_code_group_id;
                            delayTable.ajax.reload();
                            $('#Editnewdelaymodal').modal('hide');
                            $('body').append(data.flasher);
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            alert(
                                'An error occurred while processing your request. Please check the console for more details.'
                            );
                        }
                    });
                });

                function resetForm() {
                    $('#selectAllCheckbox').prop('checked', false);
                    $('select[name="email_notification_group"]').val('');
                }

                $(document).on('change', '#selectAllCheckbox', function() {
                    var isChecked = $(this).prop('checked');
                    $('.select-checkbox').prop('checked', isChecked);
                });
                $('.apply-selected-btn').click(function() {
                    var selectedIds = $('.select-checkbox:checked').map(function() {
                        return $(this).val();
                    }).get();

                    var selectedEmailNotificationGroupId = $('select[name="email_notification_group"]').val();
                    if (selectedIds.length > 0 && selectedEmailNotificationGroupId) {
                        $.ajax({
                            url: "{{ route('admin.airline.delaycodes.updateSelectedEntries') }}",
                            type: "POST",
                            data: {
                                ids: selectedIds,
                                email_notification_group: selectedEmailNotificationGroupId,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(data) {
                                delayTable.ajax.reload();
                                resetForm();
                                $('body').append(data.flasher);
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseText);
                                alert(
                                    'An error occurred while updating delay codes. Please check the console for more details.'
                                );
                            }
                        });
                    } else {
                        alert('Please select items and an email notification group to apply entries.');
                    }
                });
                $('.delete-selected-btn').click(function() {
                    var selectedIds = $('.select-checkbox:checked').map(function() {
                        return $(this).val();
                    }).get();

                    if (selectedIds.length > 0) {
                        $.ajax({
                            url: "{{ route('admin.airline.delaycodes.destroy') }}",
                            type: "DELETE",
                            data: {
                                ids: selectedIds,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(data) {
                                if (data.success) {
                                    delayTable.ajax.reload();
                                    resetForm();

                                    // Render the Flasher message if it exists in the response
                                    if (data.flasher) {
                                        Flasher.render(data.flasher);
                                    } else {
                                        alert(
                                            "Delay codes deleted successfully!"
                                        ); // Fallback message if Flasher isn't available
                                    }
                                } else {
                                    alert("Failed to delete delay codes.");
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseText);
                                alert(
                                    'An error occurred while deleting delay codes. Please check the console for more details.'
                                );
                            }
                        });

                    } else {
                        alert('Please select items to delete.');
                    }
                });


                $(document).on('click', '[id^="delaydlt-btn_"]', function() {
                    var selectedId = $(this).data('id');

                    if (confirm('Are you sure?')) {
                        $.ajax({
                            url: "{{ route('admin.airline.delaycodes.destroy') }}",
                            type: "DELETE",
                            data: {
                                ids: [selectedId],
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                if (response.success) {
                                    delayTable.ajax.reload();
                                    $('#flash-message-container').html(response.flasher);
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseText);
                                alert(
                                    'An error occurred while deleting the delay code. Please check the console for more details.'
                                );
                            }
                        });
                    }
                })
            });


            $(document).ready(function() {
                $('#openNewGroupModal').on('click', function() {
                    $('#newGroupModal').modal('show');
                });
                $('#openNewGroupModalEdit').on('click', function() {
                    $('#newGroupModal').modal('show');
                });
                // When the Save Group button is clicked
                $('#saveNewGroupBtn').on('click', function() {
                    var newGroupName = $('#newGroupName').val();
                    var newGroupLocalName = $('#newGroupLocalName').val();

                    // Validate the fields
                    if (!newGroupName) {
                        alert('Please enter a new group name.');
                        return;
                    }

                    // Send the data to the server to create the new group
                    $.ajax({
                        url: "{{ route('admin.airline.delaycodes.addGroup') }}",
                        type: "POST",
                        data: {
                            new_group: newGroupName,
                            new_group_local: newGroupLocalName,
                            _token: "{{ csrf_token() }}",
                        },
                        success: function(response) {
                            var newGroup = response.group;

                            // Append the new group to both dropdowns
                            $('#delayCodeGroupsDropdown').append(
                                `<option value="${newGroup.id}">${newGroup.group_name}</option>`
                            );
                            $('#editdelayCodeGroupsDropdown').append(
                                `<option value="${newGroup.id}">${newGroup.group_name}</option>`
                            );

                            // Set the new group as selected in both dropdowns
                            $('#delayCodeGroupsDropdown').val(newGroup.id).trigger('change');
                            $('#editdelayCodeGroupsDropdown').val(newGroup.id).trigger('change');

                            // Clear the fields and close the modal
                            $('#newGroupModal').modal('hide');
                            $('#newGroupName').val('');
                            $('#newGroupLocalName').val('');

                            // Render the flasher success message
                            if (response.flasher) {
                                $('body').append(response.flasher);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);

                            // Check if there is a Flasher error message in the response and render it
                            if (xhr.responseJSON && xhr.responseJSON.flasher) {
                                $('body').append(xhr.responseJSON.flasher);
                            } else {
                                // If there's no Flasher message, use a fallback alert (optional)
                                Flasher.add('error', 'An error occurred. Please try again.');
                                Flasher.render();
                            }
                        }
                    });

                });

            });
        </script>
    @endpush
</x-default-layout>
