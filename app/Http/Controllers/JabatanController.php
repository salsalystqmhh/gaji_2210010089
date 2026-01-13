<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;
use Yajra\DataTables\Facades\DataTables;
use Session;
use Alert;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('masterdata.jabatan.index');
    }

    public function getJabatan(Request $request)
    {
        $jabatan = Jabatan::query();
        return DataTables::of($jabatan)
            ->editColumn('gapok_jabatan', function ($jabatan) {
                return 'Rp ' . number_format($jabatan->gapok_jabatan, 0, ',', '.');
            })
            ->editColumn('tunjangan_jabatan', function ($jabatan) {
                return 'Rp ' . number_format($jabatan->tunjangan_jabatan, 0, ',', '.');
            })
            ->editColumn('uang_makan_perhari', function ($jabatan) {
                return 'Rp ' . number_format($jabatan->uang_makan_perhari, 0, ',', '.');
            })
            ->editColumn('aksi', function ($jabatan) {
                return view('partials._action', [
                    'model' => $jabatan,
                    'form_url' => $jabatan->id,
                    'edit_url' => route('jabatan.edit', $jabatan->id),
                ]);
            })
            ->addIndexColumn()
            ->rawColumns(['aksi'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('masterdata.jabatan.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // memvalidasi inputan
        $this->validate($request, [
            'nama_jabatan' => 'required',
            'gapok_jabatan' => 'required|numeric',
            'tunjangan_jabatan' => 'required|numeric',
            'uang_makan_perhari' => 'required|numeric'
        ]);

        // insert data ke database
        Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan,
            'gapok_jabatan' => $request->gapok_jabatan,
            'tunjangan_jabatan' => $request->tunjangan_jabatan,
            'uang_makan_perhari' => $request->uang_makan_perhari,
        ]);

        Alert::success('Sukses', 'Berhasil Menambahkan Jabatan Baru');
        return redirect()->route('jabatan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jabatan $jabatan)
    {
        return view('masterdata.jabatan.edit', compact('jabatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jabatan $jabatan)
    {
        // memvalidasi inputan
        $this->validate($request, [
            'nama_jabatan' => 'required',
            'gapok_jabatan' => 'required|numeric',
            'tunjangan_jabatan' => 'required|numeric',
            'uang_makan_perhari' => 'required|numeric'
        ]);

        // update data ke database
        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
            'gapok_jabatan' => $request->gapok_jabatan,
            'tunjangan_jabatan' => $request->tunjangan_jabatan,
            'uang_makan_perhari' => $request->uang_makan_perhari,
        ]);

        Alert::success('Sukses', 'Berhasil Mengupdate Jabatan');
        return redirect()->route('jabatan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();
        Alert::success('Sukses', 'Berhasil Menghapus Jabatan');
        return redirect()->route('jabatan.index');
    }
}
