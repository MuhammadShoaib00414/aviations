<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
         Flight Schedule
    @endsection

    <div class="navigation my-0 mb-2">
        <ul class="nav nav-tabs nav-line-tabs mb-4 " role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#Flight-Schedule" aria-selected="true"
                    role="tab" tabindex="-1"> <span id="currentTab"></span> Flight Schedule</a>
            </li>
        </ul>

        <div class="">
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="createNew">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                Create Schedule
            </button>

            <a href="{{ route('occ.uploadFlightSchedule') }}" class="text-dark">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2">
                    Upload Schedule
                </button>
            </a>
        </div>
    </div>


    <div class="tab-content flight-schedule-tab tableStandard">
        <div class="row mb-2">
            <div class="col ms-0 searchCol">
                <div class="d-flex align-items-center position-relative my-1">
                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                        class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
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
                                        <select class="form-select form-select-sm form-select-solid"
                                            name="filter_status" id="filter_status">
                                            <option selected="" value="Y">Online</option>
                                            <option value="N">Offline</option>&gt;
                                        </select>
                                    </div>
                                </section>
                                <div class="d-flex justify-content-end">
                                    <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                    <button class="btn-filter-apply btn btn-sm btn-primary"
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- <ul class="nav nav-tabs nav-line-tabs mb-4" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#Active" data-bs-toggle="tab"
                    class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0">
                    Active
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded-0"
                    role="tab" aria-selected="false" href="#Inactive" data-bs-toggle="tab" tabindex="-1">
                    Inactive
                </a>
            </li>
        </ul> -->

        <ul class="nav nav-tabs nav-line-tabs mb-2" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#Active" data-bs-toggle="tab"
                    class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0 active" id="activeFlightSchedule">
                    Active
                </a>
            </li>

            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0" id="inactiveFlightSchedule" role="tab" aria-selected="false" href="#Inactive" data-bs-toggle="tab" tabindex="-1">
                    Draft
                </a>
            </li>
        </ul>

        <div class="tab-pane fade show active" id="Active" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.flight-schedule.partials.active_flight_schedule')
        </div>

        <div class="tab-pane fade show" id="Inactive" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.flight-schedule.partials.inactive_flight_schedule')
        </div>
    </div>

    <div class="modal fade" id="createNewModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Create Schedule
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="{{route('occ.storeUploadFlightSchedule')}}" id="createForm" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="template_name">Template Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="template_name" id="template_name" autocomplete="off" class="input rounded required" >
                                    <div class="text-danger" id="error_template_name"></div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="airline_id">Airline <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="airline_id" id="airline_id" class="input rounded required">
                                        <option value="">Select Airline</option>
                                        @if(count(allAirlines()) > 0)
                                            @foreach(allAirlines() AS $airline)
                                            <option value="{{$airline->id}}">{{$airline->name}}</option>
                                            @endforeach
                                        @endif
                                        <option value="2">Airline 2</option>
                                        <option value="3">Airline 3</option>
                                        <option value="4">Airline 4</option>
                                    </select>
                                    <div class="text-danger" id="error_airline_id"></div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="from_date">From</label>
                                <div class="input-group">
                                    <input type="date" name="from_date" id="from_date" autocomplete="off" class="input rounded required">

                                    <div class="text-danger" id="error_from_date"></div>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="to_date">To</label>
                                <div class="input-group">
                                    <input  type="date" id="to_date" name="to_date" autocomplete="off"
                                        class="input rounded required">
                                    <div class="text-danger" id="error_to_date"></div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="submitButton">Add Folder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    $(document).ready(function(){
        $("#currentTab").text("Active");

        $('.nav-item-inner').click(function(){
            $("#currentTab").text($(this).text());
        });

        $(document).on('click','#createNew',function() {
            $("#createNewModal").modal('show');
        });

        $(document).on('submit','#createForm',function(e) {
            e.preventDefault();
            var url         =   $(this).attr('action');
            var form_fields =   $(this).serializeArray();
            var flag    =   true;

            $.each(form_fields, function( index, field ) {
                var f_name = field.name;
                var f_value = field.value;
                if ($("#"+f_name).hasClass('required') && f_value == '') {
                    flag = false;
                    $("#error_"+f_name).html(f_name+" is required.");
                } else {
                    $("#error_"+f_name).html("");
                }
            });
            if (flag == true) {
                // ShowLoader();
                $.ajax({
                    type:'POST',
                    url:url,
                    data:form_fields,
                    success:function(data){
                        if (data.status == false) {
                            // HideLoader();
                            if (data.error_code == "error_exception") {
                                // ShowNotification(data.message,'failed');
                            } else {
                                $("#error_"+data.error_code).html(data.message);
                            }
                        } else {
                            // HideLoader();
                            $("#createNewModal").modal('hide');
                            $("#createForm")[0].reset();
                            // table.draw();
                            alert(data.message);
                            // ShowNotification(data.message,'success');
                        }
                    }
                });
            }
        });
    })
</script>
@endpush

</x-default-layout>
