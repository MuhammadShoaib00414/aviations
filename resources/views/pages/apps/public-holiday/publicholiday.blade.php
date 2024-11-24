<x-default-layout>
@push('styles')
<style>
    .input:focus ~ label, input:valid ~ label, select:valid ~ label, textarea:valid ~ label {
        transform: translateY(0%) scale(0.8);
    }

        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            transform: translateY(0%) scale(0.8);
        }
        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            transform: translateY(0%) scale(0.8);
        }
    .deleteBtn.w-25px.h-25px.d-flex.align-items-center.justify-content-center.rounded.me-2 {
        cursor: pointer;
    }
hr {
    margin-top: 18px !important;
}
</style>
@endpush
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{asset('multiselect/jquery.multiselect.css')}}">
    @section('title')
        Public Holiday
    @endsection
    @include('pages.apps.inner-navbar')
    <div class="tab-content">
        <div class="tab-pane fade show active" id="taball" role="tabpanel" aria-labelledby="flightsTab-tab">
        @can('Departments Public Holiday Create')
            <div class="add-button  col-11  col-lg-2  text-md-start mt-3">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#holiday">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Holiday
                </button>
            </div>
            @endcan
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="search-input"  class="input rounded py-2 w-250px ps-4" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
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
                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                        <div data-kt-docs-table-toolbar="base">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end">
                                <i class="ki-duotone ki-filter fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Filters
                            </button>
                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                                id="kt-toolbar-filter">
                                <div class="px-7 py-5">
                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                </div>
                                <div class="separator border-gray-200"></div>
                                <div class="px-7 py-5">
                                    <section class="mb-10">
                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                            <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                                id="filter_status">

                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive  ">

                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="example">
                    <thead>
                        <tr>
                            <th class="text-center align-middle w-1">No</th>
                            <th class="text-center align-middle">Name</th>
                            <th class="text-center align-middle">Date</th>
                            <th class="text-center align-middle">All Station</th>
                            <th class="text-center align-middle">Created</th>
                            <th class="text-center align-middle">Updated</th>
                            <th class="text-center align-middle">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($publicHolidays as $data)
                        @php
                        //$airport  = json_decode($data->station_id,true);
                          
                         //$airports = App\Models\Admin\Airport::whereIn('id',$airport)->first();
                        // print_r( $$airports);
                        @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $data->name }}</td>
                                <td>{{ $data->date }}</td>
                                <td>{{$data->station_id}}</td>
                                <!-- @if ($data->station_id == 1)
                                    <td class="text-center align-middle"><svg xmlns="http://www.w3.org/2000/svg"
                                            fill="currentColor" class="bi bi-check-lg text-success h-15px w-15px"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                            </path>
                                        </svg></td>
                                @else
                                    <td  class="text-center align-middle">
                                        <i style="color: #ff0000;">
                                            <span class="">x</span>
                                        </i>
                                    </td>
                                @endif -->
                                @php
                                    $createdAt = $data->created_at;
                                    $updatedAt = $data->updated_at;
                                    // Ensure $createdAt and $updatedAt are instances of DateTime
                                    $createdAtObject = new DateTime($createdAt);
                                    $updatedAtObject = new DateTime($updatedAt);
                                    // Modify the dates
                                    $createdAtObject->modify('+2 days');
                                    $updatedAtObject->modify('+2 days');
                                    // Format the dates
                                    $newCreatedAt = $createdAtObject->format('Y-m-d');
                                    $newUpdatedAt = $updatedAtObject->format('Y-m-d');
                                @endphp

                                <td>{{ $newCreatedAt }}</td>
                                <td>{{ $newUpdatedAt }}</td>

                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        @can('Departments Public Holiday Edit')
                                            <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                                data-bs-target="#editpublicholiday{{ $data->id }}">Edit</button>
                                        @endcan
                                        @can('Departments Public Holiday Delete')
                                            <button type="button" class="deleteBtn rounded-end" data-bs-toggle="modal"
                                                data-bs-target="#confirmDelete{{ $data->id }}">Delete</button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            <!-- Delete confirmation modal -->
                            <div class="modal fade" id="confirmDelete{{ $data->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="confirmDeleteLabel{{ $data->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light"
                                                id="confirmDeleteLabel{{ $data->id }}">
                                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                                    height="35px">
                                                Confirm Delete
                                            </h5>
                                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2 p-10"
                                            style="font-size: 18px;font-weight: 500;margin-bottom: 40px;margin-top: 16px;">
                                            Are you sure you want to delete public holiday "{{ $data->name }}"?
                                        </div>
                                        <div class="modal-footer pt-0">
                                            <!-- Cancel button -->
                                            <button type="button" class="submitButton"
                                            data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                                            <!-- Delete button -->
                                            <form action="{{ route('admin.public-holiday.destroy', $data->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="submitButton submitButton-red">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit leave type modal -->
                            <div class="modal fade" id="editpublicholiday{{ $data->id }}" tabindex="-1"
                                role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light">
                                                <img class="py-2 px-1"
                                                    src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                                Edit Leave Type
                                            </h5>
                                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body py-2">
                                            <form action="{{ route('admin.public-holiday.update', $data->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="row">
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Name</label>
                                                        <div class="input-group">
                                                            <input required type="text" name="name"
                                                                autocomplete="off" class="input rounded"
                                                                value="{{ old('name', $data->name) }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Abbr</label>
                                                        <div class="input-group">
                                                            <input required type="text" name="abbr"
                                                                autocomplete="off" class="input rounded"
                                                                value="{{ old('abbr', $data->abbr) }}">
                                                        </div>
                                                    </div>
                                                    <!-- <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Station</label>
                                                        <div class="input-group">
                                                            <select required name="station_id" class="input rounded">
                                                                <option value="">Select Station/Airport</option>
                                                                <option value="0"
                                                                    {{ old('station_id', $data->station_id) == 0 ? 'selected' : '' }}>
                                                                    No</option>
                                                                <option value="1"
                                                                    {{ old('station_id', $data->station_id) == 1 ? 'selected' : '' }}>
                                                                    Yes</option>
                                                            </select>

                                                        </div>
                                                    </div> -->
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Station</label>
                                                    
                                                        <div class="input-group">
                                                        <select class="multiselect" name="airline_ids[]" multiple="multiple">
                                                                @foreach ($airports as $airport)
                                                                    <option value="{{ $airport->id }}">
                                                                            {{ $airport->icao_code }} | {{ $airport->iata_code }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Date</label>
                                                        <div class="input-group">
                                                            <input required type="text" name="date"
                                                                autocomplete="off"
                                                                class="input rounded current_date datepicker"
                                                                value="{{ old('date', $data->date) }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 d-flex mt-4">
                                                        <label class="w-175px">Notes</label>
                                                        <div class="input-group">
                                                            <textarea name="notes" autocomplete="off" class="input rounded">{{ old('notes', $data->notes) }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer px-0">
                                                    <button type="submit"
                                                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="yearTab" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  ">
                <table class="table table-bordered table-hover table-striped ops-table dataTable no-footer"
                    id="flightMessages" role="grid" aria-describedby="flightMessages_info">
                    <thead>
                        <tr class="ops-header" role="row">

                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
                </table>
            </div>
        </div>
    </div>
    <form action="{{ route('admin.public-holiday.store') }}" method="POST">
        @csrf
        <div class="modal fade" id="holiday" tabindex="-1" role="dialog" aria-labelledby="holidayLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        
                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add Holiday
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required type="text" name="name" autocomplete="off"
                                        class="input rounded" value="{{ old('name') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Abbr</label>
                                <div class="input-group">
                                    <input required type="text" name="abbr" autocomplete="off"
                                        class="input rounded" value="{{ old('abbr') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Station</label>
                              
                                <div class="input-group">
                                <select class="multiselect" name="airline_ids[]" multiple="multiple">
                                        @foreach ($airports as $airport)
                                            <option value="{{ $airport->id }}">
                                                    {{ $airport->icao_code }} | {{ $airport->iata_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                 </div>
                            </div>
                            

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Date</label>
                                <div class="input-group">
                                    <input required type="text" name="date" autocomplete="off"
                                        class="input rounded  current_date datepicker" value="{{ old('date') }}">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Notes</label>
                                <div class="input-group">
                                    <textarea name="notes" autocomplete="off" class="input rounded">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save <i class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </form>

 
    
@push('scripts')
{{-- <script src = "https://code.jquery.com/jquery-3.6.0.min.js" ></script> --}}
<script src="{{asset('multiselect/jquery.multiselect.js')}}"></script>

    <script>
         $('.multiselect').multiselect({
        search: true,
        selectAll: true,
        placeholder: 'Select options',
        selectAllText: 'Select All',
        maxHeight: 200,
        buttonWidth: '100%'
    });
        $(document).ready(function() {
            $('.multiselect').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });

        });

        $(document).ready(function() {
            $(".toggleTable").hide();
            $(".toggleRow").click(function() {
                $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
            });
        });
    </script>
@endpush
<script>
    $(document).ready(function() {
        var now = new Date();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('.current_dates').val(today);
    });
    $(document).ready(function() {
        $('#search-input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#example tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

    });
</script>

</x-default-layout>