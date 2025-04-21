<x-default-layout>
    @section('title')
        Setting
    @endsection
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Setting</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#department" data-bs-toggle="tab" id="departmentTab"
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active">
                Department
                <span class="underline"></span>
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#organisation" data-bs-toggle="tab" id="organisationTab"
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0">
                Organisation
                <span class="underline"></span>
            </a>
        </li>

        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#position" data-bs-toggle="tab" id="positionTab"
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0">
                Positions
                <span class="underline"></span>
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Dashboard Tab -->
        <div class="tab-pane fade show active" id="department" role="tabpanel">
            @include('pages.apps.hr-module.setting.partials.department')
        </div>

        <!-- Company Settings Tab -->
        <div class="tab-pane fade" id="organisation" role="tabpanel">
            Hello
{{--                @include('pages.apps.settings.companysettings')--}}
        </div>

        <div class="tab-pane fade" id="position" role="tabpanel">
            @include('pages.apps.hr-module.setting.partials.position')
        </div>
    </div>


    @push('scripts')
        <script>

            $(document).ready(function () {

                {{-- Departmen Table--}}

                $('#departmentTable').DataTable({

                    processing: true,
                    searching: true,
                    paging: true,
                    dom: 'lfrtip',
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                            leftColumns: 3
                    },
                    ajax: {
                        url: "{{ url('department-data') }}",
                        type: "GET",

                    },
                        columns: [
                            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                            {data: 'name', name: 'name'},
                            {data: 'abbr', name: 'abbr'},
                            {data: 'staff_count', name: 'staff_count', searchable: false},
                            {data: 'sub_department', name: 'sub_department', orderable: false, searchable: false},
                            {data: 'library', name: 'library', orderable: false, searchable: false},
                            {data: 'last_updated', name: 'updated_at'},
                            {data: 'action', name: 'action', orderable: false, searchable: false},
                        ],
                 });



            //     Delete Department
                $(document).on('click', '.depDelete', function () {
                    const departmentId = $(this).data('id');
                    const departmentName = $(this).data('name');

                    $('#deleteDepartmentName').text(departmentName);

                    // Generate route dynamically
                    const route = $('#deleteDepartmentRoute').val().replace('DEPARTMENT_ID', departmentId);

                    // Update form action
                    $('#deleteDepartmentForm').attr('action', route);

                    $('#confirmDeleteModal').modal('show');
                });

                // Edit Department

                $(document).on('click', '.depEditBtn', function () {

                    var id = $(this).data('id');
                    $.ajax({
                        url: '/departments/' + id + '/edit', // Ensure this route exists
                        type: 'GET',
                        success: function (response) {
                            if (response) {
                                $('#dep_id').val(response.id);
                                $('#name').val(response.name);
                                $('#abbr').val(response.abbr);
                                $('#library').prop('checked', response.library);
                                $('#toggleInputButton').prop('checked', response.sub_department);

                                if (response.sub_department) {
                                    $('#toggleInput').show();
                                    $('#sub_department_name').val(response.sub_department_name);
                                } else {
                                    $('#toggleInput').hide();
                                    $('#sub_department_name').val('');
                                }

                                $('#editDepartment').modal('show');
                            } else {
                                alert('Department not found!');
                            }
                        },
                        error: function () {
                            alert('Error fetching department data');
                        }
                    });
                });

                // Update Department
                $(document).on('click', '.updateDepBtn', function () {
                    var id = $('#dep_id').val();
                    var formData = {
                        _token: $('input[name="_token"]').val(),
                        name: $('#name').val(),
                        abbr: $('#abbr').val(),
                        library: $('#library').prop('checked') ? 1 : 0,
                        sub_department: $('#toggleInputButton').prop('checked') ? 1 : 0,
                        sub_department_name: $('#sub_department_name').val(),
                    };

                    $.ajax({
                        url: '/update/' + id,
                        type: 'POST',
                        data: formData,
                        success: function (response) {

                            $('#editDepartment').modal('hide');
                            location.reload();

                        },
                        error: function () {
                            alert('Error processing request.');
                        }
                    });
                });


                $('.subDep_checkbox').on('change', function () {

                    if ($(this).is(':checked')) {
                        $('.subDep_field').show();
                    } else {
                        $('.subDep_field').hide();
                    }
                });

            });
        </script>

        <script>

                document.addEventListener('DOMContentLoaded', function() {
                    document.querySelectorAll('.toggle-subordinates').forEach(button => {
                        button.addEventListener('click', function() {
                            const container = this.closest('.employee-container');
                            const subordinates = container.querySelector('.subordinates');
                            const isHidden = subordinates.classList.toggle('hidden');

                            // Rotate arrow
                            this.textContent = isHidden ? '▼' : '▲';

                            // Toggle connector line visibility
                            const verticalLine = container.querySelector('.vertical-connector');
                            if(verticalLine) verticalLine.style.display = isHidden ? 'none' : 'block';
                        });
                    });
                });
         </script>
    @endpush


</x-default-layout>
