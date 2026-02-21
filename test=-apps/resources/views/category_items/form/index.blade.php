@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{route('categories.index')}}" class="btn btn-secondary">Kembali ke Daftar Categories</a>
            </div>
            <div class="card">


                <div class="card-header">Buat Master Categories Baru</div>
                <div class="card-body">
                    @include('category_items.form.form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection
