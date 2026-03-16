<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function store(Request $request)
    {
        Student::create([
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'dob' => $request->dob,
        ]);

        return redirect()->back()->with('success','Student Added Successfully');
    }

    public function index()
    {
        $students = Student::all();
        return view('students', compact('students'));
    }

    public function edit($id)
        {
            $student = Student::find($id);
            return view('edit_student', compact('student'));
        }

    public function update(Request $request, $id)

        {   $student = Student::find($id);

            $student->update([
                'fullname' => $request->fullname,
                'phone' => $request->phone,
                'dob' => $request->dob
            ]);

    return redirect('/students');
}

    public function delete($id)
        {
            Student::find($id)->delete();
            return redirect('/students');
        }
}
