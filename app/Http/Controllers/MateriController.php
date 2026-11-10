<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $query = Materi::query();

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where(
                'judul',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter berdasarkan nama guru
        if ($request->filled('nama_guru')) {
            $query->where('nama_guru', $request->nama_guru);
        }

        // Pagination: 5 materi per halaman
        $data_materi = $query
            ->latest()
            ->paginate(5)
            ->withQueryString();

        // Daftar guru untuk filter
        $daftar_guru = Materi::select('nama_guru')
            ->distinct()
            ->pluck('nama_guru');

        // Statistik materi
        $total_materi = Materi::count();
        $total_harga = Materi::sum('harga');
        $harga_tertinggi = Materi::max('harga') ?? 0;
        $harga_terendah = Materi::min('harga') ?? 0;

        return view('materi.index', compact(
            'data_materi',
            'daftar_guru',
            'total_materi',
            'total_harga',
            'harga_tertinggi',
            'harga_terendah'
        ));
    }

    // Menampilkan formulir tambah materi
    public function create()
    {
        return view('materi.create');
    }

    // Menyimpan materi baru
    public function store(Request $request)
    {
        $request->validate(
            [
                'judul' => 'required|string|max:255',
                'nama_guru' => 'required|string|max:255',
                'harga' => 'required|numeric|min:0',
                'tgl_terbit' => 'required|date',
            ],
            [
                'judul.required' => 'Judul materi wajib diisi.',
                'judul.string' => 'Judul materi harus berupa teks.',
                'judul.max' => 'Judul materi maksimal 255 karakter.',

                'nama_guru.required' => 'Nama guru wajib diisi.',
                'nama_guru.string' => 'Nama guru harus berupa teks.',
                'nama_guru.max' => 'Nama guru maksimal 255 karakter.',

                'harga.required' => 'Biaya akses materi wajib diisi.',
                'harga.numeric' => 'Biaya akses materi harus berupa angka.',
                'harga.min' => 'Biaya akses materi tidak boleh negatif.',

                'tgl_terbit.required' => 'Tanggal terbit wajib diisi.',
                'tgl_terbit.date' => 'Tanggal terbit harus berupa tanggal yang valid.',
            ]
        );

        Materi::create([
            'judul' => $request->judul,
            'nama_guru' => $request->nama_guru,
            'harga' => $request->harga,
            'tgl_terbit' => $request->tgl_terbit,
        ]);

        return redirect()
            ->route('materi.index')
            ->with('success', 'Data materi berhasil ditambahkan.');
    }

    // Menampilkan formulir edit materi
    public function edit($id)
    {
        $materi = Materi::findOrFail($id);

        return view('materi.edit', compact('materi'));
    }

    // Memperbarui materi
    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'judul' => 'required|string|max:255',
                'nama_guru' => 'required|string|max:255',
                'harga' => 'required|numeric|min:0',
                'tgl_terbit' => 'required|date',
            ],
            [
                'judul.required' => 'Judul materi wajib diisi.',
                'judul.string' => 'Judul materi harus berupa teks.',
                'judul.max' => 'Judul materi maksimal 255 karakter.',

                'nama_guru.required' => 'Nama guru wajib diisi.',
                'nama_guru.string' => 'Nama guru harus berupa teks.',
                'nama_guru.max' => 'Nama guru maksimal 255 karakter.',

                'harga.required' => 'Biaya akses materi wajib diisi.',
                'harga.numeric' => 'Biaya akses materi harus berupa angka.',
                'harga.min' => 'Biaya akses materi tidak boleh negatif.',

                'tgl_terbit.required' => 'Tanggal terbit wajib diisi.',
                'tgl_terbit.date' => 'Tanggal terbit harus berupa tanggal yang valid.',
            ]
        );

        $materi = Materi::findOrFail($id);

        $materi->judul = $request->judul;
        $materi->nama_guru = $request->nama_guru;
        $materi->harga = $request->harga;
        $materi->tgl_terbit = $request->tgl_terbit;

        $materi->save();

        return redirect()
            ->route('materi.index')
            ->with('success', 'Data materi berhasil diperbarui.');
    }

    // Menghapus materi
    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);
        $materi->delete();

        return redirect()
            ->route('materi.index')
            ->with('success', 'Data materi berhasil dihapus.');
    }
}
