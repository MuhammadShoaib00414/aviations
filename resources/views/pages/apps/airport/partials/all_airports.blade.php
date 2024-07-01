@push('styles')
<style>
    .w-12 {
        width:12px !important;
    }

    .w-183px {
        width:183px !important;
    }
    table.terminalsTable tr td {
        white-space: nowrap;
        border: 1px solid #ddd !important;
        padding: 8px;
    }
</style>
@endpush



<div class="add-button  col-11  col-lg-2  text-md-start mt-4">
    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 addAirport">
        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
        Add Airport
    </button>
</div>
<div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
    <div class="width100 d-flex ">
        <div class="col-sm-1 w-125px ps-1 d-flex">
            <input class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px aaSelectAllCheckbox" flight-for="Live" type="checkbox" id="aaSelectAllCheckbox" aria-label="Select All">
            <label style="margin-top: 2.1rem !important;font-size: 20px;margin: 0px;" for="aaSelectAllCheckbox">Select All</label>
        </div>
        <div class="col-sm-4 ps-1 mt-4">
            <button type="button" class="deleteBtn rounded fs-7 py-1 aaDeleteSelectAllCheckbox" action-from="Live">Delete selected airports</button>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="allAirportSearch" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search ">
        </div>
    </div>
    <div class="col-sm-5 mt-1 ">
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
                            <label class="form-label fs-5 fw-semibold mb-3">Listing:</label>
                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                <select class="form-select form-select-sm form-select-solid" name="listing" id="listing">
                                    <option selected="" value="Paginated">Paginated </option>
                                    <option value="All">Toggle All</option>&gt;
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button class="listingReset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                            <button class="btn btn-sm btn-primary listingApply" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class=" table-responsive">
    <table class="table mt-4 align-middle tableStandard" id="kt_table_all_airports">
        <thead>
            <tr>
                <th class="text-nowrap px-5 w-12">Sel</th>
                <th class="text-nowrap px-5 w-12">No</th>
                <th class="text-nowrap px-5">Name</th>
                <th class="text-nowrap px-5">IATA</th>
                <th class="text-nowrap px-5">ICAO</th>
                <th class="text-nowrap px-5">LID</th>
                <th class="text-nowrap px-5">Elevation</th>
                <th class="text-nowrap px-5">City</th>
                <th class="text-nowrap px-5">Country</th>
                <th class="text-nowrap px-5">Time-zone</th>
                <th class="no_export" class="text-nowrap px-5">Actions</th> 
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div class="modal fade" id="editAirportModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-ligh" id="editAirportTitle">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Edit Airport
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="updateAirportForm" action="{{route('admin.airport.updateAirport')}}">
                <div class="modal-body py-2" id="editAirportFormBody">
                    
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" class="submitButton w-100px">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        
        var serverSideProcessing = true;
        var allAirportTable; // Global variable to hold DataTable instance

        function initializeAllAirportDataTable() {
            if ($.fn.DataTable.isDataTable('#kt_table_all_airports')) {
                $('#kt_table_all_airports').DataTable().destroy();
            }

            allAirportTable = $('#kt_table_all_airports').DataTable({
                processing: true,
                serverSide: serverSideProcessing,
                searching: true,
                enableExport: true,
                paging: true, // Enable pagination
                pageLength: 500, // Default page length
                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]], // Include "All" for displaying all records
                ajax: {
                    type: "GET",
                    url: "{{ route('admin.airport.all_airports') }}",
                },
                order: [[2, 'asc']], // Default order by the 'name' column
                columns: [
                    { data: 'sel',class:'w-12', searchable: false, sortable: false },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold w-12'
                    },
                    {
                        data: 'name',
                        class: 'text-nowrap text-start'
                    },
                    {
                        data: 'iata_code'
                    },
                    {
                        data: 'icao_code'
                    },
                    {
                        data: 'local_code'
                    },
                    {
                        data: 'elevation_ft'
                    },
                    {
                        data: 'city',
                        class: 'text-start'
                    },
                    {
                        data: 'country',
                        class: 'text-start',
                        sortable: false
                    },
                    {
                        data: 'timezone'
                    },
                    {
                        data: 'actions',
                        class: 'text-center',
                        searchable: false,
                        sortable: false
                    },
                ],
                // Callback to handle processing after DataTable initialization
                initComplete: function () {
                    // Event listener for changing page length
                    $('#kt_table_all_airports').on('length.dt', function (e, settings, len) {
                        // If "All" option is selected, load all records
                        if (len === "All") {
                            allAirportTable.page.len(allAirportTable.rows().count()).draw();
                            allAirportTable.search('').draw();
                        }
                    });
                }
            });
        }

        $(document).ready(function(){
            $('#allAirportSearch').on('focusout', function() {
                allAirportTable.search($('#allAirportSearch').val()).draw();
            });

            
            $('#allAirportTab').on('click', function () {
                initializeAllAirportDataTable();
            });


            $(document).on('click', '.listingApply, .listingReset', function(e) {
                const btn = $(e.currentTarget);
                const listing = $('[name="listing"]');
                
                if (btn.hasClass('listingApply')) {
                    if (listing.val() == 'Paginated') {
                        serverSideProcessing = true;
                    } else {
                        serverSideProcessing = false;
                    }
                    initializeAllAirportDataTable();
                }
                
                if (btn.hasClass('listingReset')) {
                    serverSideProcessing = true;
                    initializeAllAirportDataTable();
                    listing.eq(1).prop('selected', true);
                }
            });

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('click','.editAirport',function(){
                var id = $(this).attr('data-id');
                var title = $(this).attr('data-title');
                var url = $(this).attr('href');
                $('#editAirportTitle').text('Edit '+title);
                $.ajax({
                    url: url,
                    success: function(response) {
                        $("#editAirportFormBody").html(response);
                        $('[data-control="select2"]').select2({ dropdownParent: "#updateAirportForm" })
                        $('#editAirportModal').modal('show');
                        if($('.terminals2').length > 1){
                            $('.removeTerminal2').css('display','block');
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                        console.error(error);
                        toastr.error(error);
                    }
                });
            });

            $(document).on('submit','#updateAirportForm',function(e){
                e.preventDefault(); // Prevent default form submission

                var url = $(this).attr('action');
                var form_data = $(this).serialize();

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: form_data,
                    success: function(response) {
                        if (response.status === false) {
                            toastr.error(response.message);
                        } else {
                            $("#editAirportModal").modal('hide');
                            $('#updateAirportForm')[0].reset();
                            toastr.success(response.message);
                            allAirportTable.ajax.reload(); // Reload the DataTable
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        toastr.error(error);
                    }
                });
            })

            $(document).on('click','.addMoreTerminal2',function(){
                var row = $(this).closest('.modal-body').find('.newAirports2').last();
                var row_clone = row.clone();
                row_clone.find('input').val('');
                row.after(row_clone);
                if($('.terminals2').length > 1){
                    $('.t-lable').closest('col-sm-12').addClass('d-flex');
                    $('.t-lable').removeClass('w-175px');
                    $('.t-lable').addClass('w-183px');
                    $('.removeTerminal2').css('display','block');
                }
            });

            $(document).on('click','.removeTerminal2',function(){
                
                $(this).closest('.row').remove();
                if($('.terminals2').length < 2){
                    $('.t-lable').closest('row').find('.col-sm-12').removeClass('d-flex');
                    $('.t-lable').removeClass('w-183px');
                    $('.t-lable').addClass('w-175px');
                    $('.removeTerminal2').css('display','none');
                }
            });
            /*$(document).on('click','.allAirportTerminal',function(){
                var airport_id = $(this).attr('data-id');
                var airport_name = $(this).attr('airport-name');

                $.ajax({
                    url: "{{url('admin/airport/terminals/')}}/"+airport_id, // Route to handle the form submission
                    type: 'GET',
                    success: function(response) {
                        $("#oldAllAirportTerminals").empty();
                        $("#oldAllAirportTerminals").html(response);
                        if($('.terminals2').length > 1){
                            $('.removeTerminal2').css('display','block');
                        }
                        $("#terminal_all_airport_id").val(airport_id);
                        $('.newAllAirports').not(':first').remove();
                        $('.newAllAirports input').val('');                        
                        $("#addAllTerminalTitle").text(airport_name+" Terminal");
                        $("#addAllTerminalModal").modal('show');
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                        toastr.error(error);
                    }
                });
            });

            
            
            $(document).on('click','.removeTerminal2',function(){
                var id = $(this).attr('data-id');
                if(id != undefined){
                    $.ajax({
                        url: "{{route('admin.airport.terminal.airportTerminalDelete')}}",
                        type: 'POST',
                        data: {id:id},
                        success: function(response) {
                            allAirportTable.ajax.reload();
                        },
                        error: function(xhr, status, error) {
                            // Handle the error response
                            console.error(error);
                            toastr.error(error);
                        }
                    });
                }
                $(this).closest('.row').remove();
                if($('.terminals2').length < 2){
                    $('.removeTerminal2').css('display','none');
                }
            });

            $('#submitAirportTerminal2').off('submit').on('submit', function(e) {
                e.preventDefault(); // Prevent default form submission

                var url = $(this).attr('action');
                var form_data = $(this).serialize();

                $.ajax({
                    url: url, // Route to handle the form submission
                    type: 'POST', // Ensure POST method
                    data: form_data, // Serialize the form data
                    success: function(response) {
                        if (response.status === false) {
                            toastr.error(response.message);
                        } else {
                            $("#addAllTerminalModal").modal('hide');
                            $('#submitAirportTerminal2')[0].reset();
                            toastr.success(response.message);
                            allAirportTable.ajax.reload(); // Reload the DataTable
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        toastr.error(error);
                    }
                });
            });*/

            $(document).on('click','.deleteAirport',function(){
                var id = $(this).attr('data-id');
                var url = $(this).attr('data-url');
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {id:id},
                    success: function(response) {
                        if (response.status == false) {
                            toastr.error(response.message);
                        } else {
                            toastr.success(response.message);
                            allAirportTable.ajax.reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                        console.error(error);
                        toastr.error(error);
                    }
                });
            });

            $('.aaSelectAllCheckbox').change(function(){
                $('.aa-select-checkbox').prop('checked', $(this).prop('checked'));
            });

            $(document).on('change', '.select-checkbox', function() {
                var flight_for = $(this).attr('flight-for');

                if ($('.aa-select-checkbox:checked').length === $('.aa-select-checkbox').length) {
                    $(".aaSelectAllCheckbox").prop('checked', true);
                } else {
                    $(".aaSelectAllCheckbox").prop('checked', false);
                }
            });

            $(document).on('click','.aaDeleteSelectAllCheckbox',function(){
                var checkedIds = [];
                $('.aa-select-checkbox:checked').each(function(){
                    checkedIds.push($(this).val());
                });
                if(checkedIds.length > 0) {
                    if(confirm('Are you sure you want to delete?')){
                        $.ajax({
                            url: "{{route('admin.airport.deleteMultipleAirport')}}",
                            method: 'POST',
                            data: {
                                'airport_ids': checkedIds
                            },
                            success: function(data) {
                                if (data.status == false) {
                                    toastr.error(data.message);
                                } else {
                                    toastr.success(data.message);
                                    $(".aaSelectAllCheckbox").prop('checked', false);
                                    allAirportTable.ajax.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                    .responseJSON.message : "Failed to remove flight";
                                toastr.error("Error", errorMessage, '');
                            }
                        });
                    }
                } else {
                    toastr.error("Please checked the checkbox first");
                }
            });
        })
    </script>
@endpush
