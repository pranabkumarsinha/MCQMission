<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function fileUpload()
    {
        return view('admin.uploads.fileUpload');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function fileUploadPost(Request $request)
    {
        // 1. Validate file
        $validated = $request->validate([
            'file' => 'required|mimes:pdf,xlsx,csv,docx,pptx,jpg,cpp,c,m,java|max:10240',
        ]);

        // 2. Uploaded file instance
        $file = $validated['file'];

        // 3. Unique filename
        $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());

        // 4. Store file (storage/app/public/uploads)
        $filePath = $file->storeAs('uploads', $fileName, 'public');

        // 5. Success response
        return back()->with([
            'success' => 'File uploaded successfully.',
            'file'    => $fileName,
            'path'    => 'storage/' . $filePath, // browser-accessible path
        ]);
    }

    public function index()
    {

        $path = public_path('uploads');
        $files = File::allFiles($path);

        $data = $this->paginate($files);

        return view('paginate', compact('data'));
    }

    public function paginate($items, $perPage = 1, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}
