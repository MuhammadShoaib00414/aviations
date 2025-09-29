<x-default-layout>

    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <style>
        .csv-preview-container {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            background: white;
        }

        #csvTable {
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        #csvTable th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        #csvTable tr:hover td {
            background-color: #f8f9fa !important;
        }

        #csvTable td {
            border: 1px solid #ececec;
            vertical-align: top;
        }

        .csv-info {
            padding: 6px 12px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
    </style>
    @section('title')
        Leave Management
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="w-225px secondStep">Leave Management</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">

        @can('Entitlements View')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 active"
                    id="entitlementTab" data-bs-toggle="tab" href="#tabEntitlements" aria-selected="true" role="tab"
                    tabindex="-1">
                    Entitlements</button>
            </li>
        @endcan

        @can('Leave Requests View')
            <li class="nav-item-inner px-0" role="presentation">
                <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab me-3 text-dark rounded border-0 "
                    id="leaveRequestTab" data-bs-toggle="tab" href="#tabLeaveRequest" aria-selected="false" role="tab"
                    tabindex="-1">
                    Leave Requests</button>
            </li>
        @endcan

    </ul>


    <div class="tab-content tableStandard">

        @can('Entitlements View')
            <div class="tab-pane fade show active " id="tabEntitlements" role="tabpanel" aria-labelledby="flightsTab-tab">

                @include('pages.apps.hr-module.leave-management.partials.entitlement')

            </div>
        @endcan

        @can('Leave Requests View')
            <div class="tab-pane fade " id="tabLeaveRequest" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.hr-module.leave-management.partials.leave-request')
            </div>
        @endcan



    </div>
    <div class="modal fade" id="LeaveViewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="LeaveViewerTitle"></span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex my-5" id="LeaveViewerModalBody">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {



                // Click on Entitlements
                var entitlementsTable;
                entitlementsTable = $('#entitlementTable').DataTable({
                    processing: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#entitlementTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    },
                    dom: 'lfrtip',
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 4
                    },
                    scrollX: true,
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Leave-Entitlement",
                            filename: 'Leave-Entitlement_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Leave-Entitlement"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Leave-Entitlement",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.1,
                                    paddingLeft: () => 4,
                                    paddingRight: () => 4
                                };
                            }
                        },
                        {
                            extend: 'copyHtml5', // Add Copy Button
                            text: 'Copy to Clipboard', // Customize button text
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        }
                    ],
                    ajax: {
                        url: "{{ url('entitlement-list') }}",
                        type: "GET",
                        data: function(d) {
                            d.airport_id = $('.filter-airport.active').data('id') || null;
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex'
                        },
                        {
                            data: 'picture',
                            name: 'picture',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'first_name',
                            name: 'first_name'
                        },
                        {
                            data: 'last_name',
                            name: 'last_name'
                        },
                        {
                            data: 'station',
                            name: 'station'
                        },
                        {
                            data: 'department',
                            name: 'department'
                        },
                        {
                            data: 'position',
                            name: 'position'
                        },
                        {
                            data: 'work_type',
                            name: 'work_type'
                        },
                        {
                            data: 'entitlement_days',
                            name: 'entitlement_days'
                        },
                        {
                            data: 'leave_type',
                            name: 'leave_type'
                        },
                        {
                            data: 'used_days',
                            name: 'used_days'
                        },
                        {
                            data: 'pending_days',
                            name: 'pending_days'
                        },
                        {
                            data: 'balance_days',
                            name: 'balance_days'
                        },

                    ],
                    order: [
                        [1, 'asc']
                    ],
                    "columnDefs": [{
                        "orderable": false, // Columns sortable hain
                        "sorting": false // Initial state me sorting off
                    }],
                });
                // Export to CSV
                $('.exportCsv').on('click', function() {
                    entitlementsTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    entitlementsTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    entitlementsTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    entitlementsTable.button('.buttons-copy').trigger();
                });

                $(document).on('click', '#entitlementTab', function() {
                    entitlementsTable.ajax.reload();
                });

                $(document).on('click', '.filter-airport', function() {
                    $('.filter-airport').removeClass('active');
                    $(this).addClass('active');
                    entitlementsTable.ajax.reload();
                });




                //  User Approval Details
                $('#userApprovalDetails').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var leaveId = button.data('leave-id'); // Extract info from data-* attributes
                    var modal = $(this);

                    $.ajax({
                        url: '/hr/leave-management/user-details/' + leaveId,
                        method: 'GET',
                        success: function(response) {
                            var tbody = $('#leaveDetailsTableBodyShow');
                            tbody.empty(); // Clear existing rows

                            if (response.leaveDetails && response.leaveDetails.length > 0) {
                                response.leaveDetails.forEach(function(detail, index) {
                                    var statusClass =
                                        'greenBtn text-light text-center rounded w-75px h-15px pb-5';
                                    var statusText = detail
                                        .status; // Default to the status value

                                    if (detail.status === 'Pending') {
                                        statusClass =
                                            'editBtn text-center text-light rounded w-75px h-15px pb-5';
                                    } else if (detail.status === 'review-required') {
                                        statusClass =
                                            'bg-info text-light px-2 text-center rounded text-nowrap w-115px';
                                        statusText =
                                            'Review Required'; // Show "Review Required" instead of "review-required"
                                    } else if (detail.status === 'Declined') {
                                        statusClass =
                                            'action-btn deleteBtn text-center text-light rounded w-75px h-15px pb-5 fs-8';
                                        statusText =
                                            'Declined'; // Show "Declined" instead of "Reject"
                                    } else if (detail.status === 'Cancelled') {
                                        statusClass =
                                            'bg-danger text-center text-light rounded w-75px fs-8';
                                        statusText =
                                            'Cancelled'; // Show "Declined" instead of "Reject"
                                    }



                                    var row = '<tr>' +
                                        '<td>' + (index + 1) + '</td>' +
                                        // '<td>' + detail.role + '</td>' +
                                        // Added role information
                                        '<td>' + detail.pending_with + '</td>' +
                                        '<td>' + (detail.station ? detail.station : '-') +
                                        '</td>' +
                                        '<td nowrap="nowrap">' + (detail.position ? detail
                                            .position : '-') + '</td>' +
                                        '<td>' + (detail.message ? detail.message : '-') +
                                        '</td>' +
                                        '<td>' + detail.leaveType + '</td>' +
                                        // '<td>' + detail.leaveType + '</td>' +
                                        '<td>' + detail.notes + '</td>' +
                                        '<td>' + detail.reviewed_at + '</td>' +
                                        '<td><div class="' + statusClass +
                                        ' text-light rounded w-75px">' + statusText +
                                        '</div></td>' +
                                        '</tr>';
                                    tbody.append(row);
                                });

                                modal.find('.modal-title').text(response.user_name + ' | ' +
                                    response.leave_type + ' | Period: ' + response.start_date +
                                    ' - ' + response.end_date);
                            } else {
                                // Show "No record found" if no approvals have been made
                                var row =
                                    '<tr><td colspan="10" class="text-center">No record found for this leave request.</td></tr>';
                                tbody.append(row);
                                modal.find('.modal-title').text('No Record Found');
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('Failed to load leave details.');
                        }
                    });


                });

                // Pending Leave Details
                $('#pendingLeavesDetails').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var leaveId = button.data('leave-id'); // Extract info from data-* attributes
                    var modal = $(this);
                    var tbody = $('#leaveDetailsTableBody');

                    // Show loading indicator
                    tbody.html('<tr><td colspan="9" class="text-center">Loading...</td></tr>');

                    $.ajax({
                        url: '/hr/leave-management/details/' + leaveId,
                        method: 'GET',
                        success: function(response) {
                            tbody.empty(); // Clear loading indicator

                            if (response.leaveDetails.length > 0) {
                                response.leaveDetails.forEach(function(detail, index) {
                                    var statusClass =
                                        'greenBtn text-light text-center rounded w-75px h-15px pb-5';
                                    if (detail.status === 'Pending') {
                                        statusClass =
                                            'editBtn text-center text-light rounded w-75px h-15px pb-5';
                                    } else if (detail.status === 'Review Required') {
                                        statusClass =
                                            'bg-info text-light px-2 text-center rounded text-nowrap w-115px';
                                    } else if (detail.status === 'Declined') {
                                        statusClass =
                                            'action-btn deleteBtn text-center text-light rounded w-75px h-15px pb-5 fs-8';
                                    } else if (detail.status === 'Cancelled') {
                                        statusClass =
                                            'bg-danger text-center text-light rounded w-75px fs-8';
                                        statusText =
                                            'Cancelled'; // Show "Declined" instead of "Reject"
                                    } else if (detail.status === 'Rejected') {
                                        statusClass =
                                            'action-btn deleteBtn text-center text-light rounded w-75px h-15px pb-5 fs-8';
                                        statusText =
                                            'Declined'; // Show "Declined" instead of "Reject"
                                    }

                                    var row = '<tr>' +
                                        '<td>' + (index + 1) + '</td>' +
                                        '<td>' + detail.pending_with + '</td>' +
                                        '<td>' + detail.station + '</td>' +
                                        '<td>' + detail.position + '</td>' +
                                        '<td>' + detail.message + '</td>' +
                                        '<td>' + detail.leaveType + '</td>' +
                                        '<td>' + detail.notes + '</td>' +
                                        '<td>' + detail.remark + '</td>' +
                                        '<td>' + detail.reviewed_at + '</td>' +
                                        '<td><div class="' + statusClass + '">' + detail
                                        .status + '</div></td>' +
                                        '</tr>';
                                    tbody.append(row);
                                });

                                modal.find('.modal-title').text(response.user_name + ' | ' +
                                    response.leave_type + ' | Period: ' + response.start_date +
                                    ' - ' + response.end_date);
                            } else {
                                tbody.html(
                                    '<tr><td colspan="9" class="text-center">No record found for this leave request.</td></tr>'
                                );
                            }
                        },
                        error: function(xhr, status, error) {
                            tbody.html(
                                '<tr><td colspan="9" class="text-center text-danger">Failed to load leave details: ' +
                                error + '</td></tr>');
                        }
                    });
                });

                // Manage Action Modal
                $('#manageaction').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget);
                    var leaveId = button.data('id');


                    $.ajax({
                        url: '/leave/' + leaveId + '/get-action-data',
                        method: 'GET',
                        success: function(data) {
                            console.log(data);
                            $('#employee-name').text(data.employee.name || '');
                            $('#employee-department').text(data.employee.department?.name || '');
                            $('#employee-position').text(data.employee.devicedesignation?.name ||
                                '');
                            $('#leave-type').text(data.leavetype.title || '');
                            $('#applied-on').text(formatDate(data.leave.applied_on));
                            $('#start-date').text(formatDate(data.leave.start_date));
                            $('#end-date').text(formatDate(data.leave.end_date));
                            $('#leave-reason').text(data.leave.leave_reason || '');
                            $('#leave-status').text(data.leave.status || '');
                            $('#leave-id').val(data.leave.id);
                            $('#total-days').text(data.total_days);
                            $('#employee-station').text(data.employee_station || '');

                            $('#modal-employee-name').text(data.employee.name || '');
                            $('#modal-employee-station').text(data.employee_station || '');
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    });
                });

                function formatDate(dateString) {
                    var options = {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    };
                    return new Date(dateString).toLocaleDateString(undefined, options);
                }



            });


            $(document).ready(function() {
                const loading = $('#loading');
                const approveBtn = $('#approve-btn');
                const rejectBtn = $('#reject-btn');
                const changeBtn = $('#change-btn');
                const saveChangeBtn = $('#save-change-btn');

                function showLoading() {
                    loading.show(); // Show loading indicator
                    approveBtn.prop('disabled', true); // Disable buttons
                    rejectBtn.prop('disabled', true);
                    changeBtn.prop('disabled', true);
                    saveChangeBtn.prop('disabled', true);
                }

                function hideLoading() {
                    loading.hide(); // Hide loading indicator
                    approveBtn.prop('disabled', false); // Enable buttons
                    rejectBtn.prop('disabled', false);
                    changeBtn.prop('disabled', false);
                    saveChangeBtn.prop('disabled', false);
                }

                function submitForm(status, remark) {
                    showLoading(); // Show loading indicator and disable buttons

                    $.ajax({
                        url: '/leave/changeaction',
                        method: 'POST',
                        data: {
                            leave_id: $('#leave-id').val(),
                            status: status,
                            remark: remark, // Include the remark in the AJAX request
                            _token: $('input[name="_token"]').val() // Include CSRF token
                        },
                        success: function(response) {
                            $('#manageaction').modal('hide'); // Hide the modal on success
                            setTimeout(function() {
                                window.location.reload(); // Refresh the page after a delay
                            }, 2000);
                        },
                        error: function(error) {
                            alert('An error occurred. Please try again.'); // Show error message
                            hideLoading(); // Hide loading indicator and enable buttons
                        }
                    });
                }

                $('#approve-btn').on('click', function() {
                    submitForm('Approved');
                });

                $('#reject-btn').on('click', function() {
                    $('#rejectLeaveModal').modal('show');
                    // submitForm('Declined');
                });

                $('#rejectLeaveModal').on('show.bs.modal', function() {
                    $('#rejectRemark').val('');
                    $('#rejectRemarkError').hide();
                });

                $('#change-btn').on('click', function() {
                    $('#leave-details').toggle();
                    $('#change-reason-container').toggle();
                });

                $('#save-change-btn').on('click', function() {
                    var newLeaveReason = $('#remark').val(); // Get the new leave reason

                    $('#leave-reason').text(newLeaveReason); // Update the leave reason in the table
                    $('#changeStatus').val('changeStatus'); // Set the status in the hidden input
                    submitForm('review-required',
                        newLeaveReason); // Submit form with "review-required" status and the new remark
                });

                $('#confirmRejectBtn').on('click', function() {
                    const remark = $('#rejectRemark').val().trim();

                    // if (remark === '') {
                    //     $('#rejectRemarkError').text('Please enter a remark.').show();
                    //     return;
                    // } else {
                    //     $('#rejectRemarkError').hide();
                    // }

                    submitForm('Declined', remark);
                    $('#rejectLeaveModal').modal('hide');
                });
            });
        </script>

        {{-- Show Leave Request Tabel --}}
        <script>
            $(document).ready(function() {
                // Pending Leave Table
                var pendingLeaveTable;
                $(document).on('click', '#leaveRequestTab', function() {
                    initializePendingLeavesDataTable();
                });

                function initializePendingLeavesDataTable() {
                    if ($.fn.DataTable.isDataTable('#pendingLeaveTable')) {
                        $('#pendingLeaveTable').DataTable().destroy();
                    }
                    pendingLeaveTable = $('#pendingLeaveTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#pendingLeaveTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2
                        },
                        scrollX: true,

                        ajax: {
                            url: "{{ url('pending-leaves') }}",
                            type: "GET",
                            data: function(d) {
                                d.from_date = $('input[name="from_date"]').val();
                                d.to_date = $('input[name="to_date"]').val();
                            }

                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'approval',
                                name: 'approval',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'leave_type',
                                name: 'leave_type'
                            },
                            {
                                data: 'period',
                                name: 'period'
                            },
                            {
                                data: 'total_days',
                                name: 'total_days'
                            },
                            {
                                data: 'employee',
                                name: 'employee'
                            },
                            {
                                data: 'station',
                                name: 'station'
                            },
                            {
                                data: 'document',
                                name: 'document',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'leave_reason',
                                name: 'leave_reason'
                            },
                            {
                                data: 'last_update',
                                name: 'last_update'
                            },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false
                            }
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                    });
                }


                // $('.date-filter-form').on('submit', function (e) {
                //     e.preventDefault();
                //     pendingLeaveTable.ajax.reload();
                //     overrideLeaveTable.ajax.reload();
                //     inLineLeaveTable.ajax.reload();
                //     approvedLeaveTable.ajax.reload();
                //     declinedLeaveTable.ajax.reload();
                //     voidLeaveTable.ajax.reload();
                //     allLeaveTable.ajax.reload();
                // });




                // End of Pending Leave Table

                // Override Leave Table
                var overrideLeaveTable;
                $(document).on('click', '#overrideLeavesTab', function() {
                    initializeOverrideLeavesDataTable();
                });

                function initializeOverrideLeavesDataTable() {
                    if ($.fn.DataTable.isDataTable('#overrideLeaveTable')) {
                        $('#overrideLeaveTable').DataTable().destroy();
                    }
                    overrideLeaveTable = $('#overrideLeaveTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#overrideLeaveTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2
                        },
                        scrollX: true,

                        ajax: {
                            url: "{{ url('override-leaves') }}",
                            type: "GET",
                            data: function(d) {
                                d.from_date = $('input[name="from_date"]').val();
                                d.to_date = $('input[name="to_date"]').val();
                            }
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'approval',
                                name: 'approval',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'leave_type',
                                name: 'leave_type'
                            },
                            {
                                data: 'period',
                                name: 'period'
                            },
                            {
                                data: 'total_days',
                                name: 'total_days'
                            },
                            {
                                data: 'employee',
                                name: 'employee'
                            },
                            {
                                data: 'station',
                                name: 'station'
                            },
                            {
                                data: 'document',
                                name: 'document',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'leave_reason',
                                name: 'leave_reason'
                            },
                            {
                                data: 'last_update',
                                name: 'last_update'
                            },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false
                            }
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                    });
                }
                // End of Override Leave Table


                // In Line Leave Table
                var inLineLeaveTable;
                $(document).on('click', '#inlineLeavesTab', function() {
                    initializeInLineLeavesDataTable();
                });

                function initializeInLineLeavesDataTable() {
                    if ($.fn.DataTable.isDataTable('#inLineLeaveTable')) {
                        $('#inLineLeaveTable').DataTable().destroy();
                    }
                    inLineLeaveTable = $('#inLineLeaveTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#inLineLeaveTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2
                        },
                        scrollX: true,

                        ajax: {
                            url: "{{ url('inline-leaves') }}",
                            type: "GET",
                            data: function(d) {
                                d.from_date = $('input[name="from_date"]').val();
                                d.to_date = $('input[name="to_date"]').val();
                            }
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'approval',
                                name: 'approval',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'leave_type',
                                name: 'leave_type'
                            },
                            {
                                data: 'period',
                                name: 'period'
                            },
                            {
                                data: 'total_days',
                                name: 'total_days'
                            },
                            {
                                data: 'employee',
                                name: 'employee'
                            },
                            {
                                data: 'station',
                                name: 'station'
                            },
                            {
                                data: 'document',
                                name: 'document',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'leave_reason',
                                name: 'leave_reason'
                            },
                            {
                                data: 'last_update',
                                name: 'last_update'
                            },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false,
                            }
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                    });
                }
                // End of In Line Leave Table

                // Approved Leave Table
                var approvedLeaveTable;
                $(document).on('click', '#approvedLeavesTab', function() {
                    initializeApprovedLeavesDataTable();
                });

                function initializeApprovedLeavesDataTable() {
                    if ($.fn.DataTable.isDataTable('#approvedLeaveTable')) {
                        $('#approvedLeaveTable').DataTable().destroy();
                    }
                    approvedLeaveTable = $('#approvedLeaveTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#approvedLeaveTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2
                        },
                        scrollX: true,

                        ajax: {
                            url: "{{ url('approved-leaves') }}",
                            type: "GET",
                            data: function(d) {
                                d.from_date = $('input[name="from_date"]').val();
                                d.to_date = $('input[name="to_date"]').val();
                            }
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'approval',
                                name: 'approval',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'leave_type',
                                name: 'leave_type'
                            },
                            {
                                data: 'period',
                                name: 'period'
                            },
                            {
                                data: 'total_days',
                                name: 'total_days'
                            },
                            {
                                data: 'employee',
                                name: 'employee'
                            },
                            {
                                data: 'station',
                                name: 'station'
                            },
                            {
                                data: 'document',
                                name: 'document',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'leave_reason',
                                name: 'leave_reason'
                            },
                            {
                                data: 'last_update',
                                name: 'last_update'
                            },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false
                            }
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                    });
                }
                // End of Approved Leave Table

                // Declined Leave Table
                var declinedLeaveTable;
                $(document).on('click', '#declinedLeavesTab', function() {
                    initializeDeclinedLeavesDataTable();
                });

                function initializeDeclinedLeavesDataTable() {
                    if ($.fn.DataTable.isDataTable('#declinedLeaveTable')) {
                        $('#declinedLeaveTable').DataTable().destroy();
                    }
                    declinedLeaveTable = $('#declinedLeaveTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#declinedLeaveTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2
                        },
                        scrollX: true,

                        ajax: {
                            url: "{{ url('declined-leaves') }}",
                            type: "GET",
                            data: function(d) {
                                d.from_date = $('input[name="from_date"]').val();
                                d.to_date = $('input[name="to_date"]').val();
                            }
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'approval',
                                name: 'approval',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'leave_type',
                                name: 'leave_type'
                            },
                            {
                                data: 'period',
                                name: 'period'
                            },
                            {
                                data: 'total_days',
                                name: 'total_days'
                            },
                            {
                                data: 'employee',
                                name: 'employee'
                            },
                            {
                                data: 'station',
                                name: 'station'
                            },
                            {
                                data: 'document',
                                name: 'document',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'leave_reason',
                                name: 'leave_reason'
                            },
                            {
                                data: 'last_update',
                                name: 'last_update'
                            },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false
                            }
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                    });
                }
                // End of Declined Leave Table

                // Void Leave Table
                var voidLeaveTable;
                $(document).on('click', '#voidLeavesTab', function() {
                    initializeVoidLeavesDataTable();
                });

                function initializeVoidLeavesDataTable() {
                    if ($.fn.DataTable.isDataTable('#voidLeaveTable')) {
                        $('#voidLeaveTable').DataTable().destroy();
                    }
                    voidLeaveTable = $('#voidLeaveTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#voidLeaveTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2
                        },
                        scrollX: true,

                        ajax: {
                            url: "{{ url('void-leaves') }}",
                            type: "GET",
                            data: function(d) {
                                d.from_date = $('input[name="from_date"]').val();
                                d.to_date = $('input[name="to_date"]').val();
                            }
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'approval',
                                name: 'approval',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'leave_type',
                                name: 'leave_type'
                            },
                            {
                                data: 'period',
                                name: 'period'
                            },
                            {
                                data: 'total_days',
                                name: 'total_days'
                            },
                            {
                                data: 'employee',
                                name: 'employee'
                            },
                            {
                                data: 'station',
                                name: 'station'
                            },
                            {
                                data: 'document',
                                name: 'document',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'leave_reason',
                                name: 'leave_reason'
                            },
                            {
                                data: 'last_update',
                                name: 'last_update'
                            },
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                    });
                }
                // End of Void Leave Table

                // All Leave Table
                var allLeaveTable;
                $(document).on('click', '#allLeavesTab', function() {
                    initializeAllLeavesDataTable();
                });

                function initializeAllLeavesDataTable() {
                    if ($.fn.DataTable.isDataTable('#allLeaveTable')) {
                        $('#allLeaveTable').DataTable().destroy();
                    }
                    allLeaveTable = $('#allLeaveTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#allLeaveTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        },
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2
                        },
                        scrollX: true,

                        ajax: {
                            url: "{{ url('all-leaves') }}",
                            type: "GET",
                            data: function(d) {
                                d.from_date = $('input[name="from_date"]').val();
                                d.to_date = $('input[name="to_date"]').val();
                            }
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'approval',
                                name: 'approval',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'leave_type',
                                name: 'leave_type'
                            },
                            {
                                data: 'period',
                                name: 'period'
                            },
                            {
                                data: 'total_days',
                                name: 'total_days'
                            },
                            {
                                data: 'employee',
                                name: 'employee'
                            },
                            {
                                data: 'station',
                                name: 'station'
                            },
                            {
                                data: 'document',
                                name: 'document',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'leave_reason',
                                name: 'leave_reason'
                            },
                            {
                                data: 'last_update',
                                name: 'last_update'
                            },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false
                            }
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                    });
                }

                $('.date-filter-form').on('submit', function(e) {
                    e.preventDefault();

                    let fromDate = $('input[name="from_date"]').val();
                    let toDate = $('input[name="to_date"]').val();

                    function reloadTable(table) {
                        if ($.fn.DataTable.isDataTable(table)) {
                            $(table).DataTable().ajax.reload(null, false); // False means pagination reset نہ ہو
                        }
                    }

                    reloadTable('#pendingLeaveTable');
                    reloadTable('#overrideLeaveTable');
                    reloadTable('#inLineLeaveTable');
                    reloadTable('#approvedLeaveTable');
                    reloadTable('#declinedLeaveTable');
                    reloadTable('#voidLeaveTable');
                    reloadTable('#allLeaveTable');
                });

                $('#resetFilters').on('click', function() {
                    $('input[name="from_date"]').val('');
                    $('input[name="to_date"]').val('');

                    function reloadTable(table) {
                        if ($.fn.DataTable.isDataTable(table)) {
                            $(table).DataTable().ajax.reload(null, false);
                        }
                    }

                    reloadTable('#pendingLeaveTable');
                    reloadTable('#overrideLeaveTable');
                    reloadTable('#inLineLeaveTable');
                    reloadTable('#approvedLeaveTable');
                    reloadTable('#declinedLeaveTable');
                    reloadTable('#voidLeaveTable');
                    reloadTable('#allLeaveTable');
                });


                $(document).on('click', '.approveSave-btn', function() {
                    const leaveId = $(this).data('id');

                    if (!confirm('Are you sure you want to approve this leave?')) return;

                    $.ajax({
                        url: '/leave/changeaction',
                        method: 'POST',
                        data: {
                            leave_id: leaveId,
                            status: 'Approved',

                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                pendingLeaveTable.ajax.reload();
                                allLeaveTable.ajax.reload();
                            }
                        },
                        error: function(xhr) {
                            alert('Something went wrong. Please try again.');
                        }
                    });
                });

                // View Document Here

                $(document).on("click", ".viewDocumentBtn", function() {
                    let FileName = $(this).data("url");
                    let FileNameTitle = $(this).data("name");
                    $("#LeaveViewerTitle").text(FileNameTitle);
                    let ext = FileName.split('.').pop().toLowerCase();
                    let html = "";
                    let fileUrl = FileName ? `{{ asset('uploads/leave-attachment/${FileName}') }}` :
                        null;

                    if (ext == "pdf") {
                        html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
                        $("#LeaveViewerModalBody").html(html);
                        $('.pdfViewer').attr('data', fileUrl);

                    } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif") {
                        html =
                            `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                        $("#LeaveViewerModalBody").html(html);

                    } else if (ext == "txt") {
                        html =
                            `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                        $("#LeaveViewerModalBody").html(html);

                        $.ajax({
                            url: fileUrl,
                            dataType: "text",
                            success: function(data) {
                                $(".txt-preview-container").text(data);
                            },
                            error: function() {
                                $(".txt-preview-container").text(
                                    "Error: File could not be loaded.");
                            }
                        });

                    } else if (ext == "doc" || ext == "docx" || ext == "xls" || ext == "xlsx" || ext == "ppt" ||
                        ext == "pptx") {
                        html = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fileUrl)}"
                style="width: 100%; height: 550px;" frameborder="0"></iframe>`;
                        $("#LeaveViewerModalBody").html(html);

                    } else if (ext == "csv") {
                        html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
                        $("#LeaveViewerModalBody").html(html);

                        $.ajax({
                            url: fileUrl,
                            dataType: "text",
                            success: function(data) {
                                let lines = data.split('\n').filter(line => line.trim() !== '');
                                let tableHead = '';
                                let tableBody = '';
                                let rowCount = 0;
                                let colCount = 0;

                                if (lines.length > 0) {
                                    // Process headers
                                    let headers = lines[0].split(',');
                                    colCount = headers.length;
                                    tableHead += '<tr>';
                                    headers.forEach(header => {
                                        tableHead +=
                                            `<th style="position: sticky; top: 0; background: #7DD7FF; color: white; min-width: 120px;">${header.trim()}</th>`;
                                    });
                                    tableHead += '</tr>';

                                    // Process rows
                                    for (let i = 1; i < lines.length; i++) {
                                        let cells = lines[i].split(',');
                                        if (cells.length === colCount) { // Only add complete rows
                                            rowCount++;
                                            tableBody += '<tr>';
                                            cells.forEach(cell => {
                                                tableBody +=
                                                    `<td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;" title="${cell.trim()}">${cell.trim()}</td>`;
                                            });
                                            tableBody += '</tr>';
                                        }
                                    }
                                }

                                $("#csvTable thead").html(tableHead);
                                $("#csvTable tbody").html(tableBody);
                                $(".csv-info").html(
                                    `Showing ${rowCount} rows × ${colCount} columns`);

                                // Apply additional styling after table is loaded
                                $("#csvTable").css('width', '100%');
                                $("#csvTable td, #csvTable th").css('padding', '8px 12px');
                                $("#csvTable").addClass('table-sm'); // For more compact view
                            },
                            error: function() {
                                $("#csvTable").html(
                                    '<tr><td colspan="10" class="text-center text-danger">Error loading CSV file</td></tr>'
                                );
                            }
                        });
                    } else {
                        html = `<div class="alert alert-warning" style="width: 100%; height: 550px; display: flex; align-items: center; justify-content: center;">
                  <h4>Preview not available for .${ext} files</h4>
                </div>`;
                        $("#LeaveViewerModalBody").html(html);
                    }

                    $("#LeaveViewDocument").modal("show");
                });

            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Give the page time to fully load tabs
                setTimeout(function() {
                    let hash = window.location.hash;
                    console.log("Hash from URL:", hash);

                    if (hash && hash.includes('-')) {
                        let [mainTabHash, subTabHash] = hash.split('-');
                        console.log("Main tab:", mainTabHash, "Sub tab:", subTabHash);

                        // Click the main tab (Leave Requests)
                        let mainTab = document.querySelector(
                            `[href="${mainTabHash}"], [data-bs-target="${mainTabHash}"]`);
                        if (mainTab) {
                            mainTab.click();
                            console.log("Clicked main tab:", mainTab);
                        } else {
                            console.log("Main tab not found:", mainTabHash);
                        }

                        // Wait a bit for main tab content to appear
                        setTimeout(() => {
                            let subTab = document.querySelector(`[href="#${subTabHash}"]`);
                            if (subTab) {
                                subTab.click();
                                console.log("Clicked sub-tab:", subTab);
                            } else {
                                console.log("Sub-tab not found:", subTabHash);
                            }
                        }, 500); // Wait 500ms before trying sub-tab
                    }
                }, 1500); // Adjust as needed depending on load speed
            });
        </script>
    @endpush


</x-default-layout>
