<?php

namespace App\Http\Controllers;

use App\Models\Student; // Pastikan ini diimpor dengan benar
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all(); // Pastikan menggunakan model Student
        return view('students.index', compact('students'));
    }
}
