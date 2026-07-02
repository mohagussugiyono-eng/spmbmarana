<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaarufBerkas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TaarufBerkasController extends Controller
{
    public function index()
    {
        $berkas = TaarufBerkas::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.taaruf.berkas.index', compact('berkas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'judul' => ['required', 'string', 'max:255'],
                'keterangan' => ['nullable', 'string'],
                'file' => ['required', 'file', 'max:20480'],
            ],
            [
                'judul.required' => 'Judul berkas wajib diisi.',
                'file.required' => 'File wajib dipilih.',
                'file.max' => 'Ukuran file maksimal 20 MB.',
            ]
        );

        $file = $request->file('file');

        $path = $file->store('taaruf/berkas', 'public');

        TaarufBerkas::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'keterangan' => $validated['keterangan'] ?? null,
            'nama_file_asli' => $file->getClientOriginalName(),
            'path_file' => $path,
            'ekstensi' => $file->getClientOriginalExtension(),
            'ukuran_file' => $file->getSize(),
        ]);

        return redirect()
            ->route('admin.taaruf.berkas.index')
            ->with('success', 'Berkas berhasil diupload.');
    }

    public function destroy(TaarufBerkas $berkas)
    {
        if ($berkas->path_file && Storage::disk('public')->exists($berkas->path_file)) {
            Storage::disk('public')->delete($berkas->path_file);
        }

        $berkas->delete();

        return redirect()
            ->route('admin.taaruf.berkas.index')
            ->with('success', 'Berkas berhasil dihapus.');
    }
}
