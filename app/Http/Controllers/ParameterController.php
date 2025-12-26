<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parameter;
use App\Models\Subject;
use App\Models\Question;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ParameterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $parameters = Parameter::latest()->paginate(5);

        return view('admin.parameters.index', compact('parameters'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $subjects = Subject::all();
        return view('admin.parameters.create')->with('subjects', $subjects);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_name' => 'required',
            'subject_code1' => 'required',
            'qno1' => 'required',
            'duration' => 'required',
            'pin' => 'required|unique:parameters',
            'start_hour' => 'required',
            'start_min' => 'required',
        ]);

        $test_name = Str::slug($request->test_name);
        $subject1 = $request->subject_code1;
        $subject2 = $request->subject_code2;
        $subject3 = $request->subject_code3;
        $subject4 = $request->subject_code4;
        $subject5 = $request->subject_code5;

        $qno1 = $request->qno1;
        $qno2 = $request->qno2;
        $qno3 = $request->qno3;
        $qno4 = $request->qno4;
        $qno5 = $request->qno5;

        $duration = $request->duration;
        $pin = $request->pin;


        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        if ($subject1) {
            $subject1_qno = Question::where('subject_code', $request->subject_code1)->where('tag', 1)->get();

            if ($qno1 > count($subject1_qno)) {
                return redirect()->back()->with('error', 'Tagged No. of questions for subject code-1 is lesser')->withInput();
            }

        }

        if ($subject2) {
            $subject2_qno = Question::where('subject_code', $request->subject_code2)->where('tag', 1)->get();

            if ($qno2 > count($subject2_qno)) {
                return redirect()->back()->with('error', 'Tagged No. of questions for subject code-2 is lesser')->withInput();
            }

        }

        if ($subject3) {
            $subject3_qno = Question::where('subject_code', $request->subject_code3)->where('tag', 1)->get();

            if ($qno3 > count($subject3_qno)) {
                return redirect()->back()->with('error', 'Tagged No. of questions for subject code-3 is lesser')->withInput();
            }

        }

        if ($subject4) {
            $subject4_qno = Question::where('subject_code', $request->subject_code4)->where('tag', 1)->get();

            if ($qno4 > count($subject4_qno)) {
                return redirect()->back()->with('error', 'Tagged No. of questions for subject code-4 is lesser')->withInput();
            }

        }

        if ($subject5) {
            $subject5_qno = Question::where('subject_code', $request->subject_code5)->where('tag', 1)->get();

            if ($qno5 > count($subject5_qno)) {
                return redirect()->back()->with('error', 'Tagged No. of questions for subject code-5 is lesser')->withInput();
            }

        }

        $parameter = new Parameter;

        $parameter->test_name = $test_name;
        $parameter->field1 = $request->subject_code1;
        $parameter->field2 = $request->subject_code2;
        $parameter->field3 = $request->subject_code3;
        $parameter->field4 = $request->subject_code4;
        $parameter->field5 = $request->subject_code5;

        $parameter->qno1 = $request->qno1;
        $parameter->qno2 = $request->qno2;
        $parameter->qno3 = $request->qno3;
        $parameter->qno4 = $request->qno4;
        $parameter->qno5 = $request->qno5;

        $parameter->duration = $request->duration;
        $parameter->pin = $request->pin;
        $parameter->start_hour = $request->start_hour;
        $parameter->start_min = $request->start_min;
        $parameter->save();

        session()->flash('success', 'Test setup created successfully.');

        return redirect()->route('parameters.index')
            ->with('success', 'Test setup created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function updateTag(Request $request)
    {
        $id = $request->id; // id of the record
        $checked = $request->checked;
        $parameter = Parameter::Where('id', $id)->first();
        if ($checked) {
            $parameter->tag = 1;
            $message = "Test is Activated";
        }
        else
        {
            $parameter->tag = 0;
            $message = "Test is Deactivated";
        }
        $parameter->save();

        /*
        // check for the record
        $parameter = Parameter::Where('id', $id)->first();
        if ($parameter) {
            if ($checked) {
                $parameter_set = Parameter::Where('tag', 1)->first();
                if (!$parameter_set) {
                    $parameter->tag = 1;
                    $parameter->save();
                }
                else
                {
                    return response()->json(['ok' => 'Some Test is already tagged. Untag it first!!!']); // Return OK to user's browser
                }
            } else {
                // uncheck
                $parameter->tag = 0;
                $parameter->save();
            }
        }*/
        return response()->json(['ok' => $message]); // Return OK to user's browser
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $parameter = Parameter::find($id);
        $parameter->delete();

        session()->flash('success', 'Test setup deleted successfully.');

        return redirect()->route('parameters.index')
            ->with('success', 'Test setup deleted successfully.');
    }

    public static function subject_name($subject_code = null)
    {
        if ($subject_code)
            return Subject::where('id', $subject_code)->first()->subject_name;
        else
            return null;
    }

    public function getSubjects(Request $request)
    {
        $id = $request->department;
        $semester = $request->semester;

        $subjects = DB::table("subjects")
            ->select('subject_code', 'subject_name')
            ->where("department_code", $id)->where("semester", $semester)
            ->get();

        return response()->json([
            'subjects' => $subjects
        ]);
    }
}
