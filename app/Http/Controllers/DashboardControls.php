<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardControls extends Controller
{
    function main(): View
    {
        return view('main');
    }
}