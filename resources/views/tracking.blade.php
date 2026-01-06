@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Tracking Pengiriman</h1>
    <p>Lacak status pengiriman Anda secara real-time dengan nomor tracking.</p>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section card">
  <h2>Hubungi Kami</h2>
  @include('partials.contact_cta')
</section>

<!-- Tracking Section -->
<section class="section">
  <h2>Lacak Pengiriman</h2>
  <div class="tracking-container">
    <div class="tracking-form">
      <h3>Masukkan Nomor Tracking</h3>
      <div class="tracking-input-group">
        <input type="text" id="trackingNumber" placeholder="Contoh: BTS2025001" maxlength="20">
        <button id="trackBtn" class="btn primary">Lacak</button>
      </div>
      <p class="tracking-info">
        Masukkan nomor tracking yang diberikan saat pemesanan untuk melihat status pengiriman real-time.
        <br><small>Contoh: BTS2025001, BTS2025002, BTS2025003</small>
      </p>
    </div>
    <div class="tracking-result" id="trackingResult" style="display: none;">
      <h3>Status Pengiriman</h3>
      <div class="tracking-details">
        <div class="tracking-header">
          <span class="tracking-id">Nomor Tracking: <strong id="resultTrackingId">-</strong></span>
          <span class="tracking-status" id="resultStatus">-</span>
        </div>
        <div class="tracking-info-details">
          <div class="info-item">
            <strong>Armada:</strong> <span id="resultArmada">-</span>
          </div>
          <div class="info-item">
            <strong>Tujuan:</strong> <span id="resultTujuan">-</span>
          </div>
          <div class="info-item">
            <strong>Update Terakhir:</strong> <span id="resultDate">-</span>
          </div>
        </div>
      </div>
    </div>
    <div id="trackingError" style="display: none; color: red; margin-top: 10px; text-align: center;">
      Nomor tracking tidak ditemukan.
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section card">
  <h2>Hubungi Kami</h2>
  @include('partials.contact_cta')
</section>
@endsection

@push('scripts')
<script>
  // Simple AJAX Tracking
  document.getElementById('trackBtn').addEventListener('click', function() {
      const id = document.getElementById('trackingNumber').value;
      const resultDiv = document.getElementById('trackingResult');
      const errorDiv = document.getElementById('trackingError');

      if(!id) return;

      fetch('{{ url("api/tracking") }}/' + id)
          .then(response => response.json())
          .then(data => {
              if(data.success) {
                  document.getElementById('resultTrackingId').innerText = data.data.nomor_transaksi;
                  document.getElementById('resultStatus').innerText = data.data.status_pengiriman;
                  document.getElementById('resultArmada').innerText = data.data.armada;
                  document.getElementById('resultTujuan').innerText = data.data.tujuan_pengiriman;
                  document.getElementById('resultDate').innerText = new Date(data.data.updated_at).toLocaleString('id-ID');

                  resultDiv.style.display = 'block';
                  errorDiv.style.display = 'none';
              } else {
                  resultDiv.style.display = 'none';
                  errorDiv.style.display = 'block';
              }
          })
          .catch(err => {
              console.error(err);
              resultDiv.style.display = 'none';
              errorDiv.style.display = 'block';
          });
  });
</script>
@endpush