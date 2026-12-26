<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Design;
use App\Models\Filament;
use App\Models\PrintJob;
class DashboardController extends Controller
{
    //task1::show the dashboard(update now shows the low spools and the latest 5 prints)
    public function index()
    {
        $filaments = Filament::all();
        $designs = Design::all();
        $printCount = PrintJob::count();
        $printJobs = PrintJob::orderby('print_date','desc')->take(5)->get();
        return view('dashboard',compact('filaments','designs','printCount','printJobs'));
    }
}
