<x-default-layout>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    @section('title')
    Organisation
    @endsection
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="/departments" aria-current="page">Settings</a></li>
                <li><a href="{{ url('department-organisation') }}">Organisation</a></li>
            </ul>
        </div>
    </div>
    <style>
        
    </style>
<div class="row">
    <form action="{{ route('employee.hierarchy') }}" method="GET">
        <div class="col-sm-5 d-flex mt-4">
            <label class="w-125px">Select Department</label>
            <div class="input-group w-150px">
                <select name="department_id" id="department-select" class="input rounded w-150px">
                    <option value="all" {{ request('department_id') == 'all' ? 'selected' : '' }}>All</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>&nbsp;&nbsp;
            <button type="submit" class="submitButton mt-0 h-25px">Submit</button>
        </div>
    </form>
</div>

    <h1 class="text-3xl font-bold mb-6">Employee Hierarchy</h1>
    <div class="flex space-x-4 overflow-x-auto" style="position: relative">
        @foreach ($tree as $employee)
            @include('pages.apps.organisation._employee', ['employee' => $employee])
        @endforeach
    </div>
    {{-- <div class="row">
        <div class="col-lg-12 col-sm-12" id="org_chart">
            <div id="organizational_chart"></div>
        </div>
    </div> --}}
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
</x-default-layout>
{{-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Hierarchy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 p-6">
    <h1 class="text-3xl font-bold mb-6">Employee Hierarchy</h1>
    <div class="flex space-x-4 overflow-x-auto" style="position: relative">
        @foreach ($tree as $employee)
            @include('pages.apps.organisation._employee', ['employee' => $employee])
        @endforeach
    </div>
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
</body>
</html> --}}
