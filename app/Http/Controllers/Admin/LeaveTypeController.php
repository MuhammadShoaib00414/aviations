<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HRM\Leave;
use App\Models\HRM\LeaveType;
use Illuminate\Http\Request;


class LeaveTypeController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('Leave Type')) {

            $leaveTypes = LeaveType::where('created_by', '=', \Auth::user()->id)->get();

            return view('pages.apps.leave-type.index', compact('leaveTypes'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {

        if (\Auth::user()->can('Create Leave Type')) {
            return view('leavetype.create');
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {

//        if (\Auth::user()->can('Create Leave Type')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'title' => 'required',
                    'days' => 'required|gt:0',
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $leaveType             = new LeaveType();
            $leaveType->title      = $request->title;
            $leaveType->days       = $request->days;
            $leaveType->created_by = \Auth::id();
            $leaveType->save();
            return redirect()->back()->with('success', 'LeaveType  successfully created.');
//        } else {
//            return redirect()->back()->with('error', __('Permission denied.'));
//        }
    }



    public function update(Request $request, LeaveType $leaveType)
    {
        if (\Auth::user()->can('Edit Leave Type')) {
            if ($leaveType->created_by == \Auth::id()) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'title' => 'required',
                        'days' => 'required',
                    ]
                );

                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                $leaveType->title = $request->title;
                $leaveType->days  = $request->days;
                $leaveType->save();
                return redirect()->back()->with('success', 'Leave Type successfully updated.');

                 } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy(LeaveType $leaveType,$id)
    {

        $leaveType = LeaveType::find($id);

        if (\Auth::user()->can('Delete Leave Type')) {
            if ($leaveType->created_by == \Auth::user()->id) {

                $leave     = Leave::where('leave_type_id', $id)->get();
                // dd($leave);
                if (count($leave) == 0) {
                    $leaveType->delete();
                } else {
                    return redirect()->back()->with('error', 'This leave Type has leave. Please remove the leave from this leave Type.');
                }
                return redirect()->back()->with('success', 'Leave Type successfully deleted.');
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
