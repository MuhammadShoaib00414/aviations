@php
    $prefix =
        $type === 'sublink'
            ? "link-{$link['permission_id']} {$type}-{$item['permission_id']}"
            : "{$type}-{$item['permission_id']}";
@endphp

<td class="checkbox-containers align-items-center h-25px text-center">
    @php $createPermission = collect($item['children'] ?? [])->firstWhere('name', 'Create') @endphp
    @if ($createPermission)
        <input
            class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} {{ $prefix }}"
            name="permissions[]" type="checkbox" value="{{ $createPermission['permission_id'] }}"
            id="c-permission-{{ $createPermission['permission_id'] }}" >
    @endif
</td>

<td class="checkbox-containers align-items-center h-25px text-center">
    @php $viewPermission = collect($item['children'] ?? [])->firstWhere('name', 'View') @endphp
    @if ($viewPermission)
        <input
            class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} {{ $prefix }}"
            name="permissions[]" type="checkbox" value="{{ $viewPermission['permission_id'] }}"
            id="v-permission-{{ $viewPermission['permission_id'] }}" >
    @endif
</td>

<td class="checkbox-containers align-items-center h-25px text-center">
    @php $editPermission = collect($item['children'] ?? [])->firstWhere('name', 'Edit') @endphp
    @if ($editPermission)
        <input
            class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} {{ $prefix }}"
            name="permissions[]" type="checkbox" value="{{ $editPermission['permission_id'] }}"
            id="e-permission-{{ $editPermission['permission_id'] }}" >
    @endif
</td>

<td class="checkbox-containers align-items-center h-25px text-center">
    @php $deletePermission = collect($item['children'] ?? [])->firstWhere('name', 'Delete') @endphp
    @if ($deletePermission)
        <input
            class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} {{ $prefix }}"
            name="permissions[]" type="checkbox" value="{{ $deletePermission['permission_id'] }}"
            id="d-permission-{{ $deletePermission['permission_id'] }}"
            >
    @endif
</td>

<td class="checkbox-containers align-items-center h-25px text-center">
    @php $exportPermission = collect($item['children'] ?? [])->firstWhere('name', 'Export') @endphp
    @if ($exportPermission)
        <input
            class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} {{ $prefix }}"
            name="permissions[]" type="checkbox" value="{{ $exportPermission['permission_id'] }}"
            id="ex-permission-{{ $exportPermission['permission_id'] }}"
            >
    @endif
</td>
