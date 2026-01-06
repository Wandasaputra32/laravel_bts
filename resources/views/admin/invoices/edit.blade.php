@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Invoice</div>

                <div class="card-body">
                    <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Nomor Invoice</label>
                            <input type="text" name="nomor_invoice" class="form-control" value="{{ $invoice->nomor_invoice }}" required>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Invoice</label>
                            <input type="date" name="tanggal_invoice" class="form-control" value="{{ $invoice->tanggal_invoice }}" required>
                        </div>

                        <div class="form-group">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" value="{{ $invoice->nama_pelanggan }}" required>
                        </div>

                        <div class="form-group">
                            <label>Alamat Pelanggan</label>
                            <textarea name="alamat_pelanggan" class="form-control" required>{{ $invoice->alamat_pelanggan }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Nomor Transaksi (Opsional)</label>
                            <input type="text" name="nomor_transaksi" class="form-control" value="{{ $invoice->nomor_transaksi }}">
                        </div>

                        <div class="form-group">
                            <label>Total Biaya</label>
                            <input type="number" step="0.01" name="total_biaya" class="form-control" value="{{ $invoice->total_biaya }}" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control">{{ $invoice->deskripsi }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection