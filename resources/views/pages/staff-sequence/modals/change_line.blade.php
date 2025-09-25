
    <select name="row_number" required class="form-control row_number" data-control="select2" data-close-on-select="true" >
        <option value="" selected disabled>Select line</option>
    @if($add_line==1)
    @else
        @foreach ($employees as $employee)
            <option value="emp-{{ $employee->id }}" @if($employee_id == $employee->id) selected @endif>{{  $employee->first_name . ' ' . $employee->last_name;}}</option>
        @endforeach
    @endif        
        @foreach ($lines as $line)
        @if($line->row!=0)
            <option value="line-{{ $line->row }}" @if($row == $line->row && $line->row!=0) selected @endif>{{$line->row}}</option>
        @endif
            @endforeach
    </select>

    <hr>
    <button id="saveChanges" type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center manualCreatedMainSubmitBtn  float-end me-0">Save <i class="fa-save fa-solid"></i></button>

        <script>
        $(document).ready(function () {

            $('#saveChanges').on('click', function (event) {
                event.preventDefault();
                $('#loader').show()
                    $.ajax({
                        url: "{{url('api/staff-sequence/change-row-update')}}",
                        type: 'POST',
                        data: {
                            _token                          : '{{ csrf_token() }}',
                            staff_sequences_id              : @json($staff_sequences_id),
                            row_number                      : $('.row_number').val(),
                            airport_id                      : @json($airport_id),
                            employee_id                      : @json($employee_id),
                            date                            : $('.dateFilter').val().split(' - ')[0],
                        },
                        success: function (response) {
                            // Handle success
                            $('#loader').hide();

                            $("#viewModal").modal('hide');
                                var inputDate = $(".dateFilter").val();
                                var airlines    = '';
                                var airport     = jQuery('#airport').val();
                                customMethod(inputDate, airlines, airport);
                                renderFlasher(
                                    'success', // Type (success/error/warning/info)
                                    'Success', // Title
                                    response.message // Message
                                );
                                // toastr.success("Success", response.message, 'Success');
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
                        }
                    });
                
                $('#loader').hide();
            });
        });
    </script>