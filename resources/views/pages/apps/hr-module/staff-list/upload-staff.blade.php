<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @section('title')
        Upload Staff
    @endsection
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Upload Staff</a></li>
            </ul>
        </div>
    </div>

    <form>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <div class="row">
            <div class="col-sm-8 d-flex mt-4 ms-4">
                <label class="w-175px">Excel File</label>
                <div class="input-group me-6">
                    <input id="file" name="file" type="file" accept=".xlsx, .xls"
                        class="rounded input w-200px">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <button type="submit"
                    class="submitButton uploadButton h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                    Upload <i class="ki-duotone ki-exit-up text-white fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </button>
            </div>
        </div>
    </form>

    <div class="data-table table-responsive align-middle mt-3">
        <h4>Template</h4>
        <div class="row tempHeader BlueBg text-Light w-100">
            <div class="col-11">
                <h5 class="text-light mt-2 ms-2">Uploaded Staff</h5>
            </div>
        </div>
        <table class="table align-middle tableStandard mt-4">
            <thead class="text-center">
                <tr class="align-middle">
                    <th class="px-5 text-nowrap">Staff Number</th>
                    <th class="px-5 text-nowrap">First Name</th>
                    <th class="px-5 text-nowrap">Last Name</th>
                    <th class="px-5 text-nowrap">DOB</th>
                    <th class="px-5 text-nowrap">DOJ</th>
                    <th class="px-5 text-nowrap">Cost Center</th>
                    <th class="px-5 text-nowrap">Station</th>
                    <th class="px-5 text-nowrap">Email</th>
                    <th class="px-5 text-nowrap">Department</th>
                    <th class="px-5 text-nowrap">Position</th>
                    <th class="px-5 text-nowrap">Gender</th>
                </tr>
            </thead>
            <tbody id="staffTableBody">
                <!-- Rows will be appended here -->
            </tbody>
        </table>
    </div>

</x-default-layout>

<script type="text/javascript">
    $(document).ready(function() {
        $('.uploadButton').on('click', function(e) {

            e.preventDefault();
            let formData = new FormData();
            let file = $('#file')[0].files[0];

            if (!file) {
                alert('Please choose an Excel file!');
                return;
            }

            formData.append('file', file);

            $.ajax({
                url: "{{ url('hr/staff/upload') }}",
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content') // Add the CSRF token here
                },
                success: function(response) {
                    // Clear the existing table rows
                    $('#staffTableBody').empty();
                    // Append new data
                    response.slice(1).forEach(function(row) {
                        $('#staffTableBody').append(
                            '<tr>' +
                            '<td>' + row[0] + '</td>' + // Staff Number
                            '<td>' + row[1] + '</td>' + // First Name
                            '<td>' + row[2] + '</td>' + // Last Name
                            '<td>' + row[3] + '</td>' + // DOB
                            '<td>' + row[4] + '</td>' + // DOJ
                            '<td>' + row[5] + '</td>' + // Cost Center
                            '<td>' + row[6] + '</td>' + // Station
                            '<td>' + row[7] + '</td>' + // Email
                            '<td>' + row[8] + '</td>' + // Department
                            '<td>' + row[9] + '</td>' + // Position
                            '<td>' + row[10] + '</td>' + // Gender
                            '</tr>'
                        );
                    });

                },
                error: function(err) {
                    alert('Error uploading file.');
                }
            });
        });


    });
</script>
