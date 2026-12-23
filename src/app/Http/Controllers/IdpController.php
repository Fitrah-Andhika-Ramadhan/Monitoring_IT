<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IdpController extends Controller
{
    public function index()
    {
        return view('idp.index');
    }
}
