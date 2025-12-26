<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Validator;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $videos = Video::latest()->paginate(5);

        return view('admin.videos.index', compact('videos'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.videos.create');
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
            'video_gal_title'    => 'required',
            'video_gal_link'     => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        Video::create([
            'video_gal_title' => $request->video_gal_title,
            'video_gal_link'  => $request->video_gal_link
        ]);

        session()->flash('success', 'Video Link created successfully.');

        return redirect()->route('videos.index')
            ->with('success', 'Video Link created successfully.');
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
        $video = Video::find($id);
        return view('admin.videos.edit')->with('video', $video);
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
        $video = Video::find($id);

        $validator = Validator::make($request->all(), [
            'video_gal_title'    => 'required',
            'video_gal_link'     => 'required'
        ]);

        if ($validator->fails()) {
            session()->flash('error', 'Video Link details required.');
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }        

        $video->video_gal_title = $request->video_gal_title;
        $video->video_gal_link = $request->video_gal_link;
        $video->save();

        session()->flash('success', 'Video Link updated successfully.');

        return redirect()->route('videos.index')
            ->with('success', 'Video Link updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $video = Video::find($id);
        $video->delete();

        session()->flash('success', 'Video Link deleted successfully.');

        return redirect()->route('videos.index')
            ->with('success', 'Video Link deleted successfully.');
    }
}
