@extends('adminlte::page')

@section('title', 'Data Jabatan')

@section('plugins.Datatables', true)

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Jabatan</strong></h2>
                    <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-md float-right"> Tambah Jabatan</a>

                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tableJabatan" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NAMA JABATAN</th>
                                    <th>GAJI POKOK</th>
                                    <th>TUNJANGAN</th>
                                    <th>UANG MAKAN/HARI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($jabatan as $jab)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $jab->nama_jabatan }}</td>
                                        <td>Rp {{ number_format($jab->gapok_jabatan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($jab->tunjangan_jabatan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($jab->uang_makan_perhari, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('jabatan.destroy', $jab->id) }}" method="post"
                                                style="display: inline-block;">
                                                @method('DELETE')
                                                @csrf
                                                <a href="{{ route('jabatan.edit', $jab->id) }}"
                                                    class="btn btn-md btn-warning">EDIT</a>
                                                <button type="submit" class="btn btn-md btn-danger"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('print.jabatan') }}" class="btn btn-success btn-md"> Print Jabatan</a>
                    <a href="{{ route('grafik.jabatan') }}" class="btn btn-danger btn-md"> Grafik Jabatan</a>
                    <a href="{{ route('export.excel') }}" class="btn btn-info btn-md"> Export Excel</a>
                </div>
            </div>
        </div>
    </div>
@stop

@push('css')
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">
@endpush

@push('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#tableJabatan").DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
                "pageLength": 10,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json"
                },
                "order": [
                    [0, "asc"]
                ],
                "columnDefs": [{
                    "orderable": false,
                    "targets": 5
                }]
            });
        });
    </script>
@endpush
