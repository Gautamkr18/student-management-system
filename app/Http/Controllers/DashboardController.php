<?php

namespace App\Http\Controllers;

use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalSections = Student::distinct('section')->count('section');

        return view('dashboard', compact('totalStudents','totalSections'));
    }
}