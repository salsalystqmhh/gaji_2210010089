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
                    <h2 class="card-title"><strong>Table Data Jabatan</strong></h2>
                    <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-md float-right"> Tambah Jabatan</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="jabatan-table" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NAMA JABATAN</th>
                                    <th>GAPOK JABATAN</th>
                                    <th>TUNJANGAN JABATAN</th>
                                    <th>UANG MAKAN PERHARI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
<script>
    $(function() {
        $('#jabatan-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('jabatan.data') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'nama_jabatan', name: 'nama_jabatan'},
                {data: 'gapok_jabatan', name: 'gapok_jabatan'},
                {data: 'tunjangan_jabatan', name: 'tunjangan_jabatan'},
                {data: 'uang_makan_perhari', name: 'uang_makan_perhari'},
                {data: 'aksi', name: 'aksi', orderable: false, searchable: false}
            ]
        });
    });
</script>
@endpush
