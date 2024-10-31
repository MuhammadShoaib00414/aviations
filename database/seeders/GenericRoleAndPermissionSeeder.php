<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Module;
use Spatie\Permission\Exceptions\PermissionAlreadyExists;

class GenericRoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permission_arrays = [
            'Admin' => [
                'Airline' => [
                    'Airline Operator' => [
                        'Create',
                        'View',
                        'Delete',
                    ],
                    'Airline Info' => [
                        'View'
                    ],
                    'Airline Service' => [
                        'View'
                    ],
                    'Airline Handling Airport' => [
                        'View',
                        'Edit'
                    ],
                    'Services' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airline Reports' => [
                        'View'
                    ],
                    'Airline Setting' => [
                        'Create'
                    ],
                    'Airline Details' => [
                        'General' => [
                            'View',
                            'Edit'
                        ],
                        'SLA' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete',
                        ],
                        'FHR' => [
                            'View',
                        ],
                        'FHR Seattings' => [
                            'Create',
                            'View'
                        ],
                        'Licence Approval' => [
                            'View',
                            'Edit',
                            'Delete'
                        ],
                        'Approved Staff' => [
                            'View'
                        ],
                        'A/C Type' => [
                            'View'
                        ],
                        'Sub Fleet' => [
                            'View'
                        ],
                        'A/C Registration' => [
                            'View'
                        ],
                        'Delay Codes' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ],
                        'Flight Numbers' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ],
                        'Flight Schedule' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ],
                        'Library' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ],
                        'Contact' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ]

                    ]


                ],
                'Master Aircraft Type' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Aircraft Type' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Airports' => [
                    'Hanling Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Hanling Airlines' => [
                        'View',
                        'Edit',
                    ],
                    'Staff Location' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'All Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]

                ],
                'Delay Codes' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Email Notifications' => [
                    'Delay Diversion' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'FHR' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'Flight Type' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Flight Numbers' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Flight' => [
                    'Live' => [
                        'View',
                        'Delete',
                    ],
                    'Cancelled' => [
                        'View',
                        'Delete',
                    ],
                    'Removed' => [
                        'View',
                        'Delete',
                    ],
                    'Manually Created' => [
                        'View',
                        'Delete',

                    ],
                    'Auto Created' => [
                        'View',
                        'Delete',

                    ],
                ],
                'Library' => [
                    'List' => [
                        'Attach',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Add Library' => [
                        'Create'

                    ],
                    'Folder Structure' => [
                        'Create',
                        'View',
                    ],
                    'Read & Sign' => [
                        'Create',
                        'View',
                    ],
                    'Airline' => [
                        'View',
                    ]
                ],
                'License Approval' => [
                    'List' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airline' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'GSRM' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Others' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'Modules' => [
                    'Module List' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Module Map' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Edit Permissions' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'Public Holiday' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Telephone Directory' => [
                    'Airline' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Vendor / Suppliers' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Staff' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'All' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'User Admin' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'User Module' => [
                    'View',
                    'Edit',
                ],
                'Roles & Permissions' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ]
            ],
            'Finance' => [
                'Billing Report' => [
                    'View'
                ]
            ],
            'HR' => [
                'Add New Staff' => [
                    'Create',
                ],
                'Leave Management' => [
                    'Entitlements' => [
                        'View',
                        'Manage',
                        'Delete',
                    ],
                    'Leave Requests' => [
                        'View',
                        'Manage',
                        'Delete',
                    ]
                ],
                'Payroll Hours Report' => [
                    'View'
                ],
                'Staff List' => [
                    'Create',
                    'View',
                    'Manage',
                    'Delete',
                ],
                'Upload Staff' => [
                    'Create',
                ],

                'Staff reports' => [
                    'Roster & Hours Reports' => [
                        'Hours Report' => [
                            'View'
                        ],
                        'Export Roster' => [
                            'View'
                        ],
                        'Staff Allocation Report' => [
                            'View'
                        ],
                        'By Staff' => [
                            'View'
                        ],
                        'Office Duties' => [
                            'View'
                        ],
                        'By Airline' => [
                            'View'
                        ],
                        'By Flight' => [
                            'View'
                        ],
                        'By Flight Date' => [
                            'View'
                        ]
                    ],
                    'Expiry Report' => [
                        'Daily Reminder' => [
                            'View'
                        ],
                        '7 Days Reminder' => [
                            'View'
                        ],
                        '14 Days Reminder' => [
                            'View'
                        ],
                        '30 Days Reminder' => [
                            'View'
                        ],
                        '60 Days Reminder' => [
                            'View'
                        ],
                        '90 Days Reminder' => [
                            'View'
                        ]
                    ],
                    'Expiry Summary Report' => [
                        'View',
                        'Edit',
                    ]
                ],
                'Staff Roster' => [
                    'Roster' => [
                        'Create',
                        'View',
                        'Edit',
                    ],
                    'Staff List' => [
                        'View'
                    ],
                    'Flights' => [
                        'View'
                    ],
                    'Settings' => [
                        'View'
                    ],
                    'Trainigs And Office Dutie' => [
                        'List' => [
                            'View'
                        ],
                        'Create' => [
                            'Create'
                        ],
                        'Query' => [
                            'View',
                            'Edit'
                        ],
                        'Condition' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ]
                    ],
                    'Load And Publish' => [
                        'View'
                    ]
                ],
                'Staff Turnover' => [
                    'View',
                ],
                'Upload Staff list' => [
                    'Create',
                ],
                'Departments' => [
                    'Department' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Positions' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Organization' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Leave Hierarchy' => [
                        'View',
                        'Edit'
                    ],
                    'Leave Type' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Public Holiday' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Shifts' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Device Registration' => [
                        'Shifts' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ],
                        'Pending Devices' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ]
                    ],
                ],
                'Staff Watch' => [
                    'Create',
                    'View',
                    'Edit',
                    'Add New' => [
                        'Create',
                    ],
                ],
                'Organisation' => [
                    'View',
                ],
                'My Duties' => [
                    'View',
                    'Manage',
                ],
            ],
            'OCC' => [
                'Flight Comms' => [
                    'Flights' => [
                        'View'
                    ],
                    'TRC' => [
                        'View',
                        'Edit',
                    ],
                    'CHECK IN' => [
                        'View',
                        'Edit',
                    ],
                    'SSR' => [
                        'View',
                        'Edit',
                    ],
                    'ARR' => [
                        'View',
                        'Edit',
                    ],
                    'PTS' => [
                        'View',
                        'Edit',
                    ],
                    'DSR' => [
                        'View',
                        'Edit',
                    ],
                    'FHR' => [
                        'View',
                        'Edit',
                    ],
                    'STAFF' => [
                        'View',
                        'Edit',
                    ],
                    'OCC' => [
                        'View',
                        'Edit',
                    ],
                    'PIC' => [
                        'View',
                    ],
                    'MVT' => [
                        'View',
                    ],
                    'LDM' => [
                        'View',
                    ],
                    'LIR' => [
                        'View',
                    ],
                    'LDS' => [
                        'View',
                    ],
                    'NOTOC' => [
                        'View',
                    ],
                    'CPM' => [
                        'View',
                    ],
                    'PAL/CAL' => [
                        'View',
                    ],
                    'PSM' => [
                        'View',
                    ],
                    'PTM' => [
                        'View',
                    ],
                    'SOD' => [
                        'View',
                    ]
                ],
                'Flight Tracker' => [
                    'Flights' => [
                        'View'
                    ],
                    'Flights Messages' => [
                        'View'
                    ],
                    'Single Airline Flight Tracker' => [
                        'Flights' => [
                            'View'
                        ],
                        'Flight Messages' => [
                            'View'
                        ],
                        'PRL' => [
                            'View'
                        ],
                        'PNL' => [
                            'View'
                        ],
                        'MVT' => [
                            'View'
                        ],
                        'LDM' => [
                            'View'
                        ],
                        'LIR' => [
                            'View'
                        ],
                        'CPM' => [
                            'View'
                        ],
                        'CAL' => [
                            'View'
                        ],
                        'PSM' => [
                            'View'
                        ],
                        'PTM' => [
                            'View'
                        ],
                        'LDS' => [
                            'View'
                        ],
                        'NOCTOC' => [
                            'View'
                        ],
                        'ONLOAD' => [
                            'View'
                        ],
                        'OTHS' => [
                            'View'
                        ],
                        'SOD' => [
                            'View'
                        ],
                        'SOD History' => [
                            'View'
                        ]
                    ]
                ],
                'Flight Schedule' => [
                    'Active' => [
                        'View'
                    ],
                    'Draft' => [
                        'Publish',
                        'View'
                    ],
                    'Create Schedule' => [
                        'Create'
                    ],
                    'Upload Schedule' => [
                        'Create'
                    ],
                ],
                'Flight Watch' => [
                    'Timeline' => [
                        'View'
                    ],
                    'Flights' => [
                        'Departure' => [
                            'View'
                        ],
                        'Arrival' => [
                            'View'
                        ],
                        'All' => [
                            'View'
                        ]
                    ],
                    'Flight Messages' => [
                        'Messages Recieved' => [
                            'View'
                        ],
                        'Manual Entry' => [
                            'Cretae'
                        ]
                    ],
                    'Flight Information' => [
                        'Flight Details' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ],
                        'Staff' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ]
                    ],
                    'MVT' => [
                        'Departure' => [
                            'Create',
                            'View',
                            'Edit',
                        ],
                        'Arrival' => [
                            'Create',
                            'View',
                            'Edit',
                        ]
                    ],
                ],
                'Turnaround Watch' => [
                    'Turnaround Service' => [
                        'View'
                    ],
                    'Turnaround Details' => [
                        'View'
                    ],
                ],
                'Monthly Statics' => [
                    'View'
                ],
                'OPS Report' => [
                    'View'
                ],
                'Pax Report' => [
                    'List' => [
                        'View'
                    ],
                    'PAX Report Detail' => [
                        'Arrivals' => [
                            'View'
                        ],
                        'Departures' => [
                            'View'
                        ]
                    ],
                ],
                'PAX Detailed Report' => [
                    'View'
                ],
                'PTS Report' => [
                    'View'
                ],
                'Pax Transfer Report' => [
                    'List' => [
                        'View'
                    ],
                    'Summary' => [
                        'View'
                    ]
                ],
                'OTP' => [
                    'By Station' => [
                        'View'
                    ],
                    'Network' => [
                        'Dashboard' => [
                            'View'
                        ],
                        'Delayed Flights' => [
                            'View'
                        ],
                    ],
                ],
                'SCM Report' => [
                    'Create' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'SCM' => [
                        'View'
                    ],
                ],
                'ULD Reports' => [
                    'ULD Movement' => [
                        'View'
                    ],
                    'ULD Stock by type' => [
                        'View'
                    ],
                    'ULD Stock by ID' => [
                        'View'
                    ],
                    'ULD Search' => [
                        'View'
                    ],
                ]
            ],
        ];

       
       
        // $permission_arrays = [
        //     'Admin' => [
        //         'Airline' => [
        //             'Airline Operator' => [
        //                 'Create',
        //                 'View',
        //                 'Delete',
        //             ],
        //             'Airline Info' => [
        //                 'View'
        //             ],
        //             'Airline Service' => [
        //                 'View'
        //             ]
        //         ],
        //         'Master Aircraft Type' => [
        //             'Create',
        //             'View',
        //             'Edit',
        //             'Delete',
        //         ]
        //     ],
        //     'Finance' => [
        //         'Billing Report' => [
        //             'View'
        //         ]
        //     ]
        // ];
        function insertPermission($permissionString)
        {
            $permissionArray = explode('-', $permissionString);

            if (count($permissionArray) > 0) {
                try {
                    if (count($permissionArray) == 1) {
                        $permissionName = $permissionArray[0];

                        // Check if permission already exists for guard 'web'
                        $exist = Permission::where('name', $permissionName)->where('guard_name', 'web')->first();

                        if (empty($exist)) {
                            $module = Module::firstOrCreate([
                                'parent_id' => 0,
                                'name' => $permissionName,
                                'subname' => $permissionName,
                            ]);

                            Permission::create([
                                'name' => $permissionName,
                                'name_permission' => Str::slug($permissionName),
                                'guard_name' => 'web',
                                'module_id' => $module->id,
                            ]);
                        }
                    } else {
                        $abilities = ['create', 'view', 'edit', 'delete'];
                        $last = $permissionArray[count($permissionArray) - 1];
                        $secondLast = $permissionArray[count($permissionArray) - 2];

                        if (in_array(strtolower($last), $abilities)) {
                            $permissionName = $secondLast . ' ' . ucfirst($last);
                            $exist = Permission::where('name', $permissionName)->where('guard_name', 'web')->first();

                            if (empty($exist)) {
                                $module = Module::firstOrCreate([
                                    'parent_id' => 0,
                                    'name' => $secondLast,
                                    'subname' => $secondLast,
                                ]);

                                Permission::create([
                                    'name' => $permissionName,
                                    'name_permission' => Str::slug($permissionName),
                                    'guard_name' => 'web',
                                    'module_id' => $module->id,
                                ]);
                            }
                        } else {
                            $permissionName = $last;
                            $exist = Permission::where('name', $permissionName)->where('guard_name', 'web')->first();

                            if (empty($exist)) {
                                $p_module = Module::where('name', $secondLast)->first();
                                $module = Module::firstOrCreate([
                                    'parent_id' => $p_module->id ?? 0,
                                    'name' => $permissionName,
                                    'subname' => $permissionName,
                                ]);

                                Permission::create([
                                    'name' => $permissionName,
                                    'name_permission' => Str::slug($permissionName),
                                    'guard_name' => 'web',
                                    'module_id' => $module->id,
                                ]);
                            }
                        }
                    }
                } catch (PermissionAlreadyExists $e) {
                    // Log the exception or skip creation as it already exists
                    echo "Permission '{$permissionString}' already exists for guard 'web'. Skipping creation.\n";
                }
            }
        }

        function iteratePermissions($permissions, $prefix = '')
        {
            foreach ($permissions as $key => $value) {
                // Check if the value is an array
                if (is_array($value)) {
                    // If the key is numeric, skip prefixing (for sequential arrays)
                    if (is_int($key)) {
                        $permissionString = $prefix . '-' . $value;
                        insertPermission($permissionString);
                    } else {
                        // Print the current path for associative arrays
                        $permissionString = $prefix ? $prefix . '-' . $key : $key;
                        insertPermission($permissionString);
                        // Recurse into the array
                        iteratePermissions($value, $permissionString);
                    }
                } else {
                    // Print non-array values directly
                    $permissionString = $prefix . '-' . $value;
                    insertPermission($permissionString);
                }
            }
        }


        // Call the function with your array
        iteratePermissions($permission_arrays);
    }
}
