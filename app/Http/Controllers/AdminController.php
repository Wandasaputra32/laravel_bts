<?php

namespace App\Http\Controllers;

use App\Models\Pelacakan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $pelacakans = Pelacakan::all();
        return view('admin.index', compact('pelacakans'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_transaksi' => 'required|unique:pelacakans',
            'tujuan_pengiriman' => 'required',
            'armada' => 'required',
            'status_pengiriman' => 'required',
        ]);

        Pelacakan::create($request->all());
        return redirect()->route('admin.index')->with('success', 'Pelacakan berhasil ditambahkan');
    }

    public function edit(Pelacakan $pelacakan)
    {
        return view('admin.edit', compact('pelacakan'));
    }

    public function update(Request $request, Pelacakan $pelacakan)
    {
        $request->validate([
            'nomor_transaksi' => 'required|unique:pelacakans,nomor_transaksi,' . $pelacakan->id,
            'tujuan_pengiriman' => 'required',
            'armada' => 'required',
            'status_pengiriman' => 'required',
        ]);

        $pelacakan->update($request->all());
        return redirect()->route('admin.index')->with('success', 'Pelacakan berhasil diupdate');
    }

    public function destroy(Pelacakan $pelacakan)
    {
        $pelacakan->delete();
        return redirect()->route('admin.index')->with('success', 'Pelacakan berhasil dihapus');
    }
}
