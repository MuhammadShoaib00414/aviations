<x-default-layout>

    @section('title')
        Organisational Chart
    @endsection
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .org-tree-wrapper {
            width: 100%;
            overflow-x: auto;
            padding-bottom: 20px;
            cursor: grab;
        }

        .org-tree-wrapper.dragging {
            cursor: grabbing;
        }

        .node:first-child {
            display: none;
        }

        .link:first-child {
            display: none;
        }

        .link[stroke="#E27396"][stroke-width="5"]:nth-of-type(1) {
            outline: 2px solid red;
        }
    </style>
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
        <form action="{{ route('employee.hierarchy') }}" method="GET">
            <div class="col-sm-6 d-flex mt-5">
                <label class="w-125px">Select Department</label>
                <div class="input-group w-225px">
                    <select name="department_id" id="department-select" class="input rounded w-225px">
                        <option value="all" {{ request('department_id') == 'all' ? 'selected' : '' }}>All</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>&nbsp;&nbsp;
                <button type="submit" class="submitButton mt-0 h-25px">Submit</button>
            </div>
        </form>
    </div>
    <div class="org-tree-wrapper">

    </div>

    <input type="search" placeholder="search by name" class="input rounded h-25px w-225px float-end"
        oninput="filterChart(event)" />

    <div class="main-chart-area"></div> {{-- <div class="flex space-x-5 overflow-x-auto" style="position: relative">


    </div> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const node = this.closest('.employee-node');
                    const container = node.querySelector('.subordinates-container');

                    container.classList.toggle('hidden');
                    this.textContent = container.classList.contains('hidden') ? '▶' : '▼';
                });
            });
        });
    </script>
    <script src="https://d3js.org/d3.v7.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/d3-org-chart@3.0.1"></script>
    <script src="https://cdn.jsdelivr.net/npm/d3-flextree@2.1.2/build/d3-flextree.js"></script>
    @push('scripts')
        <script>
            var chart = null;

            function filterChart(e) {
                // Get input value
                const value = e.srcElement.value;

                // Clear previous higlighting
                chart.clearHighlighting();

                // Get chart nodes
                const data = chart.data();

                // Mark all previously expanded nodes for collapse
                data.forEach((d) => (d._expanded = false));

                // Loop over data and check if input value matches any name
                data.forEach((d) => {
                    if (value != '' && d.name.toLowerCase().includes(value.toLowerCase())) {
                        // If matches, mark node as highlighted
                        d._highlighted = true;
                        d._expanded = true;
                    }
                });

                // Update data and rerender graph
                chart.data(data).render().fit();

                console.log('filtering chart', e.srcElement.value);
            }

            function redirectToProfile(employeeId, isMerged) {
                // Check if it's the virtual root node
                if (employeeId === 'ORG_CHART_ROOT') {
                    return;
                }

                if (isMerged == 'true') {
                    return;
                }
                // Redirect to employee profile
                window.open(`/hr/profileview/${employeeId}`, '_blank');
            }



            fetch('/org-chart-data', {
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    method: "POST",
                    body: JSON.stringify({
                        department_id: $('#department-select').val(),
                        _token: $('meta[name="csrf-token"]').attr('content'),

                    }),
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok ' + response.statusText);
                    }

                    return response.json();
                })
                .then((data) => {
                    const VIRTUAL_ROOT_ID = 'ORG_CHART_ROOT';
                    const chartData = [];
                    let hasRoot = false;



                    data.forEach(d => {
                        // Agar employee ka parentId null ya khaali hai, toh usko VIRTUAL_ROOT_ID de dein
                        if (d.parentId === null || d.parentId === "") {
                            d.parentId = VIRTUAL_ROOT_ID;
                            hasRoot = true; // Kam se kam ek root mila
                        }

                        // Final array mein employee ko add karein
                        chartData.push(d);
                    });
                    if (hasRoot) {
                        chartData.push({
                            id: VIRTUAL_ROOT_ID,
                            parentId: null,
                            name: 'Organization Structure',
                            position: 'Top Hierarchy',
                            image: null,
                            _height: 1,
                            _width: 1
                        });
                    }
                    chart = new d3.OrgChart()
                        .nodeHeight((d) => 95 + 25)
                        .nodeWidth((d) => 220 + 2)
                        .childrenMargin((d) => 50)
                        .compactMarginBetween((d) => 35)
                        .compactMarginPair((d) => 30)
                        .neighbourMargin((a, b) => 20)
                        .onNodeClick(function(d) {
                            const clickedNodeId = d.data.id;
                            if (clickedNodeId === 'ORG_CHART_ROOT') {
                                chart.fit();
                                return;
                            }
                            chart.setUpToTheRootHighlighted(clickedNodeId)
                                .render()
                                .fit();
                        })

                        .nodeContent(function(d, i, arr, state) {

                            const color = '#FFFFFF';
                            const imageDiffVert = 20 + 2;
                            const doubleClickAction = `chart.clearHighlighting().render();`;
                            return `
        <div style='width:${
            d.width
        }px;height:${d.height}px;padding-top:${imageDiffVert - 2}px;padding-left:1px;padding-right:1px'>
            <div style="font-family: 'Inter', sans-serif;background-color:${d.data.color};  margin-left:-1px;width:${d.width - 2}px;height:${d.height - imageDiffVert}px;border-radius:10px;border: 1px solid #E4E2E9">

                <div style="background-color:${color};margin-top:${-imageDiffVert - 8}px;margin-left:${15}px;border-radius:100px;width:50px;height:50px;" ></div>

                <div style="margin-top:${
                    -imageDiffVert - 37
                    }px;">  ${d.data.image ? `<img src="${d.data.image}" style="margin-left:${20}px;border-radius:100px;width:40px;height:40px;" />` : '<div style="margin-left:${20}px;border-radius:100px;width:40px;height:40px;"></div>'} </div>

                    <div class="text-dark ms-3 mt-2 fs-7 fw-bold" style="cursor: pointer; color: #007bff;"  onclick="redirectToProfile('${d.data.encrypt_id}', '${d.data.isMerged ? d.data.isMerged : false}')"> ${
                        d.data.name
                        } </div>
                        <div class="text-dark ms-3 mt-2 fs-8"> ${
                            d.data.position
                            } </div>
                            <div class="text-dark ms-3 mt-2 fs-8 fw-bold" ondblclick="${doubleClickAction}">${
                                d.data.airport ?? ''
                            }</div>

            </div>
        </div>
                    `;
                        })
                        .container(`.main-chart-area`)
                        .data(chartData)
                        .render();


                })
                .catch(error => console.error('Error fetching data:', error));



            function adjustHorizontalLines() {
                // For subordinates-scrollable
                document.querySelectorAll('.subordinates-scrollable').forEach(container => {
                    const nodes = container.querySelectorAll('.employee-node');

                    if (nodes.length < 2) return;

                    const containerRect = container.getBoundingClientRect();
                    const firstRect = nodes[0].getBoundingClientRect();
                    const lastRect = nodes[nodes.length - 1].getBoundingClientRect();

                    const leftOffset = firstRect.left - containerRect.left + firstRect.width / 2;
                    const rightOffset = lastRect.left - containerRect.left + lastRect.width / 2;
                    const width = rightOffset - leftOffset;

                    container.style.setProperty('--line-left', `${leftOffset}px`);
                    container.style.setProperty('--line-width', `${width}px`);
                });

                // For subordinates-row
                document.querySelectorAll('.subordinates-row').forEach(row => {
                    const nodes = row.querySelectorAll('.employee-node');

                    if (nodes.length < 2) return;

                    const rowRect = row.getBoundingClientRect();
                    const firstRect = nodes[0].getBoundingClientRect();
                    const lastRect = nodes[nodes.length - 1].getBoundingClientRect();

                    const leftOffset = firstRect.left - rowRect.left + firstRect.width / 2;
                    const rightOffset = lastRect.left - rowRect.left + lastRect.width / 2;
                    const width = rightOffset - leftOffset;

                    row.style.setProperty('--line-left', `${leftOffset}px`);
                    row.style.setProperty('--line-width', `${width}px`);
                });
            }

            document.addEventListener('DOMContentLoaded', adjustHorizontalLines);
            window.addEventListener('resize', adjustHorizontalLines);

            document.addEventListener('DOMContentLoaded', adjustHorizontalLines);
            window.addEventListener('resize', adjustHorizontalLines);
            $(document).ready(function() {
                $('#department-select').select2();

                function enableHorizontalScrollOnDrag($wrapper) {
                    let isDragging = false;
                    let startX = 0;
                    let scrollLeft = 0;

                    $wrapper.on('mousedown', function(e) {
                        isDragging = true;
                        startX = e.pageX;
                        scrollLeft = $wrapper.scrollLeft();
                        $wrapper.addClass('dragging');
                        // Prevent text selection during drag
                        $('body').css('user-select', 'none');
                    });

                    $(document).on('mousemove', function(e) {
                        if (!isDragging) return;
                        e.preventDefault();
                        const x = e.pageX;
                        const distance = (x - startX) * 1.5; // Adjust scroll speed here
                        $wrapper.scrollLeft(scrollLeft - distance);
                    });

                    $(document).on('mouseup', function() {
                        if (isDragging) {
                            isDragging = false;
                            $wrapper.removeClass('dragging');
                            $('body').css('user-select', ''); // Re-enable text selection
                        }
                    });

                    // Also handle leaving the wrapper (user dragged outside)
                    $wrapper.on('mouseleave', function() {
                        if (isDragging) {
                            isDragging = false;
                            $wrapper.removeClass('dragging');
                            $('body').css('user-select', '');
                        }
                    });
                }


                enableHorizontalScrollOnDrag($('.org-tree-wrapper'))
            })
        </script>
    @endpush
</x-default-layout>
