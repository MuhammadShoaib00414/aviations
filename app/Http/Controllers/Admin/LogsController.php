<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HRM\Employee;
use App\Models\Module;
use App\Models\User;
use App\Models\UserActivity;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogsController extends Controller
{
    public function index()
    {

        $modules = Module::orderBy('subname')->get();
        $users = User::orderBy('name')->get();

        return view('pages.apps.log.index', compact('modules', 'users'));
    }

    public function LogData(Request $request)
    {

        $query = UserActivity::with(['module', 'module.parent'])->latest();

        if ($request->has('module_id')) {
            $query->whereIn('module_id', $request->module_id);
        }

        if ($request->has('user_id')) {
            $query->whereIn('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('fromDate') && $request->filled('toDate')) {
            $query->whereDate('time', '>=', $request->fromDate)
                ->whereDate('time', '<=', $request->toDate);
        }


        $Logs = $query->get();

        $data = $Logs->map(function ($log) {
            $createdValue = json_decode($log->created_value, true);
            $updatedValue = json_decode($log->updated_value, true);
            $createdValueFormattedData = "";
            $updatedValueFormattedData = "";

            if (is_array($createdValue)) {
                foreach ($createdValue as $item) {
                    if (isset($item['key']) && isset($item['value'])) {
                        $key = str_replace('_', ' ', $item['key']);
                        $value = $item['value'];

                        if (is_bool($value)) {
                            $value = $value ? 'True' : 'False';
                        }

                        if ($value !== "" && $value !== null) {
                            if (preg_match('/^#([a-f0-9]{3}){1,2}$/i', $value)) {
                                $createdValueFormattedData .= strtoupper($key) . ": <div style='display: inline-block; width: 20px; height: 10px; background-color: " . $value . ";'></div><br>";
                            } else {
                                $createdValueFormattedData .= strtoupper($key) . ": " . $value . "<br>";
                            }
                        }
                    }
                }
            }

            if (is_array($updatedValue)) {
                foreach ($updatedValue as $item) {
                    if (isset($item['key']) && isset($item['value'])) {
                        $key = str_replace('_', ' ', $item['key']);
                        $value = $item['value'];


                        if (is_bool($value)) {
                            $value = $value ? 'True' : 'False';
                        }


                        if ($value !== "" && $value !== null) {
                            if (preg_match('/^#([a-f0-9]{3}){1,2}$/i', $value)) {

                                $updatedValueFormattedData .= strtoupper($key) . ": <div style='display: inline-block; width: 20px; height: 10px; background-color: " . $value . ";'></div><br>";
                            } else {

                                $updatedValueFormattedData .= strtoupper($key) . ": " . $value . "<br>";
                            }
                        }
                    }
                }
            }

            $action = '';

            if ($log->action == 'Created') {
                $action = '<span class="text-success">Created</span>';
            } else if ($log->action == 'Updated') {
                $action = '<span class="text-info">Updated</span>';
            } else if ($log->action == 'Deleted') {
                $action = '<span class="text-danger">Deleted</span>';
            }

            $user = User::find($log->user_id);

            $name = $log->name ? ucwords($log->name) : '-';
            $staffName = $log->staff_id ? ucwords(Employee::find($log->staff_id)?->name) : '';


            $detail = $name;
            if ($staffName && $staffName != '-') {
                $detail .= ', ' . $staffName;
            }

            return [
                'module' => $log->module?->parent?->subname ?? '-',
                'subModule' => $log->module->subname ?? '-',
                'detail' => $detail,
                'previous_value' => $updatedValueFormattedData ? $createdValueFormattedData : '-',
                'new_value' => !empty($updatedValueFormattedData) ? $updatedValueFormattedData : (!empty($createdValueFormattedData) ? $createdValueFormattedData : '-'),
                'action' => $action,
                'user' => ucwords($user->name),
                'time' => $log->time  ? Carbon::parse($log->time)->format('Y-m-d H:i') : '-',
            ];
        });

        return datatables()->of($data)
            ->addIndexColumn()
            ->rawColumns(['action', 'previous_value', 'new_value'])
            ->make(true);
    }
}
