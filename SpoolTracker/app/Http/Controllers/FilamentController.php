<?php

namespace App\Http\Controllers;

use App\Models\Filament;
use Illuminate\Http\Request;

class FilamentController extends Controller
{
    // task1:show the page with the forma and all of the spools
    public function index()
    {
        $filaments = Filament::all();
        return view('filaments',compact('filaments'));
    }

    

}