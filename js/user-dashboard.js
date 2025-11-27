document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const postsGrid = document.getElementById('postsGrid');
    const postCards = document.querySelectorAll('.post-card');

    // Sample post data
    const posts = {
        1: {
            title: 'Pengumuman Ujian Semester',
            image: 'https://via.placeholder.com/600x300',
            content: `
                <p>Jadwal ujian semester genap 2024 akan dimulai pada tanggal 20 Januari 2024. Semua siswa diharapkan mempersiapkan diri dengan baik.</p>
                
                <h4>Jadwal Ujian:</h4>
                <ul>
                    <li>20-22 Januari 2024: Ujian Teori</li>
                    <li>23-25 Januari 2024: Ujian Praktik</li>
                    <li>26 Januari 2024: Ujian Susulan</li>
                </ul>
                
                <h4>Ketentuan Ujian:</h4>
                <ul>
                    <li>Siswa wajib hadir 15 menit sebelum ujian dimulai</li>
                    <li>Membawa alat tulis lengkap</li>
                    <li>Memakai seragam sekolah yang rapi</li>
                    <li>Tidak diperbolehkan membawa HP atau alat elektronik lainnya</li>
                </ul>
                
                <p>Untuk informasi lebih lanjut, silakan hubungi bagian akademik sekolah.</p>
            `
        },
        2: {
            title: 'Lomba Karya Tulis Ilmiah',
            image: 'https://via.placeholder.com/600x300',
            content: `
                <p>Pendaftaran lomba karya tulis ilmiah tingkat sekolah dibuka hingga 30 Januari 2024 dengan tema "Teknologi untuk Masa Depan".</p>
                
                <h4>Kategori Lomba:</h4>
                <ul>
                    <li>Teknologi Informasi</li>
                    <li>Teknologi Lingkungan</li>
                    <li>Teknologi Kesehatan</li>
                    <li>Teknologi Pendidikan</li>
                </ul>
                
                <h4>Syarat Peserta:</h4>
                <ul>
                    <li>Siswa aktif kelas X, XI, atau XII</li>
                    <li>Maksimal 3 orang per tim</li>
                    <li>Karya tulis maksimal 15 halaman</li>
                    <li>Belum pernah dipublikasikan</li>
                </ul>
                
                <h4>Hadiah:</h4>
                <ul>
                    <li>Juara 1: Rp 2.000.000 + Piala + Sertifikat</li>
                    <li>Juara 2: Rp 1.500.000 + Piala + Sertifikat</li>
                    <li>Juara 3: Rp 1.000.000 + Piala + Sertifikat</li>
                </ul>
                
                <p>Pendaftaran dapat dilakukan di ruang OSIS atau melalui email: osis@sekolah.ac.id</p>
            `
        },
        3: {
            title: 'Libur Semester Genap',
            image: 'https://via.placeholder.com/600x300',
            content: `
                <p>Libur semester genap akan dimulai pada tanggal 1 Februari 2024 hingga 15 Februari 2024. Selamat berlibur!</p>
                
                <h4>Jadwal Libur:</h4>
                <ul>
                    <li>1-15 Februari 2024: Libur Semester</li>
                    <li>16 Februari 2024: Masuk sekolah kembali</li>
                    <li>17 Februari 2024: Orientasi semester baru</li>
                </ul>
                
                <h4>Kegiatan Selama Libur:</h4>
                <ul>
                    <li>Program remedial (bagi yang memerlukan)</li>
                    <li>Kegiatan ekstrakurikuler pilihan</li>
                    <li>Program pengayaan</li>
                </ul>
                
                <h4>Persiapan Semester Baru:</h4>
                <ul>
                    <li>Pembayaran SPP semester baru</li>
                    <li>Pembelian buku pelajaran</li>
                    <li>Persiapan seragam dan perlengkapan sekolah</li>
                </ul>
                
                <p>Selamat menikmati libur semester dan sampai jumpa di semester baru!</p>
            `
        }
    };

    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        filterPosts(searchTerm);
    });

    // Category filter functionality
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Filter posts by category
            const category = this.getAttribute('data-category');
            filterByCategory(category);
        });
    });

    // Filter posts by search term
    function filterPosts(searchTerm) {
        postCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const content = card.querySelector('p').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || content.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Filter posts by category
    function filterByCategory(category) {
        postCards.forEach(card => {
            const cardCategory = card.getAttribute('data-category');
            
            if (category === 'all' || cardCategory === category) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Open post modal
    window.openPost = function(postId) {
        const modal = document.getElementById('postModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalImage = document.getElementById('modalImage');
        const modalContent = document.getElementById('modalContent');
        
        const post = posts[postId];
        if (post) {
            modalTitle.textContent = post.title;
            modalImage.src = post.image;
            modalContent.innerHTML = post.content;
            modal.style.display = 'block';
        }
    };

    // Close post modal
    window.closePostModal = function() {
        document.getElementById('postModal').style.display = 'none';
    };

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('postModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    };

    // Logout function
    window.logout = function() {
        if (confirm('Apakah Anda yakin ingin keluar?')) {
            window.location.href = '../emading.html';
        }
    };

    // Add smooth scroll animation for cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Apply animation to post cards
    postCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
        observer.observe(card);
    });
});