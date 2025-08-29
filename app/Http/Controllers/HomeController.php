<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voter;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalVoters = Voter::count();
        $todayRegistered = Voter::whereDate('created_at', Carbon::today())->count();
        $attendCount = Voter::where('attended', true)->count();

        return view('home', compact('totalVoters', 'todayRegistered', 'attendCount'));
    }
}
