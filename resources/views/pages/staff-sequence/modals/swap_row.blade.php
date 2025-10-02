<div class="row">
    <div class="col-6">
        <label for="">From</label>
        <select name="row_number_from" required class="form-control row_number_from">
            <option value="" selected disabled>Select line</option>
            @foreach ($lines as $line)
                <option @if ($row == $line->row) selected @endif>{{ $line->row }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6">
        <label for="">To</label>
        <select name="row_number_to" required class="form-control row_number_to">
            <option value="" selected disabled>Select line</option>
            @foreach ($lines as $line)
                <option>{{ $line->row }}</option>
            @endforeach
        </select>
    </div>
</div>

<hr>
<button id="saveChanges" type="submit"
    class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center manualCreatedMainSubmitBtn  float-end me-0">Save
    <i class="fa-save fa-solid"></i></button>

<script>
    $(document).ready(function() {

        $('#saveChanges').on('click', function(event) {
            event.preventDefault();
            $('#loader').show()
            $.ajax({
                url: "{{ url('api/staff-sequence/swap-row-update') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    staff_sequences_id: @json($staff_sequences_id),
                    row_number_from: $('.row_number_from').val(),
                    row_number_to: $('.row_number_to').val(),
                    airport_id: @json($airport_id),
                    date: $('.dateFilter').val().split(' - ')[0],
                },
                success: function(response) {

                    // Handle success
                    $('#loader').hide();

                    $("#viewModal").modal('hide');
                    var inputDate = $(".dateFilter").val();
                    var airlines = '';
                    var airport = jQuery('#airport').val();
                    customMethod(inputDate, airlines, airport);
                    renderFlasher(
                        'success', // Type (success/error/warning/info)
                        'Success', // Title
                        "Roster created successfully." // Message
                    );
                    // toastr.success("Success", "Roster created successfully.", 'Success');
                },
                error: function(xhr) {
                    $('#loader').hide();
                    // Handle error
                    if (xhr.status === 422) {
                        let errors = JSON.parse(xhr.responseText).errors;
                        let errorMessage = '';
                        for (let key in errors) {
                            errorMessage += errors[key].join('<br>');
                        }
                        $('#reportResult').html('<div class="alert alert-danger">' +
                            errorMessage + '</div>');
                    } else {
                        console.log(xhr.responseText);
                        alert('An error occurred. Please try again.');
                    }
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        "something went wrong." // Message
                    );
                    // toastr.error("Error", "something went wrong.", 'error');
                }
            });

            $('#loader').hide();
        });
    });
</script>
