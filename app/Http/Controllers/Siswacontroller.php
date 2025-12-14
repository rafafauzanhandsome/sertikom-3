<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Tahun_ajar;
use App\Models\Kelas_detail;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $data = Siswa::with([
            'jurusan',
            'kelasDetails' => function ($q) {
                $q->where('status', 'aktif');
            },
            'kelasDetails.kelas'
        ])
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                        ->orWhere('nisn', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->kelas, function ($query) use ($request) {
                $query->whereHas('kelasDetails', function ($q) use ($request) {
                    $q->where('kelas_id', $request->kelas)
                        ->where('status', 'aktif');
                });
            })
            ->when($request->jurusan, function ($query) use ($request) {
                $query->where('jurusan_id', $request->jurusan);
            })
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', compact('data'));
    }

    public function create()
    {
        return view('siswa.create', [
            'jurusan' => Jurusan::all(),
            'kelas' => Kelas::all(),
            'tahun' => Tahun_ajar::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:siswas,nisn',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required',
            'alamat' => 'required',
            'jurusan_id' => 'required',
            'kelas_id' => 'required',
            'tahun_ajar_id' => 'required',
        ]);

        $siswa = Siswa::create($request->all());

        Kelas_detail::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $request->kelas_id,
            'tahun_ajar_id' => $request->tahun_ajar_id,
            'status' => 'aktif',
        ]);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', [
            'siswa' => $siswa,
            'jurusan' => Jurusan::all(),
            'kelas' => Kelas::all(),
            'tahun' => Tahun_ajar::all(),
        ]);
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nisn' => 'required',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'jurusan_id' => 'required',
            'kelas_id' => 'required',
            'tahun_ajar_id' => 'required',
            'tanggal_lahir' => 'nullable|date'
        ]);

        $data = $request->only([
            'nisn',
            'nama_lengkap',
            'jenis_kelamin',
            'alamat',
            'jurusan_id',
            'kelas_id',
            'tahun_ajar_id'
        ]);

        if ($request->filled('tanggal_lahir')) {
            $data['tanggal_lahir'] = $request->tanggal_lahir;
        }

        $siswa->update($data);

        $last = Kelas_detail::where('siswa_id', $siswa->id)
            ->where('status', 'aktif')
            ->first();

        if ($last && $last->kelas_id != $request->kelas_id) {
            $last->update(['status' => 'nonaktif']);

            Kelas_detail::create([
                'siswa_id' => $siswa->id,
                'kelas_id' => $request->kelas_id,
                'tahun_ajar_id' => $request->tahun_ajar_id,
                'status' => 'aktif',
            ]);
        }

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diupdate');
    }

    public function show(Siswa $siswa)
    {
        return view('siswa.show', [
            'siswa' => $siswa,
            'kelas' => Kelas::all(),
            'tahun' => Tahun_ajar::all(),
        ]);
    }

    public function changeClass(Request $request, Siswa $siswa)
    {
        $request->validate([
            'kelas_id' => 'required',
            'tahun_ajar_id' => 'required',
        ]);

        // nonaktifkan record kelas sebelumnya
        Kelas_detail::where('siswa_id', $siswa->id)
            ->where('status', 'aktif')
            ->update(['status' => 'nonaktif']);

        // simpan record baru
        Kelas_detail::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $request->kelas_id,
            'tahun_ajar_id' => $request->tahun_ajar_id,
            'status' => 'aktif',
        ]);

        return back()->with('success', 'Kelas siswa berhasil diperbarui');
    }





    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return back()->with('success', 'Siswa berhasil dihapus');
    }
}
