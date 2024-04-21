class Crud {
    constructor(options = {}) {
        Object.assign(this, {
            table: null,
            search: {
                custom: false,
                selector: false,
            },
            datatables: ".datatables",
            toggleSelector: ".btn-toggle",
            data: null,
            columnsDefs: [],
            columns: [],
            order: [],
            pageLength: 10,
            enableExport: false,
            reportName: 'Export Report',
            methods: {
                create: true,
                read: true,
                update: true,
                delete: true,
                toggle: true,
                custom: false,
                disable: true,
                enable: true
            },
            routes: {
                index: null,
                store: null,
                custom:  null,
            },
            callbacks: {
                create: null,
                read: null,
                update: null,
                delete: null,
                toggle: null,
                custom:  null,
                disable: null,
                enable: true
            },
        }, options);

        // Initiate all registered events
        this.registerEvents();
    }

    registerEvents() {
        if (this.routes.index) this.initDataTable();
        if (this.methods.create && this.routes.store) this.create();
        if (this.methods.read) this.read();
        if (this.methods.update) this.update();
        if (this.methods.delete) this.delete();
        if (this.methods.disable) this.disable();
        if (this.methods.enable) this.enable();
        if (this.methods.toggle) this.toggle();
        if (this.methods.custom) this.custom();
    }

    initDataTable() {

        var defaults = {
            "language": {
                "info": "Showing _START_ to _END_ of _TOTAL_ records",
                "infoEmpty": "Showing no records",
                "lengthMenu": "_MENU_",
                "processing": '<span class="spinner-border w-15px h-15px text-muted align-middle me-2"></span> <span class="text-gray-600">Loading...</span>',
                "paginate": {
                    "first": '<i class="first"></i>',
                    "last": '<i class="last"></i>',
                    "next": '<i class="next"></i>',
                    "previous": '<i class="previous"></i>'
                }
            },
            dom:
                "<'table-responsive-custom'tr>" +
                "<'row'" +
                "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'li>" +
                "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
                ">",
            renderer: 'bootstrap'
        };

        $.extend(true, $.fn.dataTable.defaults, defaults);

        $.extend( DataTable.ext.classes, {
            sWrapper:      "dataTables_wrapper dt-bootstrap4",
            sFilterInput:  "form-control form-control-sm form-control-solid",
            sLengthSelect: "form-select form-select-sm form-select-solid",
            sProcessing:   "dataTables_processing",
            sPageButton:   "paginate_button page-item"
        } );

        let _this = this;
        _this.table = $(_this.datatables).DataTable({
            stateSave: false,
            bDestroy: true,
            scrollCollapse: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
            fixedColumns: false,
            pageLength: _this.pageLength,
            ajax: {
                type: "GET",
                url: _this.routes.index,
                data: function (data) {
                    if (_this.data !== null && !$.isEmptyObject(_this.data)) {
                        $.each(_this.data, (key, value) => {
                            data[key] = value;
                        });
                    }

                    return data;
                },
            },
            responsive: true,
            columnsDefs: _this.columnsDefs,
            columns: _this.columns,
            order: _this.order,
        });

        _this.table.on('init.dt', () => {
            if(_this.search.custom && _this.search.selector){
                _this.search.selector.on('keyup',  _.debounce((e) => {
                    _this.table.search(e.target.value).draw();
                }, 250));
            }
        });

        if (_this.enableExport === true) {
            var exportButtons = () => {
                const documentTitle = _this.reportName;
                var buttons = new $.fn.dataTable.Buttons(_this.table, {
                    buttons: [
                        { extend: 'copyHtml5', title: documentTitle, exportOptions: {columns: ':not(.no_export)'} },
                        { extend: 'excelHtml5', title: documentTitle, exportOptions: {columns: ':not(.no_export)'}  },
                        { extend: 'csvHtml5', title: documentTitle, exportOptions: {columns: ':not(.no_export)'}  },
                        {
                            extend: 'pdfHtml5', title: documentTitle, exportOptions: {columns: ':not(.no_export)'},
                            pageSize: 'A2', //A0,A1,A2,A3,legal,A4,A5,letter
                        }
                    ]
                }).container().appendTo($('#kt_datatable_export_buttons'));
                const exportButtons = document.querySelectorAll('#kt_datatable_export_menu [data-kt-export]');
                exportButtons.forEach(exportButton => {
                    exportButton.addEventListener('click', e => {
                        e.preventDefault();
                        const exportValue = e.target.getAttribute('data-kt-export');
                        const target = document.querySelector('.dt-buttons .buttons-' + exportValue);
                        target.click();
                    });
                });
            }
            exportButtons();
        }
    }

    create() {
        let _this = this;

        $("#create-modal-form").on("submit", function (e) {
            const form = $(this);

            $.ajax({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
                method: "POST",
                dataType: "json",
                url: _this.routes.store,
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function () {
                    form
                        .find("button:submit, .btn-submit")
                        .addClass("disabled")
                        .prop("disabled", true);
                },
                success: function (response) {
                    form
                        .find("button:submit, .btn-submit")
                        .removeClass("disabled")
                        .prop("disabled", false);

                    if (_this.callbacks.create && typeof _this.callbacks.create === "function") {
                        _this.callbacks.create(response, form, _this);
                        return false;
                    }

                    if (response.status) {
                        _this.table.ajax.reload();
                        $("#create-modal").modal("hide");
                    } else {
                        swal.fire("Error!", response.message, "error");
                    }
                },
                error: function (response, status, errorThrown) {
                    form
                        .find("button:submit, .btn-submit")
                        .removeClass("disabled")
                        .prop("disabled", false);

                    swal.fire(
                        errorThrown,
                        JSON.stringify(response.responseJSON, null, 2),
                        "error"
                    );
                },
            });

            return false;
        });
    }

    read() {
        let _this = this;

        // Get/Read/Retrieve data for edit form in edit modal
        $("#edit-modal").on("show.bs.modal", function (e) {
            const btn = $(e.relatedTarget);
            const url_edit = btn.attr("data-url-edit") || btn.attr("data-url-show");
            const url_update = btn.attr("data-url-update");
            const modal = $(this);

            $.ajax({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
                method: "GET",
                dataType: "json",
                url: url_edit,
                success: function (response) {
                    if (_this.callbacks.read && typeof _this.callbacks.read === "function") {
                        _this.callbacks.read(response, modal);
                        return false;
                    } else {
                        console.log("No Callback is provided!", response);
                    }
                },
                error: function (response, status, errorThrown) {
                    swal.fire(
                        errorThrown,
                        JSON.stringify(response.responseJSON, null, 2),
                        "error"
                    );
                },
            });

            modal.find("form").attr({
                "data-url": url_update || '',
            });
        });
    }

    update() {
        let _this = this;

        $("#edit-modal-form").on("submit", function (e) {
            const form = $(this);

            $.ajax({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
                method: "POST",
                dataType: "json",
                url: form.attr("data-url"),
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function () {
                    form
                        .find("button:submit")
                        .addClass("disabled")
                        .prop("disabled", true);
                },
                success: function (response) {
                    form
                        .find("button:submit")
                        .removeClass("disabled")
                        .prop("disabled", false);

                    if (
                        _this.callbacks.update &&
                        typeof _this.callbacks.update === "function"
                    ) {
                        _this.callbacks.update(response, form);
                    }

                    if (response.status) {
                        _this.table.ajax.reload();
                        $("#edit-modal").modal("hide");
                    } else {
                        swal.fire("Error!", response.message, "error");
                    }
                },
                error: function (response, status, errorThrown) {
                    form
                        .find("button:submit")
                        .removeClass("disabled")
                        .prop("disabled", false);
                    swal.fire(
                        errorThrown,
                        JSON.stringify(response.responseJSON, null, 2),
                        "error"
                    );
                },
            });

            return false;
        });
    }

    delete() {
        let _this = this;

        $(document).on('click', '.btn-delete', function (e) {
            let url = $(e.currentTarget).attr('data-url');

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
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        type: "DELETE",
                        dataType: 'json',
                        url: url,
                        success: function (response) {
                            if (_this.callbacks.delete && typeof (_this.callbacks.delete) === "function") {
                                _this.callbacks.delete(response);
                            }

                            if (response.status) {
                                _this.table.ajax.reload();
                            } else {
                                swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function (response, status, errorThrown) {
                            swal.fire(errorThrown, JSON.stringify(response.responseJSON, null, 2), 'error');
                        }
                    });
                }
            });
        });
    }

    disable() {
        let _this = this;

        $(document).on('click', '.btn-disable', function (e) {
            let url = $(e.currentTarget).attr('data-url');

            Swal.fire({
                title: 'Are you sure?',
                text: "This will disable the record from the system!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, disable it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        type: "POST",
                        dataType: 'json',
                        url: url,
                        success: function (response) {
                            if (_this.callbacks.disable && typeof (_this.callbacks.disable) === "function") {
                                _this.callbacks.disable(response);
                            }

                            if (response.status) {
                                _this.table.ajax.reload();
                            } else {
                                swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function (response, status, errorThrown) {
                            swal.fire(errorThrown, JSON.stringify(response.responseJSON, null, 2), 'error');
                        }
                    });
                }
            });
        });
    }

    enable() {
        let _this = this;

        $(document).on('click', '.btn-enable', function (e) {
            let url = $(e.currentTarget).attr('data-url');

            Swal.fire({
                title: 'Are you sure?',
                text: "This will enable the record from the system!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, enable it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        type: "POST",
                        dataType: 'json',
                        url: url,
                        success: function (response) {
                            if (_this.callbacks.disable && typeof (_this.callbacks.disable) === "function") {
                                _this.callbacks.disable(response);
                            }

                            if (response.status) {
                                _this.table.ajax.reload();
                            } else {
                                swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function (response, status, errorThrown) {
                            swal.fire(errorThrown, JSON.stringify(response.responseJSON, null, 2), 'error');
                        }
                    });
                }
            });
        });
    }

    toggle() {
        let _this = this;

        $(document).on('click', _this.toggleSelector, function (e) {
            const btn = $(e.currentTarget);
            const url = btn.attr('data-url');
            const data = btn.data();

            if(url) {
                if (btn.hasClass('btn-reject')) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                                type: "POST",
                                dataType: 'json',
                                url: url,
                                success: function (response) {
                                    if (response.status) {
                                        _this.table.ajax.reload();
                                    } else {
                                        swal.fire('Error!', response.message, 'error');
                                    }
                                },
                                error: function (response, status, errorThrown) {
                                    swal.fire(errorThrown, JSON.stringify(response.responseJSON, null, 2), 'error');
                                }
                            });
                        }
                    });
                } else {
                    $.ajax({
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        type: "POST",
                        url: url,
                        data: data,
                        dataType: 'json',
                        success: function (response) {
                            if (_this.callbacks.toggle && typeof (_this.callbacks.toggle) === "function") {
                                _this.callbacks.toggle(response);
                            }

                            if (response.status) {
                                _this.table.ajax.reload(null, false);
                            } else {
                                swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function (response, status, errorThrown) {
                            swal.fire(errorThrown, JSON.stringify(response.responseJSON, null, 2), 'error');
                        }
                    });
                }
            }

            return false;
        });
    }

    custom() {
        let _this = this;

        $("#custom-modal").on("show.bs.modal", function (e) {
            const btn = $(e.relatedTarget);
            const data = btn.data();
            const form = $(this).find('form');

            $.each(data, (name, value) => form.attr('data-' + name, value));
        });

        $("#custom-modal-form").on("submit", function (e) {
            const form = $('#custom-modal-form');
            const submit = form.find(':submit');
            const formDataAttr = form.data();

            // Create new form data from form
            const data = new FormData(form[0]);

            // Append form data attributes to formData
            $.each(formDataAttr, (name, value) => data.append(name, value));

            $.ajax({
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                method: "POST",
                dataType: "json",
                url: _this.routes.custom,
                data: data,
                contentType: false,
                processData: false,
                beforeSend: function () {
                    submit.addClass("disabled").prop("disabled", true);
                },
                success: function (response) {
                    submit.removeClass("disabled").prop("disabled", false);

                    if (_this.callbacks.custom && typeof _this.callbacks.custom === "function") {
                        _this.callbacks.custom(response, form);
                    }

                    if (response.status) {
                        _this.table.ajax.reload();
                        $("#custom-modal").modal("hide");
                    } else {
                        swal.fire("Error!", response.message, "error");
                    }
                },
                error: function (response, status, errorThrown) {
                    submit.removeClass("disabled").prop("disabled", false);
                    swal.fire(errorThrown, JSON.stringify(response.responseJSON, null, 2), "error");
                },
            });

            return false;
        });
    }

    refreshTable(state = false) {
        let _this = this;

        if(state === true){
            _this.table.ajax.reload(null, false);
        }
        else{
            _this.table.ajax.reload();
        }
    }

    resizeTable(){
        let _this = this;

        _this.table
            .columns.adjust()
            .responsive.recalc()
            .ajax.reload(null, false);
    }
}
