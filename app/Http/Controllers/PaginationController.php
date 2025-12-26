<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Traits\PaginationTrait;
use Illuminate\Support\Facades\Storage;

class PaginationController extends Controller
{
    use PaginationTrait;

    public function index()
    {

        $path = 'storage/uploads';
        $files = File::allFiles($path);

        $data = $this->paginate($files, 5);

        $data->withPath('paginate');

        return view('paginate', compact('data'));

        /*
        $users = $this->paginate($users);

        // here you can set your pagination path/route.
        $users->withPath('');
        return view('welcome', ['users' => $users]);
        */
    }

    /*
    public function paginate($items, $perPage = 1, $page = null, $options = [])
    {

        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);

    }
    */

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
