<?php

namespace App\Http\Controllers\Apps;

use App\DataTables\UsersDataTable;
use App\Http\Controllers\Controller;
use App\Models\HRM\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password; // Add this at the top if not included
use Illuminate\Support\Facades\Mail;     // For sending email
use App\Mail\ResetPasswordEmail;
use Flasher\Laravel\Facade\Flasher;
use Spatie\Permission\Models\Role as ModelsRole;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(UsersDataTable $dataTable)
    {
        return $dataTable->render('pages.apps.user-management.users.list');
    }

    public function userAdminList()
    {
        $roles = ModelsRole::all();
        $employees = Employee::with('staffcompany')->with(['branch', 'department', 'designation', 'user'])->get();
        return view('pages.apps.user-management.users.list', compact('employees', 'roles'));
    }
    public function updateUserType(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $selectedAction = $request->input('action');

        if ($selectedAction === 'Reset password') {
            $user = $employee->user;

            // Generate password reset token and URL
            $token = Password::createToken($user);
            $resetLink = url('/password/reset', $token);

            // Send email with reset link
            Mail::to($user->email)->send(new ResetPasswordEmail($user, $resetLink));

            // return response()->json(['status' => 'success', 'message' => 'Password reset email has been sent.']);
            Flasher::addSuccess('Password reset email has been sent.');

            // Return JSON response for the AJAX call, including flash message status
            return response()->json(['success' => true, 'flash' => true]);
        }


        // Handle "Delete session" action for a specific user
        if ($selectedAction === 'Delete session') {
            $user = $employee->user;

            // Delete all sessions for this specific user by user_id
            DB::table('sessions')->where('user_id', $user->id)->delete();

            // return response()->json(['status' => 'success', 'message' => 'User has been logged out from all sessions.']);
            Flasher::addSuccess('User has been logged out from all sessions');

            // Return JSON response for the AJAX call, including flash message status
            return response()->json(['success' => true, 'flash' => true]);
        }

        // Handle "Block IP" action for a specific user
        if ($selectedAction === 'Block IP') {
            $user = $employee->user;
            $userIp = $request->ip(); // Get the user's current IP address

            // Insert a new record into the blocked_ips table for this specific user
            DB::table('blocked_ips')->insert([
                'ip_address' => $userIp,
                'user_id' => $user->id,
                'reason' => 'Blocked by admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // return response()->json(['status' => 'success', 'message' => 'User IP has been blocked.']);
            Flasher::addSuccess('User IP has been blocked.');

            // Return JSON response for the AJAX call, including flash message status
            return response()->json(['success' => true, 'flash' => true]);
        }

        // Handle "Delete staff" action
        if ($selectedAction === 'Delete staff') {
            $employee->is_active = 0;
            $employee->save();
            // return response()->json(['status' => 'success', 'message' => 'Employee status set to inactive.']);
            Flasher::addSuccess('Employee status set to inactive.');

            // Return JSON response for the AJAX call, including flash message status
            return response()->json(['success' => true, 'flash' => true]);
        }

        // Handle "Activate staff" action
        if ($selectedAction === 'Activate staff') {
            $employee->is_active = 1;
            $employee->save();
            // return response()->json(['status' => 'success', 'message' => 'Employee status set to active.']);
            Flasher::addSuccess('Employee status set to active.');

            // Return JSON response for the AJAX call, including flash message status
            return response()->json(['success' => true, 'flash' => true]);
        }

        // Handle "Permanent delete staff" action
        if ($selectedAction === 'Permanent delete staff') {
            $employee->delete();
            // return response()->json(['status' => 'success', 'message' => 'Employee permanently deleted.']);
            Flasher::addSuccess('Employee permanently deleted.');

            // Return JSON response for the AJAX call, including flash message status
            return response()->json(['success' => true, 'flash' => true]);
        }

        // Default action: Update user privilege
        $user = $employee->user;
        $user->type = $request->input('privilege');
        $user->save();

        // return response()->json(['status' => 'success', 'message' => 'User type updated successfully.']);
        Flasher::addSuccess('User type updated successfully.');

        // Return JSON response for the AJAX call, including flash message status
        return response()->json(['success' => true, 'flash' => true]);
    }


    public function viewUserLog($userId)
    {
        // Retrieve logs based on `user_id` from `users` table
        $logs = DB::table('user_logs')
            ->where('user_id', $userId) // Use `user_id` from `users`
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.user-logs', compact('logs'));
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
    public function show(User $user)
    {
        return view('pages.apps.user-management.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function profile()
    {
        $user = auth()->user();
        return view('pages.apps.user-management.profile', compact('user'));
    }
}
