<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VotersExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Voter::query();

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        $voters = $query->paginate(15);

        // Get distinct districts and states for filter dropdowns
        $districts = Voter::select('district')->distinct()->pluck('district');
        $states = Voter::select('state')->distinct()->pluck('state');

        return view('reports.voters', compact('voters', 'districts', 'states'));
    }

    public function export(Request $request)
    {
        return Excel::download(new VotersExport($request->district, $request->state), 'voters_report.xlsx');
    }
}
