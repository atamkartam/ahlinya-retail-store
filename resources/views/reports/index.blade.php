@extends('layouts.app')

@section('page_title', 'Laporan Penjualan')

@section('content')
    <form action="{{ route('reports.index') }}" method="GET">
        <label>Tanggal Mulai:</label>
        <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d', strtotime($startDate))) }}">
        <label>Tanggal Selesai:</label>
        <input type="date" name="end_date" value="{{ old('end_date', date('Y-m-d', strtotime($endDate))) }}">
        <button type="submit">Filter</button>
    </form>

    <hr>

    <h3>Ringkasan Penjualan (Periode: {{ date('d-m-Y', strtotime($startDate)) }} s/d {{ date('d-m-Y', strtotime($endDate)) }})</h3>
    <p>Total Transaksi: **{{ $totalTransactions }}**</p>
    <p>Total Pendapatan: **Rp{{ number_format($totalSales, 0, ',', '.') }}**</p>
    <p>Total Barang Terjual: **{{ $totalItemsSold }}**</p>

    <hr>

    <h3>Barang Paling Laku</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Jumlah Terjual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bestSellingItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->total_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h3>Barang Paling Tidak Laku</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Jumlah Terjual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leastSellingItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->total_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h3>Stok Barang Paling Sedikit</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lowStockProducts as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <a href="{{ route('transactions.create') }}">Kembali ke Transaksi</a>
@endsection