<x-default-layout>
    @push('styles')
        <style>
            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            .deleteBtn.w-25px.h-25px.d-flex.align-items-center.justify-content-center.rounded.me-2 {
                cursor: pointer;
            }

            hr {
                margin-top: 18px !important;
            }

            .select2-results__option {
                font-size: 12px
            }

            .select2-container .select2-selection--single .select2-selection__rendered {
                margin-top: 2px !important;
                padding-left: 3px !important;
            }

            .ms-options-wrap {
                display: flex;
                justify-content: center
            }

            #tabreports .select2-container--bootstrap5 .select2-selection__clear {
                right: 1rem !important;
            }
        </style>
    @endpush
    <link rel="stylesheet" href="{{ asset('multiselect/jquery.multiselect.css') }}">
    @section('title')
        Public Holiday
    @endsection
    @include('pages.apps.inner-navbar')

    <div class="row mt-2">
        @can('Departments Public Holiday Create')
            <div class="add-button col-lg-2 col-sm-6  text-md-start mt-1">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#holiday">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Holiday
                </button>
            </div>
        @endcan
        <div class="col-lg-10 col-sm-6 mt-1 ">
            <div class="d-flex justify-content-end exportBtns mt-1">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboard4">Copy to
                            Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel4">Export to
                            Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv4">Export to
                            CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf4">Export to
                            PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">

        <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="example">
            <thead>
                <tr>
                    <th class="text-center align-middle px-5 w-1">No</th>
                    <th class="text-center align-middle px-5">Name</th>
                    <th class="text-center align-middle px-5">Date</th>
                    <th class="text-center align-middle px-5">All Station</th>
                    <th class="text-center align-middle px-5">Created</th>
                    <th class="text-center align-middle px-5">Updated</th>
                    <th class="text-center align-middle px-5">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($publicHolidays as $data)
                    @php
                        // Decode station_id into an array, or default to an empty array if null
                        $stationIds = $data->station_id ? json_decode($data->station_id, true) : [];

                        // Check if stationIds is valid and is an array
                        if (!is_array($stationIds) || empty($stationIds)) {
                            $airportNames = 'No station available';
                        } else {
                            // Fetch airports matching the station IDs
                            $airportss = App\Models\Admin\Airport::whereIn('id', $stationIds)->get();

                            // Prepare a string of airport codes
                            $airportNames = $airportss
                                ->map(function ($airport) {
                                    return "{$airport->iata_code} | {$airport->icao_code} ";
                                })
                                ->implode(', ');
                        }
                    @endphp
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->date }}</td>
                        <td>{{ $airportNames }}</td>

                        @php
                            $createdAt = $data->created_at;
                            $updatedAt = $data->updated_at;
                            // Ensure $createdAt and $updatedAt are instances of DateTime
                            $createdAtObject = new DateTime($createdAt);
                            $updatedAtObject = new DateTime($updatedAt);
                            // Modify the dates
                            $createdAtObject->modify('+2 days');
                            $updatedAtObject->modify('+2 days');
                            // Format the dates
                            $newCreatedAt = $createdAtObject->format('Y-m-d');
                            $newUpdatedAt = $updatedAtObject->format('Y-m-d');
                        @endphp

                        <td>{{ $newCreatedAt }}</td>
                        <td>{{ $newUpdatedAt }}</td>

                        <td class="text-center">
                            <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                @can('Departments Public Holiday Edit')
                                    <button type="button" class="editBtn w-45px rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editpublicholiday{{ $data->id }}">Edit</button>
                                @endcan
                                @can('Departments Public Holiday Delete')
                                    {{-- <button type="button" class="deleteBtn w-45px rounded-end" data-bs-toggle="modal"
                                        data-bs-target="#confirmDelete{{ $data->id }}">Delete</button> --}}
                                    <form action="{{ route('hr.public-holiday.destroy', $data->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete public holiday \'{{ $data->name }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="deleteBtn w-45px rounded-end">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </td>

                    </tr>


                    {{-- <!-- Delete confirmation modal -->
                    <div class="modal fade" id="confirmDelete{{ $data->id }}" tabindex="-1" role="dialog"
                        aria-labelledby="confirmDeleteLabel{{ $data->id }}" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                    <h5 class="modal-title fs-6 text-white fw-light"
                                        id="confirmDeleteLabel{{ $data->id }}">
                                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                            height="35px">
                                        Confirm Delete
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body py-2 p-10"
                                    style="font-size: 18px;font-weight: 500;margin-bottom: 40px;margin-top: 16px;">
                                    Are you sure you want to delete public holiday "{{ $data->name }}"?
                                </div>
                                <div class="modal-footer pt-0">
                                    <!-- Cancel button -->
                                    <button type="button" class="submitButton" data-bs-dismiss="modal"
                                        aria-label="Close">Cancel</button>
                                    <!-- Delete button -->
                                    <form action="{{ route('hr.public-holiday.destroy', $data->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="submitButton submitButton-red">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Edit leave type modal -->
                    <div class="modal fade" id="editpublicholiday{{ $data->id }}" onclick="openEditHolidayModal"
                        tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                    <h5 class="modal-title fs-6 text-white fw-light">
                                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                            height="35px">
                                        Edit Holiday
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body py-2">
                                    <form action="{{ route('hr.public-holiday.update', $data->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-175px">Name</label>
                                                <div class="input-group">
                                                    <input required type="text" name="name" autocomplete="off"
                                                        class="input rounded" value="{{ old('name', $data->name) }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-175px">Abbr</label>
                                                <div class="input-group">
                                                    <input required type="text" name="abbr" autocomplete="off"
                                                        class="input rounded" value="{{ old('abbr', $data->abbr) }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-175px">Station</label>
                                                <div class="input-group">
                                                    <select class="input rounded h-25px select2-holiday"
                                                        name="airline_ids[]" data-close-on-select="false"
                                                        data-placeholder="Select Airport" data-allow-clear="true"
                                                        multiple="multiple">
                                                        @php
                                                            // Decode station_id into an array, or default to an empty array if null
                                                            $stationIds = $data->station_id
                                                                ? json_decode($data->station_id, true)
                                                                : [];

                                                            // Fetch all airports for the dropdown
                                                            $allAirports = App\Models\Admin\Airport::where(
                                                                'handling_airport',
                                                                1,
                                                            )->get();
                                                        @endphp
                                                        @foreach ($allAirports as $airport)
                                                            <option value="{{ $airport->id }}"
                                                                data-icao="{{ $airport->icao_code }}"
                                                                data-iata="{{ $airport->iata_code }}"
                                                                @if (in_array($airport->id, old('airline_ids', $stationIds))) selected @endif>
                                                                {{ $airport->iata_code }} |
                                                                {{ $airport->icao_code }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-175px">Date</label>
                                                <div class="input-group">
                                                    <input required type="text" name="date" autocomplete="off"
                                                        class="input rounded current_date datepicker"
                                                        value="{{ old('date', $data->date) }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12 d-flex mt-4">
                                                <label class="w-175px">Notes</label>
                                                <div class="input-group">
                                                    <textarea name="notes" autocomplete="off" class="input rounded">{{ old('notes', $data->notes) }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer px-0">
                                            <button type="submit"
                                                class="submitButton me-0 h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                                                Changes<i class="fa-save fa-solid"></i></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>

    <form action="{{ route('hr.public-holiday.store') }}" method="POST">
        @csrf
        <div class="modal fade" id="holiday" tabindex="-1" role="dialog" aria-labelledby="holidayLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">

                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add Holiday
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required type="text" name="name" autocomplete="off"
                                        class="input rounded" value="{{ old('name') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Abbr</label>
                                <div class="input-group">
                                    <input required type="text" name="abbr" autocomplete="off"
                                        class="input rounded" value="{{ old('abbr') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Station</label>

                                <div class="input-group">
                                    {{-- <select class="multiselect" name="airline_ids[]" multiple="multiple">
                                        @foreach ($airports as $airport)
                                            <option value="{{ $airport->id }}">
                                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                                            </option>
                                        @endforeach
                                    </select> --}}
                                    <select class="input rounded h-25px" id="airport" name="airline_ids[]"
                                        data-close-on-select="false" data-placeholder="Select Airport"
                                        data-allow-clear="true" multiple="multiple">
                                        <option value="select-all">Select All</option>
                                        @foreach ($airports as $codes)
                                            <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                                data-iata="{{ $codes->iata_code }}">
                                                {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Date</label>
                                <div class="input-group">
                                    <input required type="text" name="date" autocomplete="off"
                                        class="input rounded  current_date datepicker" value="{{ old('date') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Notes</label>
                                <div class="input-group">
                                    <textarea name="notes" autocomplete="off" class="input rounded">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </form>



    @push('scripts')
        {{-- <script src = "https://code.jquery.com/jquery-3.6.0.min.js" ></script> --}}
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('.select2-holiday').select2({
                    placeholder: 'Select Airport',
                    allowClear: true,
                    closeOnSelect: false
                }).trigger('change'); // Force trigger change to apply logic for pre-selected options
            });


                $('.select2-holiday').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatAirportOption,
                    templateSelection: formatAirportSelection,
                    closeOnSelect: false
                });


                function formatAirportOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return $('<div class="airport-option">Select All</div>');
                    } else {
                        return $(
                            '<div class="airport-option">' +
                            '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
                            '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                            '</div>'
                        );
                    }
                }


                function formatAirportSelection(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return "Select All";
                    } else {
                        return option.element.dataset.iata + ' | ' + option.element.dataset.icao; // Display ICAO | IATA
                    }
                }

                $('.select2-holiday').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                function updateSelect2Summary($select) {
                    const selectedData = $select.select2('data');
                    const numSelected = selectedData.length;
                    const allSelected = $select.find('option').not('[value="select-all"]').length === numSelected - 1;

                    $select.find('option[value="select-all"]').prop('selected', allSelected);

                    if (numSelected > 0) {
                        $select.next('span.select2').find('ul').html(function() {
                            return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                        });
                    }
                }

            // Attach listener
            $(document).on('change', '.select2-holiday', function() {
                updateSelect2Summary($(this));
            });

            // Also update on load in case old values are pre-selected
            $(document).ready(function() {
                $('.select2-holiday').each(function() {
                    updateSelect2Summary($(this));
                });
            });
        </script>
        <script>
            $(document).ready(function() {

                $('#airport').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatAirportOption,
                    templateSelection: formatAirportSelection,
                    closeOnSelect: false
                });

                function formatAirportOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return $('<div class="airport-option">Select All</div>');
                    } else {
                        return $(
                            '<div class="airport-option">' +
                            '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
                            '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                            '</div>'
                        );
                    }
                }


                function formatAirportSelection(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return "Select All";
                    } else {
                        return option.element.dataset.iata + ' | ' + option.element.dataset.icao; // Display ICAO | IATA
                    }
                }


                $('#airport').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#airport').on('change', function() {
                    const $select = $(this);
                    const numSelected = $select.select2('data').length;
                    const allSelected = $select.find('option').not('[value="select-all"]').length ===
                        numSelected - 1;

                    $select.find('option[value="select-all"]').prop('selected', allSelected);

                    if (numSelected > 0) {
                        $select.next('span.select2').find('ul').html(function() {
                            return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                        });
                    }
                });
            });
            $('.multiselect').multiselect({
                search: true,
                selectAll: true,
                placeholder: 'Select options',
                selectAllText: 'Select All',
                maxHeight: 200,
                buttonWidth: '100%'
            });
            $(document).ready(function() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                var example4 = $('#example').DataTable({
                    serverSide: false,
                    processing: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    initComplete: function() {
                        const $tableWrapper = $('#example').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    pageLength: 500,
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Public-Holiday",
                            filename: 'Public-Holiday_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Public-Holiday"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Public-Holiday",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.1,
                                    paddingLeft: () => 4,
                                    paddingRight: () => 4
                                };
                            }
                        },
                        {
                            extend: 'copyHtml5', // Add Copy Button
                            text: 'Copy to Clipboard', // Customize button text
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        }
                    ],
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 3
                    }
                });
                // Export to CSV
                $('.exportCsv4').on('click', function() {
                    example4.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel4').on('click', function() {
                    example4.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf4').on('click', function() {
                    example4.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard4').on('click', function() {
                    example4.button('.buttons-copy').trigger();
                });
            });
            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
        </script>
    @endpush
    <script>
        $(document).ready(function() {
            var now = new Date();
            var month = (now.getMonth() + 1).toString().padStart(2, '0');
            var day = now.getDate().toString().padStart(2, '0');
            var today = now.getFullYear() + '-' + month + '-' + day;
            $('.current_dates').val(today);
        });
        $(document).ready(function() {
            $('#search-input').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('#example tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });

        });
    </script>

</x-default-layout>
