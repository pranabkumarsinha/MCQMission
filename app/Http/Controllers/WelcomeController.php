<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Visitor;
use App\Models\Setup;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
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
            $visitors = Session::get('visitors');
        }

        $subjects = Subject::all();
        $setups = Setup::all();
        return view('welcome')->with('subjects', $subjects)->with('visitors', $visitors)->with('setups', $setups);
    }
}
