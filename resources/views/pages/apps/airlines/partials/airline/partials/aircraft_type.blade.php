<style>
    .dataTables_wrapper {
        overflow: visible !important;
    }
    #kt_table_handling_aircraft_wrapper .dataTables_scrollHead tr:first-child th:nth-of-type(2) {
        position: sticky;
        left: 40px;
        z-index: 3;
        background: #fff;
    }
    .master-aircraft .select2-container .select2-selection--single {
        width: 315px !important
    }
</style>
<div class="row mt-2">
    @can('Airline Detail A/C Type Create')
        <div class="add-button col-11 mt-1 col-lg-4 text-md-start ps-8">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " id="addAircraftType">
                <span class="rounded me-1 text-white pb-1 px-2 greenBtn" style="padding-top: 0.15rem !important;">+</span>
                Add Aircraft Type
            </button>
        </div>
    @endCan
    <div class="col mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end" fdprocessedid="5ytvr9">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboardAircraftType">Copy to
                        Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcelAircraftType">Export to Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsvAircraftType">Export to CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdfAircraftType">Export to PDF</button>
                </div>

                {{--                <div class="menu-item px-3"> --}}
                {{--                    <button id="btn-set-data" class="menu-link px-3">Set Data</button> --}}
                {{--                </div> --}}
            </div>
        </div>
    </div>
</div>

<div class="data-table data-table-aircraft  ">
    <table class="table mt-4 align-middle" id="kt_table_handling_aircraft">
        <thead class="text-center h-20px">
            <tr class="">
                <th rowspan="2" class="px-1 align-middle">Id</th>
                <th rowspan="1" class="px-5 align-middle" colspan="3">Aircraft Type</th>
                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Performance Data</th>
                <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Count</th>
                <th rowspan="1" class="px-5 align-middle" colspan="3">Airline</th>
                <th rowspan="1" class="px-5 align-middle text-nowrap" colspan="{{ count($symbols) ?: 1 }}">Default
                    Configuration
                </th>
                <th rowspan="2" class="px-5 align-middle">Body Type</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Flexi Config</th>
                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>
            </tr>
            <tr class="">
                <th class="px-5 align-middle" nowrap="nowrap">Name</th>
                <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>

                <th class="px-5 align-middle" nowrap="nowrap">Airline</th>
                <th class="px-5 align-middle" nowrap="nowrap">IATA</th>
                <th class="px-5 align-middle" nowrap="nowrap">ICAO</th>

                @forelse($symbols as $item)
                    <th class="px-5 align-middle" nowrap="nowrap">{{ $item['symbol'] }}</th>
                @empty
                    <th class="px-5 align-middle" nowrap="nowrap">-</th>
                @endforelse

            </tr>
        </thead>
        <tfoot>
            <tr>
                <th></th> <!-- Id column -->
                <th></th> <!-- Name column -->
                <th></th> <!-- IATA column -->
                <th></th> <!-- Performance Data -->
                <th style="text-align:right; font-weight: bold;">Total:</th> <!-- ICAO column - show "Total" label -->
                <th id="aircraft-total" style="text-align:center; font-weight: bold;"></th>
                <!-- Count column - show total -->
                <th></th> <!-- Airline Name -->
                <th></th> <!-- Airline IATA -->
                <th></th> <!-- Airline ICAO -->

                <!-- Dynamic config columns -->
                @forelse($symbols as $item)
                    <th></th>
                @empty
                    <th></th>
                @endforelse


                <th></th> <!-- Body Type -->
                <th></th> <!-- Flexi Config -->
                <th></th> <!-- Action -->
            </tr>
        </tfoot>
    </table>
</div>



<!-- Add Modal Begin-->
<div class="modal fade" id="addAircraftTypeModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-ligh">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="modalLable">Aircraft Type</span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="aircraftTypeForm">
                    <div class="row">
                        <div class="col-sm-12 d-flex">
                            <label class="w-200px" for="airline_id">Airline</label>
                            <input type="hidden" id="sel_airline_id" value="{{ $id }}">
                            <div class="input-group">
                                <select class="input rounded h-25px" id="type_airline_id" name="airline_id"
                                    data-allow-clear="true" data-placeholder="Select airline">
                                    <option value=""></option>
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                            data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                            {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px" for="aircraft_type_master_id">Master Aircraft Type</label>
                            <div class="input-group master-aircraft">
                                <select class="input rounded h-25px" data-control="select2"
                                    data-close-on-select="true" data-placeholder="Select Master Aircraft Type"
                                    data-allow-clear="true" id="aircraft_type_master_id"
                                    name="aircraft_type_master_id">
                                    <option value=""></option>
                                    @foreach ($master_aircraft_types as $master_aircraft_type)
                                        @php
                                            $name = $master_aircraft_type->name;
                                            /*if (strlen($name) > 2) {
                                            $name = substr($name, 0, 10) . '...';
                                        }*/
                                        @endphp
                                        <option value="{{ $master_aircraft_type->id }}"
                                            data-icao="{{ $master_aircraft_type->icao }}"
                                            data-iata="{{ $master_aircraft_type->iata }}"
                                            data-name="{{ $name }}">
                                            {{ $master_aircraft_type->icao }} |
                                            {{ empty($master_aircraft_type->iata) ? ' ' : $master_aircraft_type->iata }}
                                            | {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px" for="sub_fleet_id">Sub Fleet</label>
                            <div class="input-group" style="width: 415px;">
                                <select class="input rounded  h-25px" data-control="select2"
                                    data-close-on-select="true" data-placeholder="Select Sub Fleet"
                                    data-allow-clear="true" id="sub_fleet_id" name="sub_fleet_id">
                                    <option value=""></option>
                                </select>
                            </div>

                            <div class="d-flex align-items-center">
                                <a class="button ms-1" id="showSubFleet">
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

                        <div id="subFleetForm" style="display: none;">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-200px" for="sub_fleet_name">Sub Fleet Name</label>
                                <div class="input-group" style="width: 415px;">
                                    <input type="text" class="rounded input" id="sub_fleet_name"
                                        name="sub_fleet_name">
                                </div>

                                <div class="d-flex align-items-center">
                                    <button type="button" id="saveSubFleet" style="margin-left: 2px;"
                                        class="rounded text-white py-1 px-2 greenBtn"><i class="fas fa-save"
                                            style="color: white;"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px" for="nameInput">Name</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="nameInput">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px" for="iataInput">IATA</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="iataInput" maxlength="3"
                                    pattern="[A-Za-z0-9]{3}" title="IATA code must be 3 alphanumeric characters">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px" for="icaoInput">ICAO</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="icaoInput" maxlength="4"
                                    pattern="[A-Za-z0-9]{4}" title="ICAO code must be 4 alphanumeric characters">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-150px"><b>Default Configuration</b></label>
                        </div>
                        <div class="col-sm-12 d-flex mt-4 justify-content-between">
                            @forelse($symbols as $item)
                                <label class="w-25px"
                                    for="{{ strtolower($item['symbol']) }}Input">{{ $item['symbol'] }}</label>
                                <div class="input-group w-90px">
                                    <input type="number" class="rounded input w-85px me-2 config-input"
                                        id="{{ strtolower($item['type']) }}"
                                        name="config[{{ strtolower($item['symbol']) }}]"
                                        data-symbol="{{ $item['type'] }}">
                                </div>
                            @empty
                                <label class="w-150px">-</label>
                            @endforelse
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px">FCM Requirements</label>
                            <div class="input-group d-flex">
                                <input type="number" class="rounded w-150px input" id="fcmMinInput"
                                    placeholder="minimum">
                                <input type="number" class="rounded w-150px ms-4 input" id="fcmPolicyInput"
                                    placeholder="policy">
                            </div>
                        </div>
                        <input type="hidden" id="editAircraftTypeId">
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-200px">CCM Requirements</label>
                            <div class="input-group d-flex">
                                <input type="number" class="rounded w-150px input" id="ccmMinInput"
                                    placeholder="minimum">
                                <input type="number" class="rounded w-150px ms-4 input" id="ccmPolicyInput"
                                    placeholder="policy">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-150px"><b>Configuration</b></label>
                        </div>
                        <div class="col-sm-6 d-flex mt-7">
                            <label class="w-200px" for=" ">Crew</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="crew" maxlength="4"
                                    pattern=" ">
                            </div>
                        </div>
                        <div class="col-sm-6 d-flex mt-7">
                            <label class="w-200px" for=" ">Passengers</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="passenger" maxlength="4"
                                    pattern="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-150px"><b>Specialization</b></label>
                        </div>
                        <div class="col-sm-6 d-flex mt-7">
                            <label class="w-200px" for=" ">Speed</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="speed" maxlength="4"
                                    pattern=" ">
                            </div>
                        </div>
                        <div class="col-sm-6 d-flex mt-7">
                            <label class="w-200px" for=" ">Ceiling</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="ceiling" maxlength="4"
                                    pattern="">
                            </div>
                        </div>
                        <div class="col-sm-6 d-flex mt-7">
                            <label class="w-200px" for=" ">Range</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="range" maxlength="4"
                                    pattern="">
                            </div>
                        </div>
                        <div class="col-sm-6 d-flex mt-7">
                            <label class="w-200px" for=" ">MTOW</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="mtow" maxlength="4"
                                    pattern="">
                            </div>
                        </div>
                        <div class="col-sm-6 d-flex mt-7">
                            <label class="w-200px" for=" ">Landing Weight</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="landing_weight" maxlength="4"
                                    pattern="">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-4">
                <div class="d-flex">
                    <button
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                        id="actionBtn" onclick="Aircrafttype_save()">Save<i class="fa-save fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Modal End-->

<div class="modal fade" id="aircraftModalData" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add IATA/ICAO</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" id="aircraft_name" class="form-control">
                </div>
                <div class="mb-3">
                    <label>IATA</label>
                    <input type="text" id="iata" class="form-control">
                </div>
                <div class="mb-3">
                    <label>ICAO</label>
                    <input type="text" id="icao" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Aircraft Type</label>
                    <select id="aircraft_data_id" name="aircraft_data_id[]" class="form-select" multiple>

                        @foreach ($airline_Aircrafts as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" id="saveAircraftCode" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>



@push('scripts')
    <script>
        $(document).ready(function() {
            function updateAircraftHeader() {
                let table = $('#kt_table_handling_aircraft');
                let idWidth = table.find('.dataTables_scrollHead tr:first-child th:first-of-type').outerWidth();

                // Move the "Aircraft Type" group header
                table.find('.dataTables_scrollHead tr:first-child th:nth-of-type(2)')
                    .css('left', idWidth + 'px');
            }

            $(window).on('resize', updateAircraftHeader);
            setTimeout(updateAircraftHeader, 500);

        });

        $(document).ready(function() {
            $('#aircraft_data_id').select2({
                placeholder: "--Select Aircraft Type--",
                allowClear: true,
                width: '100%'
            });

            $('#type_airline_id').select2({
                dropdownParent: $('#addAircraftTypeModal'),
                dropdownAutoWidth: true,
                placeholder: 'Select airline',
                allowClear: true,
                templateResult: formatOption,
                templateSelection: formatSelection
            });


            function formatOption(option) {
                if (!option.id) return option.text;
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
                if (!option.id) return option.text;
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');
                const name = $(option.element).data('name');

                return `${iata} | ${icao} | ${name}`;
            }

        });
        $(document).ready(function() {
            $('#aircraft_type_master_id').select2({
                dropdownParent: $('#addAircraftTypeModal'),
                dropdownAutoWidth: true,
                templateResult: formatAircraftOption, // Customize option appearance
                templateSelection: formatAircraftSelection // Customize selected item
            });

            // Format options with minimized spacing
            function formatAircraftOption(option) {
                if (!option.id) return option.text; // For placeholder
                const icao = $(option.element).data('icao');
                const iata = $(option.element).data('iata');
                const name = $(option.element).data('name');

                return $(
                    `<div style="display: grid; grid-template-columns: 40px 5px 30px 5px 2fr; gap: 3px;">
                <span>${icao}</span>
                <span>|</span>
                <span>${iata}</span>
                <span>|</span>
                <span>${name}</span>
            </div>`
                );
            }

            // Format the selected option
            function formatAircraftSelection(option) {
                if (!option.id) return option.text; // For placeholder
                const icao = $(option.element).data('icao');
                const iata = $(option.element).data('iata');
                const name = $(option.element).data('name');

                return `${icao} | ${iata} | ${name}`;
            }
        });

        $(document).ready(function() {
            $('#addAircraftTypeModal').on('hide.bs.modal', function() {
                $("#aircraftTypeForm")[0].reset();
                $("#type_airline_id").val(null).trigger('change');
                $("#aircraft_type_master_id").val(null).trigger('change');
                $("#sub_fleet_id").val(null).trigger('change');
            });


            // Cofig change

            $('#kt_table_handling_aircraft').on('click', '.config-edit.editable', function() {
                var $this = $(this);
                var currentValue = $this.data('value');
                var column = $this.data('column');
                var rowId = $this.data('id');

                // Create inline input
                var $input = $('<input type="text" class="input rounded px-2" />')
                    .val(currentValue)
                    .css('width', '40px');

                $this.replaceWith($input);
                $input.focus();

                // Save on blur / enter
                $input.on('blur keypress', function(e) {
                    if (e.type === 'blur' || e.which === 13) {
                        var newValue = $input.val();

                        if (newValue === '-') {
                            // Do nothing, reset back
                            $input.replaceWith('<span class="config-edit editable" data-id="' +
                                rowId + '" data-column="' + column + '" data-value="' +
                                currentValue + '">' + currentValue + '</span>');
                            return;
                        }

                        $.ajax({
                            url: '/admin/aircraft-type/update-config',
                            method: 'POST',
                            data: {
                                id: rowId,
                                column: column,
                                value: newValue,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response
                                    .flasher);
                                    $('#kt_table_handling_aircraft').DataTable().ajax
                                        .reload();
                                }
                            },
                            error: function() {
                                alert('Update failed');
                            }
                        });
                    }
                });
            });




            $(document).on('click', '.delAircraftBtn', function() {
                if (confirm('Are you sure you want to delete this Aircraft type?')) {
                    var id = $(this).attr('data-id');
                    $.ajax({
                        url: '/aircraft-type/delete/' + id,
                        type: 'POST',
                        data: {
                            '_method': 'DELETE'
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                $('#kt_table_handling_aircraft').DataTable().ajax.reload();
                            } else {
                                $('#flash-message-container').html(response.flasher);
                            }

                        },
                        error: function(xhr, status, error) {
                            console.log('error');

                        }
                    });
                }
            });

            $(document).on('click', '#addAircraftType', function(e) {
                $("#modalLable").text("Add Aircraft Type");
                $("#addAircraftTypeModal").modal('show');
            });

            $(document).on("change", "#type_airline_id", function() {
                var edit_id = $('#editAircraftTypeId').val() ?? "";
                var airline_id = $(this).val() ?? "";
                if (airline_id != "") {
                    $.ajax({
                        url: "{{ route('admin.airlineSubFleets') }}",
                        method: 'GET',
                        data: {
                            airline_id: airline_id,
                            edit_id: edit_id,
                        },
                        success: function(response) {
                            var sub_fleet_id = $('#sub_fleet_id');
                            sub_fleet_id.empty();
                            sub_fleet_id.append(response)
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to fetching master aircraft type'
                            });
                        }
                    });
                }
            });

            $(document).on('click', '#showSubFleet', function() {
                var airline_id = $("#airline_id").val() ?? "";
                if (airline_id == "") {
                    toastr.error("Error", "Please select airline first.");
                } else {
                    $("#subFleetForm").slideToggle(500);
                }
            })

            $(document).on('click', '#saveSubFleet', function() {
                var airline_id = $("#airline_id").val() ?? "";
                var sub_fleet_name = $("#sub_fleet_name").val() ?? "";
                if (sub_fleet_name == "") {
                    toastr.error("Error", "Sub fleet name is required.");
                } else {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ route('admin.subFleetSave') }}",
                        method: 'POST',
                        data: {
                            "airline_id": airline_id,
                            "sub_fleet_name": sub_fleet_name
                        },
                        success: function(response) {
                            var sub_fleet_id = $('#sub_fleet_id');
                            sub_fleet_id.empty();
                            sub_fleet_id.append(response)
                            $("#subFleetForm").slideToggle(500);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'Sub fleet add successfully',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        },
                        error: function(xhr, status, error) {

                        }
                    });
                }
            });

            $(document).on('change', "#aircraft_type_master_id", function() {
                var edit_id = $('#editAircraftTypeId').val() ?? "";
                var aircraft_type_master_id = $(this).val() ?? "";
                if (edit_id == "" && aircraft_type_master_id != "") {
                    $.ajax({
                        url: "{{ route('admin.masterAircraftTypeDetails') }}",
                        method: 'GET',
                        data: {
                            aircraft_type_master_id: aircraft_type_master_id,
                        },
                        success: function(response) {
                            $("#nameInput").val(response.name);
                            $("#iataInput").val(response.iata);
                            $("#icaoInput").val(response.icao);
                            $("#fInput").val(response.config_a);
                            $("#cInput").val(response.config_c);
                            $("#wInput").val(response.config_w);
                            $("#yInput").val(response.config_y);
                            $("#ccmMinInput").val(response.min_ccm);
                            $("#ccmPolicyInput").val(response.policy_ccm);
                            $("#fcmMinInput").val(response.min_fcm);
                            $("#fcmPolicyInput").val(response.policy_fcm);
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to fetching master aircraft type'
                            });
                        }
                    });
                }
            });
        });

        function editAircraftType(id) {
            $.ajax({
                url: '/aircraft-type/edit/' + id,
                type: 'GET',
                success: function(response) {
                    $('#editAircraftTypeId').val(response.id);
                    $("#type_airline_id").val(response.airline_id).trigger('change');
                    $("#aircraft_type_master_id").val(response.aircraft_type_master_id).trigger('change');
                    $("#sub_fleet_id").val(response.sub_fleet_id).trigger('change');
                    $('#nameInput').val(response.name);
                    $('#iataInput').val(response.iata_name);
                    $('#icaoInput').val(response.icao);

                    console.log('Config symbols:', response.config);


                    $('.config-input').val('');

                    // Properly map the config data to the inputs
                    if (response.config) {
                        $('.config-input').each(function() {
                            const inputId = $(this).attr('id');
                            const configKey = inputId.replace('Input', '');

                            if (response.config.hasOwnProperty(configKey)) {
                                $(this).val(response.config[configKey]);
                            }
                        });
                    }

                    // $('#fInput').val(response.config_a);
                    // $('#cInput').val(response.config_c);
                    // $('#wInput').val(response.config_w);
                    // $('#yInput').val(response.config_y);


                    $('#fcmMinInput').val(response.min_fcm);
                    $('#fcmPolicyInput').val(response.policy_fcm);
                    $('#ccmMinInput').val(response.min_ccm);
                    $('#ccmPolicyInput').val(response.policy_ccm);
                    $('#crew').val(response.crew);
                    $('#passenger').val(response.passenger);
                    $('#speed').val(response.speed);
                    $('#ceiling').val(response.ceiling);
                    $('#range').val(response.range);
                    $('#mtow').val(response.mtow);
                    $('#landing_weight').val(response.landing_weight);
                    $("#modalLable").text("Edit Aircraft Type")

                    $('#addAircraftTypeModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching aircraft type:', error);
                }
            });
        }

        function Aircrafttype_save() {
            const id = document.getElementById('editAircraftTypeId').value;
            const sel_airline_id = document.getElementById('sel_airline_id').value;
            const airline_id = document.getElementById('type_airline_id').value;
            const aircraft_type_master_id = document.getElementById('aircraft_type_master_id').value;
            const sub_fleet_id = document.getElementById('sub_fleet_id').value;
            const sub_fleet_name = document.getElementById('sub_fleet_name').value;
            const name = document.getElementById('nameInput').value;
            const iata = document.getElementById('iataInput').value;
            const icao = document.getElementById('icaoInput').value;
            // const f = document.getElementById('fInput').value;
            // const c = document.getElementById('cInput').value;
            // const w = document.getElementById('wInput').value;
            // const y = document.getElementById('yInput').value;
            const fcmMin = document.getElementById('fcmMinInput').value;
            const fcmPolicy = document.getElementById('fcmPolicyInput').value;
            const ccmMin = document.getElementById('ccmMinInput').value;
            const ccmPolicy = document.getElementById('ccmPolicyInput').value;
            const crew = document.getElementById('crew').value;
            const passenger = document.getElementById('passenger').value;
            const speed = document.getElementById('speed').value;
            const ceiling = document.getElementById('ceiling').value;
            const range = document.getElementById('range').value;
            const mtow = document.getElementById('mtow').value;
            const landing_weight = document.getElementById('landing_weight').value;

            const config = {};
            document.querySelectorAll('.config-input').forEach(input => {

                const symbol = input.id.replace('Input', '');
                const cabinType = input.getAttribute('data-symbol');
                config[symbol] = {
                    value: input.value,
                    type: cabinType
                };
            });


            const payload = {
                id: id,
                sel_airline_id: sel_airline_id,
                airline_id: airline_id,
                aircraft_type_master_id: aircraft_type_master_id,
                sub_fleet_id: sub_fleet_id,
                sub_fleet_name: sub_fleet_name,
                name: name,
                iata: iata,
                icao: icao,
                config: config,
                // f: f,
                // c: c,
                // w: w,
                // y: y,
                fcmMin: fcmMin,
                fcmPolicy: fcmPolicy,
                ccmMin: ccmMin,
                ccmPolicy: ccmPolicy,
                crew: crew,
                passenger: passenger,
                speed: speed,
                ceiling: ceiling,
                range: range,
                mtow: mtow,
                landing_weight: landing_weight,
            };

            const method = id ? 'POST' : 'POST';

            $.ajax({
                type: method,
                url: '/aircraft-type/' + (id ? 'update/' + id : 'add'),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: JSON.stringify(payload),
                contentType: 'application/json',
                success: function(response) {

                    if (response.success) {
                        $('#addAircraftTypeModal').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        $("#aircraftTypeForm")[0].reset();
                        $("#type_airline_id").val(null).trigger('change');
                        $("#aircraft_type_master_id").val(null).trigger('change');
                        $("#sub_fleet_id").val(null).trigger('change');

                        $(this).find('input').val('');
                        $('#kt_table_handling_aircraft').DataTable().ajax.reload();

                    } else {
                        alert('could not save aircraft type');
                    }

                }
                // error: function(xhr, status, error) {
                //     console.error('Error' + (id ? 'update' : 'save') + 'aircraft Type:', error);
                //     toastr.error('Failed to ' + (id ? 'update' : 'save') + ' aircraft type');
                // }
            });
        }
    </script>

    <script>
        $(document).on('click', '#btn-set-data', function() {
            $('#aircraftModalData').modal('show');
        });

        $(document).on('click', '#saveAircraftCode', function() {
            var name = $("#aircraft_name").val() ?? "";
            var iata = $("#iata").val() ?? "";
            var icao = $("#icao").val() ?? "";
            var aircraft_type_id = $("#aircraft_data_id").val() ?? "";

            if (iata === "" || icao === "" || aircraft_type_id === "") {
                toastr.error("Error", "All fields are required.");
            } else {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ url('/aircraft-codes') }}",
                    method: 'POST',
                    data: {
                        "name": name,
                        "iata": iata,
                        "icao": icao,
                        "aircraft_type_id": aircraft_type_id
                    },
                    success: function(response) {
                        // Reset form
                        $("#aircraft_name").val("");
                        $("#iata").val("");
                        $("#icao").val("");
                        $("#aircraft_data_id").val(null).trigger('change');

                        // Close modal
                        $("#aircraftModalData").modal('hide');
                        $('#kt_table_handling_aircraft').DataTable().ajax.reload();



                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.iata) toastr.error("Error", errors.iata[0]);
                            if (errors.icao) toastr.error("Error", errors.icao[0]);
                            if (errors.aircraft_type_id) toastr.error("Error", errors.aircraft_type_id[
                                0]);
                        } else {
                            toastr.error("Error", "Something went wrong!");
                        }
                    }
                });
            }
        });
    </script>
@endpush
