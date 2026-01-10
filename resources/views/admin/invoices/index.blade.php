@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Admin Panel - Generator Faktur</h3>
                </div>

                <div class="card-body text-center py-5">
                    <p class="lead">Fitur manajemen invoice telah digantikan dengan Generator Faktur interaktif.</p>
                    <a href="{{ route('admin.invoices.generator') }}" class="btn btn-lg btn-primary">
                        <i class="fas fa-file-invoice"></i> Buka Generator Faktur
                    </a>
                    <div class="mt-4">
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection