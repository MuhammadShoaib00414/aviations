<div class="p-4">
    <h5 class="mb-3">Change Shift for {{ $employee->name ?? 'Employee' }}</h5>

    <form id="changeShiftForm">
        @csrf
        <input type="hidden" name="roster_service_client_id" value="{{ $rosterService->id }}">
        <input type="hidden" name="airport_id" value="{{ $airportId }}">
        <input type="hidden" name="date" value="{{ $date }}">

        <div class="form-group mb-3">
            <label for="shift_id" class="form-label">Select New Shift</label>
            <select class="form-control" name="shift_id" id="shift_id" data-control="select2"
                data-placeholder="Select Shift">
                <option></option>
                @foreach ($shifts as $shift)
                    <option value="{{ $shift->id }}">
                        {{ $shift->shift_name }} ({{ $shift->start_time }} - {{ $shift->end_time }})
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-2">Update Shift</button>
    </form>
</div>

<script>
    $('#changeShiftForm').on('submit', function(e) {
        e.preventDefault();
        $('#loader').show();

        $.ajax({
            url: "{{ url('api/staff-watch/update-shift') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                $('#loader').hide();
                var inputDate = $(".dateFilter").val();
                var airlines = jQuery('#airline').val();
                var airport = jQuery('#airport').val();
                customMethod(inputDate, airlines, airport);
                renderFlasher('success', 'Success', response.message);
                $("#viewStaffModalMain").modal('hide');
                // Optionally refresh table or UI
            },
            error: function(xhr) {
                $('#loader').hide();
                let msg = xhr.responseJSON?.message || 'Failed to update shift.';
                renderFlasher('error', 'Error', msg);
            }
        });
    });
</script>
