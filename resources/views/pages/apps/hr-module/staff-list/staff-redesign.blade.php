@php
    $profile = \App\Models\Utility::get_file('uploads/avatar/');

@endphp

<style>
    .cursor-pointer {
        cursor: pointer;
    }

    .form-check-input[type=checkbox] {
        border-radius: 0.25em;
    }

    #pc-dt-simple tr {
        background-color: white !important
    }
</style>


<div class="row">
    <div class="col-xl-12">
        <div class="row">
            <div class="col-xl-12">
                <div class="card p-5">
                    <div class="table-responsive ">
                        <table class="table tableStandard fixed" id="readAndSignTable">
                            <thead class="">
                                <tr>
                                    <th class="px-4 py-1 align-middle text-nowrap">{{ __('No') }}</th>
                                    <th class="px-4 py-1 align-middle">{{ __('Name') }}</th>
                                    <th class="px-4 py-1 align-middle">{{ __('Airline') }}</th>
                                    <th class="px-4 py-1 align-middle">{{ __('Created') }}</th>
                                    <th class="px-4 py-1 align-middle" nowrap="nowrap">{{ __('Last Viewed') }}</th>
                                    <th class="px-4 py-1 align-middle">{{ __('Actions') }}</th>
                                    <th class="px-4 py-1 align-middle" nowrap="nowrap">{{ __('Viewed & Signed') }}</th>
                                    <th class="px-4 py-1 align-middle"></th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@push('scripts')
    <script>
        function downloadReadDocument(url) {
            let link = document.createElement("a");
            link.href = url;
            link.download = url.substring(url.lastIndexOf('/') + 1);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }




        $(document).ready(function() {
            let employeeId = "{{ $employee->id }}";

            var readAndSignTable;


            $(document).on('click', '#readSignTab', function () {
                initializeReadAndSignDataTable();
            });

            function initializeReadAndSignDataTable() {
                if ($.fn.DataTable.isDataTable('#readAndSignTable')) {
                    $('#readAndSignTable').DataTable().destroy();
                }
                readAndSignTable =  $('#readAndSignTable').DataTable({
                    processing: true,
                    serverSide: false,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    initComplete: function() {
                        const $tableWrapper = $('#readAndSignTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                    .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    // order: [[3, 'desc']],
                    ajax: {
                        url: "/hr/read-sign/" + employeeId + "/change",
                        type: 'GET',
                        dataSrc: function(json) {
                            console.log("AJAX Response:", json);
                            return json.data;
                        },
                        error: function(xhr) {
                            console.log("AJAX Error:", xhr.responseText);
                            alert("Error loading data. Check console.");
                        }
                    },
                    columns: [{
                        "data": "no"
                    },
                        {
                            "data": "name"
                        },
                        {
                            "data": "airline"
                        },
                        {
                            "data": "created"
                        },
                        {
                            "data": "last_viewed"
                        },
                        {
                            "data": "actions",
                            "class":"text-center",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                if (row.actions) {
                                    return `
                                        <td style="border: 1px solid #ddd !important;" class="text-center">
                                            <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                                                <button type="button" class="blueBtn viewBtn rounded-start"
                                                    onclick="viewDocument('/storage/attachment/${row.actions}', '${row.read_id}')">
                                                    View
                                                </button>
                                                <button type="button" class="greenBtn rounded-end"
                                                    onclick="downloadReadDocument('/storage/attachment/${row.actions}')">
                                                    Download
                                                </button>
                                            </div>
                                        </td>
                                    `;
                                } else {
                                    return `<td style="border: 1px solid #ddd !important;" class="text-center">No Document Available</td>`;
                                }
                            }
                        },
                        {
                            "data": "viewed_signed",
                            "render": function(data, type, row) {
                                if (row.viewed_signed) {
                                    return `<td style="border: 1px solid #ddd !important;">${row.viewed_signed}</td>`;
                                } else {
                                    return `
                            <td style="border: 1px solid #ddd !important;" class="text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-x-lg text-danger w-15px h-16px" viewBox="0 0 16 16">
                                    <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path>
                                </svg>
                            </td>
                        `;
                                }
                            }
                        },
                        {
                            "data": "read_id",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                if (!row.viewed_signed) {
                                    return `
                            <td style="border: 1px solid #ddd !important;" class="text-start">
                                <div class="text-danger text-nowrap">
                                    Please view or download the document and then sign it.
                                </div>
                                <div class="my-2 d-flex">
                                    <input class="form-check-input h-15px w-15px view-sign-checkbox" type="checkbox" data-id="${row.read_id}">
                                    <span class="ms-2">Check here to indicate that you have read and signed the document</span>
                                </div>
                                <div class="btn-group btn-group-sx p-0" role="group">
                                    <button type="button" class="submitButton submitButton-green confirmBtn rounded" data-id="${row.read_id}">Confirm</button>
                                </div>
                            </td>`;
                                } else {
                                    return `<td style="border: 1px solid #ddd !important;">✔ Signed</td>`;
                                }
                            }
                        }
                    ],
                    rowCallback: function(row, data, index) {
                    // Indexing starts from 1, so we add 1 to the index for correct numbering
                    $('td', row).eq(0).html(index + 1); // Add the row number to the first column
                },
                    drawCallback: function() {
                        bindConfirmButtonEvents();
                    }
                });
            }






            function bindConfirmButtonEvents() {
                $('.confirmBtn').off('click').on('click', function() {
                    let row = $(this).closest('tr');
                    let readId = $(this).data('id');
                    let checkbox = row.find('.view-sign-checkbox');

                    if (checkbox.is(':checked')) {
                        $.ajax({
                            url: '/hr/read&sign-update-sign-at',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                read_id: readId,
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    readAndSignTable.ajax.reload(null, false);
                                    // $('#readandsign').DataTable().ajax.reload(null, false);
                                } else {
                                    alert('Remove failed. Please try again.');
                                }

                                // console.log("Updated successfully", response);
                                // $('#readandsign').DataTable().ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                console.log("Error:", xhr.responseText);
                                alert("Something went wrong. Check console.");
                            }
                        });
                    } else {
                        alert("Please check the box before confirming.");
                    }
                });
            }

        });


        function viewDocument(fileUrl, readId) {

            $.ajax({
                url: '/hr/read&sign-update-last-viewed',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    read_id: readId,
                },
                success: function(response) {
                    window.open(fileUrl, '_blank');
                    $('#readAndSignTable').DataTable().ajax.reload(null, false);

                },
                error: function(xhr) {
                    console.log("Error:", xhr.responseText);
                    alert("Something went wrong.");
                }

            });

            // location.reload();
        }
    </script>
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>
    {{-- <script type="text/javascript">
        // View Document


        // Download document
        function downloadReadDocument(fileUrl) {
            var link = document.createElement('a');
            link.href = fileUrl;
            link.download = fileUrl.split('/').pop(); // Extract file name from URL
            document.body.appendChild(link);
            // Programmatically click the link to trigger the download
            link.click();

            // Remove the link from the body
            document.body.removeChild(link);
        }

        // Confirm button click
        $(document).ready(function() {
            // Handle confirm button click
            $('.confirmBtn').on('click', function() {
                let row = $(this).closest('tr');
                let readId = $(this).data('id');
                let checkbox = row.find('.view-sign-checkbox');

                if (checkbox.is(':checked')) {

                    $.ajax({
                        url: '/hr/read&sign-update-sign-at', // Update this URL based on your routes
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            read_id: readId,
                        },
                    });
                    location.reload();
                }
            });
        });
    </script> --}}
@endpush
{{-- </x-default-layout> --}}
