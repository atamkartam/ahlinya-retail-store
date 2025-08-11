@extends('layouts.app')

@section('page_title', 'Edit Barang')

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
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label>Nama Barang:</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        </div>
        <div>
            <label>Kode Barang:</label>
            <input type="text" name="code" value="{{ old('code', $product->code) }}" required>
        </div>
        <div>
            <label>Lokasi Rak:</label>
            <input type="text" name="location" value="{{ old('location', $product->location) }}" required>
        </div>
        <div>
            <label>Harga Beli:</label>
            <input type="number" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" required>
        </div>
        <div>
            <label>Harga Jual:</label>
            <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required>
        </div>
        <div>
            <label>Jumlah Stok:</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required>
        </div>
        <div>
            <label>Deskripsi:</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </div>
        <div>
            <label>Foto Barang:</label>
            <input type="file" name="image">
            @if($product->image)
                <p>Foto saat ini: <br><img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="100"></p>
            @endif
        </div>
        <button type="submit">Simpan Perubahan</button>
    </form>
    <br>
    <a href="{{ route('products.index') }}">Kembali</a>
@endsection