    <footer>
      <div class="footer-content">
        <div class="footer-section">
          <img src="{{ asset('images/logo-bts.webp') }}" alt="Logo BTS" class="footer-logo">
          <p>CV Berlian Tunas Sejahtera - Solusi transportasi darat profesional untuk kebutuhan bisnis Anda.</p>
        </div>
        <div class="footer-section">
          <h4>Layanan</h4>
          <ul>
            <li>Sewa Truk</li>
            <li>Sewa Kontainer</li>
            <li>Pengiriman Antar Kota</li>
            <li>Layanan Logistik</li>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Kontak</h4>
          <p><i class="fas fa-phone"></i> 085100227961 / 087884170411</p>
          <p><i class="fas fa-envelope"></i> info@berliantunas.co.id</p>
          <p><i class="fas fa-map-marker-alt"></i> Jl. Raya Industri No. 88, Bekasi</p>
        </div>
        <div class="footer-section">
          <h4>Jam Operasional</h4>
          <p>Senin - Sabtu: 08:00 - 20:00</p>
          <p>Minggu: Tutup</p>
          <p>Darurat: 24 Jam</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© 2025 CV Berlian Tunas Sejahtera. Semua hak dilindungi.</p>
        <div class="footer-links">
          <a href="{{ route('login') }}" class="admin-link">
            <i class="fas fa-user-shield"></i> Admin Login
          </a>
          <div class="social-links">
            <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/6285100227961?text=Halo,%20saya%20ingin%20bertanya%20tentang%20layanan%20CV%20Berlian%20Tunas%20Sejahtera" class="social-link" target="_blank"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>
      </div>

<style>
.footer-links {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
.admin-link {
    color: #007bff;
    text-decoration: none;
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
    transition: background 0.3s;
}
.admin-link:hover {
    background: rgba(0, 123, 255, 0.1);
    color: #0056b3;
}
.social-links {
    display: flex;
    gap: 10px;
}
</style>
    </footer>
