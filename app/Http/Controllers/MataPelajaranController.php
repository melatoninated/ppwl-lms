<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MataPelajaranController extends Controller
{
    /**
     * Menampilkan kelas sesuai role pengguna.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $mataPelajarans = MataPelajaran::with('guru')
                ->withCount('siswa')
                ->latest()
                ->get();
        } elseif ($user->role === 'guru') {
            $mataPelajarans = MataPelajaran::with('guru')
                ->withCount('siswa')
                ->where('guru_id', $user->id)
                ->latest()
                ->get();
        } elseif ($user->role === 'siswa') {
            $mataPelajarans = $user->kelasDiikuti()
                ->with('guru')
                ->withCount('siswa')
                ->latest()
                ->get();
        } else {
            abort(403, 'Role akun tidak valid.');
        }

        return view('mata-pelajaran.index', [
            'user' => $user,
            'mataPelajarans' => $mataPelajarans,
        ]);
    }

    /**
     * Menampilkan form pembuatan kelas.
     */
    public function create(Request $request): View
    {
        abort_unless(
            $request->user()->role === 'admin',
            403,
            'Hanya admin yang dapat membuat kelas.'
        );

        $gurus = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        return view('mata-pelajaran.create', compact('gurus'));
    }

    /**
     * Menyimpan kelas baru.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->role === 'admin',
            403,
            'Hanya admin yang dapat membuat kelas.'
        );

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'guru_id' => [
                'required',
                'integer',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    $guru = User::find($value);

                    if (! $guru || $guru->role !== 'guru') {
                        $fail('Pengguna yang dipilih bukan guru.');
                    }
                },
            ],
        ]);

        do {
            $kodeKelas = Str::upper(Str::random(8));
        } while (MataPelajaran::where('kode_kelas', $kodeKelas)->exists());

        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('thumbnails/mata-pelajaran', 'public');
        }

        MataPelajaran::create([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'thumbnail' => $thumbnailPath,
            'guru_id' => $validated['guru_id'],
            'kode_kelas' => $kodeKelas,
            'is_active' => true,
        ]);

        return redirect()
            ->route('mata-pelajaran.index')
            ->with('success', 'Kelas berhasil dibuat.');
    }

    /**
     * Menampilkan form edit kelas.
     */
    public function edit(Request $request, MataPelajaran $mataPelajaran): View
    {
        abort_unless(
            $request->user()->role === 'admin',
            403,
            'Hanya admin yang dapat mengedit kelas.'
        );

        $gurus = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        return view('mata-pelajaran.edit', [
            'kelas' => $mataPelajaran,
            'gurus' => $gurus,
        ]);
    }

    /**
     * Memperbarui informasi kelas dan thumbnail.
     */
    public function update(
        Request $request,
        MataPelajaran $mataPelajaran
    ): RedirectResponse {
        abort_unless(
            $request->user()->role === 'admin',
            403,
            'Hanya admin yang dapat mengedit kelas.'
        );

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'guru_id' => [
                'required',
                'integer',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    $guru = User::find($value);

                    if (! $guru || $guru->role !== 'guru') {
                        $fail('Pengguna yang dipilih bukan guru.');
                    }
                },
            ],
        ]);

        $data = [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'guru_id' => $validated['guru_id'],
        ];

        // Ganti thumbnail hanya jika admin memilih gambar baru.
        if ($request->hasFile('thumbnail')) {
            $thumbnailBaru = $request->file('thumbnail')
                ->store('thumbnails/mata-pelajaran', 'public');

            $thumbnailLama = $mataPelajaran->thumbnail;

            $data['thumbnail'] = $thumbnailBaru;

            $mataPelajaran->update($data);

            if ($thumbnailLama) {
                Storage::disk('public')->delete($thumbnailLama);
            }
        } else {
            // Thumbnail lama tetap dipertahankan.
            $mataPelajaran->update($data);
        }

        return redirect()
            ->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Menghapus kelas dan thumbnail.
     */
    public function destroy(
        Request $request,
        MataPelajaran $mataPelajaran
    ): RedirectResponse {
        abort_unless(
            $request->user()->role === 'admin',
            403,
            'Hanya admin yang dapat menghapus kelas.'
        );

        $thumbnail = $mataPelajaran->thumbnail;

        $mataPelajaran->delete();

        if ($thumbnail) {
            Storage::disk('public')->delete($thumbnail);
        }

        return redirect()
            ->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    /**
     * Siswa bergabung menggunakan kode kelas.
     */
    public function join(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->role === 'siswa',
            403,
            'Hanya siswa yang dapat bergabung menggunakan kode kelas.'
        );

        $validated = $request->validate([
            'kode_kelas' => ['required', 'string', 'max:255'],
        ]);

        $kelas = MataPelajaran::where(
            'kode_kelas',
            Str::upper(trim($validated['kode_kelas']))
        )
            ->where('is_active', true)
            ->first();

        if (! $kelas) {
            return back()->withErrors([
                'kode_kelas' => 'Kode kelas tidak ditemukan atau kelas tidak aktif.',
            ]);
        }

        $request->user()->kelasDiikuti()->syncWithoutDetaching([
            $kelas->id => [
                'joined_at' => now(),
            ],
        ]);

        return redirect()
            ->route('mata-pelajaran.index')
            ->with('success', 'Berhasil bergabung ke kelas ' . $kelas->nama . '.');
    }
}
