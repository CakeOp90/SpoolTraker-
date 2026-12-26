<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrintJob;
use App\Models\Filament;
use App\Models\Design;
class PrintJobController extends Controller
{
    //TASK 1 SHOW ALL THE PRINT JOBS
    public function index()
    {
    $printJob =new PrintJob();
    $printJobs = PrintJob::all();
    $designs = Design::all();
    $filaments = Filament::all();
    return view('print_jobs.index',compact('printJobs','printJob', 'designs', 'filaments'));
    }
    //3save new print
    public function store(Request $request)
    {
        $request->validate([
            'design_id' => 'required|exists:designs,id',
            'filament_id' => 'required|exists:filaments,id',
            'grams_used' => 'required',
            'print_date' => 'required',
        ]);

        PrintJob::create($request->all());
        return redirect()->route('print_jobs.index')->with('message', 'Print job has been added');
    }
    //task3 open the same page with one print in the form 
    public function edit($id)
    {
    $printJob =PrintJob::find($id);
    $printJobs = PrintJob::all();
    $designs = Design::all();
    $filaments = Filament::all();
    
    return view ('print_jobs.index', compact('printJobs','printJob', 'designs', 'filaments'));
    }
     //saved does changes 
    public function update (Request $request,$id)
    {
        $request->validate([
            'design_id' => 'required|exists:designs,id',
            'filament_id' => 'required|exists:filaments,id',
            'grams_used' => 'required',
            'print_date' => 'required',

        ]);
        $printJob = PrintJob::find($id);
        $printJob->update($request->all());
        return redirect()->route('print_jobs.index')->with('message','Print Job has been updated');
    }
    // Task3 delete a print
    public function destroy($id)
    {
        PrintJob::find($id)->delete();
        return redirect()->route('print_jobs.index')->with('message', 'Print job has been deleted');
    }

    



}
