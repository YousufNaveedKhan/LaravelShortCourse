<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index() {
        $students = Student::all(); 
        return view('students', compact('students'));
    }

    public function show($id) {
        $student = Student::find($id); 
        return view('student-details', compact('student'));
    }

    public function delete($id) {
        $student = Student::find($id);
        $student->delete();
        return redirect()->back();
    }
}
