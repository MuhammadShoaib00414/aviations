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
            padding-left: 50px;
            cursor: grab;
            /* to avoid sidebar overlap */
        }

        .org-tree-wrapper.dragging {
            cursor: grabbing;
        }

        .org-tree {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: max-content;
            /* this allows tree to scroll if too wide */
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

        /* Left padding for first card */
        .subordinates-scrollable>.employee-node:first-child {
            margin-left: 10px;
        }

        /* .subordinates-container .employee-card {
            background-color: #ffffff
        } */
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
        <div class="org-tree">
            @foreach ($tree as $employee)
                @include('pages.apps.organisation._employee', ['employee' => $employee])
            @endforeach
        </div>
    </div>


    {{-- <div class="flex space-x-5 overflow-x-auto" style="position: relative">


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
    @push('scripts')
        <script>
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
