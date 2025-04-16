<x-default-layout>
    @section('title')
        Setting
    @endsection
    <style>
        #dashboardTable tr {
            background: white !important
        }

        #dashboardTable td {
            border: 1px solid #ddd !important
        }
        #sortableTableBody tr {
            cursor: move;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Setting</a></li>
            </ul>
        </div>
    </div>
    <form action="{{ route('admin.settings.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-4 col-sm-6 mt-3">
                <div class="d-flex">
                    <label class="w-115px text-end pe-3">Template Name</label>
                    <input type="text" name="template_name" class="input rounded w-150px" required>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 mt-3">
                <div class="d-flex">
                    <label class="w-100px text-end pe-3">Select Role</label>
                    <select name="role_id" class="input rounded w-150px" required>
                        <option value="">Select Role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ $role->has_template ? 'disabled' : '' }}
                                {{ $role->has_template ? 'class=text-muted' : '' }}>
                                {{ $role->name }} {{ $role->has_template ? '(Template Exists)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="data-table table-responsive">

            <table class="table dataTable no-footer mt-4 tableStandard" id="dashboardTable">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Title</th>
                        <th class="text-center align-middle text-nowrap px-5">Status</th>
                        <th class="text-center align-middle text-nowrap px-5">Position</th>
                    </tr>
                </thead>
                <tbody  id="sortableTableBody">
                    @foreach ($sections as $index => $section)
                        <tr>
                            <td class="">{{ $index + 1 }}</td>
                            <td class="w-75">{{ $section['title'] }}</td>
                            <td class="text-center">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="sections[{{ $index }}][title]"
                                        value="{{ $section['title'] }}">
                                    <input type="checkbox" name="sections[{{ $index }}][status]"
                                        class="form-check-input" value="1">
                                    <label class="form-check-label">On/Off</label>
                                </div>
                            </td>
                            <td class="text-center">
                                <input type="number" name="sections[{{ $index }}][position]"
                                    class="input rounded w-100px" min="1">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Add this after the table but before the submit button -->
        <div class="row mt-4">
            <div class="col-lg-3 col-sm-6">
                <div class="d-flex">
                    <label class="w-115px text-end pe-3">Logout Time</label>
                    <select name="logout_time" class="input rounded w-150px" required>
                        <option value="">Select Time</option>
                        <option value="15">15 Minutes</option>
                        <option value="30">30 Minutes</option>
                        <option value="45">45 Minutes</option>
                        <option value="60">1 Hour</option>
                        <option value="120">2 Hours</option>
                        <option value="180">3 Hours</option>
                        <option value="240">4 Hours</option>
                    </select>
                </div>
            </div>
            <div class="col ">
                <button type="submit"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center mt-0 float-end me-0">Save
                    <i class="fa-save fa-solid"></i></button>
            </div>
        </div>


    </form>
    @push('scripts')
    <script>
        $(document).ready(function() {
            $('input[type="checkbox"]').change(function() {
                if ($(this).is(':checked')) {
                    $(this).closest('tr').find('input[type="number"]').val($(this).closest('tr').index() +
                        1);
                } else {
                    $(this).closest('tr').find('input[type="number"]').val('');
                }
            });
        });
        $(function() {
            $("#sortableTableBody").sortable({
                helper: "clone",
                update: function(event, ui) {
                    const rows = $("#sortableTableBody").children("tr");
                    rows.each(function(index) {
                        $(this).find("td:first").text(index + 1);
                        if ($(this).find('input[type="checkbox"]').is(':checked')) {
                            $(this).find('input[type="number"]').val(index + 1);
                        }
                    });
                }
            });
        });
    </script>
    @endpush
</x-default-layout>
