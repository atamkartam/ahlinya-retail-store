<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfDay());
        $endDate = $request->input('end_date', now()->endOfDay());

        $transactions = Transaction::whereBetween('created_at', [$startDate, $endDate])->get();

        $totalTransactions = $transactions->count();
        $totalSales = $transactions->sum('final_amount');
        $totalItemsSold = TransactionDetail::whereHas('transaction', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        })->sum('quantity');

        $bestSellingItems = TransactionDetail::select('product_id', DB::raw('SUM(quantity) as total_quantity'))
            ->whereHas('transaction', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->with('product')
            ->get();

        $leastSellingItems = TransactionDetail::select('product_id', DB::raw('SUM(quantity) as total_quantity'))
            ->whereHas('transaction', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'asc')
            ->limit(5)
            ->with('product')
            ->get();

        $lowStockProducts = Product::orderBy('stock', 'asc')->limit(5)->get();

        return view('reports.index', compact(
            'transactions',
            'totalTransactions',
            'totalSales',
            'totalItemsSold',
            'bestSellingItems',
            'leastSellingItems',
            'lowStockProducts',
            'startDate',
            'endDate'
        ));
    }
}