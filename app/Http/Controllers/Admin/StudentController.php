<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; // Tambahkan ini jika menggunakan model

class StudentController extends Controller // Pastikan extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin'); // Contoh middleware role
    }

    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }
}
