<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Airport;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;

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

    // public function SeprateOrganisation(Request $request, $id = null)
    // {

    //     if ($id === 'all' || $id === null) {
    //         // dd('all');
    //         $positions = Position::with('children', 'employees', 'employee')
    //             ->where('parent_id', 0)
    //             ->whereNull('deleted_at')
    //             ->get();

    //     } else {
           
    //         $positions = Position::with('children', 'employees', 'employee')
    //         ->where('parent_id', 0)
    //         ->where('department_id', $id)
    //         ->whereNull('deleted_at')
    //         ->get();
          
    //     }
    //     // dd(count($positions));
    //     if (count($positions) == 0) {
    //         return redirect()->back()->with('error', 'No positions found for the selected department.');
    //     }
    //     // Fetch all departments
    //     $departments = Department::all();
    //     // $positions = Position::with('children','employees','employee')->where('parent_id', 0)->get();
    //     // dd($positions);
    //     $records = [];
    //     $data = [];
    //     $lavels = [];
    //     $nodes = [];
    //     function buildPositionHierarchy($position, &$data, &$levels, &$nodes, $parentName = null, $level = 0)
    //     {
    //         $colors = ['silver', 'blue', 'green', 'red', 'orange', 'purple', 'yellow', 'brown', 'pink', 'cyan'];
    //         if ($parentName) {
    //             // Append the relationship between parent and child
    //             $data[] = [$parentName, $position->name];
    //             if (isset($position->employee) && !empty($position->employee)) {
    //                 $avatarProfile = User::where('id', $position->employee->user_id)->first();

    //                 $airport = Airport::where('id', $avatarProfile->airport_id)->first();

    //                 if ($avatarProfile->avatar) {
    //                     $avatar = asset('uploads/avatar/' . $avatarProfile->avatar);
    //                 } else {
    //                     $avatar = asset('uploads/avatar/avatar.jpg');
    //                 }
    //                 // echo '<img src="' . $avatar . '" height="35px" class="rounded">';

    //                 $nodes[] = [
    //                     'id' => $position->name,
    //                     'title' => sprintf('(<b>%s</b>) - %s', $airport->iata_code, $position->name),
    //                     'name' => $position->employee->name,
    //                     'image' => $avatar
    //                 ];
    //             }
    //             if (isset($position->employees) && count($position->employees) > 0) {
    //                 foreach ($position->employees as $key => $employee) {
    //                     $avatarProfile = User::where('id', $position->employee->user_id)->first();
    //                     $airport = Airport::where('id', $avatarProfile->airport_id)->first();

    //                     if ($avatarProfile->avatar) {
    //                         $avatar = asset('uploads/avatar/' . $avatarProfile->avatar);
    //                     } else {
    //                         $avatar = asset('uploads/avatar/avatar.jpg');
    //                     }
    //                     $data[] = [$position->name, $employee->name];
    //                     $nodes[] = [
    //                         'id' => $employee->name,
    //                         'title' => sprintf('(<b>%s</b>) - %s', $airport->iata_code, $position->name),
    //                         'name' => $employee->name,
    //                         'image' => $avatar,
    //                     ];
    //                 }
    //             }
    //         } else {
    //             // If there is no parent, just add the name alone
    //             $data[] = [$position->name];
    //             if (isset($position->employee) && !empty($position->employee)) {
    //                 $avatarProfile = User::where('id', $position->employee->user_id)->first();
    //                 $airport = Airport::where('id', $avatarProfile->airport_id)->first();

    //                 if ($avatarProfile->avatar) {
    //                     $avatar = asset('uploads/avatar/' . $avatarProfile->avatar);
    //                 } else {
    //                     $avatar = asset('uploads/avatar/avatar.jpg');
    //                 }
    //                 $nodes[] = [
    //                     'id' => $position->name,
    //                     'title' => sprintf('(<b>%s</b>) - %s', $airport->iata_code, $position->name),
    //                     'name' => $position->employee->name,
    //                     'image' => $avatar,
    //                 ];
    //             }
    //         }

    //         if (!isset($levels[$level])) {
    //             $color = $colors[$level % count($colors)];
    //             $levels[$level] = [
    //                 'level' => $level,
    //                 'color' => $color,
    //                 'dataLabels' => ['color' => 'black'],
    //                 'height' => 100
    //             ];
    //         }

    //         // if (isset($position->employees) && count($position->employees) > 1) {
    //         //     foreach ($position->employees as $key => $employee) {
    //         //         $data[]     =   [$n,$employee->name];
    //         //         $nodes[]    =   [
    //         //             'id' => $position->name,
    //         //             'title' => $employee->name,
    //         //             'name' => $employee->name,
    //         //             'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131126/Highsoft_03862_.jpg'
    //         //         ];
    //         //     }
    //         // }

    //         foreach ($position->children as $child) {
    //             buildPositionHierarchy($child, $data, $levels, $nodes, $position->name, $level + 1);
    //         }
    //     }

    //     foreach ($positions as $position) {
    //         buildPositionHierarchy($position, $data, $levels, $nodes);
    //     }
    //     $levels = array_values($levels);
    //     // dd($nodes);
    //     $departments = Department::all();
    //     $data = [
    //         'data' => $data,
    //         'levels' => $levels,
    //         'nodes' => $nodes,
    //         // 'data' => [
    //         //     // ['Shareholders', 'Board'],
    //         //     // ['', 'Managing Director'],
    //         //     ['Managing Director3'],
    //         //     ['Managing Director', 'CPO'],
    //         //     ['Managing Director', 'CSO'],
    //         //     ['Managing Director1', 'HR'],
    //         //     ['Managing Director1', 'MD'],
    //         //     ['Managing Director1', 'AMD'],
    //         //     // ['AMD', 'test-1'],
    //         //     // ['AMD', 'test-2'],
    //         //     // ['CTO', 'Product'],
    //         //     // ['CTO', 'Web'],
    //         //     // ['CSO', 'Sales'],
    //         //     // ['HR', 'Market'],
    //         //     // ['CSO', 'Market'],
    //         //     // ['HR', 'Market'],
    //         //     // ['CTO', 'Market'],
    //         // ],
    //         // 'levels' => [
    //         //     [
    //         //         'level' => 0,
    //         //         'color' => 'silver',
    //         //         'dataLabels' => ['color' => 'black'],
    //         //         'height' => 25
    //         //     ],
    //         //     [
    //         //         'level' => 1,
    //         //         'color' => 'silver',
    //         //         'dataLabels' => ['color' => 'black'],
    //         //         'height' => 25
    //         //     ],
    //         //     [
    //         //         'level' => 2,
    //         //         'color' => '#980104'
    //         //     ],
    //         //     [
    //         //         'level' => 4,
    //         //         'color' => '#359154'
    //         //     ]
    //         // ],
    //         // 'nodes' => [
    //         //     ['id' => 'Shareholders'],
    //         //     ['id' => 'Board'],
    //         //     [
    //         //         'id' => 'Managing Director',
    //         //         'title' => 'Managing Director',
    //         //         'name' => 'Grethe Hjetland',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131126/Highsoft_03862_.jpg'
    //         //     ],
    //         //     [
    //         //         'id' => 'HR',
    //         //         'title' => 'Finance Officer',
    //         //         'name' => 'Anne Jorunn Fjærestad',
    //         //         'color' => '#007ad0',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131210/Highsoft_04045_.jpg'
    //         //     ],
    //         //     [
    //         //         'id' => 'CTO',
    //         //         'title' => 'Finance Officer',
    //         //         'name' => 'Christer Vasseng',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131120/Highsoft_04074_.jpg'
    //         //     ],
    //         //     [
    //         //         'id' => 'CPO',
    //         //         'title' => 'Finance Officer',
    //         //         'name' => 'Torstein Hønsi',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131213/Highsoft_03998_.jpg'
    //         //     ],
    //         //     [
    //         //         'id' => 'CSO',
    //         //         'title' => 'Finance Officer',
    //         //         'name' => 'Anita Nesse',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
    //         //     ],
    //         //     [
    //         //         'id' => 'MD',
    //         //         'title' => 'Manager Operational Safety and Quality',
    //         //         'name' => 'Anita Nesse',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
    //         //     ],


    //         //     [
    //         //         'id' => 'AMD',
    //         //         'title' => 'Assistant to Managing Director',
    //         //         'name' => 'Test 1',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
    //         //     ],

    //         //     [
    //         //         'id' => 'test-1',
    //         //         'title' => 'CSO',
    //         //         'name' => 'Test',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
    //         //     ],

    //         //     [
    //         //         'id' => 'test-2',
    //         //         'title' => 'CSO',
    //         //         'name' => 'Test',
    //         //         'image' => 'https://wp-assets.highcharts.com/www-highcharts-com/blog/wp-content/uploads/2020/03/17131156/Highsoft_03834_.jpg'
    //         //     ],


    //         //     ['id' => 'Product', 'name' => 'Product developers'],
    //         //     ['id' => 'Web', 'name' => 'Web devs, sys admin'],
    //         //     ['id' => 'Sales', 'name' => 'Sales team'],
    //         //     ['id' => 'Market', 'name' => 'Marketing team', 'column' => 5]
    //         // ],
    //         'colorByPoint' => true,
    //         'color' => '#007ad0',
    //         'dataLabels' => ['color' => 'white'],
    //         'borderColor' => 'white',
    //         'nodeWidth' => 90
    //     ];

    //     // Pass the current department ID to the view
    //     return view('pages.apps.Department.inner-organisation', compact('departments', 'id', 'data'));
    // }

     public function SeprateOrganisation(Request $request, $id = null)
    {
        if ($id === 'all' || $id === null) {
            $positions = Position::with('children', 'employees')
                ->where('parent_id', 0)
                ->whereNull('deleted_at')
                ->get();
        } else {
            $positions = Position::with('children', 'employees')
                ->where('parent_id', 0)
                ->where('department_id', $id)
                ->whereNull('deleted_at')
                ->get();
        }
    
        if (count($positions) == 0) {
            return redirect()->back()->with('error', 'No positions found for the selected department.');
        }

        // $data   =   [];
        // function getPositionsHierarchy($airport,&$data,$parentId = 0)
        // {
        //     $positions = Position::with('employees')
        //         ->where('parent_id', $parentId)
        //         ->whereNull('deleted_at')
        //         ->get();


        //     foreach ($positions as $position) {
        //         if (!empty($position->employees)) {
        //             $employees = $position->employees->where('airport_id',$airport->id);
        //             foreach ($employees as $key => $employee) {
        //                 $data[] = [$airport->iata_code,$employee->id];
        //             }
        //         }
        //         $position->children = getPositionsHierarchy($airport,$data,$position->id);
        //     }

        //     return $positions;
        // }

        // $h_airports = Airport::select('id','icao_code','iata_code')->where('handling_airport', 1)->get();
        // foreach ($h_airports as $key => $airport) {
        //     $positions = getPositionsHierarchy($airport,$data);
        // }

        $data = [];
$nodes = [];

function getPositionsHierarchy($airport, &$data, &$nodes, $parentId = 0, &$column)
{
    $positions = Position::with('employees')
        ->where('parent_id', $parentId)
        ->whereNull('deleted_at')
        ->get();

    foreach ($positions as $position) {
        $employees = $position->employees->where('airport_id',$airport->id);
        if (!empty($employees)) {
            foreach ($employees as $k => $employee) {
                $data[] = [(string) $airport->id, (string)$column];
                if ($k == 0 && $column == 0) {
                    $nodes[] = [
                        'id' => (string) $airport->id,
                        'title' => $employee->name, // Assuming designation exists
                        'name' => "{$airport->iata_code},{$position->name}, {$employee->name}",
                        'column' => "0"
                    ];
                } else {
                    $p = ($column - 1);
                    $nodes[] = [
                        'id' => (string) $p,
                        'title' => $employee->name, // Assuming designation exists
                        'name' => "{$airport->iata_code},{$position->name}, {$employee->name}",
                        'column' => $column
                    ];
                }
                $column = ($column + 1);
                // if ($column > 10) {
                //     return;
                // }
            }
            $column++;
        }

        // if ($column > 10) {
        //     return;
        // }

        // Recursive call to get child positions
        getPositionsHierarchy($airport, $data, $nodes, $position->id, $column);
    }
}

// Fetch all handling airports
$h_airports = Airport::select('id', 'icao_code', 'iata_code')->where('handling_airport', 1)->get();

foreach ($h_airports as $airport) {
    $parentId   =   0;
    $column     =   0;
    getPositionsHierarchy($airport, $data, $nodes,$parentId,$column);
}

echo "<pre>";
print_r($nodes);
die;
        // Usage
        // dd($data);
        $chartData = [
            'data' => $data,
            // 'levels' => $levels??[],
            'nodes' => $nodes??[],
            'colorByPoint' => true,
            'color' => '#007ad0',
            'dataLabels' => ['color' => 'white'],
            'borderColor' => 'white',
            'nodeWidth' => 60
        ];
        $departments = Department::all();
        
        return view('pages.apps.Department.inner-organisation', compact('departments', 'id', 'chartData'));
        // Airport::where)
        /*foreach ($positions as $key => $position) {
            echo $position->name;
            echo "<br>";
            if (!empty($position->employees)) {
                foreach ($position->employees as $key => $employee) {
                    echo $employee->name;
                    echo "<br>";
                }
            }
                    echo "=====<br>";
            $positions2 = Position::with('children', 'employees')
                ->where('parent_id', $position->id)
                ->whereNull('deleted_at')
                ->get();

            foreach ($positions2 as $key => $position2) {
                echo $position->name.' - '.$position2->name;
                echo "<br>";
                if (!empty($position2->employees)) {
                    foreach ($position2->employees as $key => $employee) {
                        echo $employee->name;
                        echo "<br>";
                    }
                }
                    echo "=====<br>";

                $positions3 = Position::with('children', 'employees')
                    ->where('parent_id', $position2->id)
                    ->whereNull('deleted_at')
                    ->get();
                foreach ($positions3 as $key => $position3) {
                    echo $position->name.' - '.$position2->name.' - '.$position3->name;
                    echo "<br>";

                    if (!empty($position3->employees)) {
                        foreach ($position3->employees as $key => $employee) {
                            echo $employee->name;
                            echo "<br>";
                        }
                    }
                    echo "=====<br>";
                }
            }
        }*/

        die();
        $departments = Department::all();
    
        $data = [];
        $levels = [];
        $nodes = [];
    
        $buildEmployeeHierarchy = function ($employee, $position, &$data, &$levels, &$nodes, $parentName = null, $level = 0) use (&$buildEmployeeHierarchy) {
            $colors = ['silver', 'blue', 'green', 'red', 'orange', 'purple', 'yellow', 'brown', 'pink', 'cyan'];
            
            // Add relationship to data
            if ($parentName) {
                $data[] = [$parentName, $employee->name];
            } else {
                $data[] = [$employee->name];
            }
    
            // Fetch user details and airport code
            $avatarProfile = User::where('id', $employee->user_id)->first();
            $airport = Airport::where('id', $avatarProfile->airport_id)->first();
    
            $avatar = $avatarProfile->avatar 
                ? asset('uploads/avatar/' . $avatarProfile->avatar)
                : asset('uploads/avatar/avatar.jpg');
    
            // Add node details
            $nodes[] = [
                'id' => $employee->name,
                'title' => sprintf('(<b>%s</b>) - %s', $airport->iata_code, $position->name),
                'name' => $employee->name,
                'image' => $avatar,
            ];
    
            // Set level styling
            if (!isset($levels[$level])) {
                $color = $colors[$level % count($colors)];
                $levels[$level] = [
                    'level' => $level,
                    'color' => $color,
                    'dataLabels' => ['color' => 'black'],
                    'height' => 50
                ];
            }
    
            // Process child positions
            foreach ($position->children as $childPosition) {
                foreach ($childPosition->employees as $childEmployee) {
                    $buildEmployeeHierarchy($childEmployee, $childPosition, $data, $levels, $nodes, $employee->name, $level + 1);
                }
            }
        };
    
        foreach ($positions as $position) {
            foreach ($position->employees as $employee) {
                $buildEmployeeHierarchy($employee, $position, $data, $levels, $nodes);
            }
        }
    
        $levels = array_values($levels);
    
        $chartData = [
            'data' => $data,
            'levels' => $levels,
            'nodes' => $nodes,
            'colorByPoint' => true,
            'color' => '#007ad0',
            'dataLabels' => ['color' => 'white'],
            'borderColor' => 'white',
            'nodeWidth' => 90
        ];
    
        return view('pages.apps.Department.inner-organisation', compact('departments', 'id', 'chartData'));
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
