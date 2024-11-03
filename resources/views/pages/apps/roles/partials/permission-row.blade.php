@php
    // Determine the rowspan for the first column if it's the top row of a module
    $rowSpan = $isFirstRow ? ($module['row_span'] ?? 1) : 1;
@endphp

<tr>
    {{-- Module Column --}}
    @if ($isFirstRow)
        <td rowspan="{{ $rowSpan }}">{{ $module['name'] }}</td>
    @endif

    {{-- Sub-Modules / Links Column --}}
    @if (isset($module['children']) && count($module['children']) > 0)
        <td>{{ $module['children'][0]['name'] }}</td>
    @else
        <td colspan="3">{{ $module['name'] }}</td>
    @endif

    {{-- Permissions Column --}}
    @if (isset($module['children'][0]['name']) && in_array($module['children'][0]['name'], ['Create', 'View', 'Edit', 'Delete']))
        @foreach (['Create', 'View', 'Edit', 'Delete'] as $action)
            <td>
                @php
                    $permission = isset($module['children']) ? collect($module['children'])->firstWhere('name', $action) : null;
                @endphp
                <input type="checkbox" name="permissions[]" value="{{ $permission['permission_id'] ?? '' }}" {{ isset($permission) ? '' : 'disabled' }}>
            </td>
        @endforeach
    @else
        <td colspan="4"></td>
    @endif
</tr>

{{-- Render additional child rows recursively if there are children --}}
@if (isset($module['children']) && count($module['children']) > 0)
    @foreach ($module['children'] as $child)
        @include('pages.apps.roles.partials.permission-row', ['module' => $child, 'isFirstRow' => false])
    @endforeach
@endif