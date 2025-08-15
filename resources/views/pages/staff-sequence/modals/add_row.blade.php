<div class="row">
    <div class="col-12">
        <label for="">Add Row</label>
        <select name="after_row" required class="form-control after_row">
            <option value="" selected disabled>Select line</option>
            @foreach ($lines as $line)
                <option @if($row == $line->row) selected @endif>{{ $line->row}}</option>
            @endforeach
        </select>
    </div>
</div>

<hr>
<button id="saveChanges" type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center manualCreatedMainSubmitBtn  float-end me-0">Save <i class="fa-save fa-solid"></i></button>

<script>
    $(document).ready(function () {

        $('#saveChanges').on('click', function (event) {
            event.preventDefault();
            $('#loader').show()
                $.ajax({
                    url: "{{url('api/staff-sequence/add-row-update')}}",
                    type: 'POST',
                    data: {
                        _token             : '{{ csrf_token() }}',
                        staff_sequences_id : @json($staff_sequences_id),
                        airport_id : @json($airport_id),
                        after_row          : $('.after_row').val(),
                        date          : $('.dateFilter').val(),
                    },
                    success: function (response) {

                        // Handle success
                        $('#loader').hide();

                        $("#viewModal").modal('hide');
                            var inputDate = $(".dateFilter").val();
                            var airlines    = '';
                            var airport     = jQuery('#airport').val();
                            customMethod(inputDate, airlines, airport);
                            // toastr.success("Success", " created successfully.", 'Success');
                            renderFlasher(
                                'success', // Type (success/error/warning/info)
                                'Success', // Title
                                `Row Added Successfully.` // Message
                            );
                    },
                    error: function (xhr) {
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
                        toastr.error("Error", "something went wrong.", 'error');
                    }
                });
            
            $('#loader').hide();
        });
    });
</script>