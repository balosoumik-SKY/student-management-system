<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('courses', compact('courses'));
    }

    public function store(Request $request)
    {
        Course::create([
            'course_name' => $request->course_name
        ]);

        return redirect('/courses');
    }
    public function create()
    {
        return view('add_course');
    }

    public function edit($id)
    {
        $course = Course::find($id);
        return view('edit_course', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::find($id);

        $course->update([
            'course_name' => $request->course_name
        ]);

        return redirect('/courses');
    }
}