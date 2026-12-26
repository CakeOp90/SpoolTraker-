<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrintJob;
class PrintJobController extends Controller
{
    //TASK 1 SHOW ALL THE PRINT JOBS
    public function index()
    {
    $printJobs = PrintJob::all();
    return view('print_jobs.index',compact('printJobs'));
    }

}
