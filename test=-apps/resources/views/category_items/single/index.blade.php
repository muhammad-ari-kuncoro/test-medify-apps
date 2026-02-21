@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>

            <div class="card">
                <div class="card-header">Detail Master Item</div>

                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="150">Kode Category</th>
                            <td>:</td>
                            <td>{{ $data->category->kode ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Category</th>
                            <td>:</td>
                            <td>{{ $data->category->name ?? '-' }}</td>
                        </tr>
                    </table>

                    <a class="btn btn-info" href="{{ url('master-items/form/edit/'.$data->id) }}">Edit</a>
                    <a class="btn btn-danger"
                       href="{{ url('master-items/delete/'.$data->id) }}"
                       onclick="return confirm('Yakin mau hapus data ini?');">
                        Delete
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
