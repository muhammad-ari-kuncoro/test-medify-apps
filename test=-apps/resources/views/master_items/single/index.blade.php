@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="form-group mb-3">
                <a href="{{ url('master-items') }}" class="btn btn-secondary">
                    ← Kembali ke Daftar Item
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-header fw-bold">
                    Detail Master Item
                </div>

                <div class="card-body">
                    <table class="table table-borderless mb-3">
                        <tr>
                            <th width="150">Kode</th>
                            <td width="10">:</td>
                            <td>{{ $data->kode }}</td>
                        </tr>

                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{ $data->nama }}</td>
                        </tr>

                        <tr>
                            <th>Harga Beli</th>
                            <td>:</td>
                            <td>Rp {{ number_format($data->harga_beli, 0, ',', '.') }}</td>
                        </tr>

                        <tr>
                            <th>Laba</th>
                            <td>:</td>
                            <td>{{ $data->laba }} %</td>
                        </tr>

                        <tr>
                            <th>Harga Jual</th>
                            <td>:</td>
                            <td>
                                Rp {{ number_format($data->harga_beli + ($data->harga_beli * $data->laba) / 100, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Supplier</th>
                            <td>:</td>
                            <td>{{ $data->supplier }}</td>
                        </tr>

                        <tr>
                            <th>Jenis</th>
                            <td>:</td>
                            <td>{{ $data->jenis }}</td>
                        </tr>

                        {{-- 🔥 KATEGORI DARI TABLE categories_item --}}
                        <tr>
                            <th>Kategori</th>
                            <td>:</td>
                            <td>
                                {{ $data->category->name ?? '-' }}
                                <small class="text-muted">({{ $data->category->kode ?? '-' }})</small>
                            </td>
                        </tr>

                        <tr>
                            <th>Foto</th>
                            <td>:</td>
                            <td>
                                @if ($data->foto)
                                    <img src="{{ asset('storage/' . $data->foto) }}"
                                         alt="Foto {{ $data->nama ?? 'Item' }}"
                                         class="img-thumbnail"
                                         style="max-width: 180px;">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <div class="d-flex gap-2">
                        <a class="btn btn-warning" href="{{ url('master-items/form/edit/' . $data->id) }}">
                            Edit
                        </a>

                        <a class="btn btn-danger"
                           href="{{ url('master-items/delete/' . $data->id) }}"
                           onclick="return confirm('Yakin mau hapus item ini?')">
                            Delete
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('js')
@endsection
