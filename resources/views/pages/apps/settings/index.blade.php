<x-default-layout>
    @section('title')
        Setting
    @endsection
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Setting</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs my-2" role="tablist">
        @can('Main Dashboard')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#DashboardTab" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active">
                    Dashboard
                </a>
            </li>
        @endcan

        @can('Company Settings')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#Companysettings" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-3 text-dark rounded border-0">
                    Company Settings
                </a>
            </li>
        @endcan

        @php
            $user = \Auth::user();
            $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        @endphp
        @if ($isSystemAdmin)
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#PermissionSettings" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-3 text-dark rounded border-0">
                    Permission Settings
                </a>
            </li>
        @endif

        @can('Notification Settings View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#notificationSettings" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-3 text-dark rounded border-0">
                    Notification Settings
                </a>
            </li>
        @endcan

    </ul>

    <div class="tab-content">
        <!-- Dashboard Tab -->
        @can('Main Dashboard')
            <div class="tab-pane fade show active" id="DashboardTab" role="tabpanel">
                @can('Main Dashboard Create')
                    <div class="add-button col-11 col-lg-2 text-md-start">
                        <a href="{{ route('admin.settings.create') }}">
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2">
                                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                Setup
                            </button>
                        </a>
                    </div>
                @endcan
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard" id="dashboardTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Template</th>
                                <th class="text-center align-middle text-nowrap px-5">Role</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($templates as $index => $template)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ $template->template_name }}
                                    </td>
                                    <td class="w-50">{{ $template->role?->name }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            @can('Main Dashboard Edit')
                                                <a href="{{ route('admin.settings.edit', $template->id) }}">
                                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                                </a>
                                            @endcan
                                            @can('Main Dashboard Delete')
                                                <form action="{{ route('admin.settings.destroy', $template->id) }}"
                                                    method="POST" onsubmit="return confirm('Are you sure?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="deleteBtn rounded-end w-45px border-0">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endcan


        <!-- Company Settings Tab -->
        @can('Company Settings')
            <div class="tab-pane fade" id="Companysettings" role="tabpanel">
                @include('pages.apps.settings.companysettings')
            </div>
        @endcan
        @php
            $user = \Auth::user();
            $isSystemAdmin = $user && $user->roles()->where('name', 'like', 'System Admin%')->exists();
        @endphp
         @if ($isSystemAdmin)
            <div class="tab-pane fade" id="PermissionSettings">
                @include('pages.apps.settings.permissionSetting', ['permissionData' => $permissionData])
            </div>
        @endif
        <!-- Company Settings Tab -->
        @can('Notification Settings View')
            <div class="tab-pane fade" id="notificationSettings" role="tabpanel">
                @include('pages.apps.settings.notification')
            </div>
        @endcan

    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check the URL hash
            const hash = window.location.hash;

            // Activate the corresponding tab
            if (hash === '#Companysettings') {
                const tab = document.querySelector('a[href="#Companysettings"]');
                if (tab) {
                    new bootstrap.Tab(tab).show();
                }
            }
        });
    </script>

</x-default-layout>
