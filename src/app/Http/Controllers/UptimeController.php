<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UptimeController extends Controller
{
    public function index()
    {
        return view('uptime.index');
    }
}
