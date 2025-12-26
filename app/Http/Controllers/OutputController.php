<?php

namespace App\Http\Controllers;

use App\Models\Output;
use App\Models\Parameter;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OutputController extends Controller
{
    protected $test_id;
    protected $roll_no;
    
    // Display user data in view
    public function showOutput()
    {
        $outputs = Output::orderBy('subject_code')->orderBy('roll_no')->paginate(50);

        $outputs->setCollection($outputs->groupBy('test_id')->groupBy('subject_code'));

        return view('output', compact('outputs'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function showDetailOutput()
    {
        $tests = Parameter::all();
        return view('detailOutput')->with('tests', $tests);
    }

    public function showIndDetailOutput(Request $request)
    {

        $test_id = $request->input('test_id');
        $roll_no = $request->input('roll_no');
        $this->test_id = $request->input('test_id');
        $this->roll_no = $request->input('roll_no');

        
        if ($request->isMethod('post')) {
            
            // Session::put('test_id', $test_id);
            // Session::put('roll_no', $roll_no);
            $fetchData = Result::where('test_id', $this->test_id)->where('roll_no', $this->roll_no)->first();
            if (empty($fetchData)) {               
                return redirect()->back()->with('error', 'No Records for this Roll No. !!');
            }
        }
        if ($request->isMethod('get')) {
            
            $test_id = Session::get('test_id');
            $roll_no = Session::get('roll_no');

            $fetchData = Result::orderBy('subject_code')->where('test_id', $test_id)->where('roll_no', $roll_no)->paginate(10);
            $fetchData->setCollection($fetchData->groupBy('test_id')->groupBy('subject_code'));

            return view('ind_output', compact('fetchData'))
                ->with('i', (request()->input('page', 1) - 1) * 5);
        }

        // $test_id = $request->input('test_id');
        // $roll_no = $request->input('roll_no');
        // $fetchData = Result::where('test_id', $test_id)->where('roll_no', $roll_no)->first();
        // if (empty($fetchData)) {
        //    return redirect()->back()->with('error', 'No Records for this Roll No. !!');
        // }

        // Session::put('test_id', $test_id);
        // Session::put('roll_no', $roll_no);

        return redirect()->route('displayIndOutput', ['test_id'=>$test_id, 'roll_no'=>$roll_no]);
    }

    public function displayIndOutput($test_id, $roll_no)
    {

        // $test_id = Session::get('test_id');
        // $roll_no = Session::get('roll_no');

        // $test_id = $this->test_id;
        // $roll_no = $this->roll_no;

        $fetchData = Result::orderBy('subject_code')->where('test_id', $test_id)->where('roll_no', $roll_no)->paginate(10);
        $fetchData->setCollection($fetchData->groupBy('test_id')->groupBy('subject_code'));

        return view('ind_output', compact('fetchData'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function importExportViewPDF()
    {
        $tests = Parameter::all();
        return view('export')->with('tests', $tests);
    }

    // Generate PDF
    public function createOutputPDF(Request $request)
    {

        $test_id = $request->input('test_id');

        // retreive all records from db
        $data = Output::orderBy('subject_code')->orderBy('roll_no')->where('test_id', $test_id)->get()
            ->groupBy('test_id')->groupBy('subject_code');

        /*
        view()->share('user', $data);
        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);
        $data = ['title' => 'Testing Page Number In Body'];
        $pdf->loadView('pdf_view', ['data' => $data])->setOption('page-width', 200)->setOption('page-height', 287)->setOption('page-offset', 2)->setOption('footer-right','[page]');
        return $pdf->download('pdf_file.pdf');
         */

        /*

        // share data to view
        view()->share('user',$data);
        PDF::setOptions(['isPhpEnabled' => true]);
        $pdf = PDF::loadView('pdf_view', ['data' => $data]);
        PDF::setOptions(['dpi' => 150, 'defaultFont' => 'arial']);

        $pdf->setPaper('A4','portrait');

        // download PDF file with download method
        return $pdf->download('pdf_file.pdf');
         */

        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);
        $pdf->loadView('output_view', ['data' => $data]);
        return $pdf->download('pdf_1.pdf');
    }

    public static function TestName($test_id = null)
    {
        if ($test_id) {
            
            $tests =  Output::where('test_id', $test_id)->first();
            
            if (!empty($tests)) {
                return Output::where('test_id', $test_id)->first()->test_name;
            }
            else {
                return "Undefined";
            }
        } else {
            return null;
        }

    }
}
