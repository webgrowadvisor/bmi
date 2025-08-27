<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserReportExport;
use App\Models\UserReport;
use Carbon\Carbon;

class UserReportController extends Controller
{
    
    public function index(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');
        
        
        
        $query = UserReport::with('product');

        if ($start && $end) {
            $start_1 = Carbon::parse($start)->startOfDay(); // 2025-08-01 00:00:00
            $end_1 = Carbon::parse($end)->endOfDay(); 
            $query->whereBetween('created_at', [$start_1, $end_1]);
        }

        $reports = $query->latest()->paginate(20)->appends($request->query());
        
        return view('admin.user-reports.index', compact('reports', 'start', 'end'));
    }

    public function export(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;
        $start_1 = Carbon::parse($start)->startOfDay(); // 2025-08-01 00:00:00
        $end_1 = Carbon::parse($end)->endOfDay(); 

        return Excel::download(new UserReportExport($start_1, $end_1), 'user_reports.xlsx');
    }

}
