<?php

namespace App\Http\Controllers;

use App\Models\Filament;
use Illuminate\Http\Request;

class FilamentController extends Controller
{
    // task1:show the page with the forma and all of the spools
    public function index()
    {
        $filament = new Filament();
        $filaments = Filament::all();
        return view('filaments',compact('filaments','filament'));
        
    }

    //tasdk3 save a new spool

    public function store(Request $request)
    {
        $request->validate
        ([
         'material' => 'required',
            'colour' => 'required',
            'price' => 'required',
            'spool_weight' => 'required',
            'low_threshold' => 'required',
        ]);

       Filament::create($request->all());
        return redirect()->route('filaments.index')->with('message','Spool has been added');

    }
    //task3 open the same page with one spool in the form 
     public function edit($id)
    {
        $filament = Filament::find($id);
        $filaments = Filament::all();
        return view('filaments',compact('filaments','filament'));
        
    }
    public function update(Request $request,$id)
    {
        $request->validate
        ([
         'material' => 'required',
            'colour' => 'required',
            'price' => 'required',
            'spool_weight' => 'required',
            'low_threshold' => 'required',
        ]);

        $filament = Filament::find($id);
        $filament->update($request->all());
        return redirect()->route('filaments.index')->with('message','spool has been updated');
    }

    //delete spool
    public function destroy($id)
    {
        $filament = Filament::find($id);
        $filament -> delete();
        return redirect()->route('filaments.index')->with('message','spool has been deleted');
    }

    

}