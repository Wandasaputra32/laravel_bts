@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Tambah Pelacakan</div>

                <div class="card-body">
                    <form action="{{ route('admin.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Nomor Transaksi</label>
                            <input type="text" name="nomor_transaksi" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Tujuan Pengiriman</label>
                            <input type="text" name="tujuan_pengiriman" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Armada</label>
                            <input type="text" name="armada" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Status Pengiriman</label>
                            <input type="text" name="status_pengiriman" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection