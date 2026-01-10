@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="fas fa-truck"></i> Admin Panel - Pelacakan</h3>
                    <p class="mb-0">Kelola data pelacakan pengiriman</p>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <a href="{{ route('admin.create') }}" class="btn btn-success btn-lg">
                                <i class="fas fa-plus"></i> Tambah Pelacakan
                            </a>
                            <a href="{{ route('admin.invoices.generator') }}" class="btn btn-info btn-lg">
                                <i class="fas fa-file-invoice"></i> Generator Faktur
                            </a>
                            <a href="/" class="btn btn-secondary btn-lg">
                                <i class="fas fa-search"></i> Menu Tracking
                            </a>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-barcode"></i> Nomor Transaksi</th>
                                    <th><i class="fas fa-map-marker-alt"></i> Tujuan Pengiriman</th>
                                    <th><i class="fas fa-truck"></i> Armada</th>
                                    <th><i class="fas fa-info-circle"></i> Status Pengiriman</th>
                                    <th><i class="fas fa-cogs"></i> Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pelacakans as $pelacakan)
                                <tr>
                                    <td>{{ $pelacakan->id }}</td>
                                    <td><strong>{{ $pelacakan->nomor_transaksi }}</strong></td>
                                    <td>{{ $pelacakan->tujuan_pengiriman }}</td>
                                    <td><span class="badge bg-secondary">{{ $pelacakan->armada }}</span></td>
                                    <td>
                                        <span class="badge 
                                            @if($pelacakan->status_pengiriman == 'Dalam Perjalanan') bg-warning
                                            @elseif($pelacakan->status_pengiriman == 'Selesai') bg-success
                                            @else bg-primary
                                            @endif">
                                            {{ $pelacakan->status_pengiriman }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.edit', $pelacakan) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.destroy', $pelacakan) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        <i class="fas fa-inbox"></i> Belum ada data pelacakan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 15px;
}
.table th {
    vertical-align: middle;
}
.btn {
    border-radius: 25px;
}
.badge {
    font-size: 0.8em;
}
</style>
@endsection