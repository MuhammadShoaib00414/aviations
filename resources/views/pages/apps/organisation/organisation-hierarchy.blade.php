<x-default-layout>

    @section('title')
        Organisation
    @endsection
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .text-muted.fw-semibold.me-1 {
            display: flex;
            align-items: center
        }

        .text-muted.fw-semibold.me-1 img {
            margin-left: 0.5rem
        }
    </style>
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="/departments" aria-current="page">Settings</a></li>
                <li><a href="{{ url('department-organisation') }}">Organisation</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <form action="{{ route('employee.hierarchy') }}" method="GET">
            <div class="col-sm-6 d-flex mt-5">
                <label class="w-125px">Select Department</label>
                <div class="input-group w-225px">
                    <select name="department_id" id="department-select" class="input rounded w-225px">
                        <option value="all" {{ request('department_id') == 'all' ? 'selected' : '' }}>All</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>&nbsp;&nbsp;
                <button type="submit" class="submitButton mt-0 h-25px">Submit</button>
            </div>
        </form>
    </div>

    <h1 class="text-lg font-bold mt-4 mb-6">Department Hierarchy</h1>
    <div class="flex space-x-5 overflow-x-auto" style="position: relative">
        @foreach ($tree as $employee)
            @include('pages.apps.organisation._employee', ['employee' => $employee])
        @endforeach
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // $('#department-select').select2()
            document.querySelectorAll('.toggle-subordinates').forEach(button => {
                button.addEventListener('click', function() {
                    const container = this.closest('.employee-container');
                    const subordinates = container.querySelector('.subordinates');
                    const isHidden = subordinates.classList.toggle('hidden');

                    // Rotate arrow
                    this.textContent = isHidden ? '▼' : '▲';

                    // Toggle connector line visibility
                    const verticalLine = container.querySelector('.vertical-connector');
                    if (verticalLine) verticalLine.style.display = isHidden ? 'none' : 'block';
                });
            });
        });
    </script>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#department-select').select2();
            })
        </script>
    @endpush
</x-default-layout>
