<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Visitor;
use Illuminate\Support\Facades\Session;

class UploadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

     public $storage;

    public function __construct()
    {
        $this->storage = 'storage/'; // storage folder
    }

    public function index()
    {
        $uploads = Upload::latest()->paginate(5);

        return view('admin.uploads.index', compact('uploads'))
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
        return view('admin.uploads.create')->with('subjects', $subjects);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject_code'     => 'required',
            'upload_file_name' => 'required|mimes:pdf,xlsx,csv,docx,pptx,jpg,cpp,c,m,java|max:10420',
        ]);



        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $subject_code = $request->input('subject_code');        
        $subject = Subject::where('id', $subject_code)->first();
        $subject_name = $subject->subject_name;
        $upload_file_name = $request->file('upload_file_name');

        if(empty($upload_file_name)) {
            return redirect()->route('uploads.create')->with('error','Upload File Required!!');
        }
        else{
            if ($request->hasFile('upload_file_name')) {            
                $file = $request->file('upload_file_name');
                $filename = $file->getClientOriginalName();
                //$filename = time() . '.' . $file->extension();            
                $newStorePdf = $request->upload_file_name->storeAs('uploads', $filename, 'public');
                // storeAs saves the file with $filename
                // store saves the file as Str::random file name
                //$newStorePdf = 'storage/' . substr($newStorePdf, 7);
                $newStorePdf = $this->storage . $newStorePdf;
            }

            Upload::create([
                'subject_code'     => $request->subject_code,
                'subject_name'     => $subject_name,
                'upload_file_name' => $newStorePdf,
            ]);
        }        

        session()->flash('success', 'File uploaded successfully.');

        return redirect()->route('uploads')
            ->with('success', 'File uploaded successfully.');
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
    **/

    public function destroy($id)
    {
        $upload = Upload::find($id);
        $upload->delete();

        session()->flash('success', 'Upload File deleted successfully.');

        return redirect()->route('uploads')
            ->with('success', 'Upload File deleted successfully.');
    }

    public function show() {
        if (Session::has('visitors')) {
            $visitors = Session::get('visitors');
        } else {
            $visitors = Visitor::all();
            if (count($visitors) == 0) {
                $visitor = new Visitor;
                $visitor->hits = 1;
                $visitor->save();
            } else {
                $visitor = Visitor::first();
                $visitor->increment('hits');
                $visitor->save();
            }

            $visitor = Visitor::first();
            Session::put('visitors', $visitor->hits);
        }

        $uploads = Upload::latest()->paginate(5);

        return view('resources', compact('uploads'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }
}
