<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(30);

        return view('admin.students.index', compact('students'))
            ->with('i', (request()->input('page', 1) - 1) * 30);
    }

    public function destroy($id)
    {
        $student = Student::find($id);
        $student->delete();

        session()->flash('success', 'Student deleted successfully.');

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
