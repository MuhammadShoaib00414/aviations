<x-default-layout>

    @section('title')
        Organisation
    @endsection
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .text-muted.fw-semibold.me-1 {
            display: flex;
            align-items: center
        }

        .text-muted.fw-semibold.me-1 img {
            margin-left: 0.5rem
        }

        .org-tree-wrapper {
            width: 100%;
            overflow-x: auto;
            padding-bottom: 20px;
            cursor: grab;
            /* to avoid sidebar overlap */
        }

        .org-tree-wrapper.dragging {
            cursor: grabbing;
        }

        /* Organisation Hierarchy Custom Styles */

        #orgTree {
            height: 100vh !important;
        }

        /* Tree container */
        .apex-tree-container {
            font-family: 'Arial', sans-serif;
        }

        /* Node styling */
        .apex-tree-node {
            transition: all 0.3s ease;
        }

        .apex-tree-node:hover {
            z-index: 1000;
        }

        /* Connection lines */
        .apex-tree-connector {
            stroke: #b0b0b0;
            stroke-width: 2;
        }

        /* Toolbar customization */
        .apex-tree-toolbar {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 10px;
        }

        .apex-tree-toolbar button {
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px 12px;
            margin: 0 2px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .apex-tree-toolbar button:hover {
            background: #0056b3;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .controls {
                top: 10px;
                right: 10px;
                padding: 8px;
            }

            .btn {
                padding: 6px 10px;
                font-size: 12px;
            }

            #orgTree {
                height: calc(100vh - 60px) !important;
            }
        }

        /* Print styles */
        @media print {
            .controls {
                display: none;
            }

            #orgTree {
                height: auto !important;
                overflow: visible !important;
            }

            .apex-tree-node {
                break-inside: avoid;
            }
        }


        /* Employee Node */
        .employee-node {
            position: relative;
            margin-bottom: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Employee Card (Your Original Design) */
        .employee-card {
            background-color: #adc3ff;

            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            min-width: 170px;
            position: relative;
            z-index: 2;
        }

        /* Subordinates Container */
        .subordinates-container {
            position: relative;
            padding-top: 40px;
            width: 100%;
        }


        /* Multi-Row Grid for >10 subordinates */
        .subordinates-multirow {
            display: flex;
            flex-direction: column;
            gap: 30px;
            position: relative;
            padding-top: 40px;
            width: 100%;
        }

        /* Row Container */
        .subordinates-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            position: relative;
            flex-wrap: wrap;
        }

        /* Horizontal Connector Line for Each Row */
        .subordinates-row::before {
            content: '';
            position: absolute;
            top: -20px;
            left: var(--line-left, 0);
            width: var(--line-width, 100%);
            height: 2px;
            background-color: #3B82F6;
        }

        /* Vertical Connectors for Each Card */
        .subordinates-row>.employee-node::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 50%;
            height: 20px;
            width: 2px;
            background-color: #3B82F6;
            transform: translateX(-50%);
        }

        /* Main Vertical Connector */
        .subordinates-multirow::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            height: 20px;
            width: 2px;
            background-color: #3B82F6;
            transform: translateX(-50%);
        }

        /* Horizontal Scrollable Subordinates */
        .subordinates-scrollable {
            display: flex;
            gap: 15px;
            overflow-x: auto;
            padding: 15px 10px 25px 10px;
            position: relative;
            justify-content: center;
            /* center-align children */
            min-width: max-content;
            /* allow overflow scroll */
        }



        .subordinates-vertical {
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }


        .employee-node.has-subordinates>.subordinates-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            height: 40px;
            width: 2px;
            background-color: #3B82F6;
            transform: translateX(-50%);
        }


        /* Horizontal Connector Line */
        .subordinates-scrollable::before {
            content: '';
            position: absolute;
            top: 0;
            left: var(--line-left, 0);
            /* Default fallback */
            width: var(--line-width, 100%);
            height: 2px;
            background-color: #3B82F6;
        }

        /* Individual Node Connectors */
        .subordinates-scrollable>.employee-node::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 50%;
            height: 20px;
            width: 2px;
            background-color: #3B82F6;
            transform: translateX(-50%);
        }

        /* Toggle Button */
        .toggle-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #3B82F6;
            font-size: 1.2rem;
            margin-left: 10px;
        }

        /* Scrollbar Styling */
        .subordinates-scrollable::-webkit-scrollbar {
            height: 6px;
        }

        .subordinates-scrollable::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .subordinates-scrollable::-webkit-scrollbar-thumb {
            background: #3B82F6;
            border-radius: 3px;
        }

        .svg-chart-container {
            overflow-x: hidden;
            height: 100vh !important;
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

    <h1 class="text-lg font-bold mt-4 mb-6">Department Hierarchy</h1>
    <div class="org-tree-wrapper">

    </div>

    <input type="search" placeholder="search by name" oninput="filterChart(event)" />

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
                            const imageDiffVert = 37 + 2;
                             const doubleClickAction = `chart.clearHighlighting().render();`;
                            return `
        <div style='width:${
            d.width
        }px;height:${d.height}px;padding-top:${imageDiffVert - 2}px;padding-left:1px;padding-right:1px'>
            <div style="font-family: 'Inter', sans-serif;background-color:${d.data.color};  margin-left:-1px;width:${d.width - 2}px;height:${d.height - imageDiffVert}px;border-radius:10px;border: 1px solid #E4E2E9">
                
                <div ondblclick="${doubleClickAction}"  style="display:flex;justify-content:flex-end;margin-top:5px;margin-right:8px">${
                    d.data.airport ?? ''
                }</div>
                <div style="background-color:${color};margin-top:${-imageDiffVert - 20}px;margin-left:${15}px;border-radius:100px;width:50px;height:50px;" ></div>
                
                <div style="margin-top:${
                    -imageDiffVert - 20
                }px;">  ${d.data.image ? `<img src="${d.data.image}" style="margin-left:${20}px;border-radius:100px;width:40px;height:40px;" />` : '<div style="margin-left:${20}px;border-radius:100px;width:40px;height:40px;"></div>'} </div>
                
                <div style="font-size:13px;color:#08011E;margin-left:20px;margin-top:10px">  ${
                    d.data.name
                } </div>
                <div style="color:#716E7B;margin-left:20px;margin-top:3px;font-size:10px;"> ${
                    d.data.position
                } </div>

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
