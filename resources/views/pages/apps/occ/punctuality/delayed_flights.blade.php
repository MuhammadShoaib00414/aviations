
<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable" id="optnetworkTable">
        <thead class="text-center">
            <tr>
                <th style="line-height:2" class="text-dark px-3">No</th>
                <th style="line-height:2" class="text-dark px-5">Airline</th>
                <th style="line-height:2" class="text-dark px-5" nowrap="nowrap">Date</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Flight Number</th>
                <th style="line-height:2" class="text-dark px-5">Note</th>
                <th style="line-height:2" class="text-dark px-5">From</th>
                <th style="line-height:2" class="text-dark px-5">To</th>
                <th style="line-height:2" class="text-dark px-5">AC</th>
                <th style="line-height:2" class="text-dark px-5">AC Type</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">STD</th>
                <th style="line-height:2" class="text-dark px-5">PTD</th>
                <th style="line-height:2" class="text-dark px-5">ETD</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ABN</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">DL</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TIME</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">STA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">PTA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ETA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">ATA</th>
                <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">TDN</th>

            </tr>

        </thead>
        <tbody>

        </tbody>
    </table>
</div>

<!-- @push('scripts')
    <script>
        function airline_handling_airports() {
            if ($.fn.DataTable.isDataTable('#optnetworkTable')) {
                $('#optnetworkTable').DataTable().destroy();
            }
            var staffList = $('#optnetworkTable').DataTable({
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
                },
                ajax: {
                    url: "{{ url('get-opt-data') }}",
                    type: "GET",
                    data: function (d) {
                        // Gather filter data dynamically
                        d.airline_id = $('select[name="airline_ids[]"]').val();
                        d.airport_id = $('select[name="airport_id[]"]').val();
                        d.type = $('select[name="type[]"]').val();
                        d.sector = $('select[name="itinerary[]"]').val();
                        d.flight_number = $('select[name="flights[]"]').val();
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.year = $('select[name="year"]').val();
                        d.month = $('select[name="month"]').val();
                        d.period = $('select[name="period"]').val();
                    }
                },
                columns: [
                    { data: 'no', orderable: false, searchable: false },
                    {
                        data: 'airline',
                        render: function (data) {
                            return `
                                                            <div class="d-flex align-items-center">
                                                                ${data.logo_url ? `<img src="/storage/airline_img/${data.logo_url}" alt="${data.name}" class="me-2" style="max-width: 60px; max-height: 40px;">` : ''}

                                                            </div>
                                                        `;
                        },
                        orderable: false,
                        searchable: true
                    },
                    { data: 'date' },
                    {
                        data: 'flight_number',
                        render: function (data) {
                            // Replace "#" with the desired URL or dynamic link
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        },
                        orderable: true,
                        searchable: true
                    },
                    { data: 'note' },
                    { data: 'from' },
                    { data: 'to' },
                    { data: 'ac' },
                    { data: 'ac_type' },
                    { data: 'std' },
                    { data: 'ptd' },
                    { data: 'etd' },
                    { data: 'abn' },

                    {
                        data: 'dl1',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'time1',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'dl2',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'time2',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'dl3',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'time3',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    { data: 'sta' },
                    { data: 'pta' },
                    { data: 'eta' },
                    { data: 'ata' },
                    { data: 'tdn' },
                ],
            });

            $('#search-input').on('keyup', function () {
                staffList.search($(this).val()).draw();
            });
            $('.multiselect, .datepicker, input[name="fillter"], .fillter, year').on('change', function () {
                staffList.ajax.reload();
            });

            $('#airlineHandlingAirportSearch').on('keyup', function () {
                DataTable.search($('#airlineHandlingAirportSearch').val()).draw();
            });

        };
        $('#service_sla').on('click', function () {
            airline_handling_airports();
        });
    </script>
@endpush -->
<!-- @push('scripts')
    <script>
        // $(document).ready(function () {
        //     // On click of the Generate button
        //     $('#generateBtn').on('click', function (e) {
        //         e.preventDefault(); // Prevent form submission

        //         var filters = {
        //             airline_id: $("select[name='airline_id']").val(),
        //             airport_id: $("select[name='airport_id']").val(),
        //             type: $("select[name='type']").val(),
        //             sector: $("select[name='sector']").val(),
        //             flight_id: $("select[name='flight_id']").val(),
        //             from_date: $("input[name='from_date']").val(),
        //             to_date: $("input[name='to_date']").val(),
        //             year: $("select[name='year']").val(),
        //             month: $("select[name='month']").val(),
        //             period: $("select[name='period']").val(),
        //         };

        //         // AJAX request to fetch filtered data
        //         $.ajax({
        //             url: '/get-opt-data', // Your backend route
        //             type: 'GET',
        //             data: filters,
        //             success: function (data) {
        //                 // Update the page with the filtered data
        //                 $('#filteredResults').html(data); // Assuming your results are inside this container
        //             }
        //         });
        //     });

        //     // On click of Reset button
        //     $('#resetBtn').on('click', function () {
        //         // Alert for debugging purposes (optional)
        //         alert('Resetting filters');

        //         // Reset all dropdowns and inputs
        //         $("select").val('').trigger('change'); // Reset all select elements and trigger change for select2/multiselect updates
        //         $("input[type='radio']").prop('checked', false); // Uncheck all radio buttons
        //         $(".datepicker").val(''); // Clear datepicker fields

        //         // Reset specific multiselect
        //         $(".multiselect").multiselect("clearSelection"); // Clear selections for multiselect

        //         // Clear additional filter fields if necessary
        //         $(".fillter").val('');
        //         $(".year").val('');
        //     });

        // });

        // $(document).ready(function () {
            
        // });

        
            // var KTCardsWidget4 = function () {
            //     // Private methods
            //     var initChart = function () {
            //         var el = document.getElementById('kt_card_widget_4_chart');

            //         if (!el) {
            //             return;
            //         }

            //         var options = {
            //             size: el.getAttribute('data-kt-size') ? parseInt(el.getAttribute('data-kt-size')) : 200,
            //             lineWidth: el.getAttribute('data-kt-line') ? parseInt(el.getAttribute('data-kt-line')) : 11,
            //             rotate: el.getAttribute('data-kt-rotate') ? parseInt(el.getAttribute('data-kt-rotate')) : 145,
            //             //percent:  el.getAttribute('data-kt-percent') ,
            //         };

            //         var canvas = document.createElement('canvas');
            //         var span = document.createElement('span');

            //         if (typeof (G_vmlCanvasManager) !== 'undefined') {
            //             G_vmlCanvasManager.initElement(canvas);
            //         }

            //         var ctx = canvas.getContext('2d');
            //         canvas.width = canvas.height = options.size;

            //         el.appendChild(span);
            //         el.appendChild(canvas);

            //         ctx.translate(options.size / 2, options.size / 2); // change center
            //         ctx.rotate((-1 / 2 + options.rotate / 180) * Math.PI); // rotate -90 deg

            //         var radius = (options.size - options.lineWidth) / 2;

            //         var drawCircle = function (color, lineWidth, percent) {
            //             percent = Math.min(Math.max(0, percent || 1), 1);
            //             ctx.beginPath();
            //             ctx.arc(0, 0, radius, 0, Math.PI * 2 * percent, false);
            //             ctx.strokeStyle = color;
            //             ctx.lineCap = 'butt'; // butt, round or square
            //             ctx.lineWidth = lineWidth;
            //             ctx.stroke();
            //         };

            //         // Fetch data from the API
            //         fetch('/get-opt-delaycode-data')
            //             .then(response => response.json())
            //             .then(data => {
            //                 console.log('Fetched data:', data);

            //                 // Sort the data array based on delayTime_count in descending order
            //                 const sortedData = data.data.sort((a, b) => b.delayTime_count - a.delayTime_count);

            //                 // Get the top 2 records (highest delayTime_count)
            //                 const top2Records = sortedData.slice(0, 2);

            //                 // Get the sum of delayTime_count for the top 2 records
            //                 const top2TotalDelayCount = top2Records.reduce((sum, record) => sum + record.delayTime_count, 0);

            //                 // Log the top 2 flight numbers and their counts for verification
            //                 console.log('Top 2 flight_no:', top2Records.map(record => record.flight_no));
            //                 console.log('Total delayTime_count for top 2:', top2TotalDelayCount);

            //                 // If you want to update the chart or use these values, you can calculate percentages
            //                 const totalCount = top2TotalDelayCount; // This is the sum of the top 2
            //                 const percentages = top2Records.map(record => {
            //                     return {
            //                         flight_no: record.flight_no,
            //                         percentage: totalCount > 0 ? (record.delayTime_count / totalCount) * 100 : 0
            //                     };
            //                 });

            //                 // Log the calculated percentages
            //                 console.log('Percentages for top 2 flights:', percentages);

            //                 // If you want to update the chart, you can use the percentage data here.
            //                 // For example:
            //                 const options = {
            //                     size: 200,  // Adjust as needed
            //                     lineWidth: 11,
            //                     rotate: 145
            //                 };

            //                 // Here, you can draw the chart with the calculated percentages
            //                 // Example: drawCircle logic to draw circles based on these percentages
            //                 drawCircle('#E4E6EF', options.lineWidth, 100 / 100); // Background circle
            //                 drawCircle(KTUtil.getCssVariableValue('--bs-danger'), options.lineWidth, percentages[0].percentage / 100); // Top 1
            //                 drawCircle(KTUtil.getCssVariableValue('--bs-success'), options.lineWidth, percentages[1].percentage / 100); // Top 2
            //             })
            //             .catch(error => {
            //                 console.error('Error fetching data:', error);
            //             });

            //     };

            //     // Public methods
            //     return {
            //         init: function () {
            //             initChart();
            //         }
            //     };
            // }();


            // Initialize the chart
            // var KTChartsWidget27_5 = function () {
            //     var chart = {
            //         self: null,
            //         rendered: false
            //     };

            //     // Private methods
            //     var initChart = function (chart, dynamicData) {
            //         var element = document.getElementById("kt_charts_widget_27_5");

            //         if (!element) {
            //             return;
            //         }

            //         var labelColor = KTUtil.getCssVariableValue('--bs-gray-800');
            //         var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');
            //         var maxValue = Math.max(...dynamicData.values);

            //         var options = {
            //             series: [{
            //                 name: 'Percentage',
            //                 data: dynamicData.values // Dynamic percentages
            //             }],
            //             chart: {
            //                 fontFamily: 'inherit',
            //                 type: 'bar',
            //                 height: 250,
            //                 toolbar: {
            //                     show: false
            //                 }
            //             },
            //             plotOptions: {
            //                 bar: {
            //                     borderRadius: 2,
            //                     horizontal: true,
            //                     distributed: true,
            //                     barHeight: 30,
            //                 }
            //             },
            //             dataLabels: {
            //                 enabled: true,
            //                 textAnchor: 'start',
            //                 offsetX: 0,
            //                 formatter: function (val) {
            //                     return `${val}%`; // Display percentage
            //                 },
            //                 style: {
            //                     fontSize: '12px',
            //                     fontWeight: '600',
            //                     align: 'left',
            //                 }
            //             },
            //             legend: {
            //                 show: false
            //             },
            //             colors: ['#50CD89', '#50cd898f', '#f1416c3d', '#f1416c94', '#f1416c'],
            //             xaxis: {
            //                 categories: ["On-Time", "Within 15 mins", 'Within 30 mins', 'Within 60 mins', 'Above 60 mins'],//dynamicData.categories, // Dynamic categories
            //                 labels: {
            //                     style: {
            //                         colors: labelColor,
            //                         fontSize: '14px',
            //                         fontWeight: '600',
            //                         align: 'left'
            //                     }
            //                 },
            //                 axisBorder: {
            //                     show: false
            //                 }
            //             },
            //             yaxis: {
            //                 labels: {
            //                     style: {
            //                         colors: labelColor,
            //                         fontSize: '14px',
            //                         fontWeight: '600'
            //                     },
            //                     offsetY: 2,
            //                     align: 'left'
            //                 }
            //             },
            //             grid: {
            //                 borderColor: borderColor,
            //                 xaxis: {
            //                     lines: {
            //                         show: true
            //                     }
            //                 },
            //                 yaxis: {
            //                     lines: {
            //                         show: true
            //                     }
            //                 },
            //                 strokeDashArray: 4
            //             },
            //             tooltip: {
            //                 style: {
            //                     fontSize: '12px'
            //                 },
            //                 y: {
            //                     formatter: function (val) {
            //                         return `${val}%`;
            //                     }
            //                 }
            //             }
            //         };

            //         chart.self = new ApexCharts(element, options);

            //         setTimeout(function () {
            //             chart.self.render();
            //             chart.rendered = true;
            //         }, 200);
            //     };

            //     // Fetch data from API and initialize chart
            //     var fetchDataAndInitChart = function () {
            //         fetch("{{ url('get-opt-punctuality-data') }}", {
            //             method: 'GET',
            //             headers: {
            //                 'Content-Type': 'application/json'
            //             }
            //         })
            //             .then(response => response.json())
            //             .then(response => {
            //                 console.log(response); // Debug API response

            //                 // Extract necessary data
            //                 var dynamicData = {
            //                     // categories: response.data.slice(0, 5).map(item => item.time_category), // First 5 categories (excluding "Total")
            //                     values: response.data.slice(0, 5).map(item => item.percentage) // Corresponding percentages
            //                 };
            //                 initChart(chart, dynamicData);
            //             })
            //             .catch(error => {
            //                 console.error('Error fetching data:', error);
            //             });
            //     };

            //     // Public methods
            //     return {
            //         init: function () {
            //             fetchDataAndInitChart();

            //             // Update chart on theme mode change
            //             KTThemeMode.on("kt.thememode.change", function () {
            //                 if (chart.rendered) {
            //                     chart.self.destroy();
            //                 }

            //                 fetchDataAndInitChart();
            //             });
            //         }
            //     }
            // }();

            // Initialize the chart
            // KTChartsWidget27_5.init();


    </script>
@endpush -->