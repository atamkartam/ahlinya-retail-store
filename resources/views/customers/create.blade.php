@extends('layouts.app')

@section('page_title', 'Tambah Pelanggan Baru')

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
    <form action="{{ route('customers.store') }}" method="POST">
        @csrf
        <div>
            <label>Nama:</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Nomor Telepon:</label>
            <input type="text" name="phone_number" required>
        </div>
        <div>
            <label>Alamat:</label>
            <input type="text" name="address" required>
        </div>
        <div>
            <label>RT:</label>
            <input type="text" name="rt" required>
        </div>
        <div>
            <label>RW:</label>
            <input type="text" name="rw" required>
        </div>
        <div>
            <label>Kota:</label>
            <input type="text" name="city" required>
        </div>
        <div>
            <label>Provinsi:</label>
            <input type="text" name="province" required>
        </div>
        <div>
            <label>Tipe Pelanggan:</label>
            <select name="type">
                <option value="regular">Pelanggan Biasa</option>
                <option value="member">Pelanggan Setia (Member)</option>
            </select>
        </div>
        <button type="submit">Simpan</button>
    </form>
    <br>
    <a href="{{ route('customers.index') }}">Kembali</a>
@endsection