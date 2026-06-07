<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function export()
    {
        $students = Student::all();

        $pdf = Pdf::loadView('students.pdf', compact('students'));

        return $pdf->download('students.pdf');
    }
}