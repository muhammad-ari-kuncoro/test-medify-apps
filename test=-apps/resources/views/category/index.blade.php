@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ route('master-items.index') }}" class="btn btn-secondary">+ Master Items Baru</a>
                    <a href="{{ route('categories.formView') }}" class="btn btn-secondary">+ Master Categories Baru</a>

                </div>
                <div class="card">
                    <div class="card-header">Daftar Master Items</div>

                    <div class="card-body">
                        <table id="table" class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Aksi</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data_category as $data )

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->kode }}</td>
                                    <td>{{ $data->name }}</td>
                                    <td><a href="{{ route('categories.show', $data->id) }}" class="btn btn-success">+ Print Data Categories</a></td>
                                </tr>
                            </tbody>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- @section('js')
    @include('master_items.index.js')
@endsection --}}
