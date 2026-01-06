@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Armada CV Berlian Tunas Sejahtera</h1>
    <p>Armada modern dan terawat untuk pengiriman yang aman dan efisien.</p>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section card">
  <h2>Hubungi Kami</h2>
  @include('partials.contact_cta')
</section>

<!-- Fleet Section -->
<section class="section card">
  <h2>Armada Kami</h2>
  <div class="grid">
    <div class="card">
      <img src="{{ asset('images/truck1.webp') }}" alt="Truk Engkel" loading="lazy" decoding="async" width="600" height="400">
      <h3>Truk Engkel</h3>
      <p>Cocok untuk pengiriman lokal dan antar kota dengan kapasitas sedang.</p>
    </div>
    <div class="card">
      <img src="{{ asset('images/truck2.webp') }}" alt="Truk Fuso" loading="lazy" decoding="async" width="600" height="400">
      <h3>Truk Fuso</h3>
      <p>Kapasitas besar, ideal untuk muatan berat dan pengiriman jarak jauh.</p>
    </div>
    <div class="card">
      <img src="{{ asset('images/container.webp') }}" alt="Kontainer" loading="lazy" decoding="async" width="600" height="400">
      <h3>Kontainer (20ft)</h3>
      <p>Solusi pengiriman aman dan tertutup untuk barang dalam jumlah besar.</p>
    </div>
  </div>
</section>

<!-- Gallery Section -->
<section class="section card">
  <h2>Galeri Armada</h2>
  <div class="gallery">
    <img src="{{ asset('images/truck1.webp') }}" alt="Truk Engkel" loading="lazy" decoding="async" width="600" height="400">
    <img src="{{ asset('images/truck2.webp') }}" alt="Truk Fuso" loading="lazy" decoding="async" width="600" height="400">
    <img src="{{ asset('images/container.webp') }}" alt="Kontainer" loading="lazy" decoding="async" width="600" height="400">
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section card">
  <h2>Hubungi Kami</h2>
  @include('partials.contact_cta')
</section>
@endsection