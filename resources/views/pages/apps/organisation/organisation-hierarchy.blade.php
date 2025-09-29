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

    <div class="container-fluid">
        <!-- Controls -->
        <div class="controls">
            <button class="btn btn-zoom-in" onclick="zoomIn()">Zoom In</button>
            <button class="btn btn-zoom-out" onclick="zoomOut()">Zoom Out</button>
            <button class="btn btn-reset" onclick="resetZoom()">Reset</button>
        </div>

        <!-- Loading -->
        <div class="loading" id="loading">
            <div class="spinner"></div>
            Loading Organization Hierarchy...
        </div>

        <!-- Tree Container -->
        <div id="orgTree"></div>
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
    <script src="https://cdn.jsdelivr.net/npm/apextree"></script>
    @push('scripts')
        <script>
            let tree;

            // Tree data from PHP
            const treeData = @json($libraryNodes);

            // Main initialization function
            function initializeTree() {
                console.log('Initializing tree with data:', treeData);

                // Safely hide loading
                const loadingElement = document.getElementById('loading');
                if (loadingElement) {
                    loadingElement.style.display = 'none';
                }

                // Process data for tree with recursive vertical grouping
                const processedData = processTreeDataWithVerticalGrouping(treeData);
                console.log('Processed Data:', processedData);

                // Tree options
                const options = {
                    contentKey: 'data',
                    width: '100%',
                    height: '100vh',
                    nodeWidth: 160,
                    nodeHeight: 110,
                    fontColor: '#fff',
                    borderColor: '#333',
                    childrenSpacing: 70,
                    siblingSpacing: 35,
                    direction: 'top',

                    nodeTemplate: (content) => {
                        return generateNodeTemplate(content);
                    },

                    canvasStyle: 'border: none; background: #f8f9fa;',
                    enableToolbar: false,

                    // Events
                    onNodeClick: function(node) {
                        handleNodeClick(node);
                    },

                    onRender: function() {
                        console.log('Tree rendered successfully');
                    }
                };

                // Initialize tree
                try {
                    const treeContainer = document.getElementById('orgTree');
                    if (!treeContainer) {
                        throw new Error('Tree container not found');
                    }

                    tree = new ApexTree(treeContainer, options);
                    tree.render({
                        id: 'root',
                        data: {
                            name: 'Organization Hierarchy'
                        },
                        children: processedData
                    });

                    console.log('Tree rendered successfully!');

                } catch (error) {
                    console.error('Error initializing tree:', error);
                    const loadingElement = document.getElementById('loading');
                    if (loadingElement) {
                        loadingElement.innerHTML =
                            '<div style="color: red; text-align: center;">Error loading organization chart. Please refresh the page.</div>';
                    }
                }
            }

            // RECURSIVE VERTICAL GROUPING FUNCTION - YEH ADD KARO
            function enforceRecursiveVerticalGrouping(node, maxChildrenPerRow = 3, level = 0) {
                if (!node || typeof node !== 'object') return node;

                // Ensure children exists and is array
                if (!node.children) {
                    node.children = [];
                } else if (!Array.isArray(node.children)) {
                    node.children = Object.values(node.children);
                }

                // Process current node's children
                if (node.children.length > maxChildrenPerRow) {
                    const chunks = [];
                    for (let i = 0; i < node.children.length; i += maxChildrenPerRow) {
                        chunks.push(node.children.slice(i, i + maxChildrenPerRow));
                    }

                    node.children = chunks.map((chunk, index) => {
                        // Agar single child hai toh directly return with recursive processing
                        if (chunk.length === 1) {
                            return enforceRecursiveVerticalGrouping(chunk[0], maxChildrenPerRow, level + 1);
                        }

                        // Group node create karo
                        return {
                            id: `${node.id}_l${level}_group_${index + 1}`,
                            data: {
                                imageURL: 'https://cdn-icons-png.flaticon.com/512/2099/2099058.png',
                                name: `Team ${index + 1}`,
                                isVerticalGroup: true,
                                groupNumber: index + 1,
                                totalGroups: chunks.length,
                                memberCount: chunk.length,
                                originalCount: node.children.length,
                                level: level
                            },
                            options: {
                                nodeBGColor: getGroupColor(level),
                                nodeBGColorHover: getGroupColor(level, true),
                            },
                            children: chunk.map(child =>
                                enforceRecursiveVerticalGrouping(child, maxChildrenPerRow, level + 1)
                            )
                        };
                    });
                } else {
                    // Recursively process children (even if count is less than max)
                    node.children = node.children.map(child =>
                        enforceRecursiveVerticalGrouping(child, maxChildrenPerRow, level + 1)
                    );
                }

                return node;
            }

            // Group colors function
            function getGroupColor(level, isHover = false) {
                const colors = {
                    0: {
                        normal: '#28a745',
                        hover: '#218838'
                    },
                    1: {
                        normal: '#17a2b8',
                        hover: '#138496'
                    },
                    2: {
                        normal: '#6f42c1',
                        hover: '#5a3592'
                    },
                    3: {
                        normal: '#e83e8c',
                        hover: '#c2176b'
                    },
                    4: {
                        normal: '#fd7e14',
                        hover: '#e65c00'
                    },
                    5: {
                        normal: '#20c997',
                        hover: '#1aa179'
                    },
                    6: {
                        normal: '#6c757d',
                        hover: '#545b62'
                    }
                };

                const colorSet = colors[level] || colors[0];
                return isHover ? colorSet.hover : colorSet.normal;
            }

            // Updated data processing function with vertical grouping
            function processTreeDataWithVerticalGrouping(data) {
                if (!data) {
                    console.warn('No tree data provided');
                    return [];
                }

                // Convert to array if needed
                if (!Array.isArray(data)) {
                    if (typeof data === 'object' && data !== null) {
                        data = Object.values(data);
                    } else {
                        data = [];
                    }
                }

                console.log('Data before processing:', data);

                // Pehle ensure children are arrays
                const withArrays = data.map(item => ensureChildrenAreArrays(item));

                // Phir recursive vertical grouping apply karo
                const withGrouping = withArrays.map(item =>
                    enforceRecursiveVerticalGrouping(item, 3, 0) // 3 cards per row, level 0 se start
                );

                console.log('Data after vertical grouping:', withGrouping);
                return withGrouping;
            }

            // Ensure all children are arrays (existing function)
            function ensureChildrenAreArrays(obj) {
                if (Array.isArray(obj)) {
                    return obj.map(item => ensureChildrenAreArrays(item));
                } else if (obj && typeof obj === 'object') {
                    const newObj = {
                        ...obj
                    };

                    if (newObj.children) {
                        if (typeof newObj.children === 'object' && !Array.isArray(newObj.children)) {
                            newObj.children = Object.values(newObj.children);
                        }

                        if (Array.isArray(newObj.children)) {
                            newObj.children = newObj.children.map(child => ensureChildrenAreArrays(child));
                        } else {
                            newObj.children = [];
                        }
                    }

                    return newObj;
                }
                return obj;
            }

            // Generate node template (updated for nested groups)
            function generateNodeTemplate(content) {
                // Safety check
                if (!content) {
                    content = {
                        name: 'Unknown',
                        imageURL: 'https://i.pravatar.cc/300?img=1'
                    };
                }

                // Vertical group nodes (all levels)
                if (content.isVerticalGroup) {
                    const level = content.level || 0;
                    const colorSet = {
                        normal: getGroupColor(level),
                        hover: getGroupColor(level, true)
                    };

                    // Different icons for different levels
                    const icons = ['👥', '👨‍👩‍👧‍👦', '🏢', '🏛️', '🌐', '🔰', '⚜️'];
                    const icon = icons[level] || icons[0];

                    return `
            <div style="
                display: flex;
                flex-direction: column;
                gap: 6px;
                justify-content: center;
                align-items: center;
                height: 100%;
                padding: 10px;
                background: linear-gradient(135deg, ${colorSet.normal}, ${colorSet.hover});
                border-radius: 10px;
                color: white;
                border: 2px solid ${colorSet.normal};
                text-align: center;
                cursor: pointer;
                transition: all 0.2s ease;
                position: relative;
            " onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.2)'" 
               onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">
               
                <!-- Level indicator -->
                <div style="
                    position: absolute;
                    top: 5px;
                    right: 5px;
                    background: rgba(255,255,255,0.2);
                    border-radius: 50%;
                    width: 20px;
                    height: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 10px;
                    font-weight: bold;
                ">L${level}</div>
                
                <div style="font-size: 22px; margin-top: 10px;">${icon}</div>
                <div style="font-weight: bold; font-family: Arial; font-size: 12px; line-height: 1.2;">
                    ${content.name || 'Team'}
                </div>
                <div style="font-size: 10px; opacity: 0.9; line-height: 1.1;">
                    ${content.memberCount || 0} Members
                </div>
                <div style="font-size: 9px; opacity: 0.7;">
                    Group ${content.groupNumber || 1}/${content.totalGroups || 1}
                </div>
            </div>
        `;
                }

                // Normal employee nodes
                return `
        <div style="
            display: flex;
            flex-direction: column;
            gap: 8px;
            justify-content: center;
            align-items: center;
            height: 100%;
            padding: 10px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.2s ease;
        " onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.15)'" 
           onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 3px 10px rgba(0,0,0,0.1)'">
            <img style="
                width: 50px;
                height: 50px;
                border-radius: 50%;
                border: 2px solid #ddd;
                object-fit: cover;
            " 
                 src="${content.imageURL || 'https://i.pravatar.cc/300?img=1'}" 
                 alt="${content.name || 'Employee'}"
                 onerror="this.src='https://i.pravatar.cc/300?img=1'">
            <div style="
                font-weight: bold; 
                font-family: Arial; 
                font-size: 11px; 
                text-align: center; 
                color: #333;
                line-height: 1.2;
                max-width: 120px;
                word-wrap: break-word;
            ">
                ${content.name || 'Unknown Employee'}
            </div>
            <div style="font-size: 9px; color: #666; text-align: center; line-height: 1.1;">
                ${content.position || ''}
            </div>
            <div style="font-size: 8px; color: #888; text-align: center; font-weight: bold;">
                ${content.airport || ''}
            </div>
        </div>
    `;
            }

            // Handle node click
            function handleNodeClick(node) {
                if (!node || !node.data) return;

                console.log('Node clicked:', node);

                if (node.data.isVerticalGroup) {
                    const message =
                        `Team ${node.data.groupNumber}: ${node.data.memberCount} members (Total: ${node.data.originalCount})`;
                    console.log(message);
                    alert(message); // Temporary - aap modal use kar sakte hain
                } else if (node.data.employeeId) {
                    console.log('Employee:', node.data.name, '-', node.data.position);
                    alert(`Employee: ${node.data.name}\nPosition: ${node.data.position}\nAirport: ${node.data.airport}`);
                }
            }

            // Zoom functions (agar library support karti hai)
            function zoomIn() {
                if (tree && typeof tree.zoomIn === 'function') {
                    tree.zoomIn();
                }
            }

            function zoomOut() {
                if (tree && typeof tree.zoomOut === 'function') {
                    tree.zoomOut();
                }
            }

            function resetZoom() {
                if (tree && typeof tree.zoomToFit === 'function') {
                    tree.zoomToFit();
                }
            }

            // Safe DOM ready check
            function domReady(callback) {
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', callback);
                } else {
                    callback();
                }
            }

            // Initialize when page loads
            domReady(function() {
                console.log('DOM loaded, initializing tree...');

                // Check if required elements exist
                const treeContainer = document.getElementById('orgTree');
                const loadingElement = document.getElementById('loading');

                if (!treeContainer) {
                    console.error('Tree container (#orgTree) not found in DOM');
                    if (loadingElement) {
                        loadingElement.innerHTML =
                            '<div style="color: red; text-align: center; padding: 20px;">Error: Tree container not found.</div>';
                    }
                    return;
                }

                // Small delay to ensure everything is loaded
                setTimeout(initializeTree, 100);
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (tree && typeof tree.zoomToFit === 'function') {
                    setTimeout(() => {
                        tree.zoomToFit();
                    }, 300);
                }
            });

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
