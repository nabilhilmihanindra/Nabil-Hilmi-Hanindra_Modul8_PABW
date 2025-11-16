<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Upload;

class UploadController extends Controller
{
    public function __construct()
    {
        // pastikan ini di dalam constructor dan class extend Controller
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $user = Auth::user();
        $file = $request->file('file');
        $path = $file->store('uploads', 'public');

        Upload::create([
            'filename' => $file->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'File berhasil diupload!');
    }

    public function destroy(Upload $upload)
    {
        $user = Auth::user();

        if (!$user || ($upload->user_id !== $user->id && !$user->isAdmin())) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        if (Storage::disk('public')->exists($upload->filepath)) {
            Storage::disk('public')->delete($upload->filepath);
        }

        $upload->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }
}
