<x-default-layout>

    @php
        // $profile = asset(Storage::url('uploads/avatar/'));
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    @push('script-page')
        <script>
            var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                target: '#useradd-sidenav',
                offset: 300
            })
        </script>
    @endpush
    <style>

    </style>
    @section('title')
        Edit Staff
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Create Staff</a></li>
            </ul>
        </div>
    </div>
    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>

    <div class="row">
        <div class="col-xl-12">

        @if(\Auth::user()->type === 'user')
                    @include('pages.apps.hr-module.staff-list.user-profile.employee-header')
                @elseif(\Auth::user()->type === 'roaster')
                @include('pages.apps.hr-module.staff-list.profile.employee-header')
                    <!-- @include('pages.apps.hr-module.staff-list.roaster-profile.employee-header') -->
                @else
                     @include('pages.apps.hr-module.staff-list.profile.employee-header')
                 @endif
            <div class="card p-1">

                <div class="row">
                    <div class="col-12">
                        <div class="">
                        <!-- card-header card-body table-border-style p-1 -->
                            @if (\Auth::user()->type === 'admin')
                            <div class="row">
                                <div class="col">
                                    <button class="submitButton w-175px" id="attachLicenseBtn">Attach License Approval
                                    </button>
                                </div>
                            </div>
                            @endif
                          
                            <br>
                            <div class="data-table table-responsive  ">
                                <table class="table tableStandard table-bordered border-dark mt-2 align-middle">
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
                                    @foreach($attachLicenses as $attachLicense)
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
                                            <td>{{$loop->iteration}}</td>
                                            <td class="text-nowrap text-start">{{$attachLicense->license->name}}</td>
                                            <td>{{$attachLicense->license->abbr}}</td>
                                            <td class="text-primary text-nowrap">{{ date('d-M-Y', strtotime($attachLicense->doi)) }}</td>
                                            <td class="text-primary text-nowrap">
                                                @if($attachLicense->dex)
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
                                                    {{$attachLicense->document}}
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td class="text-nowrap">{{date('d-M-Y H:i', strtotime($attachLicense->created_at))}}</td>
                                            <td class="text-nowrap">{{date('d-M-Y H:i', strtotime($attachLicense->updated_at))}}</td>
                                            <td>
                                                <a class="text-danger text-nowrap"
                                                   href="{{ url('hr/attach-licenses/history', $attachLicense->id) }}">Show
                                                    History</a>
                                            </td>
                                        </tr>
                                    @endforeach

                                    <input type="file" id="filedocumentInput" style="display: none;">
                                    <input type="hidden" id="attachLicenseId" value="">

                                    </tbody>
                                </table>
                            </div>

                            <div class="modal fade" id="attachLicenseApproval" tabindex="-1" role="dialog"
                                 aria-labelledby="toddlersLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-ligh"
                                                id="editEmailGroupLabel">
                                                <img class="py-2 px-1"
                                                     src="{{ asset('assets/media/modal-icon.png') }}"
                                                     height="35px">
                                                Attach License Approval
                                            </h5>
                                            <button type="button"
                                                    class="close w-30px rounded-circle deleteBtn"
                                                    data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2">
                                            <form id="approvalLicenceForm">
                                                <div class="row">
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class=" w-175px">Satff</label>
                                                        <div class="input-group">
                                                            {{$employee->name}}
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class=" w-150px">License</label>
                                                        <div class="input-group ms-6">
                                                            <select class="input rounded h-25px" data-control="select2"
                                                                    id="license" name="license">
                                                                <option value="" selected disabled>Select Type</option>
                                                                @foreach($licenseApprovals as $licenseApproval)
                                                                    <option
                                                                        value="{{$licenseApproval->id}}">{{$licenseApproval->name}}</option>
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

            </div>
        </div>
    </div>

</x-default-layout>
<script type="text/javascript">
    $(document).ready(function () {
        $('.dmyDatepicker').datetimepicker({
            format: 'd-M-Y',
            timepicker: false
        });
        // Set today's date for DOI field
        var now = new Date();
        var today = now.getFullYear() + '-' + ('0' + (now.getMonth() + 1)).slice(-2) + '-' + ('0' + now.getDate()).slice(-2);
        $('#doi').val(today);

        // Date picker for DOI and DEX
        $('.datepicker').datepicker({
            changeYear: true,
            yearRange: "1900:2030",
            dateFormat: "yy-mm-dd",
            onSelect: function (dateText, inst) {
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
        $('#doi, #dex').on('change', function () {
            calculateTotalDays();
        });


        $(document).on('click', '#attachLicenseBtn', function () {
            // Show the modal
            $("#attachLicenseApproval").modal("show");

            // Initialize Select2 with search enabled (default behavior)
            $('#license').select2({
                dropdownParent: $('#attachLicenseApproval') // Make sure this matches the modal's ID
            });

            // Attach license
            $('#attachBtn').on('click', function (event) {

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
                    success: function (response) {

                        $("#attachLicenseApproval").modal('hide');
                        location.reload();
                    },

                });
            });
        });

        $(document).on('click', '.delAttachLicense', function () {
            let attachlicenseId = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/hr/attach-licenses/delete/' + attachlicenseId, // ensure the leading slash is present
                        method: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                        },
                    });
                    location.reload();
                }
            });
        });


        // Get Date Calendar for DOI and DEX
        $(document).ready(function () {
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
                onSelect: function (dateText, inst) {
                    if (inst.id === "doi") {
                        var startDate = $(this).val();
                        $("#dex").datepicker("option", "minDate", startDate); // Set min date for DEX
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

            $('#doi, #dex').on('change', function () {
                calculateTotalDays();
            });
        });


    });

    // Upload document for license
    function triggerFileUpload(attachLicenseId) {
        document.getElementById('attachLicenseId').value = attachLicenseId;
        document.getElementById('filedocumentInput').click();
    }

    document.getElementById('filedocumentInput').addEventListener('change', function (event) {
        let file = event.target.files[0];
        let attachLicenseId = document.getElementById('attachLicenseId').value;
        if (file && attachLicenseId) {
            let formData = new FormData();
            formData.append('document', file);
            formData.append('attach_license_id', attachLicenseId);
            formData.append('_token', '{{ csrf_token() }}'); // Add CSRF token

            fetch('{{ url('/hr/licenses/upload') }}', {
                method: 'POST',
                body: formData
            })
        }
            // location.reload();
    });

    //Remove attach license Document
    function removeDocument(attachLicenseId) {
        if (confirm('Are you sure you want to remove this document?')) {
            fetch('{{ url('/hr/licenses/remove') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // Add CSRF token
                },
                body: JSON.stringify({attach_license_id: attachLicenseId})
            })
            location.reload();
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


