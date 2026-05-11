<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    public function index()
    {
        $data = Ekstrakurikuler::all();
        return view('ekstrakurikuler.index', compact('data'));
    }

    public function create()
    {
        return view('ekstrakurikuler.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'ekstrakurikuler' => 'required|string',
            'hari_latihan' => 'required|string',
            'status_keaktifan' => 'required|in:aktif,nonaktif',
        ]);

        Ekstrakurikuler::create($request->all());

        return redirect()->route('ekstrakurikuler.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        return view('ekstrakurikuler.edit', compact('ekstrakurikuler'));
    }

    public function update(Request $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $request->validate([
            'nama_siswa' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'ekstrakurikuler' => 'required|string',
            'hari_latihan' => 'required|string',
            'status_keaktifan' => 'required|in:aktif,nonaktif',
        ]);

        $ekstrakurikuler->update($request->all());

        return redirect()->route('ekstrakurikuler.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->delete();

        return redirect()->route('ekstrakurikuler.index')
            ->with('success', 'Data berhasil dihapus');
    }
}