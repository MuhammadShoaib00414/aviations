@push('styles')
<style>
    table.terminalsTable tr td {
        white-space: nowrap;
        border: 1px solid #ddd !important;
        padding: 8px;
    }
</style>
@endpush
<div class="add-button  col-11  col-lg-2  text-md-start mt-4">
    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
        data-bs-target="#addairport">
        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
        Add Airport
    </button>
</div>

<div class="row mt-2">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="allAirportSearch" name="datatables-search"
                class="input rounded py-2 w-250px ps-15" placeholder="Search ">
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
<div class=" table-responsive">
    <table class="table mt-4 align-middle tableStandard" id="kt_table_all_airports">
        <thead>
            <tr>
                <th class="text-nowrap px-5" style="width: 15px!important;">No.</th>
                <th class="text-nowrap px-5">Name</th>
                <th class="text-nowrap px-5">City</th>
                <th class="text-nowrap px-5">Country</th>
                <th class="text-nowrap px-5">Time-zone</th>
                <th class="text-nowrap px-5">Terminals</th>
                <th class="no_export" class="text-nowrap px-5">Actions</th> 
                {{-- <th class="text-nowrap px-5">IATA</th>
                <th class="text-nowrap px-5">ICAO</th>
                <th class="text-nowrap px-5">Handling Airports</th>
                <th class="text-nowrap px-5">Staff Locations</th>
                <th class="text-nowrap px-5">Flight Watch</th>
                <th class="text-nowrap px-5">Email Forwarding</th>
                --}}
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div class="modal fade" id="addairport" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add New Airport
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5">

                        <label class="w-175px">Enter ICAO Code</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex">
                        <label class="w-175px">Enter IATA Code</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button class="submitButton w-100px">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addAllTerminalModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{route('admin.airport.terminal.store')}}" id="submitAirportTerminal2">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="addAllTerminalTitle">Add New Terminal</span>
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close"> <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <input type="hidden" name="terminal_airport_id" id="terminal_all_airport_id">
                    <div id="oldAllAirportTerminals"></div>
                    <div class="row newAllAirports">
                        <div class="col-sm-12 d-flex my-2">

                            <label class="w-100px">Terminal:</label>
                            <div class="input-group">
                                <input type="text" name="terminals[]" autocomplete="off" class="input rounded terminals2" value="">
                            </div>
                            <button type="button" class="close rounded-circle deleteBtn removeTerminal2" style="margin-left: 10px;width: 25px !important;height: 25px;display: flex;justify-content: center!important;align-items: center!important;display: none;"><span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>

                        </div>
                    </div>
                    <a href="javascript:void(0)" class="blueBtn rounded fs-7 py-1 px-2 addMoreTerminal2" style="float:right;">Add More</a>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" class="submitButton w-100px">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        $('#allAirportTab').on('click', function () {
            if ($.fn.DataTable.isDataTable('#kt_table_all_airports')) {
                $('#kt_table_all_airports').DataTable().destroy();
            }
            allAirportTable = $('#kt_table_all_airports').DataTable({
                processing: true,
                serverSide: false,
                searching: true,
                enableExport: true,
                paging: true,
                reportName: "Export All Airports",
                pageLength: 100,
                ajax: {
                    type: "GET",
                    url: "{{ route('admin.airport.all_airports') }}",
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: true,
                        class: 'fw-bold'
                    },
                    {
                        data: 'name',
                        class: 'text-nowrap text-start'
                    },
                    {
                        data: 'city',
                        class: 'text-start'
                    },
                    {
                        data: 'country',
                        class: 'text-start'
                    },
                    {
                        data: 'timezone'
                    },
                    // {
                    //     data: 'handling_airports',
                    //     class: 'text-center'
                    // },
                    {
                        orderable: false,
                        searchable: false,
                        data: 'terminals',
                        class: 'text-center'
                    },
                    // {
                    //     data: 'staff_locations',
                    //     class: 'text-center'
                    // },
                    // {
                    //     data: 'flight_watch',
                    //     class: 'text-center'
                    // },
                    // {
                    //     data: 'email_fordwarding',
                    //     class: 'text-center'
                    // },
                    {
                        data: 'actions',
                        class: 'text-center',
                        searchable: false,
                        sortable: false
                    },
                ]
            });

           
            $('#allAirportSearch').on('keyup', function() {
                allAirportTable.search($('#allAirportSearch').val()).draw();
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');
                if (btn.is('.btn-filter-apply')) {
                    allAirportTable.data.filter_status = filter_status.val();
                }
                if (btn.is('.btn-filter-reset')) {
                    allAirportTable.data.filter_status = 'Active';
                    filter_status.eq(1).prop('selected', true);
                }
                allAirportTable.refreshTable();
            });
        });


        $(document).ready(function(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('click','.allAirportTerminal',function(){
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

                $(document).on('click','.addMoreTerminal2',function(){
                    var row = $(this).closest('.modal-body').find('.row').last();
                    var row_clone = row.clone();
                    row_clone.find('input').val('');
                    row.after(row_clone);
                    if($('.terminals2').length > 1){
                        $('.removeTerminal2').css('display','block');
                    }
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
                });


                // $("#submitAirportTerminal2").submit(function(e){
                //     e.preventDefault();
                //     var url = $(this).attr('action');
                //     var form_data = $(this).serialize();
                //     $.ajax({
                //         url: url, // Route to handle the form submission
                //         type: 'POST',
                //         data: form_data, // Serialize the form data
                //         success: function(response) {
                //             if (response.status == false) {
                //                 toastr.error(response.message);
                //             } else {
                //                 $("#submitAirportTerminal2")[0].reset();
                //                 // $("#addAllTerminalModal").modal('hide');
                //                 toastr.success(response.message);
                //                 allAirportTable.ajax.reload();
                //                 // HideLoader();
                //                 // $("#createModal").modal('hide');
                                
                //                 // table.draw();
                //                 // ShowNotification(data.message,'success');
                //             }
                //         },
                //         error: function(xhr, status, error) {
                //             // Handle the error response
                //             console.error(error);
                //             toastr.error(error);
                //         }
                //     });
                // });
            });
        })
    </script>
@endpush
