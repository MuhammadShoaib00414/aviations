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
                'Airlines' => [
                    'Airline' => [
                        'Airline Operator' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete',
                            'Export',
                        ],

                        'Airline Info' => [
                            'View',
                        ],
                        'Airline Service' => [
                            'View'
                        ],
                        'Airline Handling Airport' => [
                            'View',
                            'Edit'
                        ],
                    ],
                    'Services' => [
                        'Services List' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete',
                            'Export'

                        ],
                        'Services Log' => [
                            'View',
                        ],
                    ],
                    'Airline Reports' => [
                        'View'
                    ],
                    'Airline Other Operator' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                        'Export'

                    ],

                    'Airline Setting' => [
                        'Create'
                    ],
                    'Airline Detail General' => [
                        'View',
                        'Edit'
                    ],
                    'Airline Detail SLA' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airline Detail FHR' => [
                        'View',
                    ],
                    'SLA Settings' => [
                        'View',
                        'Create',
                        'Edit',
                        'Delete',
                    ],
                    'Airline Detail FHR Seattings' => [
                        'Create',
                        'View'
                    ],
                    'Airline Detail Licence Approval' => [
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Approved Staff' => [
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Airline Detail Aircraft' => [
                        'View',
                    ],
                    'Airline Detail A/C Type' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Sub Fleet' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail A/C Registration' => [
                        'Airline Detail A/C Registration Bulk Change' => [
                            'View',
                        ],
                        'Airline Detail A/C Registrations' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete'
                        ],
                        'Airline Detail A/c Registrations Show Flight' => [
                            'View'
                        ]
                    ],

                    'Airline Detail Delay Codes' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Flight Numbers' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Flight Schedule' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Detail Library' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Airline Library' => [
                        'Airline Library Attachments' => [
                            'Create',
                            'View',
                            'Delete',
                        ],
                        'Airline Library Read & Sign' => [
                            'View',
                        ]
                    ],

                    'Airline Detail Library Folder' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],

                    'Airline Detail Contact' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ]
                ],
                'Flight Position' => [
                    'View',
                ],
                'Aircraft Type' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Aircraft Registrations' => [
                    'Aircraft Registration' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],


                    'Bulk Change' => [
                        'Create',
                        'View',
                    ],
                    'Show Flight' => [
                        'View',
                        'Delete'
                    ],
                    'Engine' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                ],
                'Airports' => [
                    'Hanling Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Handling Airport Licenses Approvals',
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
                'Admin Error Inbox' => [
                    'Admin Error' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Admin Error Attachment' => [
                        'View',
                        'Edit',
                        'Delete'
                    ]
                ],
                'Error Reporting' => [
                    'Create',
                    'View',
                    'Delete',
                ],
                'Suggestion Reporting' => [
                    'Create',
                    'View',
                    'Delete',
                ],
                'Device Registration' => [
                    'Register Devices' => [
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Pending Devices' => [
                        'View',
                        'Edit',
                    ],
                    'Rejected Devices' => [
                        'View',
                        'Edit',
                        'Delete'
                    ]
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
                    ],
                    'Licenses & Approvals' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                ],

                'General Announcement' => [
                    'Announcements' => [
                        'Create',
                        'Export',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Announcement Attachment' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ]
                ],

                'Library' => [
                    'Library List' => [
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Attachment' => [
                        'Create',
                        'View',
                        'Delete',
                    ],
                    'Add Library' => [
                        'Create'

                    ],
                    'Folder Structure' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Read & Sign' => [
                        'Create',
                        'View',
                    ],
                    'Library Airline' => [
                        'View',
                    ],
                    'Library Gsrm' => [
                        'View'
                    ]
                ],
                'Logs' => [
                    'Activity Log' => [
                        'View',
                    ],
                    'Page View Log' => [
                        'View',
                    ]
                ],
                'Master Aircraft Type' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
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

                'Roles & Permissions' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                ],
                'Setting' => [
                    'Main Dashboard' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Company Settings' => [
                        'Create',
                        'View',
                    ],
                    'Notification Settings' => [
                        'View',
                        'Edit',
                    ]
                ],

                'Telephone Directory' => [
                    'Telephone Directory Airline' => [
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

                    'Staff Export' => [
                        'View',
                    ],
                    'Staff Filters' => [
                        'View',
                    ],
                    'Staff Clipboard' => [
                        'View',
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

            ],
            'Finance' => [
                'Billing Report' => [
                    'View 1' => [
                        'View',
                        'Export',
                    ],
                    'View 2' => [
                        'View',
                        'Export',

                    ],
                ],
                'Assets' => [
                    'Asset' => [
                        'Asset List' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete',
                        ],
                        'Asset Type' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete',
                        ],
                    ],
                    'Equipment' => [
                        'Equipment List' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete',
                            'Export',

                        ],
                        'Equipment Type' => [
                            'Create',
                            'View',
                            'Edit',
                            'Delete',
                        ],
                    ],
                    'Inventory Report' => [
                        'View',
                    ],
                ],

            ],
            'HR' => [
                'Add New Staff' => [
                    'Create',
                ],
                'Leave Management' => [
                    'Edit',
                    'Entitlements' => [
                        'View',

                    ],
                    'Leave Requests' => [
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'Leave Report' => [
                    'Leave List' => [
                        'Leave Detailed Report' => [
                            'Export',
                            'View',
                        ],
                        'Leave Summary Report' => [
                            'Export',
                            'View',
                        ],
                    ],
                    'Leave Dashboard',
                ],
                'Bidding Leave Report' => [
                    'View',
                ],
                'Payroll Hours Report' => [
                    'View'
                ],
                'Staff List' => [
                    'Add Staff' => [
                        'Create',
                    ],
                    'Upload Staff' => [
                        'Create',
                    ],
                    'All Current Staff' => [
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Staff By Station' => [
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Staff By Department' => [
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Terminated Staff' => [
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Deleted Staff' => [
                        'View',
                        'Edit',
                        'Delete'
                    ],
                ],
                'Staff Reports' => [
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
                    'Expiry Reports' => [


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
                    ]
                ],
                'SLA Report' => [
                    'View',
                ],
                'Staff Roster' => [
                    'Roster' => [
                        'Create',
                        'View',
                        'Edit',
                    ],
                    'Flights' => [
                        'View',
                    ],
                    'Settings' => [
                        'View'
                    ],


                ],
                'Trainigs And Office Dutie' => [
                    'Office Dutie List' => [
                        'View'
                    ],
                    'Office Dutie Create' => [
                        'Create'
                    ],
                    'Query' => [
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Condition' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Trainigs And Office Duties Log' => [
                        'View',
                    ]
                ],
                'Load And Publish' => [
                    'View',
                    'Delete',
                ],
                'Roster Report' => [
                    'View',
                ],
                'Attendance' => [
                    'Create',
                    'View',
                    'Edit',
                    'Delete',
                    'Export',
                ],
                'Staff Watch' => [
                    'Create',
                    'View',

                ],
                'Staff Planning' => [
                    'View',
                ],
                'Staff Turnover' => [
                    'View',
                ],
                'Upload Staff List' => [
                    'Create',
                ],
                'HR Settings' => [
                    'Department' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Department Organization' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete'
                    ],
                    'Department Position' => [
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
                    'Organisation' => [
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
                    'Leave Setting' => [
                        'View',
                        'Edit'
                    ],
                    'Attendance Setting' => [
                        'View',
                        'Edit'
                    ],
                    'Gender Setting' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Roster Setting' => [
                        'View',
                        'Edit',

                    ]

                ],
                'My Duties' => [
                    'View',
                    'Edit',
                ],
                'My Duties Report' => [
                    'Export',
                ],

                'Staff Profile' => [
                    'Staff Profile General Info' => [
                        'General Info Profile' => [
                            'Create',
                            'View',
                        ],
                        'General Info Detail' => [
                            'Create',
                            'View',
                        ],
                        'General Info Skills',

                    ],
                    'Staff Profile Read & Sign' => [
                        'View',
                        'Edit',
                    ],
                    'Staff Profile Service' => [
                        'View',
                        'Edit',
                    ],
                    'Staff Profile License Approvals' => [
                        'Create',
                        'View',
                    ],
                    'Staff Profile Leave Information' => [
                        'Leave Information My Leave' => [
                            'View',
                        ],
                        'Leave Information Request Leave' => [
                            'Create',
                            'View',
                        ],
                        'Leave Information Leave Entitlement' => [
                            'View',
                        ],
                        'Leave Information Employee Leave Request' => [
                            'View',
                        ],
                    ],
                    'Staff Profile Rosters / Hours' => [
                        'Rosters / Hours Duties' => [
                            'View',
                            'Edit',
                        ],
                        'Rosters / Hours Reports' => [
                            'View',
                        ],
                        'Rosters / Hours Not Available' => [
                            'Create',
                            'View',
                        ],
                        'Rosters / Hours Day Off' => [
                            'Create',
                            'View',
                        ],
                        'Rosters / Hours Attendance' => [
                            'View',
                            'Edit',
                            'Delete',
                        ],


                    ],

                    'Staff Profile Permissions' => [
                        'Permissions General' => [
                            'View',
                            'Edit',
                        ],
                        'Permissions Airline/Airport' => [
                            'Create',
                            'View',
                        ],
                        'Permissions System Access' => [
                            'View',
                        ],
                        'Permissions System Access Authorized Airports' => [
                            'Create',
                            'View',
                            'Delete',
                        ],

                        'Permissions System Access Authorized Airlines' => [
                            'Create',
                            'View',
                            'Delete',
                        ],
                    ],
                    'Staff Profile Asset Management' => [
                        'Asset Management Asset' => [
                            'View',
                        ],
                        'Asset Management Asset Accountable' => [
                            'View',
                        ],
                        'Asset Management Authorized Equipment' => [
                            'View',
                            'Edit',
                        ],
                        'Asset Management Accountable Equipment' => [
                            'View',
                            'Edit',
                        ],

                    ],

                ],

            ],
            'Operations' => [
                'GSE Watch' => [
                    'View'
                ],
                'Flight Comms'    =>  [
                    'OCC Flights'    =>  [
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
                    'Flight Comms FHR' => [
                        'View',
                        'Edit',
                    ],
                    'Flight Comms STAFF' => [
                        'View',
                        'Edit',
                    ],
                    'Flight Comms OCC' => [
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
                'IROPS' => [
                    'Delayed Flights Handling' => [
                        'View'
                    ],
                    'Cancelled Flights Handling' => [
                        'View'
                    ],
                    'Disruption' => [
                        'View'
                    ],
                ],
                'License Approval' => [
                    'License List' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'License Airline' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'License Airport' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'License GSRM' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'License Others' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ]
                ],
                'License Approval Log' => [
                    'View',
                    'Export',
                ],
                'Monthly Statics' => [
                    'View'
                ],
                'Operation Flight List' => [
                    'View'
                ],
                'Ops Report' => [
                    'View'
                ],
                'Pax Report' => [
                    'List' => [
                        'View'
                    ],
                    'PAX Report Detail' => [
                        'View',
                    ],
                ],
                'Pax Detailed Report' => [
                    'View'
                ],
                'Pax Transfer Report' => [
                    'Pax Transfer Report List' => [
                        'View'
                    ],
                    'Summary' => [
                        'View'
                    ]
                ],
                'Pts Report' => [
                    'View'
                ],
                'OCC'   =>  [
                    'Flight Schedule' => [
                        'Active' => [
                            'View'
                        ],
                        'Draft'    =>  [
                            'View',
                        ],

                        'Single Flight Schedule'    =>  [
                            'Single Flight'    =>  [
                                'View',
                            ],
                            'Single Flight Detail'    =>  [
                                'Create',
                                'View',
                                'Edit',
                                'Delete',
                            ],
                            'Single Flight Detail Delete' => [
                                'Delete'
                            ],

                        ],
                        'Create Schedule' => [
                            'Create'
                        ],
                        'Upload Schedule' => [
                            'Create'
                        ],
                    ],
                    'Delay Codes' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
                    ],
                    'Upload Delay Codes' => [
                        'Create',
                        'View',
                        'Edit',
                        'Delete',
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
                            'Edit',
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

                    'Flight Tracker'    =>  [
                        'Flight Tracker Flights'    =>  [
                            'View'
                        ],
                        'Flights Messages' => [
                            'View'
                        ],
                        'Single Airline Flight Tracker'    =>  [
                            'Single Airline Flights'    =>  [
                                'View'
                            ],
                            'Single Airline Flight Messages'    =>  [
                                'View'
                            ],
                            'Single Airline Flight PRL'    =>  [
                                'View'
                            ],
                            'Single Airline Flight PNL'    =>  [
                                'View'
                            ],
                            'Single Airline Flight MVT'    =>  [
                                'View'
                            ],
                            'Single Airline Flight LDM'    =>  [
                                'View'
                            ],
                            'Single Airline Flight LIR'    =>  [
                                'View'
                            ],
                            'Single Airline Flight CPM'    =>  [
                                'View'
                            ],

                            'Single Airline Flight PSM'    =>  [
                                'View'
                            ],
                            'Single Airline Flight PTM'    =>  [
                                'View'
                            ],
                            'Single Airline Flight LDS'    =>  [
                                'View'
                            ],
                            'Single Airline Flight NOCTOC'    =>  [
                                'View'
                            ],
                            'Single Airline Flight PAL CAL'    =>  [
                                'View'
                            ],
                            'Single Airline Flight OTHS'    =>  [
                                'View'
                            ],
                            'Single Airline Flight SOD'    =>  [
                                'View'
                            ],
                            'Single Airline Flight UCM'    =>  [
                                'View'
                            ],
                            'Single Airline Flight TPM'    =>  [
                                'View'
                            ],
                            'Single Airline Flight CREW'    =>  [
                                'View'
                            ],
                            'Single Airline Flight ACDM'    =>  [
                                'View'
                            ],
                            'Single Airline Flight History'    =>  [
                                'View'
                            ],

                        ]
                    ],
                    'Flight Watch' => [
                        'Flight Watch Flight',
                        'Flight Watch FLT',
                        'Flight Watch PRL',
                        'Flight Watch PNL',
                        'Flight Watch MVT POP',
                        'Flight Watch LDM',
                        'Flight Watch LIR',
                        'Flight Watch LDS',
                        'Flight Watch NOTOC',
                        'Flight Watch PALCAL',
                        'Flight Watch CPM',
                        'Flight Watch PSM',
                        'Flight Watch PTM',
                        'Flight Watch UCM',
                        'Flight Watch TPM',
                        'Flight Watch CREW',
                        'Flight Watch ACDM',
                        'Flight Watch OTHS',
                        'Flight Watch SOD',
                        'Flight Watch SOD',
                        'Flight Watch Flight Comms' => [
                            'View'
                        ],
                        'Flight Watch Flight Aware' => [
                            'View'
                        ],
                        'Timeline' => [
                            'View'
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
                            'Flight Details Merge Flights',
                            'Flight Details Remove Flights',
                            'Flight Details Cancel Flights',
                            'Flight Information Staff' => [
                                'Create',
                                'View',
                                'Edit',
                                'Delete'
                            ]
                        ],
                        'Flight Watch MVT' => [
                            'Flight Watch MVT Departure' => [
                                'Create',
                                'View',
                            ],
                            'Flight Watch MVT Arrival' => [
                                'Create',
                                'View',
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
                    'Networks' => [
                        'Networks Dashboard' => [
                            'View'
                        ],
                        'Networks Delayed Flights' => [
                            'View'
                        ],
                    ],
                ],
                'ULD Management' => [
                    'SCM Report' => [
                        'SCM Report List' => [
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

            ],
            'System Security' => [
                'SYSTEM CONTROL' => [
                    'System Access' => [
                        'View'
                    ],
                ],
                'Security Monitoring' => [
                    'View',
                ],
                'Security Dashboard' => [
                    'View',
                ],
                'Live Traffic' => [
                    'View',
                ],
                'Login History' => [
                    'View',
                ]

            ],
            'Safety & Security' => [
                'Safety Security' => [
                    'Create',
                    'Export',
                    'View',
                    'Edit',
                    'Delete',
                ]
            ],
        ];

        //        function insertPermission($permissionString)
        //        {
        //            $permissionArray = explode('-', $permissionString);
        //
        //            if (count($permissionArray) > 0) {
        //                if (count($permissionArray) == 1) {
        //                    $name = ucwords($permissionArray[0]);
        //                    // Check if permission exists
        //                    $exist = Permission::where('name', $name)->first();
        //                    if (empty($exist)) {
        //                        // Check if module exists
        //                        $module = Module::where('name', $name)->first();
        //                        if (empty($module)) {
        //                            // Create new module
        //                            $module = Module::create([
        //                                'parent_id' => 0,
        //                                'name' => $name,
        //                                'subname' => $name,
        //                            ]);
        //                        }
        //                        // Create permission
        //                        Permission::create([
        //                            'name' => $name,
        //                            'name_permission' => Str::slug($name),
        //                            'guard_name' => 'web',
        //                            'module_id' => $module->id ?? null,
        //                        ]);
        //                    }
        //                } else {
        //                    $abilities = ['create', 'view', 'edit', 'delete', 'export'];
        //                    $last = strtolower($permissionArray[count($permissionArray) - 1]);
        //                    $secondLast = $permissionArray[count($permissionArray) - 2];
        //
        //                    if (in_array($last, $abilities)) {
        //                        $last = ucwords($last);
        //                        // Check if module exists
        //                        $module = Module::where('name', $secondLast)->first();
        //                        if (empty($module)) {
        //                            // Create new module
        //                            $module = Module::create([
        //                                'parent_id' => 0,
        //                                'name' => $secondLast,
        //                                'subname' => $secondLast,
        //                            ]);
        //                        }
        //                        // Check if permission already exists
        //                        $permission = Permission::where('name', $secondLast . ' ' . $last)->first();
        //                        if (empty($permission)) {
        //                            // Create permission
        //                            Permission::create([
        //                                'name' => $secondLast . ' ' . $last,
        //                                'name_permission' => Str::slug($secondLast . ' ' . $last),
        //                                'guard_name' => 'web',
        //                                'module_id' => $module->id ?? null,
        //                            ]);
        //                        }
        //                    } else {
        //                        $last = ucwords($last);
        //                        // Check if sub-module exists
        //                        $module = Module::where('name', $last)->first();
        //                        if (empty($module)) {
        //                            // Check for parent module
        //                            $p_module = Module::where('name', $secondLast)->first();
        //                            // Create sub-module
        //                            $module = Module::create([
        //                                'parent_id' => $p_module->id ?? 0,
        //                                'name' => $last,
        //                                'subname' => $last,
        //                            ]);
        //                        }
        //                        // Check if permission exists
        //                        $permission = Permission::where('name', $last)->first();
        //                        if (empty($permission)) {
        //                            // Create permission
        //                            Permission::create([
        //                                'name' => $last,
        //                                'name_permission' => Str::slug($last),
        //                                'guard_name' => 'web',
        //                                'module_id' => $module->id ?? null,
        //                            ]);
        //                        }
        //                    }
        //                }
        //            }
        //        }

        function insertPermission($permissionString)
        {
            $permissionArray = explode('-', $permissionString);

            if (count($permissionArray) === 0) {
                return;
            }

            $abilities = ['create', 'view', 'edit', 'delete', 'export'];

            if (count($permissionArray) === 1) {
                // Single module with no action
                $name = ucwords($permissionArray[0]);

                // Check or create module
                $module = Module::firstOrCreate(
                    ['name' => $name],
                    ['parent_id' => 0, 'subname' => $name]
                );

                // Check or create/update permission
                Permission::updateOrCreate(
                    ['name' => $name],
                    [
                        'name_permission' => Str::slug($name),
                        'guard_name' => 'web',
                        'module_id' => $module->id,
                    ]
                );
            } else {
                $last = strtolower($permissionArray[count($permissionArray) - 1]);
                $secondLast = ucwords($permissionArray[count($permissionArray) - 2]);

                if (in_array($last, $abilities)) {
                    // Permission with action like create/view/delete
                    $action = ucwords($last);
                    $permissionName = $secondLast . ' ' . $action;

                    // Ensure module exists
                    $module = Module::firstOrCreate(
                        ['name' => $secondLast],
                        ['parent_id' => 0, 'subname' => $secondLast]
                    );

                    // Update permission
                    Permission::updateOrCreate(
                        ['name' => $permissionName],
                        [
                            'name_permission' => Str::slug($permissionName),
                            'guard_name' => 'web',
                            'module_id' => $module->id,
                        ]
                    );
                } else {
                    // Sub-module structure
                    $childName = ucwords($last);

                    // Ensure parent module exists
                    $parentModule = Module::firstOrCreate(
                        ['name' => $secondLast],
                        ['parent_id' => 0, 'subname' => $secondLast]
                    );

                    // Check if child module exists
                    $module = Module::where('name', $childName)->first();

                    if (!$module) {
                        // Create sub-module
                        $module = Module::create([
                            'parent_id' => $parentModule->id,
                            'name' => $childName,
                            'subname' => $childName,
                        ]);
                    } else {
                        // Fix parent_id if necessary
                        if ($module->parent_id !== $parentModule->id) {
                            $module->update([
                                'parent_id' => $parentModule->id
                            ]);
                        }
                    }

                    // Create or update permission for sub-module
                    Permission::updateOrCreate(
                        ['name' => $childName],
                        [
                            'name_permission' => Str::slug($childName),
                            'guard_name' => 'web',
                            'module_id' => $module->id,
                        ]
                    );
                }
            }
        }


        function iteratePermissions($permissions, $prefix = '')
        {
            foreach ($permissions as $key => $value) {
                if (is_array($value)) {
                    if (is_int($key)) {
                        $permissionString = $prefix . '-' . $value;
                        insertPermission($permissionString);
                    } else {
                        $permissionString = $prefix ? $prefix . '-' . $key : $key;
                        insertPermission($permissionString);
                        iteratePermissions($value, $permissionString);
                    }
                } else {
                    $permissionString = $prefix . '-' . $value;
                    insertPermission($permissionString);
                }
            }
        }

        iteratePermissions($permission_arrays);
    }
}
