<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Roles
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Roles</a></li>
            </ul>
        </div>
    </div>
    <div class="add-button  col-11  col-lg-3  text-md-start my-4">
        @can('Roles & Permissions Create')
            <a class="rounded border-0 py-3 px-5 px-lg-4 fw-medium my-3 text-dark bg-gray-200"
                href="{{ route('admin.roles.create') }}" target="_blank">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add New Role
            </a>
        @endcan

    </div>
    <div class="row mt-2">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" id="handlingAirportSearch"
                    name="datatables-search" class="input rounded py-2 w-250px ps-4" placeholder="Search "
                    fdprocessedid="li852g">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end" fdprocessedid="lihj86">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                            Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel">Export to
                            Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv">Export to
                            CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf">Export to
                            PDF</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table id="rolesGroupsTable" class="table  dataTable mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="text-nowrap px-5 align-middle w-1" rowspan="2">No</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Name</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $index => $role)
                    <tr>
                        <td class="text-nowrap px-5 align-middle">{{ $loop->iteration }}</td>
                        <td class="text-nowrap px-5 align-middle">{{ $role->name }}</td>
                        <td class="text-center">

                            <div class="btn-group btn-group-sm" role="group">
                                @can('Roles & Permissions Edit')
                                    @if ($role->role_level != 12)
                                        @php
                                            $canDelete =
                                                auth()->user()->can('Roles & Permissions Delete') &&
                                                $role->role_level != 12 &&
                                                strpos($role->name, 'admin') === false;
                                        @endphp

                                        <a href="{{ route('admin.roles.edit', $role->id) }}">
                                            <button class="editBtn w-45px {{ $canDelete ? 'rounded-start' : 'rounded' }}">
                                                Edit
                                            </button>
                                        </a>
                                    @endif
                                @endcan

                                @can('Roles & Permissions Delete')
                                    @if ($role->role_level != 12 && strpos($role->name, 'admin') === false)
                                        <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="deleteBtn w-45px rounded-end">Delete</button>
                                        </form>
                                    @endif
                                @endcan
                            </div>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>


    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const searchInput = document.getElementById("handlingAirportSearch");
                const tableRows = document.querySelectorAll("#rolesGroupsTable tbody tr");

                searchInput.addEventListener("keyup", function() {
                    let filterValue = searchInput.value.toLowerCase();

                    tableRows.forEach(row => {
                        let nameCell = row.querySelector(
                            "td:nth-child(2)"); // Adjust column index if needed
                        if (nameCell) {
                            let text = nameCell.textContent.toLowerCase();
                            row.style.display = text.includes(filterValue) ? "" : "none";
                        }
                    });
                });
            });


            document.addEventListener("DOMContentLoaded", function() {
                const table = document.getElementById("rolesGroupsTable");
                const headers = table.querySelectorAll("th");
                const tbody = table.querySelector("tbody");

                headers.forEach((header, index) => {
                    if (index === 2) return; // Skip sorting for "Actions" column

                    header.style.cursor = "pointer"; // Indicate it's clickable
                    header.addEventListener("click", () => {
                        let rows = Array.from(tbody.querySelectorAll("tr"));
                        let ascending = header.dataset.order === "asc";
                        header.dataset.order = ascending ? "desc" : "asc";

                        rows.sort((rowA, rowB) => {
                            let cellA = rowA.cells[index].textContent.trim().toLowerCase();
                            let cellB = rowB.cells[index].textContent.trim().toLowerCase();

                            if (!isNaN(cellA) && !isNaN(
                                    cellB)) { // If numbers, compare as numbers
                                return ascending ? cellA - cellB : cellB - cellA;
                            }
                            return ascending ? cellA.localeCompare(cellB) : cellB.localeCompare(
                                cellA);
                        });

                        tbody.innerHTML = "";
                        rows.forEach(row => tbody.appendChild(row));
                    });
                });
            });
        </script>
    @endpush

</x-default-layout>
