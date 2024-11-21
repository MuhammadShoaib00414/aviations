<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable"
           id="employeeTable">
        <thead class="text-center">
        <tr>
            <th class="text-dark px-3">No</th>
            <th class="text-dark px-5">Picture</th>
            <th class="text-dark px-5" nowrap="nowrap">First Name</th>
            <th nowrap="nowrap" class="text-dark px-5">Last Name</th>
            <th class="text-dark px-5">Location</th>
            <th class="text-dark px-5">Station</th>
            <th class="text-dark px-5">Company</th>
            <th class="text-dark px-5">Department</th>
            <th class="text-dark px-5">Position</th>
            <th nowrap="nowrap" class="text-dark px-5">Staff No</th>
            <th class="text-dark px-5">Email</th>
            <th class="text-dark px-5">DOJ</th>
            <th nowrap="nowrap" class="text-dark px-5">Min Hrs</th>
            <th nowrap="nowrap" class="text-dark px-5">Max Hrs</th>
            <th nowrap="nowrap" class="text-dark px-5">Annual Leave</th>
            <th class="text-dark px-5">Actions</th>
        </tr>

        </thead>
        <tbody>

        </tbody>
    </table>
</div>
<!-- Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Are you sure?
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                This action cannot be undone. Do you want to continue?
            </div>
            <div class="modal-footer">
                <button type="button" class="submitButton" id="confirmDeleteButton" >Confirm</button>
                <button type="button" class="submitButton submitButton-red" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const confirmDeleteModal = document.getElementById('confirmDeleteModal');
        const confirmDeleteButton = document.getElementById('confirmDeleteButton');
        let formId;

        confirmDeleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            formId = button.getAttribute('data-form-id');
        });

        confirmDeleteButton.addEventListener('click', function() {
            document.getElementById('delete-form-' + formId).submit();
        });
    });

    document.getElementById('search-input').addEventListener('keyup', function () {
        let input = document.getElementById('search-input').value.toLowerCase();
        let table = document.getElementById('employeeTable');
        let rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {  // Start at 1 to skip the table header
            let cells = rows[i].getElementsByTagName('td');
            let rowContainsSearchTerm = false;

            for (let j = 0; j < cells.length; j++) {
                let cellText = cells[j].textContent.toLowerCase();
                if (cellText.indexOf(input) > -1) {
                    rowContainsSearchTerm = true;
                    break;
                }
            }

            rows[i].style.display = rowContainsSearchTerm ? '' : 'none';
        }
    });

</script>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#employeeTable').DataTable({
            processing: true,
            searching: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
            fixedHeader: true,
            scrollX: true,   // Enable horizontal scrolling
            fixedColumns: {
                leftColumns: 4,
            },

            ajax: {
                url: "{{ url('get-employee-data') }}",
                type: "GET",
            },
            columns: [
                { data: 'no', orderable: false, searchable: false },
                {
                    data: 'picture',
                    render: function (data) {
                        return data; // Render the HTML from the server
                    },
                    orderable: false,
                    searchable: false
                },
                { data: 'first_name' },
                { data: 'last_name' },
                { data: 'branch_id' },
                { data: 'station' },
                { data: 'company' },
                { data: 'department' },
                { data: 'position' },
                { data: 'staff_no' },
                { data: 'email' },
                { data: 'company_doj' },
                { data: 'min_hours' },
                { data: 'max_hours' },
                { data: 'annual_leave' },
                {
                    data: 'actions',
                    orderable: false,
                    searchable: false
                }
            ],

        });

    });
</script>
@endpush
