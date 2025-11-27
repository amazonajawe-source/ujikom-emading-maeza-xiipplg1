document.addEventListener('DOMContentLoaded', function() {
    // Navigation
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('section');

    // Filter tabs
    const filterTabs = document.querySelectorAll('.filter-tab');
    const postCards = document.querySelectorAll('.post-card');

    // Sample post data
    const posts = {
        1: {
            title: 'Pengumuman Ujian Semester Genap 2024',
            category: 'Akademik',
            date: '15 Jan 2024',
            image: 'https://via.placeholder.com/600x300',
            content: `
                <p>Jadwal ujian semester genap 2024 akan dimulai pada tanggal 20 Januari 2024. Semua siswa diharapkan mempersiapkan diri dengan baik untuk menghadapi ujian ini.</p>
                
                <h4>Jadwal Ujian:</h4>
                <ul>
                    <li><strong>20-22 Januari 2024:</strong> Ujian Teori untuk semua mata pelajaran</li>
                    <li><strong>23-25 Januari 2024:</strong> Ujian Praktik untuk mata pelajaran yang memerlukan</li>
                    <li><strong>26 Januari 2024:</strong> Ujian Susulan bagi siswa yang berhalangan</li>
                </ul>
                
                <h4>Ketentuan Ujian:</h4>
                <ul>
                    <li>Siswa wajib hadir 15 menit sebelum ujian dimulai</li>
                    <li>Membawa alat tulis lengkap (pulpen, pensil, penggaris, dll)</li>
                    <li>Memakai seragam sekolah yang rapi dan lengkap</li>
                    <li>Tidak diperbolehkan membawa HP atau alat elektronik lainnya</li>
                    <li>Membawa kartu ujian yang telah diberikan wali kelas</li>
                </ul>
                
                <p>Untuk informasi lebih lanjut mengenai jadwal ujian per kelas dan mata pelajaran, silakan hubungi bagian akademik sekolah atau lihat pengumuman di papan informasi sekolah.</p>
                
                <p><strong>Semoga semua siswa dapat mengerjakan ujian dengan baik dan meraih hasil yang memuaskan!</strong></p>
            `
        },
        2: {
            title: 'Lomba Karya Tulis Ilmiah 2024',
            category: 'Ekstrakurikuler',
            date: '14 Jan 2024',
            image: 'https://via.placeholder.com/600x300',
            content: `
                <p>Pendaftaran lomba karya tulis ilmiah tingkat sekolah dibuka hingga 30 Januari 2024 dengan tema besar "Teknologi untuk Masa Depan". Lomba ini terbuka untuk seluruh siswa kelas X, XI, dan XII.</p>
                
                <h4>Kategori Lomba:</h4>
                <ul>
                    <li><strong>Teknologi Informasi:</strong> Inovasi dalam bidang IT dan digital</li>
                    <li><strong>Teknologi Lingkungan:</strong> Solusi teknologi untuk masalah lingkungan</li>
                    <li><strong>Teknologi Kesehatan:</strong> Aplikasi teknologi dalam bidang kesehatan</li>
                    <li><strong>Teknologi Pendidikan:</strong> Pemanfaatan teknologi untuk pembelajaran</li>
                </ul>
                
                <h4>Syarat dan Ketentuan:</h4>
                <ul>
                    <li>Peserta adalah siswa aktif kelas X, XI, atau XII</li>
                    <li>Dapat mengikuti secara individu atau tim (maksimal 3 orang)</li>
                    <li>Karya tulis maksimal 15 halaman (tidak termasuk cover dan daftar pustaka)</li>
                    <li>Karya tulis belum pernah dipublikasikan atau dilombakan sebelumnya</li>
                    <li>Menggunakan format penulisan yang telah ditentukan</li>
                </ul>
                
                <h4>Hadiah Pemenang:</h4>
                <ul>
                    <li><strong>Juara 1:</strong> Rp 2.000.000 + Piala + Sertifikat</li>
                    <li><strong>Juara 2:</strong> Rp 1.500.000 + Piala + Sertifikat</li>
                    <li><strong>Juara 3:</strong> Rp 1.000.000 + Piala + Sertifikat</li>
                    <li><strong>Harapan 1-3:</strong> Rp 500.000 + Sertifikat</li>
                </ul>
                
                <p>Pendaftaran dapat dilakukan di ruang OSIS atau melalui email: <strong>osis@sekolah.ac.id</strong>. Jangan lewatkan kesempatan emas ini untuk menunjukkan kreativitas dan kemampuan menulis kalian!</p>
            `
        },
        3: {
            title: 'Libur Semester Genap 2024',
            category: 'Pengumuman',
            date: '13 Jan 2024',
            image: 'https://via.placeholder.com/600x300',
            content: `
                <p>Libur semester genap akan dimulai pada tanggal 1 Februari 2024 hingga 15 Februari 2024. Selamat berlibur untuk semua siswa, guru, dan staff sekolah!</p>
                
                <h4>Jadwal Libur:</h4>
                <ul>
                    <li><strong>1-15 Februari 2024:</strong> Libur Semester Genap</li>
                    <li><strong>16 Februari 2024:</strong> Masuk sekolah kembali (semester baru)</li>
                    <li><strong>17 Februari 2024:</strong> Orientasi dan pembagian kelas baru</li>
                    <li><strong>18 Februari 2024:</strong> Mulai kegiatan belajar mengajar normal</li>
                </ul>
                
                <h4>Kegiatan Selama Libur (Opsional):</h4>
                <ul>
                    <li><strong>Program Remedial:</strong> Bagi siswa yang memerlukan perbaikan nilai</li>
                    <li><strong>Kegiatan Ekstrakurikuler:</strong> Latihan rutin untuk persiapan kompetisi</li>
                    <li><strong>Program Pengayaan:</strong> Untuk siswa yang ingin mendalami materi tertentu</li>
                    <li><strong>Bimbingan Konseling:</strong> Konsultasi akademik dan karir</li>
                </ul>
                
                <h4>Persiapan Semester Baru:</h4>
                <ul>
                    <li>Pembayaran SPP semester baru (dapat dilakukan selama libur)</li>
                    <li>Pembelian buku pelajaran dan alat tulis</li>
                    <li>Persiapan seragam dan perlengkapan sekolah</li>
                    <li>Cek jadwal pelajaran baru yang akan dibagikan</li>
                </ul>
                
                <p>Manfaatkan waktu libur dengan baik untuk beristirahat, menghabiskan waktu bersama keluarga, dan mempersiapkan diri untuk semester yang baru. Selamat berlibur dan sampai jumpa di semester baru!</p>
            `
        }
    };

    // Smooth scrolling for navigation (only for same-page links)
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Only prevent default for same-page section links (starting with #)
            if (href.startsWith('#')) {
                e.preventDefault();
                const targetId = href.substring(1);
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    targetSection.scrollIntoView({
                        behavior: 'smooth'
                    });
                    
                    // Update active nav link
                    navLinks.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                }
            }
            // For regular page links (posts.php, categories.php, etc.), let them work normally
        });
    });

    // Filter functionality
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active tab
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Filter posts
            postCards.forEach(card => {
                const category = card.getAttribute('data-category');
                
                if (filter === 'all' || category === filter) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.5s ease-in';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // Category card click
    const categoryCards = document.querySelectorAll('.category-card');
    categoryCards.forEach(card => {
        card.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            // Scroll to posts section
            document.getElementById('posts').scrollIntoView({
                behavior: 'smooth'
            });
            
            // Filter posts by category
            setTimeout(() => {
                const targetTab = document.querySelector(`[data-filter="${category}"]`);
                if (targetTab) {
                    targetTab.click();
                }
            }, 500);
        });
    });

    // Search functionality
    window.toggleSearch = function() {
        const searchOverlay = document.getElementById('searchOverlay');
        const searchInput = document.getElementById('searchInput');
        
        if (searchOverlay.style.display === 'flex') {
            searchOverlay.style.display = 'none';
        } else {
            searchOverlay.style.display = 'flex';
            searchInput.focus();
        }
    };

    // Search input functionality
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        postCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const content = card.querySelector('p').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || content.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Login modal
    window.showLoginModal = function() {
        document.getElementById('loginModal').style.display = 'block';
    };

    window.closeLoginModal = function() {
        document.getElementById('loginModal').style.display = 'none';
    };

    // Post modal
    window.openPost = function(postId) {
        const modal = document.getElementById('postModal');
        const post = posts[postId];
        
        if (post) {
            document.getElementById('postTitle').textContent = post.title;
            document.getElementById('postCategory').textContent = post.category;
            document.getElementById('postDate').textContent = post.date;
            document.getElementById('postImage').src = post.image;
            document.getElementById('postContent').innerHTML = post.content;
            
            modal.style.display = 'block';
        }
    };

    window.closePostModal = function() {
        document.getElementById('postModal').style.display = 'none';
    };

    // Scroll to section
    window.scrollToSection = function(sectionId) {
        document.getElementById(sectionId).scrollIntoView({
            behavior: 'smooth'
        });
    };

    // Close modals when clicking outside
    window.onclick = function(event) {
        const loginModal = document.getElementById('loginModal');
        const postModal = document.getElementById('postModal');
        const searchOverlay = document.getElementById('searchOverlay');
        
        if (event.target === loginModal) {
            loginModal.style.display = 'none';
        }
        if (event.target === postModal) {
            postModal.style.display = 'none';
        }
        if (event.target === searchOverlay) {
            searchOverlay.style.display = 'none';
        }
    };

    // Scroll spy for navigation
    window.addEventListener('scroll', function() {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (scrollY >= (sectionTop - 200)) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').substring(1) === current) {
                link.classList.add('active');
            }
        });
    });

    // Add fade-in animation for cards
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

    // Apply animation to elements
    const animatedElements = document.querySelectorAll('.post-card, .category-card');
    animatedElements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
        observer.observe(element);
    });

    // Add CSS animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
});