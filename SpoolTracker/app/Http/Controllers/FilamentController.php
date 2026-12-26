<?php

namespace App\Http\Controllers;

use app\Models\Filament;
use Illuminate\Http\Request;

class FilamentController extends Controller
{
    // task1:show the page with the forma and all of the spools
    public function index()
    {
        $filaments = new Filament();
        $filaments = $filaments->all();
        return view('filament',compact('filament','filaments'));
    }

    

}
