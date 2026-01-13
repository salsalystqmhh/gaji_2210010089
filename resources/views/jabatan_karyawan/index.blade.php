@extends('adminlte::page')

@section('title', 'Data Jabatan Karyawan')

@section('plugins.Datatables', true)

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan Karyawan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Jabatan Karyawan</strong></h2>
                    <a href="{{ route('jabatan-karyawan.create') }}" class="btn btn-primary btn-md float-right">
                        Tambah Jabatan Karyawan
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tableJabatanKaryawan" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NAMA KARYAWAN</th>
                                    <th>JABATAN</th>
                                    <th>TANGGAL MULAI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($jabatanKaryawans as $item)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ optional($item->karyawan)->nama_lengkap }}</td>
                                        <td>{{ optional($item->jabatan)->nama_jabatan }}</td>
                                        <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('jabatan-karyawan.destroy', $item->id) }}" method="post"
                                                  class="form-delete-jabatan-karyawan d-inline">
                                                @method('DELETE')
                                                @csrf
                                                <a href="{{ route('jabatan-karyawan.edit', $item->id) }}"
                                                   class="btn btn-md btn-warning">
                                                    EDIT
                                                </a>
                                                <button type="submit" class="btn btn-md btn-danger btn-delete-jabatan-karyawan">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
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
        $("#tableJabatanKaryawan").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "pageLength": 10,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json"
            },
            "order": [[0, "asc"]],
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": 4
                }
            ]
        });

        // SweetAlert konfirmasi hapus
        $('.form-delete-jabatan-karyawan').on('submit', function(e) {
            e.preventDefault();
            var form = this;

            if (typeof Swal === 'undefined') {
                // fallback ke confirm biasa jika SweetAlert belum tersedia
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    form.submit();
                }
                return;
            }

            Swal.fire({
                title: 'Yakin hapus data?',
                text: 'Data yang sudah dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush

