<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
    Flight Schedule
    @endsection
    <div class="row">
        <div class="col-md-1">
            @php
                $image_path = ($import_flight_schedule->Airline->picture) ? asset('storage/airline_img/' . $import_flight_schedule->Airline->picture) : asset('storage/airline_img/no_logo.png');
            @endphp
            <img class="logo-img w-125px"src="{{ $image_path }}" alt="">
        </div>
    </div>
    <div class="row">
        @can('Single Flight Detail Create')
            <div class="col-md-2 mt-4">
                <a href="{{ route('occ.createFlightSchedule',$import_flight_schedule->id).'?airline_id='.$import_flight_schedule->airline_id }}">
                <button type="button" class="submitButton w-150px">Create New Schedule</button>
                </a>
            </div>
        @endcan
    </div>
    <div class="navigation mb-0 mt-4">
        <ul class="nav nav-tabs nav-line-tabs mb-4" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#Active" data-bs-toggle="tab" class="active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0" id="activeFlightSchedule">
                    Active
                </a>
            </li>

            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0" role="tab" aria-selected="false" href="#handlingAirport" data-bs-toggle="tab" tabindex="-1">
                    DUS
                </a>
            </li>

            @can('Single Flight Detail Delete')
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0" role="tab" aria-selected="false" href="#Deleted" data-bs-toggle="tab" tabindex="-1">
                        DELETED
                    </a>
                </li>
            @endcan
        </ul>
    </div>
    <div class="tab-content flight-schedule-tab tableStandard">

        <div class="tab-pane fade show active" id="Active" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.flight-schedule.partials.schedule_details.active_flight_schedule')
        </div>

        <div class="tab-pane fade show" id="handlingAirport" role="tabpanel" aria-labelledby="flightsTab-tab">
            handlingAirport
        </div>

        <div class="tab-pane fade show" id="Deleted" role="tabpanel" aria-labelledby="flightsTab-tab">
            Deleted
        </div>
    </div>

    <div class="modal fade modal-lg" id="editFlightModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Flight
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="{{route('occ.sinlgeFlightDetailUpdate')}}" id="createForm" method="POST">
                    @csrf
                    <div class="modal-body" id="editFlightModalBody">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px" for="template_name">Template Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="template_name" id="template_name" autocomplete="off" class="input rounded required" >
                                    <div class="text-danger" id="error_template_name"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    $(document).ready(function(){

        $(document).on('click','.editSchedule',function(){
            var id = $(this).attr('data-id');
            $.ajax({
                type:'GET',
                url:"{{url('/occ/single-flight-detail/edit')}}/"+id,
                success:function(data){
                    $("#editFlightModalBody").html(data);
                    $("#editFlightModal").modal('show');
                }
            });
        });

    });
</script>
@endpush
</x-default-layout>

