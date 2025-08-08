<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;

class SystemSecurityController extends Controller
{
    public function index(Request $request)
    {

        // Save User Page Visit Activity

        $module = Module::where('name', 'Security Dashboard')->first();

        SaveUserVisitActivity([
            'moduleId' => $module->id,
            'action' => 'View',
            'ipAddress' => $request->ip(),
            'path' => $request->path(),
        ]);

        $thirtyMinutesAgo = now()->subMinutes(30);

//        $loginLocations = DB::table('user_logs as l1')
//            ->join('users', 'l1.user_id', '=', 'users.id')
//            ->select(
//                'l1.id',
//                'l1.user_id',
//                'l1.latitude',
//                'l1.longitude',
//                'l1.ip_address',
//                'l1.created_at',
//                'l1.event',
//                'l1.city',
//                'l1.country',
//                'users.name as user_name',
//                DB::raw('(
//                SELECT event
//                FROM user_logs as l2
//                WHERE l2.user_id = l1.user_id
//                ORDER BY l2.created_at DESC
//                LIMIT 1
//            ) as last_event')
//            )
//            ->whereNotNull('l1.latitude')
//            ->whereNotNull('l1.longitude')
//            ->where(function ($query) use ($thirtyMinutesAgo) {
//                $query->where('l1.event', '=', 'login')
//                    ->orWhere(function ($q) use ($thirtyMinutesAgo) {
//                        $q->where('l1.event', '=', 'logout')
//                            ->where('l1.created_at', '>=', $thirtyMinutesAgo);
//                    });
//            })
//            ->orderBy('l1.created_at', 'desc')
//            ->get();

        $loginLocations = DB::table('user_logs as l1')
            ->join('users', 'l1.user_id', '=', 'users.id')
            ->select(
                'l1.id',
                'l1.user_id',
                'l1.latitude',
                'l1.longitude',
                'l1.ip_address',
                'l1.created_at',
                'l1.event',
                'l1.city',
                'l1.country',
                'users.name as user_name',
                DB::raw('(
                        SELECT event FROM user_logs as l2
                        WHERE l2.user_id = l1.user_id
                        ORDER BY l2.created_at DESC
                        LIMIT 1 ) as last_event'),
                DB::raw('(
                        SELECT created_at FROM user_logs as l3
                        WHERE l3.user_id = l1.user_id
                        ORDER BY l3.created_at DESC
                        LIMIT 1 ) as last_event_time')
                )
            ->whereNotNull('l1.latitude')
            ->whereNotNull('l1.longitude')
            ->where(function ($query) {
                $query->where('l1.event', 'login')
                    ->orWhere('l1.event', 'logout');
            })
            ->whereRaw('(
                    SELECT created_at FROM user_logs as l3
                    WHERE l3.user_id = l1.user_id
                    ORDER BY l3.created_at DESC
                    LIMIT 1
                ) >= ? ', [$thirtyMinutesAgo])
            ->groupBy('l1.user_id', 'l1.latitude', 'l1.longitude', 'l1.id', 'l1.ip_address', 'l1.created_at', 'l1.event', 'l1.city', 'l1.country', 'users.name')
            ->orderBy('l1.created_at', 'desc')
            ->get();


        return view('pages.apps.security.security-dashboard', compact('loginLocations'));
    }

    public function getLoginData()
    {
        $query = DB::table('user_logs as l1')
            ->join('users', 'l1.user_id', '=', 'users.id')
            ->select(
                'users.name as user_name',
                'l1.ip_address',
                'l1.created_at',
                'l1.event'
            )
            ->where('l1.event', '=', 'login');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('login_status', function ($row) {
                return '<span class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal w-95px">Successful</span>';
            })
            ->addColumn('action', function ($row) {
                return '<a href="' . url('live-traffic') . '" target="_blank">
                    <button type="submit" class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                        View more
                    </button>
                </a>';
            })
            ->editColumn('created_at', function ($row) {
                return \Carbon\Carbon::parse($row->created_at)->format('Y-m-d H:i');
            })
            ->rawColumns(['login_status', 'action'])
            ->make(true);
    }

    public function getLogoutData()
    {
        $query = DB::table('user_logs as l1')
            ->join('users', 'l1.user_id', '=', 'users.id')
            ->select(
                'users.name as user_name',
                'l1.ip_address',
                'l1.created_at',
                'l1.event'
            )
            ->where('l1.event', '=', 'logout');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('logout_status', function ($row) {
                return '<span class="label-red rounded text-center p-1 text-light fw-normal">Logout</span>';
            })
            ->addColumn('action', function ($row) {
                return '<a href="' . url('live-traffic') . '" target="_blank">
                    <button type="submit" class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                        View more
                    </button>
                </a>';
            })
            ->editColumn('created_at', function ($row) {
                return \Carbon\Carbon::parse($row->created_at)->format('Y-m-d H:i');
            })
            ->rawColumns(['logout_status', 'action'])
            ->make(true);
    }
}
