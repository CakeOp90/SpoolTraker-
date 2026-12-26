<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Design;
class DesignController extends Controller
{
    //task 1 shows all the design

    public function index()
    {
        $designs = Design::all();
        return view('designs', compact('designs'));
    }

    //3 save a new design 

    public function store(Request $request)
    {
        $request -> validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:255',
        ]);

        Design::create($request->all());
        return redirect()->route('designs.index')->with('message','Design has been added');
    }

    //delete
    public function destroy($id)
    {
        $design = Design::find($id);
        $design -> delete();
       return redirect()->route('designs.index')->with('message','Design has been deleted');
    }

}
