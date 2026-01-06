@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Tentang CV Berlian Tunas Sejahtera</h1>
    <p>Solusi transportasi darat profesional untuk kebutuhan bisnis Anda.</p>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section card">
  <h2>Hubungi Kami</h2>
  @include('partials.contact_cta')
</section>

<!-- About Section -->
<section class="section card">
  <h2>Tentang Kami</h2>
  <p>CV Berlian Tunas Sejahtera fokus pada penyewaan truk dan kontainer untuk perusahaan yang membutuhkan pengiriman barang antar kota. Kami mengutamakan keselamatan, ketepatan waktu, dan layanan pelanggan yang responsif.</p>

  <div class="stats">
    <div class="stat">
      <i class="fas fa-box-open" style="font-size: 2rem; margin-bottom: 10px; color: var(--primary-color);"></i>
      <h3>500+</h3>
      <p>Pengiriman Sukses</p>
    </div>
    <div class="stat">
      <i class="fas fa-smile" style="font-size: 2rem; margin-bottom: 10px; color: var(--primary-color);"></i>
      <h3>50+</h3>
      <p>Klien Puas</p>
    </div>
    <div class="stat">
      <i class="fas fa-calendar-alt" style="font-size: 2rem; margin-bottom: 10px; color: var(--primary-color);"></i>
      <h3>10+</h3>
      <p>Tahun Pengalaman</p>
    </div>
    <div class="stat">
      <i class="fas fa-headset" style="font-size: 2rem; margin-bottom: 10px; color: var(--primary-color);"></i>
      <h3>24/7</h3>
      <p>Dukungan Layanan</p>
    </div>
  </div>
</section>

<!-- Values Section -->
<section class="section">
  <h2>Nilai-Nilai Kami</h2>
  <div class="grid">
    <div class="card value-card">
      <div class="value-icon">🚛</div>
      <h3>Keamanan Terjamin</h3>
      <p>Setiap pengiriman dilengkapi dengan asuransi dan pengemudi berpengalaman untuk memastikan barang Anda aman sampai tujuan.</p>
    </div>
    <div class="card value-card">
      <div class="value-icon">⏰</div>
      <h3>Tepat Waktu</h3>
      <p>Kami berkomitmen untuk mengantar barang sesuai jadwal yang telah disepakati dengan sistem tracking real-time.</p>
    </div>
    <div class="card value-card">
      <div class="value-icon">🤝</div>
      <h3>Layanan Profesional</h3>
      <p>Tim kami siap membantu Anda 24 jam dengan layanan pelanggan yang responsif dan solusi yang fleksibel.</p>
    </div>
  </div>
</section>

<!-- Clients Section -->
<section class="section card">
  <h2>Klien & Mitra</h2>
  <p>Beberapa klien yang pernah bekerja sama dengan kami:</p>
  <div class="clients">
    <div class="client-logo-placeholder">PT Logistik Nusantara</div>
    <div class="client-logo-placeholder">PT Cipta Karya Mandiri</div>
    <div class="client-logo-placeholder">PT Maju Bersama</div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="section">
  <h2>Testimoni Klien</h2>
  <div class="grid">
    <div class="card testimonial">
      <div class="testimonial-content">
        <p>"Layanan yang sangat profesional dan tepat waktu. Barang kami selalu sampai dengan aman."</p>
        <div class="testimonial-author">
          <strong>Ahmad Rahman</strong>
          <span>Manager Logistik, PT Nusantara</span>
        </div>
      </div>
    </div>
    <div class="card testimonial">
      <div class="testimonial-content">
        <p>"CV Berlian Tunas Sejahtera adalah partner terpercaya kami untuk pengiriman antar kota."</p>
        <div class="testimonial-author">
          <strong>Siti Nurhaliza</strong>
          <span>Direktur Operasional, PT Cipta Karya</span>
        </div>
      </div>
    </div>
    <div class="card testimonial">
      <div class="testimonial-content">
        <p>"Pengemudi yang ramah dan sistem tracking yang memudahkan monitoring pengiriman."</p>
        <div class="testimonial-author">
          <strong>Budi Santoso</strong>
          <span>Supervisor Distribusi, PT Maju Bersama</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section card">
  <h2>Hubungi Kami</h2>
  @include('partials.contact_cta')
</section>
@endsection