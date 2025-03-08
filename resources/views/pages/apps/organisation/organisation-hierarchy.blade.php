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
</html>
