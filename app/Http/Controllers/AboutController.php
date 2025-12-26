<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use App\Traits\PaginationTrait;
use Illuminate\Support\Facades\DB;
use App\Models\Upload;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    use PaginationTrait;

    public function about($subject_code = null)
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

        $uploads = Upload::latest()->paginate(5)->setPath('');

        return view('about', compact('uploads'))->with('visitors', $visitors)->with('i', (request()->input('page', 1) - 1) * 5);

        //$data = $this->paginate($files, 5);

        //$data->withPath('about');

        //$visitors = Session::get('visitors');

        //return view('about', ['data' => $data] )->with('visitors', $visitors);

    }

    public function uploadSearch(Request $request)
    {
        // echo "$dept .<br>.$year";

        $query = DB::table('uploads');
        // $subject_code = $request->get('subject_code');

        /* if (!empty($subject_code)) {
            $query->where('subject_code', $subject_code);
        } */

        $results = $query->paginate(5);

        $page = $request->query('page');

        $l = ($page - 1) * 5 + 1;
        $html = '';
        if (!empty($results)) {
            foreach ($results as $result) {
                $html .= '<tr><td>' . $l . '</td><td>' . $result->upload_file_name . '</td></tr>';
                $l++;
            }
            $links = $results->links();
            //echo $links;exit;
        } else {
            $html .= "<tr><td colspan='5'><center>No Recoard Found!!</center></td></tr>";
            $links = '';
        }

        $data['html'] = $html;
        $data['links'] = (string) $links;
        return json_encode($data);
    }

    public function getFile($filename)
    {
        $path = 'storage/uploads';
        $myFile = $path . '/' . $filename;
        return response()->download($myFile);
    }

    public function removeFile(string $filename)
    {
        $path = 'uploads/' . $filename;

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);

            return redirect()
                ->route('paginate')
                ->with('success', 'File deleted successfully.');
        }

        return redirect()
            ->route('paginate')
            ->with('error', 'File not found.');
    }
}
  