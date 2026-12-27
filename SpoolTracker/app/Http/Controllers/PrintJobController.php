<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrintJob;
use App\Models\Filament;
use App\Models\Design;
class PrintJobController extends Controller
{
    //TASK 1 SHOW ALL THE PRINT JOBS
    public function index(Request $request)
    {
        //task3 sort by grams used or by newest
        $sort = $request ->sort == 'grams_used' ? 'grams_used' : 'print_date';
        $printJobs = PrintJob::orderby($sort, 'desc')->get();

        //task3 keep only the print of the chosen spools
        if ($request->filament)
            {
                $printJobs = $printJobs ->where('filament_id', $request->filament);
        
            }
        $printJob = new PrintJob();
        $designs = Design::all();
        $filaments = Filament::all();
        return view('print_jobs.index', compact('printJobs', 'printJob', 'designs', 'filaments'));
    }
    //3save new print
    public function store(Request $request)
    {
        //task4 validation from the server
        $request->validate([
            'design_id' => 'required|exists:designs,id',
            'filament_id' => 'required|exists:filaments,id',
            'grams_used' => 'required|integer|min:1',
            'print_date' => 'required|date|before_or_equal:today',
        ]);

        //task5 stop the print if the spool does not have enough
        $left = Filament::find($request->filament_id)->remaining();
        if ($request->grams_used > $left)
        {
         return back()->withInput()->withErrors(['grams_used' => 'Not enough filament, only ' . $left . 'g left on this spool.']);
        };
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
            'grams_used' => 'required|integer|min:1',
            'print_date' => 'required|date|before_or_equal:today',

        ]);
        $printJob = PrintJob::find($id);
         // Task 5: same check, but first give back the grams of this print
        $left = Filament::find($request->filament_id)->remaining();
        if ($request->filament_id == $printJob->filament_id) {
            $left = $left + $printJob->grams_used;
        }
        if ($request->grams_used > $left) {
            return back()->withInput()->withErrors(['grams_used' => 'Not enough filament, only ' . $left . 'g left on this spool.']);
        }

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
