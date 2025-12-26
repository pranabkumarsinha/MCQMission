<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Models\Subject;
use App\Models\Visitor;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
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

        $visitors = Session::get('visitors');

        $downloads = Upload::latest()->paginate(5);

        return view('resource', compact('downloads'))
            ->with('i', (request()->input('page', 1) - 1) * 5)->with('visitors', $visitors);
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        // Handle visitor hits
        if (Session::has('visitors')) {
            $visitors = Session::get('visitors');
        } else {
            $visitor = Visitor::first();

            if (!$visitor) {
                $visitor = new Visitor();
                $visitor->hits = 1;
                $visitor->save();
            } else {
                $visitor->increment('hits');
            }

            $visitors = Visitor::first()->hits;
            Session::put('visitors', $visitors);
        }

        // Get query parameter
        $q = $request->input('q');

        // If search query exists
        if (!empty($q)) {
            $downloads = Upload::where('subject_name', 'LIKE', '%' . $q . '%')->paginate(5);

            if ($downloads->count() > 0) {
                return view('resource')
                    ->with('downloads', $downloads)
                    ->with('query', $q)
                    ->with('i', (request()->input('page', 1) - 1) * 5)
                    ->with('visitors', $visitors);
            }
        }

        // Default latest downloads
        $downloads = Upload::latest()->paginate(5);

        return view('resource', compact('downloads'))
            ->with('i', (request()->input('page', 1) - 1) * 5)
            ->with('visitors', $visitors);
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
