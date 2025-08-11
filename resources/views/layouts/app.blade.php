<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ahlinya Retail Store</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; display: flex; }
        .sidebar { width: 250px; background-color: #333; color: white; padding: 20px; height: 100vh; }
        .sidebar a { color: white; text-decoration: none; display: block; margin-bottom: 15px; }
        .sidebar a:hover { color: #f0f0f0; }
        .content { flex: 1; padding: 20px; }
        .header { background-color: #f4f4f4; padding: 10px; margin-bottom: 20px; border-bottom: 1px solid #ccc; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>Menu</h3>
        <a href="{{ route('transactions.create') }}">Kasir</a>
        <a href="{{ route('products.index') }}">Data Barang</a>
        <a href="{{ route('customers.index') }}">Data Pelanggan</a>
        <a href="{{ route('reports.index') }}">Laporan Penjualan</a>
    </div>
    <div class="content">
        <div class="header">
            @yield('page_title')
        </div>
        @yield('content')
    </div>
</body>
</html>