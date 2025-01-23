<x-default-layout>
    <div id="flash-message-container"></div>
    @push('styles')
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-staff.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">


    <!-- Include intl-tel-input JS and utils.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

    @php
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    @push('script-page')
        <script>
            var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                target: '#useradd-sidenav',
                offset: 300
            })
        </script>
    @endpush

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #444;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border-radius: 8px;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            white-space: nowrap;
            /* Prevents text wrapping */
            overflow: hidden;
            /* Hides overflowing text */
            text-overflow: ellipsis;
            /* Adds ellipsis (...) if text overflows */
        }

        th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }

        td {
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        td:first-child,
        th:first-child {
            position: sticky;
            left: 0;
            background-color: #007bff;
            color: #fff;
            z-index: 2;
        }

        table th.sticky {
            top: 0;
            position: sticky;
            z-index: 3;
        }

        .scrollable-table {
            max-height: 500px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .table> :not(caption)>*>* {
            padding: 1.4rem !important;
            text-align: center !important;
        }
    </style>

    @section('title')
    Upload Staff
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep"> Upload PDF </a></li>
            </ul>
        </div>
    </div>


    <div class="card p-4">
        <div class="container-fluid mt-5">
            <h2 class="mb-4">Upload PDF File</h2>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                    <br>
                    <a href="{{ asset(session('file_path')) }}" target="_blank">View Uploaded PDF</a>
                </div>
            @endif
            <form action="{{ route('upload-pdf.upload') }}" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">

                        @csrf
                        <div class="mb-3">
                            <label for="pdf_file" class="form-label">Choose PDF File</label>
                            <input type="file" name="pdf_file" id="pdf_file" class="form-control p-3    " required>
                        </div>


                    </div>
                    <div class="col-md-4 pt-8">
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </div>
            </form>




            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="data-tables table-responsive align-middle">
                    <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
                        id="kt_table_handling_airline_service_01">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Flight ID</th>
                                <th>Source</th>
                                <th>Checked By</th>
                                <th>Approved By</th>
                                <th>Prepared By</th>
                                <th>EDNO</th>
                                <th>Load in Compartments</th>
                                <th>Compartment 1</th>
                                <th>Compartment 3</th>
                                <th>Compartment 4</th>
                                <th>Compartment 5</th>
                                <th>Compartment 0</th>
                                <th>Passenger Cabin Bag</th>
                                <th>Male</th>
                                <th>Male Cabin Bag</th>
                                <th>Female</th>
                                <th>Total Passengers</th>
                                <th>Extra</th>
                                <th>Total Traffic Load</th>
                                <th>Dry Operating Weight</th>
                                <th>Take Off Fuel</th>
                                <th>Trip Fuel</th>
                                <th>BI</th>
                                <th>DOI</th>
                                <th>DLI</th>
                                <th>LIZFW</th>
                                <th>MACDLW</th>
                                <th>MACZFW</th>
                                <th>LITOW</th>
                                <th>MACTOW</th>
                                <th>LILAW</th>
                                <th>MACLAW</th>
                                <th>ZFMAC 1</th>
                                <th>ZFMAC 2</th>
                                <th>ZFMAC 3</th>
                                <th>TOMAC 1</th>
                                <th>TOMAC 2</th>
                                <th>TOMAC 3</th>
                                <th>LDMAC 1</th>
                                <th>LDMAC 2</th>
                                <th>SMLAA Underload Before LMC</th>
                                <th>SMLAA Taxi Fuel</th>
                                <th>SMLAA Taxi Weight</th>
                                <th>SMLAA Max</th>
                                <th>SMLAA PAX</th>
                                <th>SMLAA JMP</th>
                                <th>SMLAA CRW</th>
                                <th>SMLAA PAD</th>
                                <th>SMLAA SI DOW</th>
                                <th>SMLAA DOI</th>
                                <th>SMLAA DLW</th>
                                <th>SMLAA DLI</th>
                                <th>SMLAA MACDL</th>
                                <th>SMLAA ATH Potable Water</th>
                                <th>SMLAA Pantry Code</th>
                                <th>SMLAA Pantry Effect 1</th>
                                <th>SMLAA Pantry Effect 2</th>
                                <th>SMLAA Crew Code</th>
                                <th>SMLAA ATH C</th>
                                <th>SMLAA M</th>
                                <th>SMLAA B</th>
                                <th>SMLAA O</th>
                                <th>SMLAA T</th>
                                <th>SMLAA PAX Weights Used M</th>
                                <th>SMLAA PAX Weights Used F</th>
                                <th>SMLAA PAX Weights Used C</th>
                                <th>SMLAA PAX Weights Used</th>
                                <th>SMLAA Average Bags Weights Used</th>
                                <th>SMLAA Ioannis 1</th>
                                <th>SMLAA Ioannis 2</th>
                                <th>SMLAA Ioannis 3</th>
                                <th>SMLAA NOTOC</th>
                                <th>SMLAA Saleable Configuration 1</th>
                                <th>SMLAA Saleable Configuration 2</th>
                                <th>SMLAA Fuel Density</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Flight</th>
                                <th>Flight Day</th>
                                <th>A/C Reg</th>
                                <th>Version</th>
                                <th>Crew</th>
                                <th>Captains Name</th>
                                <th>Captain</th>
                                <th>Flight Date</th>
                                <th>Time</th>
                                <th>Zero Fuel Weight Actual Max</th>
                                <th>Zero Fuel Weight Actual Adj</th>
                                <th>Zero Fuel Weight Actual</th>
                                <th>Zero Fuel Weight Max</th>
                                <th>Take Off Weight Actual Max</th>
                                <th>Take Off Weight Actual Adj</th>
                                <th>Landing Weight Actual Max</th>
                                <th>Landing Weight Actual Adj</th>
                                <th>Landing Weight Actual</th>
                                <th>Landing Weight Max</th>
                                <th>AC Type</th>
                                <th>Landing TOGW</th>
                                <th>MTOW</th>
                                <th>MLW</th>
                                <th>EET</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($flightCommPDFs as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>
                                    <td>{{ $row->flight_id }}</td>
                                    <td>{{ $row->source }}</td>
                                    <td>{{ $row->checked_by }}</td>
                                    <td>{{ $row->approved_by }}</td>
                                    <td>{{ $row->prepared_by }}</td>

                                    <td>{{ $row->edno }}</td>
                                    <td>{{ $row->load_in_compartments }}</td>
                                    <td>{{ $row->compartment_1 }}</td>
                                    <td>{{ $row->compartment_3 }}</td>
                                    <td>{{ $row->compartment_4 }}</td>
                                    <td>{{ $row->compartment_5 }}</td>
                                    <td>{{ $row->compartment_0 }}</td>
                                    <td>{{ $row->passenger_cabin_bag }}</td>
                                    <td>{{ $row->male }}</td>
                                    <td>{{ $row->male_cabin_bag }}</td>
                                    <td>{{ $row->female }}</td>
                                    <td>{{ $row->total_passengers }}</td>
                                    <td>{{ $row->extra }}</td>
                                    <td>{{ $row->total_traffic_load }}</td>
                                    <td>{{ $row->dry_operating_weight }}</td>
                                    <td>{{ $row->take_off_fuel }}</td>
                                    <td>{{ $row->trip_fuel }}</td>
                                    <td>{{ $row->bi }}</td>
                                    <td>{{ $row->doi }}</td>
                                    <td>{{ $row->dli }}</td>
                                    <td>{{ $row->lizfw }}</td>
                                    <td>{{ $row->macdlw }}</td>
                                    <td>{{ $row->maczfw }}</td>
                                    <td>{{ $row->litow }}</td>
                                    <td>{{ $row->mactow }}</td>
                                    <td>{{ $row->lilaw }}</td>
                                    <td>{{ $row->maclaw }}</td>
                                    <td>{{ $row->zfmac_1 }}</td>
                                    <td>{{ $row->zfmac_2 }}</td>
                                    <td>{{ $row->zfmac_3 }}</td>
                                    <td>{{ $row->tomac_1 }}</td>
                                    <td>{{ $row->tomac_2 }}</td>
                                    <td>{{ $row->tomac_3 }}</td>
                                    <td>{{ $row->ldmac_1 }}</td>
                                    <td>{{ $row->ldmac_2 }}</td>
                                    <td>{{ $row->smlaa_underload_before_lmc }}</td>
                                    <td>{{ $row->smlaa_taxi_fuel }}</td>
                                    <td>{{ $row->smlaa_taxi_wgt }}</td>
                                    <td>{{ $row->smlaa_max }}</td>
                                    <td>{{ $row->smlaa_pax }}</td>
                                    <td>{{ $row->smlaa_jmp }}</td>
                                    <td>{{ $row->smlaa_crw }}</td>
                                    <td>{{ $row->smlaa_pad }}</td>
                                    <td>{{ $row->smlaa_si_dow }}</td>
                                    <td>{{ $row->smlaa_doi }}</td>
                                    <td>{{ $row->smlaa_dlw }}</td>
                                    <td>{{ $row->smlaa_dli }}</td>
                                    <td>{{ $row->smlaa_macdl }}</td>
                                    <td>{{ $row->smlaa_ath_potable_water }}</td>
                                    <td>{{ $row->smlaa_pantry_code }}</td>
                                    <td>{{ $row->smlaa_pantry_effect_1 }}</td>
                                    <td>{{ $row->smlaa_pantry_effect_2 }}</td>
                                    <td>{{ $row->smlaa_crew_code }}</td>
                                    <td>{{ $row->smlaa_ath_c }}</td>
                                    <td>{{ $row->smlaa_m }}</td>
                                    <td>{{ $row->smlaa_b }}</td>
                                    <td>{{ $row->smlaa_o }}</td>
                                    <td>{{ $row->smlaa_t }}</td>
                                    <td>{{ $row->smlaa_pax_weights_used_m }}</td>
                                    <td>{{ $row->smlaa_pax_weights_used_f }}</td>
                                    <td>{{ $row->smlaa_pax_weights_used_c }}</td>
                                    <td>{{ $row->smlaa_pax_weights_used }}</td>
                                    <td>{{ $row->smlaa_average_bags_weights_used }}</td>
                                    <td>{{ $row->smlaa_ioannis_1 }}</td>
                                    <td>{{ $row->smlaa_ioannis_2 }}</td>
                                    <td>{{ $row->smlaa_ioannis_3 }}</td>
                                    <td>{{ $row->smlaa_notoc }}</td>
                                    <td>{{ $row->smlaa_saleable_configuration_1 }}</td>
                                    <td>{{ $row->smlaa_saleable_configuration_2 }}</td>
                                    <td>{{ $row->smlaa_fuel_density }}</td>
                                    <td>{{ $row->from }}</td>
                                    <td>{{ $row->to }}</td>
                                    <td>{{ $row->flight }}</td>
                                    <td>{{ $row->flight_day }}</td>
                                    <td>{{ $row->a_c_reg }}</td>
                                    <td>{{ $row->version }}</td>
                                    <td>{{ $row->crew }}</td>
                                    <td>{{ $row->captains_name }}</td>
                                    <td>{{ $row->captain }}</td>
                                    <td>{{ $row->flight_date }}</td>
                                    <td>{{ $row->time }}</td>
                                    <td>{{ $row->zero_fuel_weight_actual_max }}</td>
                                    <td>{{ $row->zero_fuel_weight_actual_adj }}</td>
                                    <td>{{ $row->zero_fuel_weight_actual }}</td>
                                    <td>{{ $row->zero_fuel_weight_max }}</td>
                                    <td>{{ $row->take_off_weight_actual_max }}</td>
                                    <td>{{ $row->take_off_weight_actual_adj }}</td>
                                    <td>{{ $row->landing_weight_actual_max }}</td>
                                    <td>{{ $row->landing_weight_actual_adj }}</td>
                                    <td>{{ $row->landing_weight_actual }}</td>
                                    <td>{{ $row->landing_weight_max }}</td>
                                    <td>{{ $row->ac_type }}</td>
                                    <td>{{ $row->landing_togw }}</td>
                                    <td>{{ $row->mtow }}</td>
                                    <td>{{ $row->mlw }}</td>
                                    <td>{{ $row->eet }}</td>

                                    <td>{{ $row->created_at }}</td>
                                    <td>{{ $row->updated_at }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>

    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
    <?php

      ?>



    @push('script-page')
        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            $(document).ready(function () {
                // Initialize the first table
                if (!$.fn.DataTable.isDataTable('#kt_table_handling_airline_service_01')) {
                    var staffList1 = $('#kt_table_handling_airline_service_01').DataTable({
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        scrollX: true, // Enable horizontal scrolling
                        fixedColumns: {
                            leftColumns: 5 // Freeze the first three columns
                        },
                        language: {
                            info: "_TOTAL_ entries"
                        }
                    });

                    $('#search-input').on('keyup', function () {
                        staffList1.search($(this).val()).draw();
                    });
                }

                // Initialize the second table

                // Adjust DataTable layout when showing the edit table
                // $('#editButton').on('click', function () {
                //     // $('#approvedstaff_table').hide(); // Hide the first table
                //     // $('#approvedstaff_tables_edit').show(); // Show the edit table

                //     // Ensure proper column alignment for the edit table
                //     var table = $('#kt_table_handling_airline_service_2').DataTable();
                //     table.columns.adjust().fixedColumns().relayout();
                // });
            });

        </script>
    @endpush
</x-default-layout>