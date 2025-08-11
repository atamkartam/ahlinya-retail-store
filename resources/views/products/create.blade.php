@extends('layouts.app')

@section('page_title', 'Tambah Barang Baru')

@section('content')
    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Nama Barang:</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Kode Barang:</label>
            <input type="text" name="code" required>
        </div>
        <div>
            <label>Lokasi Rak:</label>
            <input type="text" name="location" required>
        </div>
        <div>
            <label>Harga Beli:</label>
            <input type="number" name="purchase_price" required>
        </div>
        <div>
            <label>Harga Jual:</label>
            <input type="number" name="selling_price" required>
        </div>
        <div>
            <label>Jumlah Stok:</label>
            <input type="number" name="stock" required>
        </div>
        <div>
            <label>Deskripsi:</label>
            <textarea name="description"></textarea>
        </div>
        <div>
            <label>Foto Barang:</label>
            <input type="file" name="image">
        </div>
        <button type="submit">Simpan</button>
    </form>
    <br>
    <a href="{{ route('products.index') }}">Kembali</a>
@endsection