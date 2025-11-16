<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Upload;

class UploadController extends Controller
{
    /**
     * Pastikan hanya user yang login bisa akses controller ini
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Simpan file upload ke storage dan database
     */
    public function store(Request $request)
    {
        // Validasi file
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $user = Auth::user();
        $file = $request->file('file');

        // Simpan file ke storage (public/uploads)
        $path = $file->store('uploads', 'public');

        // Simpan data ke database
        Upload::create([
            'filename' => $file->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'File berhasil diupload!');
    }

    /**
     * Hapus file dari storage dan database
     */
    public function destroy(Upload $upload)
    {
        $user = Auth::user();

        // Cegah user yang tidak berhak menghapus
        if ($upload->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        // Hapus file dari storage jika masih ada
        if (Storage::disk('public')->exists($upload->filepath)) {
            Storage::disk('public')->delete($upload->filepath);
        }

        // Hapus record dari database
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }
}
