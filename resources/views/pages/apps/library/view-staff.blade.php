<x-default-layout>
    <style>
        #emailGroupsTable_filter {
            display: none;
        }
    </style>
    @section('title', 'View Staff')
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ url('/Library') }}" aria-current="page">Library</a></li>
                <li><a href="#">View Staff</a></li>
            </ul>
        </div>
    </div>
    <main class="container-fluid">
        <div class="row">
            <div class="col-12 my-2">
                <a class="oceanBg text-white py-1 px-3 fs-6 rounded my-2" data-bs-toggle="tab" aria-selected="true"
                    role="tab" tabindex="-1">{{ $library->name }} </a>
            </div>
        </div>
        <h5>
            Created On {{ date('d M y H:i', strtotime($library->created_at)) }}
        </h5>
        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">

            <a href="{{ route('admin.documents.show', $library->id) }}"
                class="greenBtn text-center rounded-start w-75px">View</a>

            <button class="downloadBtn blueBtn  rounded-end w-75px"
                data-document="{{ asset('storage/attachment/' . $library->document) }}">Download</button>
        </div>


        </div>

                <div class="tab-content">
                    <div class="tab-pane fade active show" id="filter" role="tabpanel" aria-labelledby="flightsTab-tab">
                        <div class="add-search row align-items-center">
                            <div class="row mt-2">
                                <div class="col ms-0 searchCol">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i>
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" data-kt-docs-table-filter="search" id="viewSearchField" name="search"
                                               class="input rounded py-2 w-250px ps-4" placeholder="Search">
                                    </div>
                                </div>
                            </div>

                        </div>
                                <div class="data-table table-responsive align-middle mt-1">
                                    <table class="table align-middle tableStandard" id="kt_table_read_and_sign_library_staff">
                                        <thead class="text-center">
                                        <tr class="align-middle">
                                            <th rowspan="1" class="px-1" style="width: 7%">No</th>
                                            <th rowspan="1">Staff</th>
                                            <th rowspan="1">Station</th>
                                            <th rowspan="1">Last Viewed</th>
                                            <th rowspan="1">Viewed & Signed</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </div>
                    </div>

                </div>

            </div>

        </div>

    </main>

    @push('scripts')
        <script>
            const ReadAndSignTableStaff = $('#kt_table_read_and_sign_library_staff').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                ajax: {
                    url: "{{ route('admin.viewStaff.index', ['id' => $library->id]) }}", // Ensure this route returns the correct data for staff
                    type: "GET",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'staff',
                        name: 'staff',
                        class: 'text-nowrap',
                        render: function(data, type, row) {
                            return '<a href="' + data.staff_url + '">' + data.name + '</a>';
                        }
                    },
                    {
                        data: 'station',
                        name: 'station',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'viewed_at',
                        name: 'viewed_at',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'signed_at',
                        name: 'signed_at',
                        class: 'text-nowrap'
                    },
                ],

            });

            $('#viewSearchField').on('keyup', function() {
                ReadAndSignTableStaff.search(this.value).draw();
            });

            $(document).on('click', '.downloadBtn', function() {
                var fileUrl = $(this).data('document');
                var link = document.createElement('a');
                link.href = fileUrl;
                link.download = '';
                link.click();
            });
        </script>
    @endpush
</x-default-layout>
