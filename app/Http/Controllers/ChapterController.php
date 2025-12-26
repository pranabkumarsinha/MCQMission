<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Chapter;
use Illuminate\Support\Facades\Validator;

class ChapterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Responsechapters
     */
    public function index()
    {
        $chapters = Chapter::latest()->paginate(5);

        return view('admin.chapters.index', compact('chapters'))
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
        return view('admin.chapters.create')->with('subjects', $subjects);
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
            'subject_code'        => 'required',
            'chapter_description' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        Chapter::create([
            'subject_code' => $request->subject_code,
            'chapter_description' => $request->chapter_description,
        ]);

        session()->flash('success', 'Chapter created successfully.');

        return redirect()->route('chapters.index')
            ->with('success', 'Chapter created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $subjects = Subject::all();
        $chapter = Chapter::find($id);
        return view('admin.chapters.edit')->with('chapter', $chapter)->with('subjects', $subjects);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $chapter = Chapter::find($id);

        $validator = Validator::make($request->all(), [
            'subject_code'        => 'required',
            'chapter_description' => 'required',
        ]);

        if ($validator->fails()) {
            session()->flash('error', 'Subject details required.');
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $chapter->subject_code = $request->subject_code;
        $chapter->chapter_description = $request->chapter_description;
        $chapter->save();

        session()->flash('success', 'Chapter updated successfully.');

        return redirect()->route('chapters.index')
            ->with('success', 'Chapter updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $chapter = Chapter::find($id);
        $chapter->delete();

        session()->flash('success', 'Chapter deleted successfully.');

        return redirect()->route('chapters.index')
            ->with('success', 'Chapter deleted successfully.');
    }
}
