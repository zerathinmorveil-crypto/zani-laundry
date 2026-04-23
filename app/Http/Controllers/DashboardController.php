<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
{
    $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
    $sales = [120000, 150000, 100000, 180000, 200000, 170000];

    return view('dashboard', compact('labels', 'sales'));
}
}