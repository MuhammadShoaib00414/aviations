<style>
    .employee-container {
        position: relative;
        padding-left: 2rem;
        margin-left: 1.5rem;
    }

    .employee-container>.subordinates>.employee-container:not(:first-child)::before {
        content: '';
        position: absolute;
        left: -1rem;
        top: -6rem;
        bottom: 5.0rem;
        width: 4px;
        background-color: #3B82F6;
    }

    .subordinates {}

    /* Ensure subordinate containers are inline */
    .employee-container {
        flex-shrink: 0;
        /* Prevents shrinking */
    }

    /* Adjust vertical line length when expanded */
    .subordinates:not(.hidden)~.employee-container:not(:first-child)::before {
        bottom: -1rem;
        display: flex;
        flex-wrap: nowrap;
        /* Prevents wrapping */
        gap: 1rem;
        /* Adds spacing between items */
        overflow-x: auto;
        /* Enables horizontal scrolling if necessary */
        padding-bottom: 1rem;
    }
</style>

<div class="employee-container">
    <!-- Employee Card -->

    <div
        class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between mb-4 hover:shadow-lg transition-shadow duration-200 relative z-10">
        <div class="flex items-center space-x-6">
            <!-- Employee Image -->
            <div class="relative">
                <img src="{{ asset($employee->user?->profile_photo_path ?? 'assets/media/avatars/blank.png') }}" alt="Employee Picture"
                    class="w-16 h-16 rounded-full object-cover border-4 border-blue-100">
                    
            </div>
            <!-- Employee Details -->
            <div>
                <h2 class="font-bold text-xl text-gray-800">{{ $employee->name }}</h2>
                <p class="text-sm text-gray-600 mt-1">
                    <span class="font-medium">Position:</span> {{ $employee->positionhierarchy?->name ?? 'No Position' }}
                </p>
                <p class="text-sm text-gray-600 mt-1">
                    <span class="font-medium">Department:</span>
                    {{ $employee->departmenthierarchy?->name ?? 'No Department' }}
                </p>
                <p class="text-sm text-gray-600 mt-1">
                    <span class="font-medium">Airport:</span>
                    {{ $employee->airport?->iata_code ?? 'No Airport' }}
                </p>
            </div>
        </div>

        <!-- Toggle Button -->
        @if ($employee->subordinates->count() > 0)
            <button
                class="toggle-subordinates text-blue-500 hover:text-blue-700 px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                ▼
            </button>
        @endif
    </div>

    <!-- Subordinates Section -->
    @if ($employee->subordinates->count() > 0)
        <div class="subordinates space-y-4 ml-8 mt-4 hidden relative">
            @foreach ($employee->subordinates as $subordinate)
                <hr
                    style="border: 2px solid #3b7dc9;
            margin-left: 10px; width:80px; margin-top: 4rem; position:absolute;">
                @include('pages.apps.organisation._employee', ['employee' => $subordinate])
            @endforeach
        </div>
    @endif
</div>
