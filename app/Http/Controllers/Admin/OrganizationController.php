<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Position;

class OrganizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $positions = Position::with('employees')->get()->groupBy('is_head');

        $departments = Department::all();

        $heads = $positions->get(1) ?? collect();
        $others = $positions->get(0) ?? collect();
        $id = 'all';

        return view('pages.apps.Department.inner-organisation', compact('heads', 'others', 'departments', 'id'));
    }
    function buildHierarchy($positions, $parentId = null)
    {
        $tree = [];

        if (!isset($positions[$parentId])) {
            return $tree;
        }

        foreach ($positions[$parentId] as $position) {
            $tree[] = [
                'id' => $position->id,
                'name' => $position->name,
                'report_to' => $position->report_to,
                'employees' => $position->employees, // Employees for this position
                'sub_positions' => $this->buildHierarchy($positions, $position->id), // Recursively build sub-hierarchy
            ];
        }

        return $tree;
    }

    public function SeprateOrganisation(Request $request, $id = null)
    {
        // Fetch positions based on department_id or get all positions if 'All' is selected
        // if ($id === 'all' || $id === null) {
        //     $positions = Position::with('employees')->get()->groupBy('is_head');
        // } else {
        //     $positions = Position::with('employees')
        //         ->where('department_id', $id)
        //         ->get()
        //         ->groupBy('is_head');
        // }
        // // Fetch all departments
        // $departments = Department::all();
        // // dd($positions);
        // // Group heads and others
        // $heads = $positions->get(1) ?? collect();
        // $others = $positions->get(0) ?? collect();
        // $positions = Position::with('employees')->where('parent_id',0)->get();

        // $parenetChild = [];
        // foreach ($positions as $position) {
        //     $p = Position::with('employees')->where('parent_id',$position->id)->first();
        //     $position['child'] = $p;
        //     $parenetChild[] = $position;

        // }
        $positions = Position::with('employees')->where('parent_id', 0)->get();

        function getHierarchy($position, $level = 0)
        {
            $children = Position::with('employees')->where('parent_id', $position->id)->get();

            $hierarchy = [];
            foreach ($children as $child) {
                $hierarchy[] = [
                    'from' => $position->name,
                    'to' => $child->name,
                    'level' => $level,
                ]; // Create parent-child relationship
                $hierarchy = array_merge($hierarchy, getHierarchy($child, $level + 1)); // Recursively get children
            }

            return $hierarchy;
        }

        // Generate the hierarchy array dynamically
        $data = [['Shareholders', 'Board']]; // Initial root data
        foreach ($positions as $position) {
            $data[] = ['Board', $position->name]; // Direct reports to Board
            $data = array_merge($data, getHierarchy($position)); // Get children dynamically
        }

        dd($data); // Check the output


        // dd($parenetChild);
        // Build hierarchical structure 
        // $hierarchy = $this->buildHierarchy($positions);

        $departments = Department::all();
        $data = [
            'data' => [
                ['Shareholders', 'Board'],
                ['Board', 'Managing Director'],
                ['Managing Director', 'CTO'],
                ['Managing Director', 'CPO'],
                ['Managing Director', 'CSO'],
                ['Managing Director', 'HR'],
                ['Managing Director', 'MD'],
                ['Managing Director', 'AMD'],
                ['AMD', 'test-1'],
                ['AMD', 'test-2'],
                ['CTO', 'Product'],
                ['CTO', 'Web'],
                ['CSO', 'Sales'],
                ['HR', 'Market'],
                ['CSO', 'Market'],
                ['HR', 'Market'],
                ['CTO', 'Market'],
            ],
            'levels' => [
                [
                    'level' => 0,
                    'color' => 'silver',
                    'dataLabels' => ['color' => 'black'],
                    'height' => 25
                ],
                [
                    'level' => 1,
                    'color' => 'silver',
                    'dataLabels' => ['color' => 'black'],
                    'height' => 25
                ],
                [
                    'level' => 2,
                    'color' => '#980104'
                ],
                [
                    'level' => 4,
                    'color' => '#359154'
                ]
            ],
            'nodes' => [
                ['id' => 'Shareholders'],
                ['id' => 'Board'],
                [
                    'id' => 'Managing Director',
                    'title' => 'Managing Director',
                    'name' => 'Grethe Hjetland',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131126/Highsoft_03862_.jpg'
                ],
                [
                    'id' => 'HR',
                    'title' => 'Finance Officer',
                    'name' => 'Anne Jorunn Fjærestad',
                    'color' => '#007ad0',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131210/Highsoft_04045_.jpg'
                ],
                [
                    'id' => 'CTO',
                    'title' => 'Finance Officer',
                    'name' => 'Christer Vasseng',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131120/Highsoft_04074_.jpg'
                ],
                [
                    'id' => 'CPO',
                    'title' => 'Finance Officer',
                    'name' => 'Torstein Hønsi',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131213/Highsoft_03998_.jpg'
                ],
                [
                    'id' => 'CSO',
                    'title' => 'Finance Officer',
                    'name' => 'Anita Nesse',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
                ],
                [
                    'id' => 'MD',
                    'title' => 'Manager Operational Safety and Quality',
                    'name' => 'Anita Nesse',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
                ],


                [
                    'id' => 'AMD',
                    'title' => 'Assistant to Managing Director',
                    'name' => 'Test 1',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
                ],

                [
                    'id' => 'test-1',
                    'title' => 'CSO',
                    'name' => 'Test',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
                ],

                [
                    'id' => 'test-2',
                    'title' => 'CSO',
                    'name' => 'Test',
                    'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
                ],


                ['id' => 'Product', 'name' => 'Product developers'],
                ['id' => 'Web', 'name' => 'Web devs, sys admin'],
                ['id' => 'Sales', 'name' => 'Sales team'],
                ['id' => 'Market', 'name' => 'Marketing team', 'column' => 5]
            ],
            'colorByPoint' => false,
            'color' => '#007ad0',
            'dataLabels' => ['color' => 'white'],
            'borderColor' => 'white',
            'nodeWidth' => 65
        ];

        // Pass the current department ID to the view
        return view('pages.apps.Department.inner-organisation', compact('departments', 'id', 'data'));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
