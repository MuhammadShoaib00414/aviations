<x-default-layout>
    @section('title')
        Safety & Security
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Safety </a></li>
                <li><a href="#" class="secondStep w-225px">Safety & Security</a></li>
            </ul>
        </div>
    </div>

    <div class="row mt-2">
        @can('Safety Security Create')
            <div class="add-button col mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewSafety">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Safety & Security
                </button>
            </div>
        @endcan

        <div class="col-sm-5 mt-1 ">
            @can('Safety Security Export')
                <div class="d-flex justify-content-end exportBtns">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-exit-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Export
                    </button>
                    <div id="kt_datatable_export_menu"
                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                        data-kt-menu="true">
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                        </div>
                    </div>
                </div>
            @endcan

        </div>
    </div>
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="SafetyTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Headline</th>
                    <th class="text-center align-middle text-nowrap px-5">Description</th>
                    <th class="text-center align-middle text-nowrap px-5">Published On</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="addNewSafety" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="ModelTitle">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Safety
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="" method="post" id="SafetyForm">
                    @csrf
                    <input type="hidden" id="SafetyId" name="SafetyId" value="">
                    <input type="hidden" id="SafetyType" name="SafetyType" value="add">
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Headline</label>
                                <div class="input-group">
                                    <input required="" name="headline" id="headline" type="text"
                                        autocomplete="off" class="input rounded" value="">
                                    <span></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Description</label>
                                <div class="input-group">
                                    <textarea required="" name="description" id="description" type="text" autocomplete="off" class="input rounded"
                                        rows="2" value=""></textarea>
                                    <span></span>

                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-175px">Published On</label>
                                <div class="input-group">
                                    <input required="" name="published_date" id="published_date" type="text"
                                        autocomplete="off" class="input rounded datepicker" value="">
                                    <span></span>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="submit" id="BtnSubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            // Safety Data Fetch Here
            $(document).ready(function() {
                AnnouncementTable = $('#SafetyTable').DataTable({
                    processing: true,
                    serverSide: true,
                    dom: 'lfrtip',
                    ajax: "{{ route('safety.getData') }}",
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Safety&Security",
                            filename: 'Safety&Security_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Safety&Security"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Safety&Security",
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
                    columns: [{
                            data: null,
                            name: 'id',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'headline',
                            name: 'headline'
                        },
                        {
                            data: 'description',
                            name: 'description'
                        },
                        {
                            data: 'published_date',
                            name: 'published_date'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(1, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
                // Export to CSV
                $('.exportCsv').on('click', function() {
                    AnnouncementTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    AnnouncementTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    AnnouncementTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    AnnouncementTable.button('.buttons-copy').trigger();
                });
            });


            $(document).ready(function() {
                $('#addNewSafety').on('hidden.bs.modal', function() {
                    $('#SafetyForm')[0].reset();
                    $('.text-danger').text('');
                    $('#SafetyType').val('add');
                    $('#SafetyId').val('');
                    $('#ModelTitle').html(function(_, html) {
                        return html.replace(/[^<>]*$/, 'Add New Safety');
                    });

                    $("#BtnSubmit").prop("disabled", false);
                });
            })



            // Safety Store & Update Here Request here

            $("#SafetyForm").submit(function(event) {
                event.preventDefault();
                let element = $(this);
                let SafetyType = $('#SafetyType').val();
                let SafetyId = $('#SafetyId').val();
                let ActionMethod = SafetyType === 'add' ? 'POST' : 'PUT';
                let ActionUrl = SafetyType === 'add' ? '{{ route('safety.store') }}' :
                    '{{ route('safety.update', '') }}/' + SafetyId;
                $("#BtnSubmit").prop("disabled", true);

                $.ajax({
                    url: ActionUrl,
                    type: ActionMethod,
                    data: element.serializeArray(),
                    dataType: 'json',
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        $("#BtnSubmit").prop("disabled", false);


                        if (response['status'] === true) {

                            $('#addNewSafety').modal('hide');
                            $('#SafetyTable').DataTable().ajax.reload(null, false);

                        } else {
                            let errors = response['errors'];
                            $.each(errors, function(key, value) {
                                let inputField = $(`[id=${key}]`);
                                inputField.addClass('is-invalid');
                                inputField.siblings('span').addClass('text-danger').text(value[0]);
                            });
                        }

                    }
                })

            })

            // Safety Edit Here

            $("#SafetyTable").on('click', '.editBtn', function() {
                let id = $(this).data('id');
                const rowData = $('#SafetyTable').DataTable().row($(this).closest('tr')).data();
                $('#headline').val(rowData.headline);
                $('#description').val(rowData.description);
                $('#published_date').val(rowData.published_date);
                $('#SafetyId').val(rowData.id);
                $('#SafetyType').val("edit");
                $('#ModelTitle').html(function(_, html) {
                    return html.replace(/[^<>]*$/, 'Edit Safety');
                });
                $('#addNewSafety').modal('show');

            });

            // Safety Delete Here

            $("#SafetyTable").on('click', '.deleteBtn', function() {
                let id = $(this).data('id');

                if (confirm("Are you sure you want to delete this?")) {
                    $.ajax({
                        url: '{{ route('safety.delete') }}',
                        type: 'DELETE',

                        data: {
                            id: id,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType: 'json',
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            $('#SafetyTable').DataTable().ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            alert("Error Deleting Safety")
                        }
                    });
                }
            });
        </script>
    @endpush
</x-default-layout>
