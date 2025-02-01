<x-default-layout>
    @section('title')
    Organisation
    @endsection
    <link rel="stylesheet" href="./chart/style.css">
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
    <div class="row">
        <div class="col-sm-5 d-flex mt-4">
            <label class="w-125px">Select Department</label>
            <div class="input-group w-150px">
                <select name="department_id" id="department-select" class="input rounded w-150px">
                    <option value="">Select</option>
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
        <div class="col-lg-12 col-sm-12">
            <figure class="highcharts-figure">
                <div id="organizational_chart"></div>
                <!-- <p class="highcharts-description">
                    Organization charts are a common case of hierarchical network charts,
                    where the parent/child relationships between nodes are visualized.
                    Highcharts includes a dedicated organization chart type that streamlines
                    the process of creating these types of visualizations.
                </p> -->
            </figure>
        </div>

        <div class="col-lg-9 col-sm-12" style="display:none">
            <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">
                @foreach ($heads as $head)
                    <li class="mt-5">
                        @if ($head->is_head == 1)
                            <div
                                class="bg-opacity-25 bg-dark mb-8 rectangle shadow-sm position-relative px-4 py-2 mx-auto w-25">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    <!-- Displaying the name of the first employee under the head -->
                                    @if ($head->employees->isNotEmpty())
                                        {{ $head->employees->first()->name }} |
                                    @endif
                                    FRA
                                </div>
                                <div class="d-flex">
                                    @if ($head->user)
                                        <img src="{{ asset('uploads/avatar/' . $head->user->avatar) }}" height="35px"
                                            class="rounded">
                                    @else
                                        <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                    @endif
                                    <span class="fs-5 text-dark ms-2 mt-2">{{ $head->name }}</span>
                                </div>
                            </div>
                        @endif

                        <ol class="level-4-wrapper position-relative w-75 mx-auto list-style-none ps-0">
                            @foreach ($others as $head)
                                @foreach ($head->employees->skip(1) as $employee)
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                {{ $employee->name }} | FRA
                                            </div>
                                            <div class="d-flex">
                                                @if ($employee->user->avatar)
                                                    <img src="{{ asset('uploads/avatar/' . $employee->user->avatar) }}" height="35px"
                                                        class="rounded">
                                                @else
                                                    <img src="/storage/uploads/avatar/avatar.png" height="35px" class="rounded">
                                                @endif
                                                <span class="fs-7 text-dark ms-2 mt-2">{{ $employee->position->report_to }}</span>
                                            </div>
                                        </h4>
                                    </li>
                                @endforeach
                            @endforeach
                        </ol>


                    </li>
                @endforeach
            </ol>
        </div>

    </div>

</x-default-layout>
<!-- <script  src="./chart/script.js"></script> -->
<script>

    document.addEventListener('DOMContentLoaded', function () {
        Highcharts.chart('organizational_chart', {
            chart: {
                height: 600,
                inverted: true
            },
            title: {
                text: 'Highcharts Org Chart'
            },
            series: [{
                type: 'organization',
                name: 'Highsoft',
                keys: ['from', 'to'],
                data: @json($data['data']),
                levels: @json($data['levels']),
                nodes: @json($data['nodes']),
                colorByPoint: @json($data['colorByPoint']),
                color: @json($data['color']),
                dataLabels: @json($data['dataLabels']),
                borderColor: @json($data['borderColor']),
                nodeWidth: @json($data['nodeWidth'])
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