<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;

class UploadController extends Controller
{
    public function form()
    {
        $uploads = Upload::latest()->get();
        return view('upload.form', compact('uploads'));
    }

    /**
     * Unrestricted file upload - no extension, MIME type, or size validation.
     * Files stored in publicly accessible directory.
     */
    public function upload(Request $request)
    {
        if (!$request->hasFile('file')) {
            return back()->with('error', 'Pilih file untuk diunggah!');
        }

        $file = $request->file('file');

        // VULNERABLE: No validation on file type/extension
        $filename = $file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);

        $userId = session('user.id', null);

        Upload::create([
            'filename' => $filename,
            'path' => 'uploads/' . $filename,
            'user_id' => $userId,
        ]);

        return back()->with('success', "File '$filename' berhasil diunggah!");
    }
}
