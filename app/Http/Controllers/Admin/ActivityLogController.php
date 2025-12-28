<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('activity_type')) {
            $query->byActivityType($request->activity_type);
        }

        if ($request->filled('module')) {
            $query->byModule($request->module);
        }

        if ($request->filled('user_id')) {
            $query->byUser($request->user_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->byDateRange($request->start_date, $request->end_date);
        }

        $activityLogs = $query->latest()->paginate(50);

        return view('admin.activity-logs.index', compact('activityLogs'));
    }

    public function show(ActivityLog $log)
    {
        $log->load('user', 'subject');

        return view('admin.activity-logs.show', compact('log'));
    }
}
