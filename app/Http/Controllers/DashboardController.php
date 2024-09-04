<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $table = 'dashboard'; 
        return view('admin.dashboard', compact('table'));
    }

}
