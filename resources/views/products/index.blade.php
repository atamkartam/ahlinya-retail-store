@extends('layouts.app')

@section('page_title', 'Daftar Barang')

@section('content')
    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif
    <a href="{{ route('products.create') }}">Tambah Barang Baru</a>
    <br><br>

    <form action="{{ route('products.index') }}" method="GET">
        <input type="text" name="search" placeholder="Cari barang..." value="{{ request('search') }}">
        <button type="submit">Cari</button>
    </form>
    <br>
    
    <table border="1">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="50">
                        @endif
                    </td>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>Rp{{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="{{ route('products.show', $product->id) }}">Lihat</a>
                        <a href="{{ route('products.edit', $product->id) }}">Edit</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection