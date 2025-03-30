<x-default-layout>
    @section('title')
        Notifications
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Notifications</a></li>
            </ul>
        </div>
    </div>
    {{-- <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewDevice">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Device
                </button>

            </div> --}}
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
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
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Device Data Table -->
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard" id="notifications-table">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Ttile</th>
                    <th class="text-center align-middle text-nowrap px-5">Notification</th>
                    <th class="text-center align-middle text-nowrap px-5">Date time</th>
                    {{-- <th class="text-center align-middle text-nowrap px-5">Status</th> --}}
                    {{-- <th class="text-center align-middle text-nowrap px-5">Action</th> --}}
                </tr>
            </thead>
            <tbody>
                {{-- <tr>
                    <td class="">1</td>
                    <td class="">New Read and Sign Added</td>
                    <td class="">2025-03-26 10:26</td>
                    <td class="">Jane Moris</td>
                    <td class="d-flex justify-content-center align-items-center">
                        <p
                            class="label-warning-PlnStaff text-light text-center rounded w-55px fs-8 me-2 px-2 h-20px mb-0 lh-lg">
                            Pending</p>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="blueBtn rounded h-20px">Mark As Read</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">2</td>
                    <td class="">New Appication Recieved</td>
                    <td class="">2025-03-24 15:30</td>
                    <td class="">Alex Norph</td>
                    <td class="d-flex justify-content-center align-items-center">
                        <p class="label-red text-light text-center rounded w-55px fs-8 me-2 px-2 h-20px mb-0 lh-lg">
                            Inactive</p>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="blueBtn rounded h-20px">Mark As Read</button>
                        </div>
                    </td>
                </tr> --}}
            </tbody>
        </table>
    </div>

    {{-- <div class="modal fade" id="addNewDevice" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Device
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Staff</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex my-5">
                            <label class="w-175px">Device Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Device Type</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div> --}}
    
@push('scripts')
<script>
$(document).ready(function() {
    $('#notifications-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.notifications.index') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'title', name: 'title' },
            { data: 'notification', name: 'notification' },
            { data: 'created_at', name: 'datetime' },

            // { data: 'document', name: 'document', orderable: false, searchable: false },
            // { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush

</x-default-layout>
