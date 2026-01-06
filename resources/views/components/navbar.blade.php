<div class="container">
    <header class="navbar">
      <div class="nav-content">
        <div class="nav-left">
          <img src="{{ asset('images/logo-bts.webp') }}" alt="Logo BTS" class="nav-logo">
          <div class="nav-brand">
            <div class="brand-title">CV Berlian Tunas Sejahtera</div>
            <div class="brand-subtitle">Jasa Transportasi Angkutan Darat</div>
          </div>
        </div>

        <nav class="nav-links">
          <a href="{{ route('tentang') }}" class="nav-link">Tentang</a>
          <a href="{{ route('armada') }}" class="nav-link">Armada</a>
          <a href="{{ route('layanan') }}" class="nav-link">Layanan</a>
          <a href="{{ route('tracking') }}" class="nav-link">Tracking</a>
          <a href="{{ route('hubungi') }}" class="btn-primary nav-link">Hubungi</a>
        </nav>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">☰</button>
      </div>
    </header>
</div>

<style>
.nav-links .nav-link {
    position: relative;
    transition: color 0.3s ease, transform 0.3s ease;
}

.nav-links .nav-link::after {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -5px;
    left: 50%;
    background-color: var(--primary-color);
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.nav-links .nav-link:hover::after {
    width: 100%;
}

.nav-links .nav-link:hover {
    color: var(--primary-color);
    transform: translateY(-2px);
}

.btn-primary.nav-link {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(0, 123, 255, 0); }
    100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
}

.menu-toggle {
    transition: transform 0.3s ease;
}

.menu-toggle:hover {
    transform: rotate(90deg);
}
</style>