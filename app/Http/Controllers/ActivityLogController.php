<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        // Ambil semua log terbaru
        $logs = ActivityLog::latest()->paginate(20);

        return view('activity-logs.index', compact('logs'));
    }
}
