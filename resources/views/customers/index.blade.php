@extends('layouts.app')

@section('page_title', 'Daftar Pelanggan')

@section('content')
    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif
    <a href="{{ route('customers.create') }}">Tambah Pelanggan Baru</a>
    <br><br>
    <table border="1">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Tipe</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->phone_number }}</td>
                    <td>{{ $customer->type }}</td>
                    <td>{{ $customer->address }}, RT {{ $customer->rt }}/RW {{ $customer->rw }}, {{ $customer->city }}, {{ $customer->province }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection