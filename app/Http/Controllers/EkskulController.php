<?php

namespace App\Http\Controllers;

use App\Models\ekskul;
use Illuminate\Http\Request;

class EkskulController extends Controller
{
    public function index()
{ $data = ekskul::all();
    return view('ekskul',compact('data'));
}
}
