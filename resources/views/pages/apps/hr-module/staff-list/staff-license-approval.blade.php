@push('script-page')
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>
@endpush


<div class="row">
    <div class="col-xl-12">
        <div class="card p-5">
            @if (\Auth::user()->type === 'admin')
                <div class="row">
                    <div class="col">
                        <button class="submitButton w-175px" id="attachLicenseBtn">Attach License Approval
                        </button>
                    </div>
                </div>
            @endif
            <div class="data-table table-responsive  ">
                <table class="table tableStandard table-bordered border-dark mt-2 align-middle" id="attachLicensesTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            <th class="align-middle px-5 text-nowrap">License Approvals</th>
                            <th class="align-middle px-5">Abbr</th>
                            <th class="align-middle px-5">DOI</th>
                            <th class="align-middle px-5">DEX</th>
                            @if (\Auth::user()->type === 'admin')
                                <th class="align-middle px-5">Remove</th>
                            @endif
                            <th class="align-middle px-5">Status</th>
                            @if (\Auth::user()->type === 'admin')
                                <th class="align-middle px-5">Actions</th>
                            @endif
                            <th class="align-middle px-5">Upload</th>
                            <th class="align-middle px-5">Created</th>
                            <th class="align-middle px-5">Updated</th>
                            <th class="align-middle px-5">History</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <input type="hidden" id="attachLicenseId" value="">
            <input type="file" id="filedocumentInput" style="display: none;">


            {{-- @foreach ($attachLicenses as $attachLicense)
            @php
                $doi = \Carbon\Carbon::parse($attachLicense->doi);
                $dex = $attachLicense->dex ? \Carbon\Carbon::parse($attachLicense->dex) : null;

                $today = \Carbon\Carbon::now();
                $status = 'Expired'; // Default to Invalid

                // Logic for determining status
                if ($dex && $dex->isFuture()) {
                    $status = 'Valid';
                } elseif (!$dex && $doi->isPast()) {
                    $status = 'Valid';
                }
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="text-nowrap text-start">{{ $attachLicense->license->name }}</td>
                <td>{{ $attachLicense->license->abbr }}</td>
                <td class="text-primary text-nowrap">{{ date('d-M-Y', strtotime($attachLicense->doi)) }}
                </td>
                <td class="text-primary text-nowrap">
                    @if ($attachLicense->dex)
                        {{ date('d-M-Y', strtotime($attachLicense->dex)) }}
                    @else
                        --
                    @endif
                </td>
                @if (\Auth::user()->type === 'admin')
                    <td>
                        <button type="button" class="deleteBtn delAttachLicense rounded"
                            data-id="{{ $attachLicense->id }}">Delete
                        </button>
                    </td>
                @endif
                <td>
                    <button type="button"
                        class="{{ $status == 'Valid' ? 'greenBtn' : 'deleteBtn' }} rounded">
                        {{ $status }}
                    </button>
                </td>
                @if (\Auth::user()->type === 'admin')
                    <td>

                        @if ($attachLicense->document)
                            <!-- If document exists, show View, Download, Remove -->
                            <div class="btn-group btn-group-sx" role="group"
                                aria-label="Basic example">
                                <button type="button" class="editBtn rounded-start"
                                    onclick="viewDocument('{{ asset('uploads/attach-license-document/' . $attachLicense->document) }}')">
                                    View
                                </button>
                                <button type="button" class="blueBtn"
                                    onclick="downloadDocument('{{ asset('uploads/attach-license-document/' . $attachLicense->document) }}')">
                                    Download
                                </button>
                                <button type="button" class="deleteBtn"
                                    onclick="removeDocument({{ $attachLicense->id }})">
                                    Remove
                                </button>
                                <button type="button" class="greenBtn rounded"
                                    onclick="triggerFileUpload({{ $attachLicense->id }})">
                                    Upload
                                </button>
                            </div>
                        @else
                            <button type="button" class="greenBtn rounded"
                                onclick="triggerFileUpload({{ $attachLicense->id }})">Upload
                            </button>
                        @endif
                    </td>
                @endif
                <td class="text-nowrap">
                    @if ($attachLicense->document)
                        {{ $attachLicense->document }}
                    @else
                        --
                    @endif
                </td>
                <td class="text-nowrap">{{ date('d-M-Y H:i', strtotime($attachLicense->created_at)) }}
                </td>
                <td class="text-nowrap">{{ date('d-M-Y H:i', strtotime($attachLicense->updated_at)) }}
                </td>
                <td>
                    <a class="text-danger text-nowrap"
                        href="{{ url('hr/attach-licenses/history', $attachLicense->id) }}">Show
                        History</a>
                </td>
            </tr>
          @endforeach

          <input type="file" id="filedocumentInput" style="display: none;">
          <input type="hidden" id="attachLicenseId" value=""> --}}

            <div class="modal fade" id="attachLicenseApproval" tabindex="-1" role="dialog"
                aria-labelledby="toddlersLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white px-2 py-0">
                            <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                Attach License Approval
                            </h5>
                            <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                                aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body py-2">
                            <form id="approvalLicenceForm">
                                <div class="row">
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class=" w-175px">Satff</label>
                                        <div class="input-group">
                                            {{ $employee->name }}
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class=" w-150px">License</label>
                                        <div class="input-group ms-6">
                                            <select class="input rounded h-25px" data-control="select2" id="license"
                                                name="license">
                                                <option value="" selected disabled>Select Type</option>
                                                @foreach ($licenseApprovals as $licenseApproval)
                                                    <option value="{{ $licenseApproval->id }}">
                                                        {{ $licenseApproval->name }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-175px">DOI</label>
                                        <div class="input-group">
                                            <input type="text" class="rounded input dmyDatepicker" id="doi"
                                                value="{{ $from_date ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-175px">DEX</label>
                                        <div class="input-group">
                                            <input type="text" class="rounded input dmyDatepicker" id="dex"
                                                value="{{ $to_date ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer pt-0">
                            <div class=" d-flex mt-4">
                                <button class="submitButton" id="attachBtn">Attach</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        let employeeId = "{{ $employee->id }}"; // Get employee ID from Blade variable

        $('#attachLicensesTable').DataTable({
            processing: true,
            searching: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [
                [10, 25, 50, 100, 500, -1],
                [10, 25, 50, 100, 500, "All"]
            ],
            dom: 'lfrtip',
            fixedHeader: true,
            fixedColumns: {
                leftColumns: 2,
            },
            ajax: "/hr/attach-licenses/data/{{ Crypt::encrypt($employee->id) }}",
            columns: [{
                    data: 'no',
                    name: 'no'
                },
                {
                    data: 'license_name',
                    name: 'license_name'
                },
                {
                    data: 'abbr',
                    name: 'abbr'
                },
                {
                    data: 'doi',
                    name: 'doi'
                },
                {
                    data: 'dex',
                    name: 'dex'
                },
                @if (\Auth::user()->type === 'admin')
                    {
                        data: 'remove',
                        name: 'remove',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return data ?
                                `<button class="deleteBtn delAttachLicense rounded" data-id="${data}">Delete</button>` :
                                '';
                        }
                    },
                @endif {
                    data: 'status',
                    name: 'status',
                    render: function(data, type, row) {
                        let statusClass = data === 'Valid' ? 'greenBtn' : 'deleteBtn';
                        return `<button class="${statusClass} rounded">${data}</button>`;
                    }
                },
                @if (\Auth::user()->type === 'admin')
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (data) {
                                return `
                                    <div class="btn-group btn-group-sx" role="group">
                                        <button class="editBtn rounded-start" onclick="viewDocument('/uploads/attach-license-document/${data}')">View</button>
                                        <button class="blueBtn" onclick="downloadDocument('/uploads/attach-license-document/${data}')">Download</button>
                                        <button class="deleteBtn" onclick="removeDocument(${row.remove})">Remove</button>
                                        <button class="greenBtn rounded" onclick="triggerFileUpload(${row.remove})">Upload</button>
                                    </div>
                                `;
                            }
                            return `<button class="greenBtn rounded" onclick="triggerFileUpload(${row.remove})">Upload</button>`;
                        }
                    },
                @endif {
                    data: 'document',
                    name: 'document'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'updated_at',
                    name: 'updated_at'
                },
                {
                    data: 'history',
                    name: 'history',
                    render: function(data, type, row) {
                        return `<a class="text-danger text-nowrap" href="${data}">Show History</a>`;
                    }
                }
            ]
        });
    });
</script>
{{-- </x-default-layout> --}}
<script type="text/javascript">
    $(document).ready(function() {
        $('.dmyDatepicker').datetimepicker({
            format: 'd-M-Y',
            timepicker: false
        });
        // Set today's date for DOI field
        var now = new Date();
        var today = now.getFullYear() + '-' + ('0' + (now.getMonth() + 1)).slice(-2) + '-' + ('0' + now
            .getDate()).slice(-2);
        $('#doi').val(today);

        // Date picker for DOI and DEX
        $('.datepicker').datepicker({
            changeYear: true,
            yearRange: "1900:2030",
            dateFormat: "yy-mm-dd",
            onSelect: function(dateText, inst) {
                if (inst.id === "doi") {
                    var startDate = $(this).val();
                    $("#dex").datepicker("option", "minDate", startDate); // Set min date for DEX
                    calculateTotalDays();
                } else if (inst.id === "dex") {
                    calculateTotalDays();
                }
            }
        });

        // Function to calculate total days between DOI and DEX
        function calculateTotalDays() {
            var startDate = $('#doi').val();
            var endDate = $('#dex').val();

            if (startDate && endDate) {
                var start = new Date(startDate);
                var end = new Date(endDate);

                if (!isNaN(start) && !isNaN(end) && end >= start) {
                    var timeDiff = end - start;
                    var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Include end date

                    $('#total_days_show').val(daysDiff); // Display total days
                } else {
                    $('#total_days_show').val('');
                }
            } else {
                $('#total_days_show').val('');
            }
        }

        // Event listener to recalculate total days on DOI/DEX change
        $('#doi, #dex').on('change', function() {
            calculateTotalDays();
        });


        $(document).on('click', '#attachLicenseBtn', function() {
            // Show the modal
            $("#attachLicenseApproval").modal("show");

            // Initialize Select2 with search enabled (default behavior)
            $('#license').select2({
                dropdownParent: $(
                    '#attachLicenseApproval') // Make sure this matches the modal's ID
            });

            // Attach license
            $('#attachBtn').on('click', function(event) {

                event.preventDefault();
                var formData = {
                    license_id: $('#license').val(),
                    doi: $('#doi').val(),
                    dex: $('#dex').val(),
                    _token: '{{ csrf_token() }}'
                };


                $.ajax({
                    url: '/hr/attach-license',
                    type: 'POST',
                    data: formData,
                    success: function(response) {

                        $("#attachLicenseApproval").modal('hide');
                        location.reload();
                    },

                });
            });
        });

        $(document).on('click', '.delAttachLicense', function() {
            let attachlicenseId = $(this).data('id');

            var result = confirm("Are you sure you want to delete?");

            if (result) {
                // Make the AJAX request if the user confirms
                $.ajax({
                    url: '/hr/attach-licenses/delete/' + attachlicenseId,
                    method: 'Get',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        $('#attachLicensesTable').DataTable().ajax.reload(null,
                        false); // Reload DataTable
                    },
                    error: function(xhr, status, error) {
                        alert('Error deleting the attachment: ' + error);
                    }
                });
            }
        });



        // Get Date Calendar for DOI and DEX
        $(document).ready(function() {
            var now = new Date();
            var month = (now.getMonth() + 1);
            var day = now.getDate();
            if (month < 10) month = "0" + month;
            if (day < 10) day = "0" + day;
            var today = now.getFullYear() + '-' + month + '-' + day;
            $('.current_date').val(today);

            // Initialize datepickers
            $('.datepicker').datepicker({
                changeYear: true,
                yearRange: "1900:2030",
                dateFormat: "yy-mm-dd",
                onSelect: function(dateText, inst) {
                    if (inst.id === "doi") {
                        var startDate = $(this).val();
                        $("#dex").datepicker("option", "minDate",
                            startDate); // Set min date for DEX
                        calculateTotalDays();
                    } else if (inst.id === "dex") {
                        calculateTotalDays();
                    }
                }
            });

            $('#doi').val(today); // Set today's date for DOI


            function calculateTotalDays() {
                var startDate = $('#doi').val();
                var endDate = $('#dex').val();

                if (startDate && endDate) {
                    var start = new Date(startDate);
                    var end = new Date(endDate);

                    if (!isNaN(start) && !isNaN(end) && end >= start) {
                        var timeDiff = end - start;
                        var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Include end date

                        $('#total_days_show').val(daysDiff); // Display total days
                    } else {
                        $('#total_days_show').val('');
                    }
                } else {
                    $('#total_days_show').val('');
                }
            }

            $('#doi, #dex').on('change', function() {
                calculateTotalDays();
            });
        });


    });

    // // Upload document for license
    // function triggerFileUpload(attachLicenseId) {
    //     // console.log('triger',attachLicenseId);
    //     document.getElementById('attachLicenseId').value = attachLicenseId;
    //     document.getElementById('filedocumentInput').click();
    // }

    // document.getElementById('filedocumentInput').addEventListener('change', function(event) {
    //     let file = event.target.files[0];
    //     let attachLicenseId = document.getElementById('attachLicenseId').value;
    //     if (file && attachLicenseId) {
    //         let formData = new FormData();
    //         formData.append('document', file);
    //         formData.append('attach_license_id', attachLicenseId);
    //         formData.append('_token', '{{ csrf_token() }}'); // Add CSRF token

    //         fetch('{{ url('/hr/licenses/upload') }}', {
    //             method: 'POST',
    //             body: formData
    //         });
    //         $('#attachLicensesTable').DataTable().ajax.reload(null, false);

    //     }
    // });

    // //Remove attach license Document
    // function removeDocument(attachLicenseId) {
    //     if (confirm('Are you sure you want to remove this document?')) {
    //         fetch('{{ url('/hr/licenses/remove') }}', {
    //             method: 'POST',
    //             headers: {
    //                 'Content-Type': 'application/json',
    //                 'X-CSRF-TOKEN': '{{ csrf_token() }}' // Add CSRF token
    //             },
    //             body: JSON.stringify({
    //                 attach_license_id: attachLicenseId
    //             })
    //         });
    //         $('#attachLicensesTable').DataTable().ajax.reload(null, false);
    //     }
    // }

    // Upload document for license
    function triggerFileUpload(attachLicenseId) {
        let attachLicenseInput = document.getElementById('attachLicenseId');
        let fileInput = document.getElementById('filedocumentInput');

        if (!attachLicenseInput || !fileInput) {
            console.error("Error: Required input fields not found.");
            return;
        }

        attachLicenseInput.value = attachLicenseId;
        fileInput.click();
    }

    document.getElementById('filedocumentInput').addEventListener('change', function(event) {
        let file = event.target.files[0];
        let attachLicenseId = document.getElementById('attachLicenseId').value;

        if (file && attachLicenseId) {
            let formData = new FormData();
            formData.append('document', file);
            formData.append('attach_license_id', attachLicenseId);
            formData.append('_token', '{{ csrf_token() }}'); // CSRF token

            fetch('{{ url('/hr/licenses/upload') }}', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json()) // Convert response to JSON
                .then(data => {
                    console.log("Upload Success:", data);
                    $('#attachLicensesTable').DataTable().ajax.reload(null, false); // Reload DataTable
                })
                .catch(error => console.error("Upload Error:", error));
        }
    });

    // Remove attach license document
    function removeDocument(attachLicenseId) {
        if (confirm('Are you sure you want to remove this document?')) {
            fetch('{{ url('/hr/licenses/remove') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // CSRF token
                    },
                    body: JSON.stringify({
                        attach_license_id: attachLicenseId
                    })
                })
                .then(response => response.json()) // Convert response to JSON
                .then(data => {
                    console.log("Remove Success:", data);
                    $('#attachLicensesTable').DataTable().ajax.reload(null, false); // Reload DataTable
                })
                .catch(error => console.error("Remove Error:", error));
        }
    }
    // View Document
    function viewDocument(fileUrl) {
        // Open the file in a new tab
        window.open(fileUrl, '_blank');
    }

    // Download document
    function downloadDocument(fileUrl) {

        var link = document.createElement('a');
        link.href = fileUrl;
        link.download = fileUrl.split('/').pop(); // Extract file name from URL


        document.body.appendChild(link);

        // Programmatically click the link to trigger the download
        link.click();

        // Remove the link from the body
        document.body.removeChild(link);
    }
</script>
