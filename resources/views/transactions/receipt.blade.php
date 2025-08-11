@extends('layouts.app')

@section('page_title', 'Nota Pembelian')

@section('content')
    <p>Tanggal: {{ $transaction->created_at->format('d-m-Y H:i:s') }}</p>
    <p>Pelanggan: {{ $transaction->customer->name }}</p>
    <p>Tipe Pelanggan: {{ $transaction->customer->type }}</p>

    <hr>
    <h3>Daftar Barang</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $detail)
                <tr>
                    <td>{{ $detail->product->name }}</td>
                    <td>Rp{{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <hr>
    <p>Total Belanja: Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
    <p>Diskon: Rp{{ number_format($transaction->discount, 0, ',', '.') }}</p>
    <p>Total Bayar: **Rp{{ number_format($transaction->final_amount, 0, ',', '.') }}**</p>
    <p>Uang Tunai: Rp{{ number_format($transaction->cash, 0, ',', '.') }}</p>
    <p>Kembalian: Rp{{ number_format($transaction->change, 0, ',', '.') }}</p>

    <br>
    <a href="{{ route('transactions.create') }}">Kembali ke Transaksi Baru</a>
    <a href="#" onclick="window.print()">Cetak Nota</a>
@endsection