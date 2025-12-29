<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Students;

class StudentController extends Controller
{
    public function index()
    {
        $students = Students::all();
        return view('students', compact('students'));
    }

    public function show($id)
    {
        $student = Students::find($id);
        return view('student-details', compact('student'));
    }

    public function delete($id)
    {
        $student = Students::find($id);
        $student->delete();
        return redirect()->back();
    }

    public function create() {
        return view('add-student');
    }

    public function store(Request $request) {
        Students::create($request->all());
        return redirect('/students');
    }

    public function edit($id) {
        $student = Students::find($id); 
        return view('edit-student', compact('student'));
    }

    public function update(Request $request, $id) {
        $student = Students::find($id); 
        $student->update($request->all());
        return redirect('/student/' . $id);
    }
}
