@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('categories.pdf', $kategori->id) }}" class="btn btn-success">Print PDF</a>
                </div>
                <div class="card mb-3">
                    <div class="card-header">Detail Kategori</div>
                    <div class="card-body">
                        <p><strong>Kode :</strong> {{ $kategori->kode }}</p>
                        <p><strong>Nama :</strong> {{ $kategori->name }}</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">Daftar Item</div>
                    <div class="card-body">
                        <table class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kategori->masterItems as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->kode }}</td>
                                    <td>{{ $item->nama }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada item</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
