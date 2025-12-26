<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parameter;
use App\Models\Subject;
use App\Models\Chapter;
use App\Imports\QuestionImport;
use App\Exports\OutputExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
//use Illuminate\Http\Request;
//use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Validators\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Validator;

class MyController extends Controller
{
    public function importExportView()
    {
        $tests = Parameter::all();
        return view('import')->with('tests', $tests);
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function export(Request $request)
    {
        //dd($request->test_id);
        $test = Parameter::where('id', '=', $request->test_id)->first();
        $file = $test->test_name.'.'.'xlsx'; 
        //dd($file);       
        return Excel::download(new OutputExport($request),  $file );
    }

    public function generatePDF()
    {
        $data = [
            'title' => 'Welcome to ItSolutionStuff.com',
            'date' => date('m/d/Y')
        ];

        $pdf = PDF::loadView('myPDF', $data);

        return $pdf->download('itsolutionstuff.pdf');
    }

    /**

    * @return \Illuminate\Support\Collection

    */

    public function importView()
    {
        $subjects = Subject::all();
        return view('importView')->with('subjects', $subjects);
    }

    public function import(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,csv|max:4096'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $headings = (new HeadingRowImport)->toArray(request()->file('file')); 
        if (!($headings[0][0][0] == 'question' && $headings[0][0][1] == 'option1' && $headings[0][0][2] == 'option2' && $headings[0][0][3] == 'option3' && $headings[0][0][4] == 'option4' && $headings[0][0][5] == 'answer')) 
        {
            session()->flash('error', 'Error in Question import.');
            return redirect(route('importView'));
        }

        try {
            Excel::import(new QuestionImport($request), request()->file('file'));

            session()->flash('success', 'Question imported successfully.');
            return redirect(route('importView'));

        } catch (\Exception $e) {
            // Handle any other errors that may occur during the import process
            session()->flash('error', $e->getMessage());        
            return redirect(route('importView'));
            // return redirect()->back()->with('error', 'Error importing the file!');
        }

        // try {
        //     // Import the file using the UsersImport class
        //     Excel::import(new QuestionImport($request), request()->file('file'));

        //     session()->flash('success', 'Question imported successfully.');        
        //     return redirect(route('importView'));
        // } catch (ValidationException $e) {
        //     // Handle validation errors (e.g., missing columns or incorrect data)
        //     $failures = $e->failures();
            
        //     $errors = [];
        //     foreach ($failures as $failure) {
        //         $errors[] = [
        //             'row' => $failure->row(),
        //             'errors' => $failure->errors(),
        //         ];
        //     }
        //     // session()->flash('error', 'Import failed.');  
        //     session()->flash('error', $errors);        
        //     return redirect(route('importView'));
        //     // return back()->with('error', 'Import failed')->withErrors($errors);
        // } catch (\Exception $e) {
        //     // Catch any general errors (e.g., invalid file format)
        //     Log::error('Import error: ' . $e->getMessage());
        //     // session()->flash('error', 'Import failed.');
        //     session()->flash('error', $e->getMessage());        
        //     return redirect(route('importView'));
        //     // return back()->with('error', 'An error occurred during the import. Please try again.');
        // }

        // session()->flash('success', 'Question imported successfully.');        
        // return redirect(route('importView'));
    }
}
