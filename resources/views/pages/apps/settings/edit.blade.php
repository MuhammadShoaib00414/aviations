<x-default-layout>
    @section('title')
        Edit Setting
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
                <li><a href="#" class="secondStep">Edit Setting</a></li>
            </ul>
        </div>
    </div>

    <form action="{{ route('admin.settings.update', $template->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-lg-4 col-sm-6 mt-3">
                <div class="d-flex">
                    <label class="w-115px text-end pe-3">Template Name</label>
                    <input type="text" name="template_name" value="{{ $template->template_name }}"
                        class="input rounded w-150px" required>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 mt-3">
                <div class="d-flex">
                    <label class="w-100px text-end pe-3">Select Role</label>
                    <select name="role_id" class="input rounded w-150px" required>
                        <option value="">Select Role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ $role->id == $template->role_id ? 'selected' : '' }}
                                {{ $role->has_template && $role->id != $template->role_id ? 'disabled' : '' }}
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
        <div class="row">
            <div class="col-4">
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard" id="dashboardTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-3 w-1">No</th>
                                <th class="text-center align-middle text-nowrap px-2">Title</th>
                                <th class="text-center align-middle text-nowrap px-2">Status</th>
                                <th class="text-center align-middle text-nowrap px-2">Position</th>
                            </tr>
                        </thead>
                        <tbody id="sortableTableBody">
                            @php
                                $positionMap = collect($template->template_sections)->pluck('position', 'title')->toArray();
                                $sortedSections = collect($sections)
                                    ->sortBy(function ($section) use ($positionMap) {
                                        return $positionMap[$section['title']] ?? PHP_INT_MAX;
                                    })
                                    ->values(); // Reset keys
                            @endphp
                            @foreach ($sortedSections as $index => $section)
                                @php
                                    $templateSection = collect($template->template_sections)->firstWhere(
                                        'title',
                                        $section['title'],
                                    );
                                @endphp
                                <tr>
                                    <td style="padding: 0px 10px !important">{{ $index + 1 }}</td>
                                    <td class="w-75" style="padding: 0px 5px !important">{{ $section['title'] }}</td>
                                    <td class="text-center"  style="padding: 0px 5px !important">
                                        <div class="form-check form-switch">
                                            <input type="hidden" name="sections[{{ $index }}][title]"
                                                value="{{ $section['title'] }}">
                                            <input type="checkbox" name="sections[{{ $index }}][status]"
                                                class="form-check-input" value="1"
                                                {{ isset($templateSection['status']) && $templateSection['status'] ? 'checked' : '' }}>
                                            <label class="form-check-label mt-1" for="flexSwitchCheckDefault"
                                                style="transform: none !important">On</label>
                                        </div>
                                    </td>
                                    <td class="text-center" style="padding: 5px 5px !important">
                                        <input type="number" name="sections[{{ $index }}][position]"
                                            class="input rounded w-40px" min="1"
                                            value="{{ $templateSection['position'] ?? '' }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-9">
                {{-- @include('pages.dashboards.index') --}}
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-3 col-sm-6">
                <div class="d-flex">
                    <label class="w-115px text-end pe-3">Logout Time</label>
                    <select name="logout_time" class="input rounded w-150px" required>
                        <option value="">Select Time</option>
                        <option value="15" {{ $template->logout_time == 15 ? 'selected' : '' }}>15 Minutes
                        </option>
                        <option value="30" {{ $template->logout_time == 30 ? 'selected' : '' }}>30 Minutes
                        </option>
                        <option value="45" {{ $template->logout_time == 45 ? 'selected' : '' }}>45 Minutes
                        </option>
                        <option value="60" {{ $template->logout_time == 60 ? 'selected' : '' }}>1 Hour</option>
                        <option value="120" {{ $template->logout_time == 120 ? 'selected' : '' }}>2 Hours
                        </option>
                        <option value="180" {{ $template->logout_time == 180 ? 'selected' : '' }}>3 Hours
                        </option>
                        <option value="240" {{ $template->logout_time == 240 ? 'selected' : '' }}>4 Hours
                        </option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="d-flex justify-content-end">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1 me-0 mt-0">Save
                        Changes<i class="fa-save fa-solid"></i></button>
                    {{-- <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary ms-2">Cancel</a> --}}
                </div>

            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            $(function() {
                $("#sortableTableBody").sortable({
                    helper: "clone",
                    update: function(event, ui) {
                        const rows = $("#sortableTableBody").children("tr");
                        rows.each(function(index) {
                            $(this).find("td:first").text(index + 1);
                            $(this).find('input[type="number"]').val(index + 1);
                        });
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const checkboxes = document.querySelectorAll('.form-check-input[type="checkbox"]');
                const positionInputs = document.querySelectorAll('input[type="number"]');

                checkboxes.forEach((checkbox, index) => {
                    checkbox.addEventListener('change', function() {
                        positionInputs[index].disabled = !this.checked;
                        if (!this.checked) {
                            positionInputs[index].value = '';
                        }
                    });

                    // Set initial state
                    positionInputs[index].disabled = !checkbox.checked;
                });
            });
        </script>
    @endpush
</x-default-layout>
