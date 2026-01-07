document.addEventListener("DOMContentLoaded", () => {
    // Mobile menu functionality
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.querySelector('.nav-links');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('show');
        });
    }

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                // Close mobile menu after clicking
                if (navLinks) {
                    navLinks.classList.remove('show');
                }
            }
        });
    });

    // Add scroll effect to navbar
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(255,255,255,0.98)';
            navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
        } else {
            navbar.style.background = 'rgba(255,255,255,0.95)';
            navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.08)';
        }
    });

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.3,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Add animation to cards (exclude fleet section for faster loading)
    document.querySelectorAll('.card').forEach(card => {
        if (!card.closest('#fleet')) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            observer.observe(card);
        }
    });

    // Tracking functionality
    const trackBtn = document.getElementById('trackBtn');
    const trackingNumber = document.getElementById('trackingNumber');
    const trackingResult = document.getElementById('trackingResult');

    // Mock tracking data
    const mockTrackingData = {
        'BTS2025001': {
            status: 'delivered',
            statusText: 'Dikirim',
            sender: 'PT Nusantara, Jakarta',
            receiver: 'PT Maju Bersama, Surabaya',
            itemType: 'Elektronik',
            estimatedArrival: '18 Desember 2025, 14:30',
            timeline: [
                {
                    status: 'completed',
                    title: 'Paket Diterima',
                    description: 'Paket telah diterima di gudang Jakarta',
                    date: '16 Desember 2025, 08:00'
                },
                {
                    status: 'completed',
                    title: 'Dalam Perjalanan',
                    description: 'Paket sedang dalam perjalanan menuju Surabaya',
                    date: '16 Desember 2025, 10:30'
                },
                {
                    status: 'completed',
                    title: 'Tiba di Transit Point',
                    description: 'Paket tiba di transit point Semarang',
                    date: '17 Desember 2025, 06:15'
                },
                {
                    status: 'completed',
                    title: 'Dikirim ke Tujuan',
                    description: 'Paket dikirim ke alamat tujuan',
                    date: '17 Desember 2025, 14:20'
                },
                {
                    status: 'current',
                    title: 'Diterima Penerima',
                    description: 'Paket telah diterima oleh penerima',
                    date: '18 Desember 2025, 14:30'
                }
            ]
        },
        'BTS2025002': {
            status: 'in-transit',
            statusText: 'Dalam Perjalanan',
            sender: 'CV Cipta Karya, Bandung',
            receiver: 'PT Logistik Nusantara, Medan',
            itemType: 'Pakaian',
            estimatedArrival: '20 Desember 2025, 16:00',
            timeline: [
                {
                    status: 'completed',
                    title: 'Paket Diterima',
                    description: 'Paket telah diterima di gudang Bandung',
                    date: '17 Desember 2025, 09:00'
                },
                {
                    status: 'completed',
                    title: 'Dalam Perjalanan',
                    description: 'Paket sedang dalam perjalanan menuju Medan',
                    date: '17 Desember 2025, 11:45'
                },
                {
                    status: 'current',
                    title: 'Tiba di Transit Point',
                    description: 'Paket tiba di transit point Jakarta',
                    date: '18 Desember 2025, 08:30'
                },
                {
                    status: 'pending',
                    title: 'Dikirim ke Tujuan',
                    description: 'Paket akan dikirim ke alamat tujuan',
                    date: '19 Desember 2025, 10:00'
                },
                {
                    status: 'pending',
                    title: 'Diterima Penerima',
                    description: 'Estimasi diterima penerima',
                    date: '20 Desember 2025, 16:00'
                }
            ]
        },
        'BTS2025003': {
            status: 'processing',
            statusText: 'Diproses',
            sender: 'PT Maju Bersama, Yogyakarta',
            receiver: 'CV Berlian, Bali',
            itemType: 'Makanan',
            estimatedArrival: '21 Desember 2025, 12:00',
            timeline: [
                {
                    status: 'completed',
                    title: 'Paket Diterima',
                    description: 'Paket telah diterima di gudang Yogyakarta',
                    date: '18 Desember 2025, 07:30'
                },
                {
                    status: 'current',
                    title: 'Sedang Diproses',
                    description: 'Paket sedang diproses untuk pengiriman',
                    date: '18 Desember 2025, 10:00'
                },
                {
                    status: 'pending',
                    title: 'Dalam Perjalanan',
                    description: 'Paket akan dikirim ke Bali',
                    date: '19 Desember 2025, 08:00'
                },
                {
                    status: 'pending',
                    title: 'Diterima Penerima',
                    description: 'Estimasi diterima penerima',
                    date: '21 Desember 2025, 12:00'
                }
            ]
        }
    };

    function displayTrackingResult(data) {
        document.getElementById('resultTrackingId').textContent = trackingNumber.value.toUpperCase();
        document.getElementById('resultStatus').textContent = data.statusText;
        document.getElementById('resultStatus').className = `tracking-status ${data.status}`;
        document.getElementById('sender').textContent = data.sender;
        document.getElementById('receiver').textContent = data.receiver;
        document.getElementById('itemType').textContent = data.itemType;
        document.getElementById('estimatedArrival').textContent = data.estimatedArrival;

        const timelineContainer = document.getElementById('trackingTimeline');
        timelineContainer.innerHTML = '';

        data.timeline.forEach(item => {
            const timelineItem = document.createElement('div');
            timelineItem.className = 'timeline-item';
            timelineItem.innerHTML = `
                <div class="timeline-icon ${item.status}">
                    ${item.status === 'completed' ? '✓' : item.status === 'current' ? '●' : '○'}
                </div>
                <div class="timeline-content">
                    <h4>${item.title}</h4>
                    <p>${item.description}</p>
                    <div class="timeline-date">${item.date}</div>
                </div>
            `;
            timelineContainer.appendChild(timelineItem);
        });

        trackingResult.style.display = 'block';
        trackingResult.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    if (trackBtn && trackingNumber) {
        trackBtn.addEventListener('click', () => {
            const trackingId = trackingNumber.value.trim().toUpperCase();

            if (!trackingId) {
                alert('Silakan masukkan nomor tracking!');
                return;
            }

            if (mockTrackingData[trackingId]) {
                displayTrackingResult(mockTrackingData[trackingId]);
            } else {
                alert('Nomor tracking tidak ditemukan. Silakan periksa kembali nomor tracking Anda.');
                trackingResult.style.display = 'none';
            }
        });

        // Allow Enter key to trigger tracking
        trackingNumber.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                trackBtn.click();
            }
        });
    }
});
