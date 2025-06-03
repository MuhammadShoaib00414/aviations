<x-default-layout>
    @section('title')
        Equipment History
    @endsection
        <div id="flash-message-container">
            {!! Flasher::render() !!}
            <!-- Initial message rendering if available -->
        </div>
    <div class=" d-flex align-items-start mb-2">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Profile</a></li>
                <li><a href="#" class="secondStep"> Equipment History</a></li>
            </ul>
        </div>
    </div>
    <h2>Equipment ID :{{$equipment_id}}</h2>
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-2 tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Last Location </th>
                    <th class="text-center align-middle text-nowrap px-5">Operating Hours</th>
                    <th class="text-center align-middle text-nowrap px-5">Fuel Consumption</th>
                    <th class="text-center align-middle text-nowrap px-5">Mileage/Usage</th>
                    <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($equipmentHistory as $index => $history)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $history->location ?? '-' }}</td>
                    <td class="text-center">{{ number_format($history->operating_hours, 0) }} hrs</td>
                    <td class="text-center">{{ number_format($history->fuel_consumption, 0) }} gallons</td>
                    <td class="text-center">{{ number_format($history->mileage, 0) }} km</td>
                    <td class="text-center">{{ $history->updated_at ? $history->updated_at->format('Y-m-d') : '-' }}</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn editHistoryBtn rounded-start w-45px"
                                    data-id="{{ $history->id }}"
                                    data-location="{{ $history->location }}"
                                    data-operating_hours="{{ $history->operating_hours }}"
                                    data-mileage="{{ $history->mileage }}"
                                    data-fuel="{{ $history->fuel_consumption }}"
                            >
                                Edit
                            </button>
{{--                            <button class="editBtn rounded-start w-45px" data-id="{{ $history->id }}">Edit</button>--}}
                            <button class="deleteBtn delHistoryBtn rounded-end w-45px" data-id="{{ $history->id }}">Delete</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No history available.</td>
                </tr>
            @endforelse


            </tbody>
        </table>
    </div>


        <div class="modal fade" id="markHour" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <form id="equipment_mark_form">

                        <div class="modal-header darkbluebg text-white px-2 py-0">
                            <h5 class="modal-title fs-6 text-white fw-bold">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                Mark Hours
                            </h5>
                            <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                                    aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body py-2">
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Location</label>
                                    <div class="input-group">
                                        <input type="text" autocomplete="off" class="input rounded" id="eq_location"
                                               value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Operating Hours</label>
                                    <div class="input-group">
                                        <input  type="number" autocomplete="off" class="input rounded" id="eq_operating_hours"
                                                value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px">Mileage/Usage Count</label>
                                    <div class="input-group">
                                        <input  type="number" autocomplete="off" class="input rounded" id="eq_mileage"
                                                value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-225px"> Fuel Consumption</label>
                                    <div class="input-group">
                                        <input  type="number" autocomplete="off" class="input rounded" id="eq_fuel_consumption"
                                                value="">
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer pt-0">
                            <button type="submit"
                                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                                    class="fa-save fa-solid"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


</x-default-layout>
<script>

    $(document).on('click', '.delHistoryBtn', function () {
        let id = $(this).data('id');

        if (confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                url: `/delete-equipment-history/${id}`,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                       location.reload();
                    }else{
                        $('#flash-message-container').html(response.flasher);

                    }

                },
                error: function (xhr) {
                    alert(xhr.responseJSON.message || 'An error occurred.');
                }
            });
        }
    });


    let editId = null;

    $(document).on('click', '.editHistoryBtn', function () {
        editId = $(this).data('id'); // store the ID

        $('#eq_location').val($(this).data('location'));
        $('#eq_operating_hours').val($(this).data('operating_hours'));
        $('#eq_mileage').val($(this).data('mileage'));
        $('#eq_fuel_consumption').val($(this).data('fuel'));

        $('#markHour').modal('show');
    });

    $('#equipment_mark_form').on('submit', function (e) {
        e.preventDefault();

        let formData = {
            location: $('#eq_location').val(),
            operating_hours: $('#eq_operating_hours').val(),
            mileage: $('#eq_mileage').val(),
            fuel_consumption: $('#eq_fuel_consumption').val(),
            _token: $('meta[name="csrf-token"]').attr('content') // Laravel CSRF
        };

        $.ajax({
            url: `/equipment-history/update/${editId}`,
            method: 'POST',
            data: formData,
            success: function (res) {
                $('#flash-message-container').html(res.flasher);
                $('#markHour').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                alert(xhr.responseJSON.message || 'Update failed.');
            }
        });
    });

</script>
