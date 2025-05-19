<style>
    .employee-container {
        position: relative;
        padding-left: 0rem;
        margin-left: 1.5rem;
    }

    .employee-container>.subordinates>.employee-container:not(:first-child)::before {
        content: '';
        position: absolute;
        left: -1rem;
        top: -6rem;
        bottom: 2.5rem;
        width: 4px;
        background-color: #3B82F6;
    }

    .subordinates {}

    .employee-container {
        flex-shrink: 0;
    }

    .subordinates:not(.hidden)~.employee-container:not(:first-child)::before {
        bottom: -1rem;
        display: flex;
        flex-wrap: nowrap;
        gap: 1rem;
        overflow-x: auto;
        padding-bottom: 1rem;
    }
    .mainColor{
        background-color: #adc3ff ;
    }
    .subordinates .mainColor{
        background-color: #ffffff
    }
</style>

<div class="employee-container">
    <!-- Employee Card -->

    <div
        class="mainColor px-2 py-3 rounded-lg shadow-md flex items-center justify-between mb-4 hover:shadow-lg transition-shadow duration-200 relative z-10">
        <div class="flex items-center space-x-6">
            <!-- Employee Image -->
            <div class="relative">
                <img src="{{ asset($employee->user?->profile_photo_path ?? 'assets/media/avatars/blank.png') }}"
                    alt="Employee Picture" class="w-14 h-14 rounded-full object-cover border-4 border-blue-100">

            </div>
            <!-- Employee Details -->
            <div class="ms-3">
                <a href="{{ route('hr.profile.user', ['id' => Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}"
                    target="_blank">
                    <h2 class="font-bold text-md text-gray-900 w-200px">{{ $employee->name }}</h2>
                </a>
                <p class="text-sm text-gray-800 mt-1">{{ $employee->positionhierarchy?->name ?? 'No Position' }}
                </p>
                {{-- <p class="text-sm text-gray-600 mt-1">
                    <span class="font-medium">Department:</span>
                    {{ $employee->departmenthierarchy?->name ?? 'No Department' }}
                </p> --}}
                <p class="text-sm text-gray-800 mt-1">
                    {{ $employee->airport?->iata_code ?? 'No Airport' }}
                </p>
            </div>
        </div>

        <!-- Toggle Button -->
        @if ($employee->subordinates->count() > 0)
            <button
                class="toggle-subordinates text-blue-500 hover:text-blue-700 ps-2 pe-1 py-2 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                ▼
            </button>
        @endif
    </div>

    <!-- Subordinates Section -->
    @if ($employee->subordinates->count() > 0)
        <div class="subordinates space-y-4 ml-8 mt-4 relative">
            @foreach ($employee->subordinates as $subordinate)
                <hr
                    style="border: 2px solid #3B82F6;
            margin-left: 10px; width:80px; margin-top: 3rem; position:absolute;">
                @include('pages.apps.organisation._employee', ['employee' => $subordinate])
            @endforeach
        </div>
    @endif
</div>
