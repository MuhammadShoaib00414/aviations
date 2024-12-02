<?php

namespace App\Http\Controllers\HRM;

use File;
use App\Models\NOC;
use App\Models\Plan;
use App\Models\User;
use App\Models\EmployeeOffDay;
use App\Models\Asset;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Utility;
use App\Models\Webhook;
use App\Mail\UserCreate;
use App\Models\Employee;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\JoiningLetter;
use App\Rules\ValidTimeRange;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Models\GenerateOfferLetter;
use Illuminate\Support\Facades\URL;
use Lab404\Impersonate\Impersonate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\ExperienceCertificate;
use Illuminate\Support\Facades\Crypt;
use App\Models\HRM\EmployeeNotAvailability;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Services\EmployeeServiceTransection;
use App\Models\EmployeeServiceTransection as EmployeeServiceTransections;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Carbon\CarbonPeriod;
class UserController extends Controller
{

    private EmployeeServiceTransection $employeeServiceTransection;
    public function __construct()
    {
        $this->employeeServiceTransection = new EmployeeServiceTransection();
    }

    public function index()
    {
        // dd('sa');
        if (\Auth::user()->can('Manage User')) {
            $user = \Auth::user();
            if (\Auth::user()->type == 'super admin') {
                $users = User::where('created_by', '=', $user->creatorId())->where('type', '=', 'company')->with('currentPlan')->get();
                $CountUser = User::where('created_by')->get();
            } else {
                $users = User::where('created_by', '=', $user->creatorId())->where('type', '!=', 'employee')->get();
            }

            return view('user.index', compact('users'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('Create User')) {
            $user = \Auth::user();
            $roles = Role::where('created_by', '=', $user->creatorId())->where('name', '!=', 'employee')->get()->pluck('name', 'id');
            return view('user.create', compact('roles'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('Create User')) {
            $default_language = DB::table('settings')->select('value')->where('name', 'default_language')->where('created_by', \Auth::user()->creatorId())->first();

            // new company default language
            if ($default_language == null) {
                $default_language = DB::table('settings')->select('value')->where('name', 'default_language')->first();
            }

            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'email' => 'required|unique:users',
                    // 'password' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            if (!empty($request->password_switch) && $request->password_switch == 'on') {
                $validator = \Validator::make(
                    $request->all(),
                    ['password' => 'required|min:6']
                );

                if ($validator->fails()) {
                    return redirect()->back()->with('error', $validator->errors()->first());
                }
            }

            if (\Auth::user()->type == 'super admin') {
                $date = date("Y-m-d H:i:s");
                $userpassword = $request->input('password');
                $user = User::create(
                    [
                        'name' => $request['name'],
                        'email' => $request['email'],
                        'is_login_enable' => !empty($request->password_switch) && $request->password_switch == 'on' ? 1 : 0,
                        'password' => !empty($userpassword) ? Hash::make($userpassword) : null,
                        'type' => 'company',
                        'plan' => $plan = Plan::where('price', '<=', 0)->first()->id,
                        'lang' => !empty($default_language) ? $default_language->value : 'en',
                        'created_by' => \Auth::user()->id,
                        'email_verified_at' => $date,
                    ]
                );

                $user->assignRole('Company');
                $user->userDefaultData();
                $user->userDefaultDataRegister($user->id);
                GenerateOfferLetter::defaultOfferLetterRegister($user->id);
                ExperienceCertificate::defaultExpCertificatRegister($user->id);
                JoiningLetter::defaultJoiningLetterRegister($user->id);
                NOC::defaultNocCertificateRegister($user->id);
                Utility::jobStage($user->id);
                $role_r = Role::findById(2);

                //create company default roles
                Utility::MakeRole($user->id);
            } else {
                $objUser = \Auth::user()->creatorId();
                $objUser = User::find($objUser);
                $total_user = $objUser->countUsers();
                $plan = Plan::find($objUser->plan);
                $userpassword = $request->input('password');

                if ($total_user < $plan->max_users || $plan->max_users == -1) {

                    $role_r = Role::findById($request->role);
                    $date = date("Y-m-d H:i:s");
                    $user = User::create(
                        [
                            'name' => $request['name'],
                            'email' => $request['email'],
                            'is_login_enable' => !empty($request->password_switch) && $request->password_switch == 'on' ? 1 : 0,
                            'password' => !empty($userpassword) ? Hash::make($userpassword) : null,
                            'type' => $role_r->name,
                            'lang' => !empty($default_language) ? $default_language->value : 'en',
                            'created_by' => \Auth::user()->creatorId(),
                            'email_verified_at' => $date,
                        ]
                    );
                    $user->assignRole($role_r);
                } else {
                    return redirect()->back()->with('error', __('Your user limit is over, Please upgrade plan.'));
                }
            }

            $setings = Utility::settings();


            if ($setings['new_user'] == 1) {

                $uArr = [
                    'email' => $user->email,
                    'password' => $request->password,
                ];

                $resp = Utility::sendEmailTemplate('new_user', [$user->id => $user->email], $uArr);

                return redirect()->route('user.index')->with('success', __('User successfully created.') . ((!empty($resp) && $resp['is_success'] == false && !empty($resp['error'])) ? '<br> <span class="text-danger">' . $resp['error'] . '</span>' : ''));
            }
            return redirect()->route('user.index')->with('success', __('User successfully created.'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function show(User $user)
    {
        return view('profile.index');
    }

    public function edit($id)
    {
        if (\Auth::user()->can('Edit User')) {
            $user = User::find($id);
            $roles = Role::where('created_by', '=', $user->creatorId())->where('name', '!=', 'employee')->get()->pluck('name', 'id');
            return view('user.profile', compact('user', 'roles'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'email' => 'unique:users,email,' . $id,
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        if (\Auth::user()->type == 'super admin') {
            $user = User::findOrFail($id);
            $input = $request->all();
            $user->fill($input)->save();
        } else {
            $user = User::findOrFail($id);

            $role = Role::findById($request->role);
            $input = $request->all();
            $input['type'] = $role->name;
            $user->fill($input)->save();

            $user->assignRole($role);
        }

        return redirect()->route('user.index')->with('success', 'User successfully updated.');
    }


    public function destroy($id)
    {
        if (\Auth::user()->can('Delete User')) {
            $user = User::findOrFail($id);
            $sub_employee = Employee::where('created_by', $user->id)->delete();
            $sub_user = User::where('created_by', $user->id)->delete();
            $user->delete();

            return redirect()->route('user.index')->with('success', 'User successfully deleted.');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function profile()
    {
        // $userDetail = \Auth::user();
        // $assets =    Asset::where('created_by', '=', \Auth::user()->creatorId())->get();
        // return view('user.profile')->with(['userDetail', $userDetail,'assets'=>$assets]);
        $userDetail = \Auth::user();

        return view('user.profile')->with('userDetail', $userDetail);
    }
    public function updateUserProfile(Request $request)
    {
        // Fetch employee details using email

        $employeeData = Employee::where('id', $request->email)->first();

        $employeeUser = User::where('id', $employeeData->user_id)->first();
        if (!$employeeUser) {
            return response()->json(['is_success' => false, 'message' => 'Employee not found'], 404);
        }

        // Fetch associated user
        // $employeeUser = User::find($employee->user_id);
        // if (!$employeeUser) {
        //     return response()->json(['is_success' => false, 'message' => 'User not found'], 404);
        // }

        // Check for file upload and profile image key
        if ($request->hasFile('profile') && $request->user_profile_image == 'profile_image') {
            $dir = 'uploads/avatar';
            $oldImagePath = public_path($dir . '/' . $employeeUser->avatar);

            // Delete old avatar if it exists
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            // Process new file
            $file = $request->file('profile');
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;

            // Move the file to the specified directory
            $file->move(public_path($dir), $fileNameToStore);

            // Update the employee's avatar
            $employeeUser->avatar = $fileNameToStore;
            $employeeUser->save();

            return response()->json(['is_success' => true, 'message' => 'Profile updated successfully'], 200);
        }

        return response()->json(['is_success' => false, 'message' => 'No file uploaded or invalid request'], 400);
    }


    public function editprofile(Request $request)
    {

        $employee = Employee::where('email', $request->email)->first();
        //        $id = $employee['id'];
        $userDetail = \Auth::user();
        $employeeUser = User::find($employee->user_id);


        // if ($request->hasFile('profile') && $request->user_profile_image == 'profile_image') {

        //     $employeeUsers = auth()->user();
        //     $dir = 'uploads/avatar';

        //     // Get the current avatar path
        //     $oldImagePath = public_path($dir . '/' . $employeeUsers->avatar);

        //     // Delete old file if it exists
        //     if (File::exists($oldImagePath)) {
        //         File::delete($oldImagePath);
        //     }

        //     $file = $request->file('profile');
        //     $filenameWithExt = $file->getClientOriginalName();
        //     $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
        //     $extension = $file->getClientOriginalExtension();
        //     $fileNameToStore = $filename . '_' . time() . '.' . $extension;
        //     $path = public_path($dir . '/' . $fileNameToStore);

        //     // Move the file to the specified directory
        //     $file->move(public_path($dir), $fileNameToStore);
        //     if (!empty($request->profile)) {
        //         $employeeUser->avatar = $fileNameToStore;
        //     }
        //     $employeeUser->save();
        //     return response()->json(['is_success' => true], 200);
        // }

        $previousUrl = URL::previous();

        $name = $request->input('first_name') . ' ' . $request->input('last_name');
        if ($employee && $request->user_profile == 'profile_info') {
            $validator = \Validator::make(
                $request->all(),
                [
                    'first_name' => 'required',
                    'last_name' => 'required',
                    'name' => 'required',
                    'dob' => 'required',
                    'gender' => 'required',
                    'company_doj' => 'required',
                    // 'email' => 'required|unique:users',
                    // 'password' => 'required',
                    'report_id' => 'required',
                    'airports_id' => 'required'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $selectedAirportIds = $request->input('airports_id');
            // dd($selectedAirportIds);
            // Update the employee record with the new values from the request
            if ($request->contractor == 0) {
                // Save company name
                $userData['company_id'] = null;
            } else {
                // Save selected company ID
                $company = null;
            }
            $employee->update([
                'name' => $request->input('name'),
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                // 'name' =>  $name,
                'dob' => $request->input('dob'),
                'company_doj' => $request->input('company_doj'),

                'id_card_expiry' => $request->input('id_card_expiry'),
                'work_type' => $request->input('work_type'),
                'phone' => $request->input('phone'),
                'personal_mobile' => $request->input('personal_mobile'),
                'mobile_company' => $request->input('mobile_company'),
                'company' => $request->contractor == 0 ? $request->input('company') : null,
                'company_id' => $request->contractor == 1 ? $request->input('company_id') : null,
                'contractor' => $request->input('contractor'),
                'gender' => $request->input('gender'),
                'report_id' => $request->input('report_id'),
                'alternate_report_to' => $request->input('alternate_report_to'),
                'designated_approver' => $request->input('designated_approver'),
                'emergency_contact_name' => $request->input('emergency_contact_name'),
                'emergency_contact_number' => $request->input('emergency_contact_number'),
                'annual_leave' => $request['annual_leave'],
                'branch_id' => $request->branch_id,
                'department_id' => $request->department_id,
                'designation_id' => $request->designation_id,


            ]);



            // Sync the selected airports with the employee
            // $employee->airports()->sync($selectedAirportIds);

            // Optionally, you might want to add validation or error handling here
            // If the update is successful, you can redirect the user back

            $user = User::find($employee->user_id);
            $user->update([
                'airport_id' => $request->airports_id,
            ]);
            return redirect($previousUrl)->with('success', 'Profile successfully updated.');
        } elseif ($employee && $request->user_profile == 'profile_detail') {

            $employee->update([
                'tax_code' => $request->tax_code,
                'passport_no' => $request->passport_no,
                'passport_doi' => $request->passport_doi,
                'passport_dex' => $request->passport_dex,
                'staff_no' => $request->staff_no,
                'id_card_no' => $request->id_card_no,
                'cost_center' => $request->cost_center,
                'nationality' => $request->nationality,
                'place_of_birth' => $request->place_of_birth,
                'city' => $request->city,
                'address' => $request->address,
                'min_hours' => $request->min_hours,
                'max_hours' => $request->max_hours,
                'date_of_termination' => $request->date_of_termination,
                'reason_of_termination' => $request->reason_of_termination,
                'preferred_days_off' => $request->preferred_days_off,
                'user_profile' => $request->user_profile,

            ]);
            return redirect($previousUrl)->with('success', 'Profile details successfully updated.');

        } else if ($employee && $request->user_profile == 'not_work_availability') {
            // Validate incoming request data
            // $request->validate([
            //     'to_monday' => 'nullable|date_format:H:i',
            //     'from_monday' => 'nullable|date_format:H:i',
            //     'to_tuesday' => 'nullable|date_format:H:i',
            //     'from_tuesday' => 'nullable|date_format:H:i',
            //     'to_wednesday' => 'nullable|date_format:H:i',
            //     'from_wednesday' => 'nullable|date_format:H:i',
            //     'to_thursday' => 'nullable|date_format:H:i',
            //     'from_thursday' => 'nullable|date_format:H:i',
            //     'to_friday' => 'nullable|date_format:H:i',
            //     'from_friday' => 'nullable|date_format:H:i',
            //     'to_saturday' => 'nullable|date_format:H:i',
            //     'from_saturday' => 'nullable|date_format:H:i',
            //     'to_sunday' => 'nullable|date_format:H:i',
            //     'from_sunday' => 'nullable|date_format:H:i',

            // ]);
            // $requestData = $request->validate([
            //     '_token' => 'required',
            //     'days' => 'required|array',
            //     'email' => 'required|email',
            //     'staff_id' => 'required|integer',
            //     'user_profile' => 'required|string',
            // ]);
            // $email = $requestData['email'];
            // $staffId = $requestData['staff_id'];
            // $userProfile = $requestData['user_profile'];
            // EmployeeNotAvailability::where('employee_id', $staffId)
            //     ->where('time_index', '!=', 0)
            //     ->delete();

            // // Loop through each day in the days array and recreate the entries
            // foreach ($requestData['days'] as $day => $times) {
            //     foreach ($times as $timeIndex => $time) {
            //         // Validate and process each time entry
            //         $toTime = $time['to'];
            //         $fromTime = $time['from'];

            //         EmployeeNotAvailability::updateOrCreate(
            //             ['employee_id' => $staffId, 'days' => $day, 'time_index' => $timeIndex],
            //             ['to' => $toTime, 'from' => $fromTime, 'time_index' => $timeIndex]
            //         );
            //     }
            // }
            // $requestData = $request->validate([
            //     '_token' => 'required',
            //     'days' => 'required|array',
            //     'email' => 'required|email',
            //     'staff_id' => 'required|integer',
            //     'user_profile' => 'required|string',
            //     'days.*' => ['string'], // Ensure each day's entry is an array
            //     // 'days.*.*.from' => ['nullable', 'date_format:H:i'],
            //     // 'days.*.*.to' => ['nullable', 'date_format:H:i'],
            // ]);
            $validator = Validator::make(
                $request->all(),
                [
                    '_token' => 'required',
                    'days' => 'required|array',
                    'email' => 'required|email',
                    'staff_id' => 'required|integer',
                    'user_profile' => 'required|string',
                    'days.*' => ['array'], // Ensure each day's entry is an array
                    'from_date_time.*' => 'nullable|required|date',
                    'to_date_time.*' => 'nullable|required|date|after_or_equal:To Date.*',
                    'to_date_time.*.after_or_equal' => 'The To Date must be the same or later than the From Date.',

                ]
            );
            // $request->validate([
            //     'from_date_time.*' => 'nullable|required|date',
            //     'to_date_time.*' => 'nullable|required|date|after_or_equal:from_date_time.*',
            // ], [
            //     'to_date_time.*.after_or_equal' => 'The To Date must be the same or later than the From Date.',
            // ]);

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }
            $customMessages = [];

            foreach ($request->days as $day => $times) {
                $validator = Validator::make(
                    ['times' => $times],
                    ['times' => [new ValidTimeRange($day, $times)]]
                );

                if ($validator->fails()) {
                    $customMessages[$day] = $validator->errors()->first('times');
                }
            }

            if (!empty($customMessages)) {
                foreach ($customMessages as $index => $message) {
                    return redirect()->back()->with('error', $customMessages[$index]);
                }
                // return redirect()->back()->withErrors($customMessages)->withInput();
            }

            $email = $request->email;
            $staffId = $request->staff_id;
            $userProfile = $request->user_profile;

            EmployeeServiceTransections::where('employee_id', '=' , $staffId)->where('is_not_available' , '=',true)->delete();

            // Delete all time ranges with time_index not equal to 0
            EmployeeNotAvailability::where('employee_id', $staffId)
                ->where('time_index', '!=', 0)
                ->delete();
            foreach ($request->days as $day => $times) {
                foreach ($times as $timeIndex => $time) {
                    $fromTime = $time['from'];
                    $toTime = $time['to'];

                    // Skip if 'from' or 'to' is null
                    if (empty($fromTime) || empty($toTime)) {
                        continue;
                    }

                    // Save or update the availability
                    EmployeeNotAvailability::updateOrCreate(
                        ['employee_id' => $staffId, 'days' => $day, 'time_index' => $timeIndex],
                        ['to' => $toTime, 'from' => $fromTime, 'time_index' => $timeIndex]
                    );

                    // Get the matching dates for the current day
                    $daysToFind = [$day]; // Days to search for
                    $matchingDates = $this->getDatesForDaysInCurrentMonth($daysToFind);

                    // Loop through each matching date and insert a record
                    foreach ($matchingDates as $date) {
                        $this->employeeServiceTransection->saveEmployeeHistory(
                            employee_id: $staffId,
                            date: $date, // Insert each matching date individually
                            is_off: false, // Adjust as needed
                            is_leave: false, // Adjust as needed
                            is_not_available: true, // Mark as not available
                            is_partially_available: false, // Adjust based on your logic
                            partially_not_available: [
                                'to' => $toTime,
                                'from' => $fromTime,
                            ]
                        );
                    }
                }
            }

            // Loop through each day in the days array and recreate the entries
            // foreach ($request->days as $day => $times) {
            //     foreach ($times as $timeIndex => $time) {
            //         $toTime = $time['to'];
            //         $fromTime = $time['from'];

            //         EmployeeNotAvailability::updateOrCreate(
            //             ['employee_id' => $staffId, 'days' => $day, 'time_index' => $timeIndex],
            //             ['to' => $toTime, 'from' => $fromTime, 'time_index' => $timeIndex]
            //         );
            //         $daysToFind = [$day]; // Days to search for
            //         $matchingDates =   $this->getDatesForDaysInCurrentMonth($daysToFind);

            //         $this->employeeServiceTransection->saveEmployeeHistory(
            //             employee_id: $staffId,
            //             date: $matchingDates, // Use the current date or a specific one
            //             is_off: false, // Adjust as needed
            //             is_leave: false, // Adjust as needed
            //             is_not_available: true, // Mark as not available
            //             is_partially_available: false, // Adjust based on your logic
            //             partially_not_available: [
            //                 'to' => $toTime,
            //                 'from' => $fromTime,
            //             ]
            //         );

            //     }
            // }

            EmployeeNotAvailability::where('employee_id', $staffId)
                ->where('time_index', '=', 2)
                ->delete();

            $fromDateTimes = $request->input('from_date_time'); // Get 'from_date_time' array
            $toDateTimes = $request->input('to_date_time');     // Get 'to_date_time' array
            $staffId = $request->input('staff_id');            // Get 'staff_id'
            $days = $request->input('days');                  // Get 'days'

            if (is_array($fromDateTimes) && is_array($toDateTimes) && count($fromDateTimes) === count($toDateTimes)) {
                foreach ($fromDateTimes as $timeIndex => $fromdatetime) {
                    $todatetime = $toDateTimes[$timeIndex] ?? null; // Match index for 'to_date_time'
                    // Skip if either value is missing
                    if (empty($fromdatetime) || empty($todatetime)) {
                        continue;
                    }
                    $day = $days[$timeIndex] ?? null; // Match 'days' array to the current index, if applicable
                    // Parse the dates into Carbon objects
                   $fromDate = Carbon::parse($fromdatetime);
                   $toDate = Carbon::parse($todatetime);
                   // Generate all dates between the two
                    $dateRange = CarbonPeriod::create($fromDate, $toDate);
                    EmployeeNotAvailability::updateOrCreate(
                        [
                            'employee_id' => $staffId,
                            'days' => null,//$day,
                            'time_index' => $timeIndex, // Use the loop index as the time index
                        ],
                        [
                            'from_date_time' => $fromdatetime,
                            'to_date_time' => $todatetime,
                            'time_index' => 2,
                        ]
                    );
                    // $this->employeeServiceTransection->saveEmployeeHistory(
                    //     employee_id: $staffId,
                    //     date: $date, // Insert each matching date individually
                    //     is_off: false, // Adjust as needed
                    //     is_leave: false, // Adjust as needed
                    //     is_not_available: true, // Mark as not available
                    //     is_partially_available: false, // Adjust based on your logic
                    //     partially_not_available: [
                    //         'to' => $toTime,
                    //         'from' => $fromTime,
                    //     ]
                    // );

                    foreach ($dateRange as $date) {
                        $this->employeeServiceTransection->saveEmployeeHistory(
                            employee_id: $staffId,
                            date: $date->toDateString(), // Insert each matching date individually
                            is_off: false, // Adjust as needed
                            is_leave: false, // Adjust as needed
                            is_not_available: true, // Mark as not available
                            is_partially_available: false, // Adjust based on your logic
                            partially_not_available: null
                        );
                    }


                }
            } else {
                // Handle invalid or mismatched input
                // throw new \Exception('Invalid input: from_date_time or to_date_time is not an array or counts do not match.');
            }




            return redirect($previousUrl)->with(['success' => 'Employee Not availability updated successfully']);
        } else if ($employee && $request->user_profile == 'day_off') {
            $requestDays = $request->input('days'); // Retrieve 'days' array from request
            $employeeId = $request->input('employee_id'); // Retrieve 'employee_id'
            
            $data = [
                'off_days' => $request->days, // No need to use json_encode here
            ];
            EmployeeServiceTransections::where('employee_id', '=' ,  $request->employee_id)->where('is_off' , '=',true)->delete();
          
            EmployeeOffDay::updateOrCreate(
                ['employee_id' => $request->employee_id], // Condition to check if the record exists
                $data // Data to update or insert
            );
            if (empty($requestDays)) {
                return redirect($previousUrl)->with('error', 'No days provided for processing.');
              
            }
            $matchingDates = $this->getDatesForDaysInCurrentMonth($requestDays);

            foreach ($matchingDates as $date) {
                $this->employeeServiceTransection->saveEmployeeHistory(
                    employee_id: $employeeId,
                    date: $date, // Insert each matching date
                    is_off: true, // Mark as off
                    is_leave: false, // Not a leave day
                    is_not_available: false, // Available but marked off
                    is_partially_available: false, // No partial availability
                    partially_not_available: null // No additional details
                );
            }

            return redirect($previousUrl)->with('success', 'Off Day successfully updated.');
        } else {
            // If the employee record does not exist, you can handle this case accordingly
            return redirect()->back()->with('error', 'Employee not found.');
        }

        // return redirect()->back()->with(
        //     'success',
        //     'Profile successfully updated.'
        // );
        // return redirect($previousUrl)->with('success', 'Profile successfully updated.');

    }

    function getDatesForDaysInCurrentMonth(array $days)
    {
        // Normalize input days to lowercase for comparison
        $days = array_map('strtolower', $days);

        // Get the first and last days of the current month
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Create a period from the first to the last day of the month
        $period = CarbonPeriod::create($startOfMonth, $endOfMonth);

        $matchingDates = [];

        // Iterate through each day in the period
        foreach ($period as $date) {
            // Check if the current day matches the input days
            if (in_array(strtolower($date->format('l')), $days)) {
                $matchingDates[] = $date->toDateString(); // Add the date to the array
            }
        }

        return $matchingDates;
    }



    public function editprofileuser(Request $request)
    {
        $userDetail = \Auth::user();
        $user = User::findOrFail($userDetail['id']);

        $validator = \Validator::make(
            $request->all(),
            [
                'name' => 'required|max:120',
                'email' => 'required|email|unique:users,email,' . $userDetail['id'],
                // 'profile' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        if ($request->hasFile('profile')) {
            $filenameWithExt = $request->file('profile')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('profile')->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;


            $dir = 'uploads/avatar';

            $image_path = $dir . $userDetail['avatar'];

            if (File::exists($image_path)) {
                File::delete($image_path);
            }
            $url = '';
            $filenameWithExt = $request->file('profile')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('profile')->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;

            $paths = $request->file('profile')->storeAs($dir, $fileNameToStore, 'public');
            // dd($path);
            $path = Utility::upload_file($request, 'profile', $fileNameToStore, $dir, []);

            if ($path['flag'] == 1) {
                $url = $path['url'];
            } else {
                return redirect()->route('profile', \Auth::user()->id)->with('error', __($path['msg']));
            }
        }

        if (!empty($request->profile)) {
            $user['avatar'] = $fileNameToStore;
        }
        $user['name'] = $request['name'];
        $user['email'] = $request['email'];
        $user->save();

        if (\Auth::user()->type == 'employee') {
            $employee = Employee::where('user_id', $user->id)->first();
            $employee->email = $request['email'];
            $employee->save();
        }

        return redirect()->back()->with(
            'success',
            'Profile successfully updated.'
        );
    }
    public function userprofile()
    {
        $userDetail = \Auth::user();

        return view('user.profile')->with('userDetail', $userDetail);
    }

    public function LoginManage($id)
    {
        $eId = \Crypt::decrypt($id);
        $user = User::find($eId);
        if ($user->is_login_enable == 1) {
            $user->is_login_enable = 0;
            $user->save();
            return redirect()->route('user.index')->with('success', 'User login disable successfully.');
        } else {
            $user->is_login_enable = 1;
            $user->save();
            return redirect()->route('user.index')->with('success', 'User login enable successfully.');
        }
    }

    public function userPassword($id)
    {
        $eId = \Crypt::decrypt($id);

        $user = User::find($eId);

        $employee = User::where('id', $eId)->first();

        return view('user.reset', compact('user', 'employee'));
    }

    public function userPasswordReset(Request $request, $id)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'password' => 'required|confirmed|same:password_confirmation',
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }


        $user = User::where('id', $id)->first();
        $user->forceFill([
            'password' => Hash::make($request->password),
            'is_login_enable' => 1,
        ])->save();

        return redirect()->route('user.index')->with(
            'success',
            'User Password successfully updated.'
        );
    }


    public function updatePassword(Request $request)
    {
        if (\Auth::Check()) {
            $request->validate(
                [
                    'current_password' => 'required',
                    'new_password' => 'required|min:6',
                    'confirm_password' => 'required|same:new_password',
                ]
            );
            $objUser = Auth::user();
            $request_data = $request->All();
            $current_password = $objUser->password;
            if (Hash::check($request_data['current_password'], $current_password)) {
                $user_id = Auth::User()->id;
                $obj_user = User::find($user_id);
                $obj_user->password = Hash::make($request_data['new_password']);
                ;
                $obj_user->save();

                return redirect()->route('profile', $objUser->id)->with('success', __('Password successfully updated.'));
            } else {
                return redirect()->route('profile', $objUser->id)->with('error', __('Please enter correct current password.'));
            }
        } else {
            return redirect()->route('profile', \Auth::user()->id)->with('error', __('Something is wrong.'));
        }
    }


    public function upgradePlan($user_id)
    {
        $user = User::find($user_id);

        $plans = Plan::get();

        return view('user.plan', compact('user', 'plans'));
    }

    public function activePlan($user_id, $plan_id)
    {
        $admin_payment_setting = Utility::getAdminPaymentSetting();
        $user = User::find($user_id);
        $assignPlan = $user->assignPlan($plan_id);
        $plan = Plan::find($plan_id);
        if ($assignPlan['is_success'] == true && !empty($plan)) {
            $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
            Order::create(
                [
                    'order_id' => $orderID,
                    'name' => null,
                    'card_number' => null,
                    'card_exp_month' => null,
                    'card_exp_year' => null,
                    'plan_name' => $plan->name,
                    'plan_id' => $plan->id,
                    'price' => $plan->price,
                    'price_currency' => !empty($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : '$',
                    'txn_id' => '',
                    'payment_status' => 'succeeded',
                    'receipt' => null,
                    'user_id' => $user->id,
                ]
            );

            return redirect()->back()->with('success', 'Plan successfully upgraded.');
        } else {
            return redirect()->back()->with('error', 'Plan fail to upgrade.');
        }
    }

    public function notificationSeen($user_id)
    {
        Notification::where('user_id', '=', $user_id)->update(['is_read' => 1]);

        return response()->json(['is_success' => true], 200);
    }

    public function LoginWithCompany(Request $request, User $user, $id)
    {
        $user = User::find($id);
        if ($user && auth()->check()) {
            Impersonate::take($request->user(), $user);
            return redirect('/home');
        }
    }

    public function ExitCompany(Request $request)
    {
        \Auth::user()->leaveImpersonation($request->user());
        return redirect('/home');
    }

    public function CompnayInfo($id)
    {
        if (!empty($id)) {
            $data = $this->userCounter($id);
            if ($data['is_success']) {
                $users_data = $data['response']['users_data'];
                return view('user.companyinfo', compact('id', 'users_data'));
            }
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function UserUnable(Request $request)
    {
        if (!empty($request->id) && !empty($request->company_id)) {
            if ($request->name == 'user') {
                User::where('id', $request->id)->update(['is_disable' => $request->is_disable]);
                $data = $this->userCounter($request->company_id);
            }
            if ($data['is_success']) {
                $users_data = $data['response']['users_data'];
            }
            if ($request->is_disable == 1) {

                return response()->json(['success' => __('Successfully Unable.'), 'users_data' => $users_data]);
            } else {
                return response()->json(['success' => __('Successfully Disable.'), 'users_data' => $users_data]);
            }
        }
        return response()->json('error');
    }

    public function userCounter($id)
    {
        $response = [];

        if (!empty($id)) {
            $users = User::where('created_by', $id)
                ->selectRaw('COUNT(*) as total_users, SUM(CASE WHEN is_disable = 0 THEN 1 ELSE 0 END) as disable_users, SUM(CASE WHEN is_disable = 1 THEN 1 ELSE 0 END) as active_users')
                ->first();

            $users_data = [
                'user_id' => !empty($id) ? $id : 0,
                'total_users' => !empty($users->total_users) ? $users->total_users : 0,
                'disable_users' => !empty($users->disable_users) ? $users->disable_users : 0,
                'active_users' => !empty($users->active_users) ? $users->active_users : 0,
            ];

            $response['users_data'] = $users_data;

            return [
                'is_success' => true,
                'response' => $response,
            ];
        }

        return [
            'is_success' => false,
            'error' => 'User ID is invalid.',
        ];
    }

    public function impersonate(User $user)
    {
        if ($this->impersonateUser($user)) {
            return redirect('dashboard');
        } else {
            return redirect()->route('users.index')->with('error', 'Something went wrong.');
        }
    }

    public function stopImpersonate()
    {
        if ($this->stopImpersonateUser()) {
            return redirect('dashboard');
        } else {
            return redirect()->route('dashboard')->with('error', 'Something went wrong.');
        }
    }

    public function impersonateUser(User $user)
    {
        session(['adminId' => auth()->id()]);
        auth()->login($user);
        return true;
    }

    public function stopImpersonateUser()
    {
        auth()->logout();
        auth()->loginUsingId(session('adminId'));
        session()->forget('adminId');
        return true;
    }
    public function deleteAvatar($id)
    {
        // dd($id);
        $user = User::find($id);

        if ($user && $user->avatar) {
            // Delete the image file from the server
            $imagePath = public_path('uploads/avatar/' . $user->avatar);
            if (file_exists($imagePath)) {
                unlink($imagePath);  // Delete the file
            }
            // Remove the image path from the database
            $user->avatar = null;
            $user->save();
            // return redirect()->back()->with('success', 'File uploaded successfully.');`
            session()->flash('success', 'Avatar deleted successfully.');

            return response()->json(['success' => true]);
        }
        session()->flash('error', 'No avatar to delete.');

        return response()->json(['success' => true]);
        // return response()->json(['success' => 'User or image not found']);
    }
}
