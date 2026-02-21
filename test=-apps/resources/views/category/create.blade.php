@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ url('master-items') }}" class="btn btn-secondary">Kembali ke Daftar Item</a>
                </div>
                <div class="card">


                    <div class="card-header">Buat Master Item Baru</div>

                    <div class="card-body">
                        <form action="{{ route('categories.formSubmit') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label>Kode</label>
                                <input type="text" name="kode" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <button class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
@endsection
