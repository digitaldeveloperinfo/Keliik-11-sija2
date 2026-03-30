<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Distributor;
use App\Models\Medicine;
use Illuminate\Support\Facades\DB;

class PurchasingController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('distributor')->orderBy('tgl_beli', 'desc')->get();
        return view('purchasing.index', [
            'title' => 'Data Pembelian Obat',
            'purchases' => $purchases
        ]);
    }

    public function create()
    {
        return view('purchasing.create', [
            'title' => 'Tambah Pembelian Obat',
            'distributors' => Distributor::all(),
            'medicines' => Medicine::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_invoice' => 'required|string|max:30|unique:beli_obat,no_invoice',
            'tgl_beli' => 'required|date',
            'id_distributor' => 'required|exists:distributor,id',
            'items' => 'required|array|min:1',
            'items.*.id_obat' => 'required|exists:obat,id',
            'items.*.harga_beli' => 'required|numeric|min:0',
            'items.*.jumlah_beli' => 'required|integer|min:1',
            'items.*.margin_jual' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $total_bayar = 0;
            foreach ($request->items as $item) {
                $subtotal = $item['harga_beli'] * $item['jumlah_beli'];
                $total_bayar += $subtotal;
            }

            $purchase = Purchase::create([
                'no_invoice' => $request->no_invoice,
                'tgl_beli' => $request->tgl_beli,
                'id_distributor' => $request->id_distributor,
                'total_bayar' => $total_bayar
            ]);

            foreach ($request->items as $item) {
                $subtotal = $item['harga_beli'] * $item['jumlah_beli'];
                
                PurchaseDetail::create([
                    'id_beli' => $purchase->id,
                    'id_obat' => $item['id_obat'],
                    'harga_beli' => $item['harga_beli'],
                    'jumlah_beli' => $item['jumlah_beli'],
                    'margin_jual' => $item['margin_jual'],
                    'subtotal' => $subtotal
                ]);

                // Update Stock
                $medicine = Medicine::find($item['id_obat']);
                $medicine->increment('stok', $item['jumlah_beli']);
            }
        });

        return redirect()->route('purchasing.index')->with('success', 'Pembelian obat berhasil ditambahkan');
    }

    public function show($id)
    {
        $purchase = Purchase::with(['distributor', 'details.medicine'])->findOrFail($id);
        return view('purchasing.show', [
            'title' => 'Detail Pembelian',
            'purchase' => $purchase
        ]);
    }

    public function edit($id)
    {
        $purchase = Purchase::with(['details'])->findOrFail($id);
        return view('purchasing.edit', [
            'title' => 'Edit Pembelian Obat',
            'purchase' => $purchase,
            'distributors' => Distributor::all(),
            'medicines' => Medicine::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_invoice' => 'required|string|max:30|unique:beli_obat,no_invoice,' . $id,
            'tgl_beli' => 'required|date',
            'id_distributor' => 'required|exists:distributor,id',
            'items' => 'required|array|min:1',
            'items.*.id_obat' => 'required|exists:obat,id',
            'items.*.harga_beli' => 'required|numeric|min:0',
            'items.*.jumlah_beli' => 'required|integer|min:1',
            'items.*.margin_jual' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $id) {
            $purchase = Purchase::findOrFail($id);
            
            // 1. Rollback Stock for existing items
            foreach ($purchase->details as $detail) {
                $medicine = Medicine::find($detail->id_obat);
                if ($medicine) {
                    $medicine->decrement('stok', $detail->jumlah_beli);
                }
            }

            // 2. Delete existing items
            $purchase->details()->delete();

            // 3. Calculate new total
            $total_bayar = 0;
            foreach ($request->items as $item) {
                $subtotal = $item['harga_beli'] * $item['jumlah_beli'];
                $total_bayar += $subtotal;
            }

            // 4. Update Purchase
            $purchase->update([
                'no_invoice' => $request->no_invoice,
                'tgl_beli' => $request->tgl_beli,
                'id_distributor' => $request->id_distributor,
                'total_bayar' => $total_bayar
            ]);

            // 5. Create new items and update stock
            foreach ($request->items as $item) {
                $subtotal = $item['harga_beli'] * $item['jumlah_beli'];
                
                PurchaseDetail::create([
                    'id_beli' => $purchase->id,
                    'id_obat' => $item['id_obat'],
                    'harga_beli' => $item['harga_beli'],
                    'jumlah_beli' => $item['jumlah_beli'],
                    'margin_jual' => $item['margin_jual'],
                    'subtotal' => $subtotal
                ]);

                // Update Stock
                $medicine = Medicine::find($item['id_obat']);
                $medicine->increment('stok', $item['jumlah_beli']);
            }
        });

        return redirect()->route('purchasing.index')->with('success', 'Pembelian obat berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $purchase = Purchase::findOrFail($id);

            // Rollback Stock
            foreach ($purchase->details as $detail) {
                $medicine = Medicine::find($detail->id_obat);
                if ($medicine) {
                    $medicine->decrement('stok', $detail->jumlah_beli);
                }
            }

            $purchase->details()->delete();
            $purchase->delete();
        });

        return redirect()->route('purchasing.index')->with('success', 'Pembelian obat berhasil dihapus');
    }
}
