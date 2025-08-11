@extends('layouts.app')

@section('page_title', 'Detail Barang')

@section('content')
    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="200">
    @endif
    <p><strong>Nama:</strong> {{ $product->name }}</p>
    <p><strong>Kode:</strong> {{ $product->code }}</p>
    <p><strong>Lokasi Rak:</strong> {{ $product->location }}</p>
    <p><strong>Harga Beli:</strong> Rp{{ number_format($product->purchase_price, 0, ',', '.') }}</p>
    <p><strong>Harga Jual:</strong> Rp{{ number_format($product->selling_price, 0, ',', '.') }}</p>
    <p><strong>Stok:</strong> {{ $product->stock }}</p>
    <p><strong>Deskripsi:</strong> {{ $product->description }}</p>
    <br>
    <a href="{{ route('products.index') }}">Kembali</a>
@endsection