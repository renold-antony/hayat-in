<?php

namespace App\Http\Controllers;

use App\Models\customer;
use Illuminate\Http\Request;

class CreateController extends Controller
{
    public function home()
    {

        $emp = customer::all();
        // return $emp;
        return view('home', ['emp' => $emp]);
    }

}
