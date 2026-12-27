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
            //task4 check forms 
         'material' => 'required|max:255',
            'colour' => 'required|max:255',
            'price' => 'required|numeric|min:0.01|max:999.99',
            'spool_weight' => 'required|integer|min:1|max:99999',
            'low_threshold' => 'required|integer|min:0|max:99999',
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
        //task4 check forms
        $request->validate
        ([
         'material' => 'required|max:255',
            'colour' => 'required|max:255',
            'price' => 'required|numeric|min:0.01|max:999.99',
            'spool_weight' => 'required|integer|min:1|max:99999',
            'low_threshold' => 'required|integer|min:0|max:99999',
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