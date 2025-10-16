<link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<ul class="nav nav-tabs nav-line-tabs px-3" role="tablist">
    @can('Permissions System Access Authorized Airports View')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative active"
                href="#auth-airport" id="AuthAirportTabBtn">
                {{ __('Authorized Airports') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan
    @can('Permissions System Access Authorized Airlines View')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative" href="#auth-airline"
                id="AuthAirlineTabBtn">
                {{ __('Authorized Airlines') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan

</ul>
<div class="tab-content">
    @can('Permissions System Access Authorized Airports View')
        <div class="tab-pane fade active show" id="auth-airport" role="tabpanel">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card p-5">
                        <div class="card-body p-0">
                            @can('Permissions System Access Authorized Airports Create')
                                <form id="AirportSelectionForm">
                                    <div class="row justify-content-center pb-3">
                                        <!-- Airport Dropdown -->
                                        <div class="col-lg-2 col-sm-6 mx-2  ">
                                            <label class="ps-2">Airport</label>
                                            <div class="d-flex">
                                                <div class="input-group justify-content-center">
                                                    <select class="input rounded h-25px" id="permission-airport-select"
                                                        name="airport_id[]" data-close-on-select="false"
                                                        data-placeholder="Select Airport" data-allow-clear="true"
                                                        multiple="multiple">
                                                        <option value="select-all">Select All</option>
                                                        @foreach ($AllHandlingairports as $codes)
                                                            <option value="{{ $codes->id }}"
                                                                data-icao="{{ $codes->icao_code }}"
                                                                data-iata="{{ $codes->iata_code }}">
                                                                {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col mt-5">

                                            <button type="submit" id="submitSelection"
                                                class="submitButton py-3 mt-3 mb-1 submitButton-green d-flex justify-content-between align-items-center w-95px float-end me-0">
                                                Save
                                                <i class="fa-save fa-solid"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endcan
                            <div class="col-sm-5 d-flex align-items-center ps-6">
                                @can('Permissions System Access Authorized Airports Delete')
                                    <input class="border border-1 ms-1 mt-n1 border-black select-all-checkbox h-15px w-15px"
                                        flight-for="Live" type="checkbox" id="selectAllAirportCheckbox" aria-label="Select All">
                                    <label class="fs-5 mt-n3 ms-3" for="selectAllAirportCheckbox">Select All</label>
                                    <button type="button" class="deleteBtn rounded fs-7 py-1 ms-5 h-30px"
                                        id="deleteAllCheckedAuthAirport">Delete
                                        selected Authorized Airport</button>
                                @endcan

                            </div>

                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="data-tables table-responsive align-middle">
                                        <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
                                            id="AuthAirportTable">
                                            <thead>
                                                <tr>
                                                    <th class="">Sel</th>
                                                    <th class="align-middle">No</th>
                                                    <th class="align-middle">IATA</th>
                                                    <th class="align-middle">ICAO</th>
                                                    <th class="align-middle">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    @endcan
    @can('Permissions System Access Authorized Airlines View')
        <div class="tab-pane fade" id="auth-airline" role="tabpanel">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card p-5">
                        <div class="card-body p-0">
                            @can('Permissions System Access Authorized Airlines Create')
                                <form id="AirlineSelectionForm">
                                    <div class="row justify-content-center pb-3">
                                        <!-- Airline Dropdown -->
                                        <div class="col-lg-2 col-sm-6 mx-2">
                                            <label class="ps-2">Airline</label>
                                            <div class="d-flex">
                                                <div class="input-group justify-content-center">
                                                    <select autocomplete="off" class="input rounded" name="airline_id[]"
                                                        data-close-on-select="false" data-placeholder="Select Options"
                                                        data-allow-clear="true" id="permission-airline-select"
                                                        multiple="multiple">
                                                        <option value="select-all" class="airline-option">select all</option>
                                                        @foreach ($allAirlines as $airline)
                                                            <option value="{{ $airline->id }}" class="airline-option"
                                                                data-icao="{{ $airline->icao }}"
                                                                data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                                                <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span>
                                                                |
                                                                <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- Submit Button -->
                                        <div class="col mt-5">

                                            <button type="submit" id="submitSelection"
                                                class="submitButton py-3 mt-3 mb-1 submitButton-green d-flex justify-content-between align-items-center w-95px float-end me-0">
                                                Save
                                                <i class="fa-save fa-solid"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endcan
                            <div class="col-sm-5 d-flex align-items-center ps-6">
                                @can('Permissions System Access Authorized Airlines Delete')
                                    <input class="border border-1 ms-1 mt-n1 border-black select-all-checkbox h-15px w-15px"
                                        flight-for="Live" type="checkbox" id="selectAllAirlineCheckbox"
                                        aria-label="Select All">
                                    <label class="fs-5 mt-n3 ms-3" for="selectAllAirlineCheckbox">Select All</label>
                                    <button type="button" class="deleteBtn rounded fs-7 py-1 ms-5 h-30px"
                                        id="deleteAllCheckedAuthAirline">Delete
                                        selected Authorized Airlines</button>
                                @endcan

                            </div>




                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="data-tables table-responsive align-middle">
                                        <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
                                            id="AuthAirlineTable">
                                            <thead>
                                                <tr>
                                                    <th class="">Sel</th>
                                                    <th class="align-middle">No</th>
                                                    <th class="align-middle">Name</th>
                                                    <th class="align-middle">ICAO</th>
                                                    <th class="align-middle">IATA</th>
                                                    <th class="align-middle">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    @endcan

</div>

@push('scripts')
    <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#permission-airline-select').select2({

                dropdownAutoWidth: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption,
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "select all") {
                    var $option = $('<div class="airline-option">Select All</div>');
                } else {
                    var $option = $(
                        '<div class="airline-option">' +
                        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                        '</span> | ' +
                        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        option.text.split('|')[2].trim() +
                        '</div>'
                    );
                }
                return $option;
            }

            $('#permission-airline-select').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#permission-airline-select').on('change', function() {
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

            $('#permission-airport-select').select2({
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
                    return option.element.dataset.icao + ' | ' + option.element.dataset.iata; // Display ICAO | IATA
                }
            }


            $('#permission-airport-select').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#permission-airport-select').on('change', function() {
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

            function AuthAirport() {
                if ($.fn.DataTable.isDataTable('#AuthAirportTable')) {
                    $('#AuthAirportTable').DataTable().destroy();
                }

                AuthAirportTable = $('#AuthAirportTable').DataTable({
                    processing: true,
                    serverSide: false,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,

                    ajax: {
                        url: "{{ route('hr.EmployeeAuthAirportData') }}",
                        data: {
                            employee_id: {{ $employee->id }},
                        },
                        type: 'GET',
                    },
                    columns: [{

                            data: 'sel',
                            name: 'sel'
                        }, {
                            data: 'DT_RowIndex',
                            searchable: false,
                            sortable: true,
                        }, // No (Serial Number)
                        {
                            data: 'iata',
                            name: 'iata'
                        },
                        {
                            data: 'icao',
                            name: 'icao'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],

                });
            }

            $(document).on('click', '#SystemPermissionTabBtn', function() {
                AuthAirport();
            });

            function AuthAirline() {
                if ($.fn.DataTable.isDataTable('#AuthAirlineTable')) {
                    $('#AuthAirlineTable').DataTable().destroy();
                }

                AuthAirlineTable = $('#AuthAirlineTable').DataTable({
                    processing: true,
                    serverSide: false,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    ajax: {
                        url: "{{ route('hr.EmployeeAuthAirlineData') }}",
                        data: {
                            employee_id: {{ $employee->id }},
                        },
                        type: 'GET',
                    },
                    columns: [{
                            data: 'sel',
                            name: 'sel'
                        }, {
                            data: 'DT_RowIndex',
                            searchable: false,
                            sortable: true,
                        }, // No (Serial Number)
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'iata',
                            name: 'iata'
                        },
                        {
                            data: 'icao',
                            name: 'icao'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],

                });
            }

            $('#selectAllAirportCheckbox').on('change', function() {
                var isChecked = $(this).prop('checked');
                $('input[class^="select-airport-checkbox"]').prop('checked', isChecked);
            });

            $('#deleteAllCheckedAuthAirport').on('click', function() {
                var selectedIds = [];

                $('input[class^="select-airport-checkbox"]:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    alert('Please select at least one airport to delete');
                    return;
                }
                var result = confirm("Are you sure you want to delete selected airports?");

                if (result) {
                    $.ajax({
                        url: "{{ route('hr.DeleteMultipleEmployeeAuthAirport') }}",
                        type: 'DELETE',
                        data: {
                            ids: selectedIds,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                AuthAirport();
                                $('#selectAllAirportCheckbox').prop('checked', false)

                            }
                        },
                        error: function(xhr, status, error) {
                            $('#flash-message-container').html(xhr.responseJSON.flasher);
                        }
                    });
                }
            });

            $(document).on('click', '#AuthAirlineTabBtn', function() {
                AuthAirline();
            });

            $(document).on('click', '#AuthAirportTabBtn', function() {
                AuthAirport();
            });




            $('#AirportSelectionForm').submit(function(event) {
                event.preventDefault();
                let element = $(this);
                var formData = new FormData(element[0]);
                formData.append('employee_id', {{ $employee->id }});

                $.ajax({
                    url: '{{ route('hr.SaveEmployeeAuthAirport') }}',
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        if (response.status) {
                            AuthAirport();
                            $('#permission-airport-select').val('').trigger('change');
                            window.location.href =
                                "{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id), 'source' => 'permission_tab']) }}"
                        }


                    }

                })
            })

            $(document).on('click', '.AuthAirportDeleteBtn', function() {
                var id = $(this).data('id');
                if (confirm('Are you sure you want to delete this record?')) {
                    $.ajax({
                        url: '{{ route('hr.DeleteEmployeeAuthAirport') }}',
                        type: 'delete',
                        data: {
                            id: id,
                        },
                        success: function(response) {
                            AuthAirport();
                            $('#flash-message-container').html(response.flasher);

                        },
                        error: function() {
                            alert('Error deleting record!');
                        }
                    });
                }
            });

            $('#selectAllAirlineCheckbox').on('change', function() {
                var isChecked = $(this).prop('checked');
                $('input[class^="select-airline-checkbox"]').prop('checked', isChecked);
            });

            $('#deleteAllCheckedAuthAirline').on('click', function() {
                var selectedIds = [];

                $('input[class^="select-airline-checkbox"]:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    alert('Please select at least one airline to delete');
                    return;
                }
                var result = confirm("Are you sure you want to delete selected airlines?");

                if (result) {
                    $.ajax({
                        url: "{{ route('hr.DeleteMultipleEmployeeAuthAirline') }}",
                        type: 'DELETE',
                        data: {
                            ids: selectedIds,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                AuthAirline();
                                $('#selectAllAirlineCheckbox').prop('checked', false)

                            }
                        },
                        error: function(xhr, status, error) {
                            $('#flash-message-container').html(xhr.responseJSON.flasher);
                        }
                    });
                }
            });

            $('#AirlineSelectionForm').submit(function(event) {
                event.preventDefault();
                let element = $(this);
                var formData = new FormData(element[0]);
                formData.append('employee_id', {{ $employee->id }});

                $.ajax({
                    url: '{{ route('hr.SaveEmployeeAuthAirline') }}',
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        if (response.status) {
                            AuthAirline();
                            $('#permission-airline-select').val('').trigger('change');
                            window.location.href =
                                "{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id), 'source' => 'permission_tab']) }}"
                        }


                    }

                })
            })

            $(document).on('click', '.AuthAirlineDeleteBtn', function() {
                var id = $(this).data('id');
                if (confirm('Are you sure you want to delete this record?')) {
                    $.ajax({
                        url: '{{ route('hr.DeleteEmployeeAuthAirline') }}',
                        type: 'delete',
                        data: {
                            id: id,
                        },
                        success: function(response) {
                            AuthAirline();
                            $('#flash-message-container').html(response.flasher);

                        },
                        error: function() {
                            alert('Error deleting record!');
                        }
                    });
                }
            });

        });
    </script>
@endpush
