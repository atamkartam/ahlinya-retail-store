@extends('layouts.app')

@section('page_title', 'Transaksi Baru')

@section('content')
    @if(session('error'))
        <div style="color:red;">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf
        <div>
            <label for="customer_id">Pilih Pelanggan:</label>
            <select name="customer_id" id="customer_id">
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->type }})</option>
                @endforeach
            </select>
        </div>

        <br>
        <h2>Barang Belanja</h2>
        <div id="items-container">
            <div class="item">
                <label>Pilih Barang:</label>
                <select name="items[0][product_id]">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (Rp{{ number_format($product->selling_price, 0, ',', '.') }}) - Stok: {{ $product->stock }}</option>
                    @endforeach
                </select>
                <label>Jumlah:</label>
                <input type="number" name="items[0][quantity]" value="1" min="1">
            </div>
        </div>
        <button type="button" onclick="addItem()">Tambah Barang</button>
        <br><br>

        <div>
            <label for="cash">Uang Tunai (Cash):</label>
            <input type="number" name="cash" id="cash" required>
        </div>
        <br>

        <button type="submit">Selesaikan Transaksi</button>
    </form>

    <script>
        let itemIndex = 1;
        function addItem() {
            const container = document.getElementById('items-container');
            const newItem = document.createElement('div');
            newItem.className = 'item';
            newItem.innerHTML = `
                <br>
                <label>Pilih Barang:</label>
                <select name="items[${itemIndex}][product_id]">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (Rp{{ number_format($product->selling_price, 0, ',', '.') }}) - Stok: {{ $product->stock }}</option>
                    @endforeach
                </select>
                <label>Jumlah:</label>
                <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1">
            `;
            container.appendChild(newItem);
            itemIndex++;
        }
    </script>
@endsection