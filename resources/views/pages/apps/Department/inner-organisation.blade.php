<x-default-layout>
    @section('title')
    Organisation
    @endsection
    <!-- <link rel="stylesheet" href="./chart/style.css"> -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/sankey.js"></script>
    <script src="https://code.highcharts.com/modules/organization.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="/departments" aria-current="page">Settings</a></li>
                <li><a href="{{ url('department-organisation') }}">Organisation</a></li>
            </ul>
        </div>
    </div>
    <style>
        
    </style>
    <div class="row">
        <div class="col-sm-5 d-flex mt-4">
            <label class="w-125px">Select Department</label>
            <div class="input-group w-150px">
                <select name="department_id" id="department-select" class="input rounded w-150px">
                    <!-- <option value="">Select</option> -->
                    <option value="all" @if ($id === 'all') selected @endif>All</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @if ($department->id == $id) selected @endif>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>&nbsp;&nbsp;
            <a href="#" id="positions-link">
                <button type="button" class="submitButton mt-0 h-25px">Submit</button>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-sm-12" id="org_chart">
            <div id="organizational_chart"></div>
        </div>
    </div>

</x-default-layout>
<!-- <script  src="./chart/script.js"></script> -->
<script>

    // fetch('/api/get-positions-hierarchy')
    //     .then(response => response.json())
    //     .then(data => {
    //         let formattedData = [];

    //         data.forEach(item => {
    //             formattedData.push([item.parent || '', item.id]);
    //         });

    //         Highcharts.chart('organizational_chart', {
    //             chart: { height: 600, inverted: true },
    //             title: { text: 'Company Org Chart' },
    //             series: [{
    //                 type: 'organization',
    //                 name: 'Company',
    //                 keys: ['from', 'to'],
    //                 data: formattedData,
    //                 nodes: data.map(item => ({
    //                     id: item.id,
    //                     title: item.title,
    //                     name: item.name
    //                 })),
    //                 colorByPoint: false,
    //                 color: '#007ad0',
    //                 dataLabels: { color: 'white' },
    //                 borderColor: 'white',
    //                 nodeWidth: 65
    //             }],
    //             tooltip: { outside: true },
    //             exporting: { allowHTML: true, sourceWidth: 800, sourceHeight: 600 }
    //         });
    //     })
    //     .catch(error => console.error('Error fetching positions:', error));


    document.addEventListener('DOMContentLoaded', function () {
        Highcharts.chart('organizational_chart', {
            chart: {
                height: 1000,
                inverted: true
            },
            title: {
                text: 'Highcharts Org Chart'
            },
            accessibility: {
                point: {
                  descriptionFormatter: function (point) {
                    var nodeName = point.toNode.name,
                      nodeId = point.toNode.id,
                      nodeDesc = nodeName === nodeId ? nodeName : nodeName + ', ' + nodeId,
                      parentDesc = point.fromNode.id;
                    return point.index + '. ' + nodeDesc + ', reports to ' + parentDesc + '.';
                  }
                }
            },
            series: [{
                type: 'organization',
                name: 'Highsoft',
                keys: ['from', 'to'],
                data: @json($chartData['data']??[]),
                // levels: @json($chartData['levels']??[]),
                nodes: @json($chartData['nodes']??[]),
                colorByPoint: @json($chartData['colorByPoint']??[]),
                color: @json($chartData['color']??[]),
                dataLabels: @json($chartData['dataLabels']??[]),
                borderColor: @json($chartData['borderColor']??[]),
                nodeWidth: @json($chartData['nodeWidth']??[])
            }],
    
            tooltip: {
                outside: true
            },
            exporting: {
                allowHTML: true,
                sourceWidth: 800,
                sourceHeight: 600
            }
        });
    });
    document.addEventListener('DOMContentLoaded', function () {
        const departmentSelect = document.getElementById('department-select');
        const positionsLink = document.getElementById('positions-link');

        departmentSelect.addEventListener('change', function () {
            const selectedDepartmentId = this.value;
            if (selectedDepartmentId) {
                positionsLink.href = `/organisation-department/${selectedDepartmentId}`;
            } else {
                positionsLink.href = '#';
            }
        });

        // Set the positions link href initially based on the selected department
        const selectedDepartmentId = departmentSelect.value;
        if (selectedDepartmentId) {
            positionsLink.href = `/organisation-department/${selectedDepartmentId}`;
        } else {
            positionsLink.href = '#';
        }
    });
</script>