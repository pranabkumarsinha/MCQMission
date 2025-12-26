<?php

namespace App\Http\Controllers;

use App\Models\Buffer;
use App\Models\Parameter;
use App\Models\Question;
use App\Models\Result;
use App\Models\Student;
use App\Models\Timecalculator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class TestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('test.index');
    }

    public function register()
    {
        return view('test.register');
    }

    public function post(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'roll_no' => 'required|unique:students,roll_no',
            'email' => 'required',
            'mobile' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $student = new Student;
        $student->name = $request->name;
        $student->roll_no = $request->roll_no;
        $student->email = $request->email;
        $student->mobile = $request->mobile;
        $student->password = $request->password;
        $student->save();

        return redirect()->route('test.index');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'roll_no' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $student = Student::where('roll_no', $request->roll_no)->where('password', $request->password)->first();
        if ($student) {
            Session::put('roll_no', $request->roll_no);
            Session::put('name', $student->name);

            if (empty(Session::get('roll_no')) || (empty(Session::get('name')))) {
                return view('errors.404');
            }

            // if (($roll_no == null) || ($password == null)) {
            //     return redirect()->back()->with('error', 'Invalid login credentials !!!');
            // }
            return redirect()->route('test.view_passkey');
        } else {
            return redirect()->back()->with('error', 'Invalid login credentials !!!');
        }
    }

    public function view_passkey()
    {
        $parameters = Parameter::all();

        return view('test.passkey')->with('parameters', $parameters);
    }

    public function validate_passkey(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_id' => 'required',
            'passkey' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $test_id = $request->test_id;
        $parameter = Parameter::where('id', $test_id)->first();
        if ($parameter) {
            if ($parameter->tag == 1) {
                if ($parameter->pin == $request->passkey) {
                    Session::put('test_id', $parameter->id);
                    Session::put('duration', $parameter->duration);

                    if (empty(Session::get('roll_no')) || (empty(Session::get('name')))) {
                        return view('errors.404');
                    }

                    return redirect()->route('test.view_instructions');
                } else {
                    return redirect()->back()->with('error', 'Invalid Test Passkey !!!');
                }
            } else {
                return redirect()->back()->with('error', 'Test is not Activated !!!');
            }
        } else {
            return redirect()->back()->with('error', 'No Test in Setup !!!');
        }
    }

    public function view_instructions()
    {
        $test_id = Session::get('test_id');
        $parameter = Parameter::where('id', $test_id)->first();

        if ($parameter) {
            $totalQuestions = $parameter->qno1 + $parameter->qno2 + $parameter->qno3 + $parameter->qno4 + $parameter->qno5;
            $duration = $parameter->duration;
        } else {
            $totalQuestions = 0;
            $duration = 0;
        }

        return view('test.instructions')->with('totalQuestions', $totalQuestions)->with('duration', $duration);
    }

    public function init()
    {
        $roll_no = Session::get('roll_no');
        $name = Session::get('name');
        $duration = Session::get('duration');
        $test_id = Session::get('test_id');

        if (empty(Session::get('roll_no')) || (empty(Session::get('name')))) {
            return view('errors.404');
        }

        $parameter = Parameter::where('id', $test_id)->first();

        $subject_code1 = $parameter->field1;
        $subject_code2 = $parameter->field2;
        $subject_code3 = $parameter->field3;
        $subject_code4 = $parameter->field4;
        $subject_code5 = $parameter->field5;

        $qno1 = $parameter->qno1;
        $qno2 = $parameter->qno2;
        $qno3 = $parameter->qno3;
        $qno4 = $parameter->qno4;
        $qno5 = $parameter->qno5;

        // $start_hour = $parameter->start_hour;
        // $start_min = $parameter->start_min;
        // $start_time = ($start_hour * 60 + $start_min) * 60;

        $startHour = $parameter->start_hour;
        $startMin  = $parameter->start_min;

        // Create a Carbon instance for today in Asia/Kolkata timezone
        $startTime = Carbon::today('Asia/Kolkata')
        ->setHour($startHour)
        ->setMinute($startMin)
        ->setSecond(0);      

        // Get UNIX timestamp
        $start_time = $startTime->timestamp;

        $questions1 = $questions2 = $questions3 = $questions4 = $questions5 = array();

        $questions1 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code1)->where('test_id', $test_id)->get();

        $questions2 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code2)->where('test_id', $test_id)->get();

        $questions3 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code3)->where('test_id', $test_id)->get();

        $questions4 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code4)->where('test_id', $test_id)->get();

        $questions5 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code5)->where('test_id', $test_id)->get();

        // insert into buffer1
        if ($questions1->count() == 0) {
            $questions1 = Question::where('subject_code', $subject_code1)->where('tag', 1)->get();
            // if questions found questionbank
            if (min($qno1, $questions1->count()) != 0) {
                $questions1 = Question::where('subject_code', $subject_code1)->where('tag', 1)->get()->random(min($qno1, $questions1->count()));
                foreach ($questions1 as $question) {
                    $buffer = new Buffer;
                    $buffer->test_id = $test_id;
                    $buffer->roll_no = $roll_no;
                    $buffer->name = $name;
                    $buffer->question_id = $question->id;
                    $buffer->question = $question->question;
                    $buffer->option1 = $question->option1;
                    $buffer->option2 = $question->option2;
                    $buffer->option3 = $question->option3;
                    $buffer->option4 = $question->option4;
                    $buffer->solution = $question->solution;
                    $buffer->answer = $question->answer;
                    $buffer->reply = $question->reply;
                    $buffer->subject_code = $question->subject_code;
                    $buffer->save();
                }
            }
        }

        // insert into buffer1
        if ($questions2->count() == 0) {
            $questions2 = Question::where('subject_code', $subject_code2)->where('tag', 1)->get();
            // if questions found questionbank
            if (min($qno2, $questions2->count()) != 0) {
                $questions2 = Question::where('subject_code', $subject_code2)->where('tag', 1)->get()->random(min($qno2, $questions2->count()));
                foreach ($questions2 as $question) {
                    $buffer = new Buffer;
                    $buffer->test_id = $test_id;
                    $buffer->roll_no = $roll_no;
                    $buffer->name = $name;
                    $buffer->question_id = $question->id;
                    $buffer->question = $question->question;
                    $buffer->option1 = $question->option1;
                    $buffer->option2 = $question->option2;
                    $buffer->option3 = $question->option3;
                    $buffer->option4 = $question->option4;
                    $buffer->solution = $question->solution;
                    $buffer->answer = $question->answer;
                    $buffer->reply = $question->reply;
                    $buffer->subject_code = $question->subject_code;
                    $buffer->save();
                }
            }
        }

        // insert into buffer1
        if ($questions3->count() == 0) {
            $questions3 = Question::where('subject_code', $subject_code3)->where('tag', 1)->get();
            // if questions found questionbank
            if (min($qno3, $questions3->count()) != 0) {
                $questions3 = Question::where('subject_code', $subject_code3)->where('tag', 1)->get()->random(min($qno3, $questions3->count()));
                foreach ($questions3 as $question) {
                    $buffer = new Buffer;
                    $buffer->test_id = $test_id;
                    $buffer->roll_no = $roll_no;
                    $buffer->name = $name;
                    $buffer->question_id = $question->id;
                    $buffer->question = $question->question;
                    $buffer->option1 = $question->option1;
                    $buffer->option2 = $question->option2;
                    $buffer->option3 = $question->option3;
                    $buffer->option4 = $question->option4;
                    $buffer->solution = $question->solution;
                    $buffer->answer = $question->answer;
                    $buffer->reply = $question->reply;
                    $buffer->subject_code = $question->subject_code;
                    $buffer->save();
                }
            }
        }

        // insert into buffer1
        if ($questions4->count() == 0) {
            $questions4 = Question::where('subject_code', $subject_code4)->where('tag', 1)->get();
            // if questions found questionbank
            if (min($qno4, $questions4->count()) != 0) {
                $questions4 = Question::where('subject_code', $subject_code4)->where('tag', 1)->get()->random(min($qno4, $questions4->count()));
                foreach ($questions4 as $question) {
                    $buffer = new Buffer;
                    $buffer->test_id = $test_id;
                    $buffer->roll_no = $roll_no;
                    $buffer->name = $name;
                    $buffer->question_id = $question->id;
                    $buffer->question = $question->question;
                    $buffer->option1 = $question->option1;
                    $buffer->option2 = $question->option2;
                    $buffer->option3 = $question->option3;
                    $buffer->option4 = $question->option4;
                    $buffer->solution = $question->solution;
                    $buffer->answer = $question->answer;
                    $buffer->reply = $question->reply;
                    $buffer->subject_code = $question->subject_code;
                    $buffer->save();
                }
            }
        }

        // insert into buffer1
        if ($questions5->count() == 0) {
            $questions5 = Question::where('subject_code', $subject_code5)->where('tag', 1)->get();
            // if questions found questionbank
            if (min($qno5, $questions5->count()) != 0) {
                $questions5 = Question::where('subject_code', $subject_code5)->where('tag', 1)->get()->random(min($qno5, $questions5->count()));
                foreach ($questions5 as $question) {
                    $buffer = new Buffer;
                    $buffer->test_id = $test_id;
                    $buffer->roll_no = $roll_no;
                    $buffer->name = $name;
                    $buffer->question_id = $question->id;
                    $buffer->question = $question->question;
                    $buffer->option1 = $question->option1;
                    $buffer->option2 = $question->option2;
                    $buffer->option3 = $question->option3;
                    $buffer->option4 = $question->option4;
                    $buffer->solution = $question->solution;
                    $buffer->answer = $question->answer;
                    $buffer->reply = $question->reply;
                    $buffer->subject_code = $question->subject_code;
                    $buffer->save();
                }
            }
        }

        // finally retrieve all from buffers
        $questions1 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code1)
            ->where('test_id', $test_id)->get();
        foreach ($questions1 as $question) {
            $result = Result::where('test_id', $test_id)->where('roll_no', $roll_no)->where('question_id', $question->question_id)->first();
            if ($result) {
                if ($result->reply != 0) {
                    $question->status = 1;
                    $question->save();
                }
            }
        }

        $questions2 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code2)
            ->where('test_id', $test_id)->get();
        foreach ($questions2 as $question) {
            $result = Result::where('test_id', $test_id)->where('roll_no', $roll_no)->where('question_id', $question->question_id)->first();
            if ($result) {
                if ($result->reply != 0) {
                    $question->status = 1;
                    $question->save();
                }
            }
        }

        $questions3 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code3)
            ->where('test_id', $test_id)->get();
        foreach ($questions3 as $question) {
            $result = Result::where('test_id', $test_id)->where('roll_no', $roll_no)->where('question_id', $question->question_id)->first();
            if ($result) {
                if ($result->reply != 0) {
                    $question->status = 1;
                    $question->save();
                }
            }
        }

        $questions4 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code4)
            ->where('test_id', $test_id)->get();
        foreach ($questions4 as $question) {
            $result = Result::where('test_id', $test_id)->where('roll_no', $roll_no)->where('question_id', $question->question_id)->first();
            if ($result) {
                if ($result->reply != 0) {
                    $question->status = 1;
                    $question->save();
                }
            }
        }

        $questions5 = Buffer::where('roll_no', $roll_no)
            ->where('subject_code', $subject_code5)
            ->where('test_id', $test_id)->get();
        foreach ($questions5 as $question) {
            $result = Result::where('test_id', $test_id)->where('roll_no', $roll_no)->where('question_id', $question->question_id)->first();
            if ($result) {
                if ($result->reply != 0) {
                    $question->status = 1;
                    $question->save();
                }
            }
        }

        if ($questions1->count() != 0 || $questions2->count() != 0 || $questions3->count() != 0 || $questions4->count() != 0 || $questions5->count() != 0) {

            $timecalculator = Timecalculator::where('roll_no', $roll_no)->where('test_id', $test_id)->first();

            //$current_hour = Carbon::now()->format('H');
            //$current_minute = Carbon::now()->format('i');
            //$current_time = ($current_hour * 60 + $current_minute) * 60;

            $currentTime = Carbon::now('Asia/Kolkata');
            $current_time = $currentTime->timestamp;          
            
            $initial_gap = ($current_time - $start_time);
            if ($initial_gap < 0) {
                $duration = 0;
            }

            if (!$timecalculator) {
                $timecalculator = new Timecalculator;
                $timecalculator->roll_no = $roll_no;
                $timecalculator->test_id = $test_id;
                $timecalculator->starttime = time() - $initial_gap;
                $timecalculator->endtime = time();

            } else {
                $timecalculator->endtime = time();
            }
            $timecalculator->save();

            $start_end_diff = $timecalculator->endtime - $timecalculator->starttime;

            $questionList1 = $questions1->all();
            $questionList2 = $questions2->all();
            $questionList3 = $questions3->all();
            $questionList4 = $questions4->all();
            $questionList5 = $questions5->all();

            $questions = array_merge($questionList1, $questionList2, $questionList3, $questionList4, $questionList5);
            //dd($questions);

            return view('test.testview')->with('questions1', $questions1)
                ->with('questions2', $questions2)
                ->with('questions3', $questions3)
                ->with('questions4', $questions4)
                ->with('questions5', $questions5)
                ->with('questions', $questions)
                ->with('roll_no', $roll_no)
                ->with('name', $name)
                ->with('subject_code1', $subject_code1)
                ->with('subject_code2', $subject_code2)
                ->with('subject_code3', $subject_code3)
                ->with('subject_code4', $subject_code4)
                ->with('subject_code5', $subject_code5)
                ->with('duration', $duration)
                ->with('start_end_diff', $start_end_diff);
        } else {
            session()->flash('error', 'No questions found for test.');

            return redirect()->route('test.index')->with('error', 'No questions found for test !!!');
        }
    }

    public function updateReply(Request $request)
    {
        $QID = $request->QID;
        $rdoValue = $request->rdoValue;
        $roll_no = Session::get('roll_no');
        $test_id = Session::get('test_id');

        $buffer = Buffer::where('id', $QID)->where('test_id', $test_id)->first();
        if ($buffer) {
            /*
            $result = Result::where('test_id', $test_id)->where('roll_no', $roll_no)->where('question_id', $buffer->question_id)->first();
            $updated_at = explode(' ',$buffer->updated_at);
            $updated_at = $updated_at[0];
            if ($result) {
            $created_at = explode(' ',$result->created_at);
            $created_at = $created_at[0];

            if ($created_at == $updated_at) {
            if ($result->reply) {
            $message = 'Cannot change answer';
            return response()->json(['ok' => $message]); // Return OK to user's browser
            }
            }

            }*/
            $buffer->reply = $rdoValue;
            $buffer->save();

            $timecalculator = Timecalculator::where('roll_no', $roll_no)->where('test_id', $test_id)->first();
            $timecalculator->endtime = time();
            $timecalculator->save();

            $message = $rdoValue != 0 ? "Answer saved" : "Answer rolled back";
            return response()->json(['ok' => $message]); // Return OK to user's browser

        }

        $message = 'Error';
        return response()->json(['ok' => $message]); // Return OK to user's browser

    }

    public function results(Request $request)
    {
        $marks = 0;
        $roll_no = Session::get('roll_no');
        $name = Session::get('name');
        $test_id = Session::get('test_id');

        if (empty(Session::get('roll_no')) || (empty(Session::get('name')))) {
            return view('errors.404');
        }

        // save data to result table // first delete //
        $result = Result::where('test_id', $test_id)->where('roll_no', $roll_no)->first();

        if ($result) {
            DB::table('results')->where('test_id', $test_id)->where('roll_no', $roll_no)->delete();
        }

        foreach ($request->answer as $key => $value) {
            foreach ($value as $index => $current_value) {
                $radio_Index = 'choice' . $key;
                $question = 'question' . $key;
                $option1 = 'option1' . $key;
                $option2 = 'option2' . $key;
                $option3 = 'option3' . $key;
                $option4 = 'option4' . $key;
                $questionID = 'questionID' . $key;
                $subject_code = 'subject_code' . $key;
                $answer = Question::encrypt_decrypt('decrypt', $current_value);

                $buffer = Buffer::where('test_id', $test_id)->where('roll_no', $roll_no)->where('question_id', $request->$questionID)->first();

                /*
                $reply = 0;
                if (isset($request->$radio_Index)) {
                $checked_items = $request->$radio_Index;
                $reply = $checked_items[0];
                if ($reply == $answer)
                $marks += 2;
                else
                $marks -= 0;
                }
                 */
                if ($buffer) {
                    if ($buffer->reply == $buffer->answer) {
                        $marks += 2;
                    } else {
                        $marks -= 0;
                    }

                }

                $result = new Result;

                $result->test_id = $test_id;
                $parameter = Parameter::where('id', $test_id)->first();
                if ($parameter) {
                    $result->test_name = $parameter->test_name;
                }
                $result->roll_no = $roll_no;
                $result->name = $name;
                $result->question_id = $request->$questionID;
                $result->question = $request->$question;
                $result->option1 = $request->$option1;
                $result->option2 = $request->$option2;
                $result->option3 = $request->$option3;
                $result->option4 = $request->$option4;
                $question_solution = Question::where('id', $request->$questionID)->first();
                $result->solution = $question_solution->solution;
                $result->answer = $answer;
                $result->reply = $buffer->reply;
                $result->subject_code = $request->$subject_code;
                $result->save();
            }
        }

        return view('test.results')
            ->with('name', $name)
            ->with('roll_no', $roll_no)
            ->with('marks', $marks);
    }

    public function logout(Request $request)
    {
        \Illuminate\Support\Facades\Session::flush();
        Auth::logout();

        return redirect()->route('/');

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function showMailView()
    {
        return view('test.mailView');
    }

    public function sendEmail(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'roll_no' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $student = Student::where('roll_no', $request->roll_no)->first();

        if (!$student) {
            session()->flash('success', 'Roll Number not found');
            return redirect()->route('test.showMailView')->with('success', 'Roll Number not found');
        }

        $details = [
            'title' => 'Password',
            'body' => $student->password,
        ];

        Mail::to($student->email)->send(new \App\Mail\MyTestMail($details));

        session()->flash('success', 'Password sent to your Email.');

        return redirect()->route('test.showMailView')->with('success', 'Password sent to your Email');
    }

    public function online_compiler()
    {
        return view('test.online_compiler');
    }

    public function onlineMake(Request $request)
    {

    }
}
