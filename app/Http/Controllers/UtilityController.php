<?php

namespace App\Http\Controllers;

use App\Models\Parameter;
use App\Models\Result;
use App\Models\Output;
use App\Models\Buffer;
use App\Models\Timecalculator;
use App\Models\Userstatuslogin;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;

class UtilityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view("admin.utilities.index");
    }

    public function process(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');        

        $results_1 = DB::table('results')
            ->select('test_id')
            ->groupBy('test_id')->whereBetween('created_at', [$start_date, $end_date])
            ->get();

        foreach ($results_1 as $r_1) {
            $test_id = $r_1->test_id;
            $results_2 = DB::table('results')
                ->where('test_id', $test_id)
                ->select('test_id', 'roll_no')
                ->groupBy('test_id', 'roll_no')->whereBetween('created_at', [$start_date, $end_date])
                ->get();

            foreach ($results_2 as $r_2) {
                $roll_no = $r_2->roll_no;
                $results_3 = DB::table('results')
                    ->where('test_id', $test_id)
                    ->where('roll_no', $roll_no)
                    ->select('test_id', 'roll_no', 'subject_code')
                    ->groupBy('test_id', 'roll_no', 'subject_code')->whereBetween('created_at', [$start_date, $end_date])
                    ->get();

                $output = Output::where('test_id', $test_id)->where('roll_no', $roll_no)->first();
                if ($output) {
                    DB::table('outputs')
                        ->where('test_id', $test_id)
                        ->where('roll_no', $roll_no)->delete();
                }

                foreach ($results_3 as $r_3) {
                    $subject_code = $r_3->subject_code;
                    $results = Result::where('test_id', $test_id)
                        ->where('roll_no', $roll_no)
                        ->where('subject_code', $subject_code)->whereBetween('created_at', [$start_date, $end_date])->get();

                    $qno = $results->count();
                    $test_name = '';
                    $name = '';
                    $mobile = '';
                    $marks = 0;
                    $correct = 0;
                    $created_at = '';
                    $incorrect = 0;
                    foreach ($results as $result) {
                        $test_name = $result->test_name;
                        $name = $result->name;
                        $created_at = $result->created_at;
                        if ($result->answer == $result->reply) {
                            $marks += 2;
                            $correct++;
                        } else {
                            $marks -= 0;
                            $incorrect++;
                        }
                    }
                    $output = new Output;
                    $output->roll_no = $roll_no;
                    $output->name = $name;
                    $student = Student::where('roll_no', $roll_no)->first();
                    if($student)
                        $output->mobile = $student->mobile;
                    $output->test_id = $test_id;
                    $output->test_name = $test_name;
                    $output->subject_code = $subject_code;
                    $output->qno = $qno;
                    $output->correct = $correct;
                    $output->incorrect = $incorrect;
                    $output->marks = $marks;
                    $output->created_at = $created_at;
                    $output->save();


                }
            }
        }

        session()->flash('success', 'Outfile file creation successfully done.');
        return redirect()->back()->with('message', 'Outfile file creation successfully done.');

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function flush()
    {
        $parameters = Parameter::all();

        return view('admin.utilities.flush')->with('parameters', $parameters);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function flushData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_id' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $test_id = $request->test_id;

        $results = Result::where('test_id', $test_id)->get();
        if (count($results) == 0) {
            session()->flash('error', 'No records found in Result Table.');

            return redirect()->back()
                ->with('error', 'No records found in Result Table.');
        }

        Result::query()
            ->where('test_id', '=', $test_id)
            ->each(function ($oldRecord) {
                $newRecord = $oldRecord->replicate();
                $newRecord->setTable('backups');
                $newRecord->save();

                $oldRecord->delete();
            });

        Result::where('test_id', $test_id)->delete();
        Buffer::where('test_id', $test_id)->delete();
        Timecalculator::where('test_id', $test_id)->delete();

        session()->flash('success', 'Flush data successfully done.');

        return redirect()->back()
            ->with('success', 'Flush data successfully done.');
    }
}
