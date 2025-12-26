<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Question;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Apply auth and email verified middleware
        // $this->middleware(['auth', 'verified']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $subjects = Subject::all();
        $chapters = Chapter::all();
        $questions = Question::all();

        return view('home', compact('subjects', 'chapters', 'questions'));
    }

    /**
     * Show admin view.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function admin()
    {
        $subjects = Subject::all();
        $chapters = Chapter::all();
        $questions = Question::all();

        return view('home', compact('subjects', 'chapters', 'questions'));
    }
}
