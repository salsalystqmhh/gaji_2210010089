@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><strong>Edit Data Jabatan</strong></h3>
                </div>
                <div class="card-body">
                    @include('partials._error')

                    <form action="{{ route('jabatan.update', $jabatan->id) }}" method="post">
                        @method('PUT')
                        @csrf
                        <div class="form-group row">
                            <label class="form-label col-sm-2">Nama Jabatan</label>
                            <div class="col-sm-10">
                                <div class="input-group">
                                    <input type="text" name="nama_jabatan" placeholder="Masukkan Nama Jabatan"
                                        class="form-control" value="{{ isset($jabatan) ? $jabatan->nama_jabatan : old('nama_jabatan') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="form-label col-sm-2">Gapok Jabatan</label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" name="gapok_jabatan" placeholder="Masukkan Gapok Jabatan" class="form-control"
                                        value="{{ isset($jabatan) ? $jabatan->gapok_jabatan : old('gapok_jabatan') }}" step="0.01" min="0" required>
                                </div>
                            </div>
                            <label class="form-label col-sm-2">Tunjangan Jabatan</label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" name="tunjangan_jabatan" placeholder="Masukkan Tunjangan Jabatan" class="form-control"
                                        value="{{ isset($jabatan) ? $jabatan->tunjangan_jabatan : old('tunjangan_jabatan') }}" step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="form-label col-sm-2">Uang Makan Perhari</label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" name="uang_makan_perhari" placeholder="Masukkan Uang Makan Perhari" class="form-control"
                                        value="{{ isset($jabatan) ? $jabatan->uang_makan_perhari : old('uang_makan_perhari') }}" step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <button type="submit" class="btn btn-info" id="simpan">SIMPAN</button>
                            <a href="{{ route('jabatan.index') }}" class="btn btn-danger">BATAL</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
