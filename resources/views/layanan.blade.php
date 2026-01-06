@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Layanan CV Berlian Tunas Sejahtera</h1>
    <p>Layanan transportasi darat lengkap untuk memenuhi kebutuhan logistik Anda.</p>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section card">
  <h2>Hubungi Kami</h2>
  @include('partials.contact_cta')
</section>

<!-- Services Section -->
<section class="section">
  <h2>Layanan Kami</h2>
  <div class="grid">
    <div class="card">
      <h3>Sewa Truk</h3>
      <p>Berbagai tipe truk untuk distribusi antar kota—pengemudi profesional, jadwal fleksibel.</p>
    </div>
    <div class="card">
      <h3>Sewa Kontainer</h3>
      <p>Kontainer 20ft untuk pengiriman volume besar dengan perlindungan ekstra.</p>
    </div>
    <div class="card">
      <h3>Pengiriman Antar Kota</h3>
      <p>Rute antar kota dengan estimasi waktu yang jelas dan update status pengiriman.</p>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section card">
  <h2>Hubungi Kami</h2>
  @include('partials.contact_cta')
</section>
@endsection