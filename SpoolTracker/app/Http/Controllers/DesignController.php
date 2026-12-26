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
}
