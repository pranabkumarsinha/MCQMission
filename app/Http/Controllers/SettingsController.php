<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Handle CKEditor image upload.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {

            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();

            $fileName = $fileName . '_' . time() . '.' . $extension;

            // Store file
            $request->file('upload')->storeAs('images', $fileName, 'public');

            // CKEditor callback
            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('storage/images/' . $fileName); // ✅ FIXED
            $msg = 'Image uploaded successfully';

            $response = "<script>
            window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg');
        </script>";

            return response($response)->header('Content-Type', 'text/html; charset=utf-8');
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
