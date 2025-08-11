<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('transactions.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'cash' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $customer = Customer::find($request->customer_id);
            $subtotal = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    return back()->with('error', 'Stok ' . $product->name . ' tidak mencukupi.');
                }
                $subtotal += $product->selling_price * $item['quantity'];
                $itemsData[] = ['product' => $product, 'quantity' => $item['quantity']];
            }

            $discount = 0;
            if ($customer->type === 'member') {
                $discount = $subtotal * 0.05;
            }

            $finalAmount = $subtotal - $discount;
            $change = $request->cash - $finalAmount;

            if ($change < 0) {
                return back()->with('error', 'Jumlah uang tunai kurang.');
            }

            $transaction = Transaction::create([
                'customer_id' => $customer->id,
                'total_amount' => $subtotal,
                'discount' => $discount,
                'final_amount' => $finalAmount,
                'cash' => $request->cash,
                'change' => $change,
            ]);

            foreach ($itemsData as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['product']->selling_price,
                    'subtotal' => $item['product']->selling_price * $item['quantity'],
                ]);
                $item['product']->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return redirect()->route('transactions.receipt', $transaction->id)->with('success', 'Transaksi berhasil.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat transaksi: ' . $e->getMessage());
        }
    }
    
    public function receipt(Transaction $transaction)
    {
        $transaction->load('customer', 'details.product');
        return view('transactions.receipt', compact('transaction'));
    }
}