<div class="contact-vertical">
  <div class="contact-info-vertical">
    <h3>Informasi Kontak</h3>
    <p><strong>Alamat</strong><br>Jl. Raya Industri No. 88, Bekasi – Jawa Barat</p>
    <p><strong>Telepon</strong><br><a href="tel:085100227961" class="contact-link">085100227961</a> / <a href="tel:087884170411" class="contact-link">087884170411</a></p>
    <p><strong>Email</strong><br><a href="mailto:info@berliantunas.co.id" class="contact-link">info@berliantunas.co.id</a></p>
    <p><strong>WhatsApp</strong><br><a href="https://wa.me/6285100227961?text=Halo,%20saya%20ingin%20bertanya%20tentang%20layanan%20CV%20Berlian%20Tunas%20Sejahtera" class="whatsapp-btn" target="_blank"><i class="fab fa-whatsapp"></i> Chat WhatsApp</a></p>
  </div>
  <div class="contact-form-vertical">
    <h3>Kirim Pesan</h3>
    <form id="contactForm" action="{{ route('contact.send') }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="name">Nama <span class="required">*</span></label>
        <input type="text" id="name" name="name" required>
        <span class="error-message" id="nameError"></span>
      </div>
      <div class="form-group">
        <label for="contact">Email / Telepon <span class="required">*</span></label>
        <input type="text" id="contact" name="contact" required>
        <span class="error-message" id="contactError"></span>
      </div>
      <div class="form-group">
        <label for="message">Pesan <span class="required">*</span></label>
        <textarea id="message" name="message" required></textarea>
        <span class="error-message" id="messageError"></span>
      </div>
      <button type="submit" class="btn primary" id="submitBtn">Kirim Pesan</button>
    </form>
    <div id="successMessage" class="success-message" style="display: none;">
      <i class="fas fa-check-circle"></i> Pesan berhasil dikirim! Kami akan segera menghubungi Anda.
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    if(!form) return;
    const submitBtn = document.getElementById('submitBtn');
    const successMessage = document.getElementById('successMessage');

    const inputs = ['name', 'contact', 'message'];
    inputs.forEach(id => {
        const input = document.getElementById(id);
        const error = document.getElementById(id + 'Error');
        if(!input) return;
        input.addEventListener('blur', function() {
            if (!this.value.trim()) {
                error.textContent = 'Field ini wajib diisi';
                this.classList.add('error');
            } else {
                error.textContent = '';
                this.classList.remove('error');
            }
        });
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        submitBtn.disabled = true;

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            submitBtn.innerHTML = 'Kirim Pesan';
            submitBtn.disabled = false;
            if (data.success) {
                successMessage.style.display = 'block';
                form.reset();
                setTimeout(() => { successMessage.style.display = 'none'; }, 5000);
            } else {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            submitBtn.innerHTML = 'Kirim Pesan';
            submitBtn.disabled = false;
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    });

    document.querySelectorAll('.contact-link, .whatsapp-btn').forEach(link => {
        link.addEventListener('click', function(e) {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => { this.style.transform = 'scale(1)'; }, 150);
        });
    });
});
</script>
@endpush

@push('styles')
<style>
.contact-vertical {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.contact-info-vertical, .contact-form-vertical {
  flex: 1;
}

.contact-info-vertical h3, .contact-form-vertical h3 {
  margin-bottom: 20px;
  color: var(--primary-color);
}

.contact-link { color: var(--primary-color); text-decoration: none; transition: color 0.3s; }
.contact-link:hover { color: var(--primary-color-dark); text-decoration: underline; }
.form-group input, .form-group textarea { transition: border-color 0.3s, box-shadow 0.3s; }
.form-group input:focus, .form-group textarea:focus { border-color: var(--primary-color); box-shadow: 0 0 5px rgba(0, 123, 255, 0.5); }
.error { border-color: #dc3545 !important; }
.error-message { color: #dc3545; font-size: 0.875rem; margin-top: 5px; }
.required { color: #dc3545; }
.success-message { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-top: 15px; text-align: center; }
</style>
@endpush
