@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Admin Panel - Invoices</h3>
                    <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary">Tambah Invoice</a>
                    <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali ke Pelacakan</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nomor Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total Biaya</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->id }}</td>
                                <td>{{ $invoice->nomor_invoice }}</td>
                                <td>{{ $invoice->tanggal_invoice }}</td>
                                <td>{{ $invoice->nama_pelanggan }}</td>
                                <td>Rp {{ number_format($invoice->total_biaya, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection