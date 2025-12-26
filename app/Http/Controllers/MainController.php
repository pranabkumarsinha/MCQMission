<?php

namespace App\Http\Controllers;
use App\Models\Visitor;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use App\Traits\PaginationTrait;
use Illuminate\Support\Facades\DB;
use App\Models\Video;

class MainController extends Controller
{
    use PaginationTrait;

    public function main()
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

        //$path = 'public/storage/uploads';
        //$files = File::allFiles($path);
        
        $visitors = Session::get('visitors');

        $data['videos'] = DB::table('videos')->get();
        //dd($data['video']);
        return view('video', compact('data'))->with('visitors', $visitors);        

        //$data = $this->paginate($files, 5);

        //$data->withPath('about');

        //$visitors = Session::get('visitors');

        //return view('about', ['data' => $data] )->with('visitors', $visitors);

    }

}