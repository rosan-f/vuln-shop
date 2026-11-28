<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            return back()->with('error', 'Choose a file to upload.');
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

        return back()->with('success', "File '$filename' has been uploaded.");
    }

    public function deleteSelected(Request $request)
    {
        $validated = $request->validate([
            'upload_ids' => ['required', 'array', 'min:1'],
            'upload_ids.*' => ['required', 'integer', 'distinct', 'exists:uploads,id'],
        ]);

        $ids = $validated['upload_ids'];
        $uploads = Upload::whereIn('id', $ids)->get();
        $uploadDirectory = realpath(public_path('uploads'));

        DB::transaction(function () use ($uploads, $ids, $uploadDirectory) {
            foreach ($uploads as $upload) {
                $isReferencedElsewhere = Upload::where('path', $upload->path)
                    ->whereNotIn('id', $ids)
                    ->exists();

                if (!$isReferencedElsewhere && $uploadDirectory) {
                    $filePath = realpath(public_path($upload->path));
                    $insideUploadDirectory = $filePath
                        && str_starts_with($filePath, $uploadDirectory . DIRECTORY_SEPARATOR);

                    if ($insideUploadDirectory && is_file($filePath)) {
                        unlink($filePath);
                    }
                }

                $upload->delete();
            }
        });

        return redirect('/upload')->with('success', count($uploads) . ' selected upload(s) deleted.');
    }
}
