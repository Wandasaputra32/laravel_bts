@extends('layouts.app')

@section('content')
<div class="container-fluid bg-gradient-primary" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0"><i class="fas fa-lock"></i> Admin Login</h3>
                    <p class="mb-0">Masuk ke panel admin CV Berlian Tunas Sejahtera</p>
                </div>
                <div class="card-body p-5">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <i class="fas fa-exclamation-triangle"></i> {{ $error }}<br>
                            @endforeach
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="email" class="form-label fw-bold"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" id="email" name="email" class="form-control form-control-lg" placeholder="admin@bts.com" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="password" class="form-label fw-bold"><i class="fas fa-key"></i> Password</label>
                            <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <small class="text-muted">© 2025 CV Berlian Tunas Sejahtera</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.card {
    transform: translateY(-10px);
    transition: transform 0.3s ease;
}
.card:hover {
    transform: translateY(-15px);
}
.btn-primary {
    background: linear-gradient(45deg, #007bff, #0056b3);
    border: none;
}
.btn-primary:hover {
    background: linear-gradient(45deg, #0056b3, #004085);
}
</style>
@endsection