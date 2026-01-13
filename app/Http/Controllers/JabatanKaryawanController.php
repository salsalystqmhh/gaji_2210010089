<?php

namespace App\Http\Controllers;

use App\Models\JabatanKaryawan;
use App\Models\Karyawan;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Alert;

class JabatanKaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jabatanKaryawans = JabatanKaryawan::with(['karyawan', 'jabatan'])->get();

        return view('jabatan_karyawan.index', compact('jabatanKaryawans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $karyawans = Karyawan::orderBy('nama_lengkap')->get();
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('jabatan_karyawan.tambah', compact('karyawans', 'jabatans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'karyawan_id'   => 'required|exists:karyawan,id',
            'jabatan_id'    => 'required|exists:jabatan,id',
            'tanggal_mulai' => 'required|date',
        ]);

        JabatanKaryawan::create([
            'karyawan_id'   => $request->karyawan_id,
            'jabatan_id'    => $request->jabatan_id,
            'tanggal_mulai' => $request->tanggal_mulai,
        ]);

        Alert::success('Sukses', 'Berhasil Menambahkan Jabatan Karyawan');

        return redirect()->route('jabatan-karyawan.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JabatanKaryawan $jabatan_karyawan)
    {
        $karyawans = Karyawan::orderBy('nama_lengkap')->get();
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('jabatan_karyawan.edit', [
            'jabatanKaryawan' => $jabatan_karyawan,
            'karyawans'       => $karyawans,
            'jabatans'        => $jabatans,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JabatanKaryawan $jabatan_karyawan)
    {
        $this->validate($request, [
            'karyawan_id'   => 'required|exists:karyawan,id',
            'jabatan_id'    => 'required|exists:jabatan,id',
            'tanggal_mulai' => 'required|date',
        ]);

        $jabatan_karyawan->update([
            'karyawan_id'   => $request->karyawan_id,
            'jabatan_id'    => $request->jabatan_id,
            'tanggal_mulai' => $request->tanggal_mulai,
        ]);

        Alert::success('Sukses', 'Berhasil Mengupdate Jabatan Karyawan');

        return redirect()->route('jabatan-karyawan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JabatanKaryawan $jabatan_karyawan)
    {
        $jabatan_karyawan->delete();

        Alert::success('Sukses', 'Berhasil Menghapus Jabatan Karyawan');

        return redirect()->route('jabatan-karyawan.index');
    }
}

