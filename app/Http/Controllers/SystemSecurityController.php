<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;

class SystemSecurityController extends Controller
{
    public function index()
    {
//        $thirtyMinutesAgo = now()->subMinutes(30);
//
//        $loginLocations = DB::table('user_logs as l1')
//            ->join('users', 'l1.user_id', '=', 'users.id')
//            ->select(
//                'l1.latitude',
//                'l1.longitude',
//                'l1.ip_address',
//                'l1.created_at',
//                'l1.event',
//                'l1.city',
//                'l1.country',
//                'users.name as user_name',
//                DB::raw('(
//                    SELECT event
//                    FROM user_logs as l2
//                    WHERE l2.user_id = l1.user_id
//                    ORDER BY l2.created_at DESC
//                    LIMIT 1
//                ) as last_event')
//            )
//            ->whereNotNull('l1.latitude')
//            ->whereNotNull('l1.longitude')
//            ->where(function($query) use ($thirtyMinutesAgo) {
//                $query->where('l1.event', '=', 'login')
//                      ->orWhere(function($q) use ($thirtyMinutesAgo) {
//                          $q->where('l1.event', '=', 'logout')
//                            ->where('l1.created_at', '>=', $thirtyMinutesAgo);
//                      });
//            })
//            ->get();


        $thirtyMinutesAgo = now()->subMinutes(30);

        $userLogs = DB::table('user_logs as l1')
            ->join('users', 'l1.user_id', '=', 'users.id')
            ->select(
                'l1.latitude',
                'l1.longitude',
                'l1.ip_address',
                'l1.created_at',
                'l1.event',
                'l1.city',
                'l1.country',
                'users.name as user_name',
                'l1.user_id'
            )
            ->whereNotNull('l1.latitude')
            ->whereNotNull('l1.longitude')
            ->where('l1.created_at', '>=', $thirtyMinutesAgo)
            ->orderBy('l1.user_id')
            ->orderByDesc('l1.created_at')
            ->get()
            ->groupBy('user_id')
            ->map(function ($logs) {
                return $logs->first(); // latest log per user
            })
            ->sortByDesc('created_at') // 👈 Sort by latest activity
            ->values();

        return view('pages.apps.security.security-dashboard', [
            'loginLocations' => $userLogs
        ]);



//        return view('pages.apps.security.security-dashboard', compact('loginLocations'));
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
            ->addColumn('login_status', function($row) {
                return '<span class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal w-95px">Successful</span>';
            })
            ->addColumn('action', function($row) {
                return '<a href="'.url('live-traffic').'" target="_blank">
                    <button type="submit" class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                        View more
                    </button>
                </a>';
            })
            ->editColumn('created_at', function($row) {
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
            ->addColumn('logout_status', function($row) {
                return '<span class="label-red rounded text-center p-1 text-light fw-normal">Logout</span>';
            })
            ->addColumn('action', function($row) {
                return '<a href="'.url('live-traffic').'" target="_blank">
                    <button type="submit" class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                        View more
                    </button>
                </a>';
            })
            ->editColumn('created_at', function($row) {
                return \Carbon\Carbon::parse($row->created_at)->format('Y-m-d H:i');
            })
            ->rawColumns(['logout_status', 'action'])
            ->make(true);
    }
}
