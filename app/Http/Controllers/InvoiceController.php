<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::all();
        return view('admin.invoices.index', compact('invoices'));
    }

    public function create()
    {
        return view('admin.invoices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_invoice' => 'required|unique:invoices',
            'tanggal_invoice' => 'required|date',
            'nama_pelanggan' => 'required',
            'alamat_pelanggan' => 'required',
            'nomor_transaksi' => 'nullable',
            'total_biaya' => 'required|numeric',
            'deskripsi' => 'nullable',
        ]);

        Invoice::create($request->all());
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice berhasil ditambahkan');
    }

    public function edit(Invoice $invoice)
    {
        return view('admin.invoices.edit', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'nomor_invoice' => 'required|unique:invoices,nomor_invoice,' . $invoice->id,
            'tanggal_invoice' => 'required|date',
            'nama_pelanggan' => 'required',
            'alamat_pelanggan' => 'required',
            'nomor_transaksi' => 'nullable',
            'total_biaya' => 'required|numeric',
            'deskripsi' => 'nullable',
        ]);

        $invoice->update($request->all());
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice berhasil diupdate');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice berhasil dihapus');
    }

    /**
     * Show the generator UI (migrated from static HTML)
     */
    public function generator()
    {
        return view('invoices.generator');
    }
}
