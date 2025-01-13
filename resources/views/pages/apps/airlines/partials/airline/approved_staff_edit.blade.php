<div class="table-responsive">
	<div id="edit-as-table-container">
	    <table class="table mt-4 align-middle tableStandard" id="approved_staff_edit">
	        <thead>
	            <tr>
	                <th class="text-center px-3 align-middle">No.</th>
	                <th class="text-center px-3 align-middle">Action</th>
	                <th class="text-center px-3 align-middle">Picture</th>
	                <th class="text-center px-3 align-middle">Name</th>
	                <th class="text-center px-3 align-middle">Station</th>
	                <th class="text-center text-nowrap px-3 align-middle">Authorized Airport</th>
	                @foreach($staffServiceedit as $staffapproservice)
	                     @if (in_array($staffapproservice->id, $servicesGroupedByUser))
	                        <th class="text-center text-nowrap px-3 align-middle">{{ $staffapproservice->abbr }}</th>
	                    @endif
	                @endforeach
	            </tr>
	        </thead>
	    </table>
	</div>
</div>

@push('scripts')
    <script>
    	$(document).ready(function(){
    		$('#approved_staff_edit').DataTable({
                reportName: "Export Airline Handling Airports",
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true
            });
    	});
        function edit_airline_approved_staff() {

        	$('#approved_staff_edit').DataTable({
                reportName: "Export Airline Handling Airports",
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true
            });
            
            if ($.fn.DataTable.isDataTable('#approved_staff_edit')) {
                $('#approved_staff_edit').DataTable().destroy();
            }

            $('#approved_staff_edit').DataTable({
                reportName: "Export Airline Handling Airports",
                serverSide: false,
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true
            });

            $.ajax({
	            url: "{{ route('admin.airline.approvedStaffList',$airline_id) }}",
	            method: 'GET',
	            success: function(response) {
	                $('#edit-as-table-container').html(response.html);
                    
                    if ($.fn.DataTable.isDataTable('#approved_staff_edit')) {
                        $('#approved_staff_edit').DataTable().destroy();
                    }

	                $('#approved_staff_edit').DataTable({
                        reportName: "Export Airline Handling Airports",
                        serverSide: false,
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        scrollX: true,
                        ordering: true, // Enable ordering globally
                        order: [], // Remove default ordering
                        columnDefs: [
                            { 
                                targets: 0, // First column (No.)
                                orderable: false // Disable ordering for first column
                            },
                            {
                                targets: '_all', // All other columns
                                orderable: true
                            }
                        ],
                        
                    });
	            },
	            error: function(error) {
	                console.error("Error fetching data", error);
	            }
	        });

        };

    </script>
@endpush