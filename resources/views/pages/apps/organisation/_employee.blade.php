<div class="employee-node @if ($employee->subordinates->count() > 0) has-subordinates @endif">
    <!-- Employee Card (Your Original Design) -->
    <div class="employee-card" style="background-color:{{ $employee->positionhierarchy?->color ?? '#ffffff' }};">
        <div class="flex items-center space-x-4 flex-grow">
            <!-- Employee Image -->
            <img src="{{ asset($employee->user?->profile_photo_path ?? 'assets/media/avatars/blank.png') }}"
                alt="Employee Picture" class="w-12 h-12 rounded-full object-cover border-2 border-blue-100">

            <!-- Employee Details -->
            <div>
                <a href="{{ route('hr.profile.user', ['id' => Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}"
                    target="_blank" class="hover:underline">
                    <h2 class="font-bold text-sm text-gray-900">{{ $employee->name }}</h2>
                </a>
                <p class="text-sm text-gray-800">{{ $employee->positionhierarchy?->name ?? 'No Position' }}</p>
                <p class="text-xs text-dark fw-semibold">{{ $employee->airport?->iata_code ?? 'No Airport' }}</p>
            </div>
        </div>

        @if ($employee->subordinates->count() > 0)
            <button class="toggle-btn">▼</button>
        @endif
    </div>

    {{-- @if ($employee->subordinates->count() > 0)
        <div class="subordinates-container">
            <div class="@if ($employee->subordinates->count() > 10) subordinates-vertical @else subordinates-scrollable @endif">
                @foreach ($employee->subordinates as $subordinate)
                    @include('pages.apps.organisation._employee', ['employee' => $subordinate])
                @endforeach
            </div>
        </div>
    @endif --}}

    @if ($employee->subordinates->count() > 0)
        <div class="subordinates-container">
            @if ($employee->subordinates->count() > 10)
                <div class="subordinates-multirow">
                    @foreach ($employee->subordinates->chunk(4) as $row)
                        <div class="subordinates-row">
                            @foreach ($row as $subordinate)
                                <div class="employee-node @if ($subordinate->subordinates->count() > 0) has-subordinates @endif">
                                    @include('pages.apps.organisation._employee', [
                                        'employee' => $subordinate,
                                    ])
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @else
                <div class="subordinates-scrollable">
                    @foreach ($employee->subordinates as $subordinate)
                        @include('pages.apps.organisation._employee', ['employee' => $subordinate])
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
