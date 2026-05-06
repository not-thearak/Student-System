<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{


    public function index()
    {
        $totalStudents = Student::where('user_id', auth()->id())->count();

        return view('dashboard', compact('totalStudents'));
    }
}
