<?php
session_start();
require_once 'config/database.php';

$page_title = 'Tentang E-Mading - E-Mading';
$current_page = 'about';

// Get statistics
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total_articles FROM artikel WHERE status = 'published'");
    $total_articles = $stmt->fetch()['total_articles'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_categories FROM kategori");
    $total_categories = $stmt->fetch()['total_categories'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE role IN ('guru', 'siswa')");
    $total_users = $stmt->fetch()['total_users'];
} catch(PDOException $e) {
    $total_articles = $total_categories = $total_users = 0;
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 120px 0 80px; background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%); position: relative; overflow: hidden;">
    <div class="container" style="position: relative; z-index: 2;">
        <div class="hero-content" style="text-align: center; color: white;">
            <div class="hero-badge" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 25px; margin-bottom: 20px; font-size: 14px; backdrop-filter: blur(10px);">
                <i class="fas fa-info-circle"></i>
                <span>Tentang Kami</span>
            </div>
            <h1 style="font-size: 48px; font-weight: 800; margin-bottom: 20px; background: linear-gradient(45deg, #fff, #ffd700); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Tentang E-Mading</h1>
            <p style="font-size: 20px; opacity: 0.9; max-width: 600px; margin: 0 auto 40px;">Platform Digital untuk Berbagi Informasi Sekolah</p>
            <div class="hero-features" style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; margin-top: 30px;">
                <div class="feature-badge" style="background: rgba(255,255,255,0.15); padding: 10px 20px; border-radius: 25px; backdrop-filter: blur(10px); display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Responsive</span>
                </div>
                <div class="feature-badge" style="background: rgba(255,255,255,0.15); padding: 10px 20px; border-radius: 25px; backdrop-filter: blur(10px); display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-users"></i>
                    <span>Multi-User</span>
                </div>
                <div class="feature-badge" style="background: rgba(255,255,255,0.15); padding: 10px 20px; border-radius: 25px; backdrop-filter: blur(10px); display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-shield-alt"></i>
                    <span>Secure</span>
                </div>
            </div>
        </div>
    </div>
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="10" cy="90" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>'); opacity: 0.3;"></div>
</section>

<!-- About Content -->
<section class="about" style="padding: 60px 0; background: white;">
    <div class="container">
        <div class="about-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div class="about-text">
                <div class="section-badge" style="display: inline-flex; align-items: center; gap: 8px; background: #f8f9ff; color: #5DADE2; padding: 8px 16px; border-radius: 20px; margin-bottom: 20px; font-size: 14px; font-weight: 500;">
                    <i class="fas fa-lightbulb"></i>
                    <span>Tentang Platform</span>
                </div>
                <h2 style="font-size: 36px; margin-bottom: 25px; color: #2c3e50; font-weight: 700;">Apa itu E-Mading?</h2>
                <p style="font-size: 18px; color: #7f8c8d; margin-bottom: 30px; line-height: 1.8;">E-Mading (Electronic Magazine) adalah platform digital yang memungkinkan sekolah untuk berbagi informasi, berita, dan pengumuman secara elektronik. Dengan desain yang modern dan user-friendly, E-Mading memudahkan siswa, guru, dan orang tua untuk mengakses informasi terkini.</p>
                
                <div class="key-points" style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 30px;">
                    <div class="point" style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #5DADE2;">
                        <div style="width: 40px; height: 40px; background: #5DADE2; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-rocket" style="color: white; font-size: 16px;"></i>
                        </div>
                        <div>
                            <h4 style="color: #2c3e50; margin-bottom: 5px;">Modern & Cepat</h4>
                            <p style="color: #7f8c8d; font-size: 14px; margin: 0;">Interface modern dengan performa yang optimal</p>
                        </div>
                    </div>
                    <div class="point" style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #3498DB;">
                        <div style="width: 40px; height: 40px; background: #3498DB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-lock" style="color: white; font-size: 16px;"></i>
                        </div>
                        <div>
                            <h4 style="color: #2c3e50; margin-bottom: 5px;">Aman & Terpercaya</h4>
                            <p style="color: #7f8c8d; font-size: 14px; margin: 0;">Sistem keamanan berlapis untuk melindungi data</p>
                        </div>
                    </div>
                    <div class="point" style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #f093fb;">
                        <div style="width: 40px; height: 40px; background: #f093fb; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-heart" style="color: white; font-size: 16px;"></i>
                        </div>
                        <div>
                            <h4 style="color: #2c3e50; margin-bottom: 5px;">User-Friendly</h4>
                            <p style="color: #7f8c8d; font-size: 14px; margin: 0;">Mudah digunakan untuk semua kalangan</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-image" style="position: relative;">
                <div style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                    <img src="https://via.placeholder.com/500x400/667eea/ffffff?text=E-Mading+Platform" alt="E-Mading" style="width: 100%; border-radius: 20px;">
                    <div style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.9); padding: 10px 15px; border-radius: 20px; backdrop-filter: blur(10px);">
                        <div style="display: flex; align-items: center; gap: 8px; color: #5DADE2; font-weight: 600;">
                            <i class="fas fa-star"></i>
                            <span>Platform Terbaik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision Mission Section -->
<section style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-header-modern" style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; font-weight: 700; color: #2c3e50; margin-bottom: 15px;">Visi & Misi</h2>
            <p style="font-size: 18px; color: #7f8c8d; max-width: 500px; margin: 0 auto;">Komitmen kami dalam membangun platform komunikasi digital terbaik</p>
        </div>
        
        <div class="vision-mission" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 60px;">
            <div class="vision" style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(135deg, #5DADE2, #3498DB);"></div>
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #5DADE2, #3498DB); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-eye" style="color: white; font-size: 24px;"></i>
                    </div>
                    <h4 style="color: #2c3e50; font-size: 24px; font-weight: 600; margin: 0;">Visi</h4>
                </div>
                <p style="color: #7f8c8d; line-height: 1.8; font-size: 16px;">Menjadi platform komunikasi digital terdepan yang menghubungkan seluruh komunitas sekolah dalam berbagi informasi dan pengetahuan.</p>
            </div>
            <div class="mission" style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(135deg, #f093fb, #f5576c);"></div>
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-bullseye" style="color: white; font-size: 24px;"></i>
                    </div>
                    <h4 style="color: #2c3e50; font-size: 24px; font-weight: 600; margin: 0;">Misi</h4>
                </div>
                <ul style="color: #7f8c8d; line-height: 1.8; font-size: 16px; padding-left: 0; list-style: none;">
                    <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 10px;">
                        <i class="fas fa-check-circle" style="color: #f093fb; margin-top: 2px;"></i>
                        <span>Menyediakan platform yang mudah digunakan untuk berbagi informasi</span>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 10px;">
                        <i class="fas fa-check-circle" style="color: #f093fb; margin-top: 2px;"></i>
                        <span>Meningkatkan komunikasi antara guru, siswa, dan orang tua</span>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 10px;">
                        <i class="fas fa-check-circle" style="color: #f093fb; margin-top: 2px;"></i>
                        <span>Mendorong kreativitas siswa dalam menulis dan berbagi ide</span>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 10px;">
                        <i class="fas fa-check-circle" style="color: #f093fb; margin-top: 2px;"></i>
                        <span>Menyebarkan informasi sekolah secara cepat dan akurat</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="features" style="margin-top: 40px;">
            <div class="section-header-modern" style="text-align: center; margin-bottom: 40px;">
                <h3 style="font-size: 28px; font-weight: 600; color: #2c3e50; margin-bottom: 10px;">Fitur Unggulan</h3>
                <p style="color: #7f8c8d;">Berbagai fitur canggih untuk pengalaman terbaik</p>
            </div>
            <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">
                <div class="feature" style="display: flex; align-items: flex-start; gap: 15px; padding: 25px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-mobile-alt" style="color: white; font-size: 20px;"></i>
                    </div>
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 8px; font-weight: 600;">Responsive Design</h4>
                        <p style="color: #7f8c8d; font-size: 14px; line-height: 1.6; margin: 0;">Dapat diakses dari berbagai perangkat dengan tampilan yang optimal</p>
                    </div>
                </div>
                <div class="feature" style="display: flex; align-items: flex-start; gap: 15px; padding: 25px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #5DADE2, #3498DB); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-users" style="color: white; font-size: 20px;"></i>
                    </div>
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 8px; font-weight: 600;">Multi-User System</h4>
                        <p style="color: #7f8c8d; font-size: 14px; line-height: 1.6; margin: 0;">Sistem role untuk Admin, Guru, dan Siswa dengan hak akses berbeda</p>
                    </div>
                </div>
                <div class="feature" style="display: flex; align-items: flex-start; gap: 15px; padding: 25px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-shield-alt" style="color: white; font-size: 20px;"></i>
                    </div>
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 8px; font-weight: 600;">Sistem Moderasi</h4>
                        <p style="color: #7f8c8d; font-size: 14px; line-height: 1.6; margin: 0;">Artikel siswa direview sebelum dipublikasi untuk menjaga kualitas</p>
                    </div>
                </div>
                <div class="feature" style="display: flex; align-items: flex-start; gap: 15px; padding: 25px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #a8edea, #fed6e3); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-search" style="color: #5DADE2; font-size: 20px;"></i>
                    </div>
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 8px; font-weight: 600;">Pencarian Mudah</h4>
                        <p style="color: #7f8c8d; font-size: 14px; line-height: 1.6; margin: 0;">Filter berdasarkan kategori dan tanggal untuk menemukan artikel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section" style="background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%); padding: 80px 0; position: relative; overflow: hidden;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>'); opacity: 0.3;"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="section-header-modern" style="text-align: center; margin-bottom: 60px;">
            <div class="section-badge" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.2); color: white; padding: 8px 16px; border-radius: 20px; margin-bottom: 20px; font-size: 14px; font-weight: 500; backdrop-filter: blur(10px);">
                <i class="fas fa-chart-line"></i>
                <span>Statistik Platform</span>
            </div>
            <h2 style="font-size: 36px; font-weight: 700; color: white; margin-bottom: 15px;">Pencapaian Kami</h2>
            <p style="font-size: 18px; color: rgba(255,255,255,0.9); max-width: 500px; margin: 0 auto;">Data real-time yang menunjukkan pertumbuhan dan aktivitas platform</p>
        </div>
        
        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px;">
            <div class="stat-item" style="text-align: center; padding: 40px 30px; background: rgba(255,255,255,0.15); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">
                <div style="width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; backdrop-filter: blur(10px);">
                    <i class="fas fa-newspaper" style="font-size: 28px; color: #ffd700;"></i>
                </div>
                <div class="stat-number" style="font-size: 48px; font-weight: 700; color: #ffd700; margin-bottom: 10px; display: block;"><?php echo $total_articles; ?></div>
                <div class="stat-label" style="font-size: 16px; color: rgba(255,255,255,0.9); font-weight: 500;">Artikel Dipublikasi</div>
            </div>
            <div class="stat-item" style="text-align: center; padding: 40px 30px; background: rgba(255,255,255,0.15); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">
                <div style="width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; backdrop-filter: blur(10px);">
                    <i class="fas fa-th-large" style="font-size: 28px; color: #ffd700;"></i>
                </div>
                <div class="stat-number" style="font-size: 48px; font-weight: 700; color: #ffd700; margin-bottom: 10px; display: block;"><?php echo $total_categories; ?></div>
                <div class="stat-label" style="font-size: 16px; color: rgba(255,255,255,0.9); font-weight: 500;">Kategori Tersedia</div>
            </div>
            <div class="stat-item" style="text-align: center; padding: 40px 30px; background: rgba(255,255,255,0.15); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">
                <div style="width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; backdrop-filter: blur(10px);">
                    <i class="fas fa-users" style="font-size: 28px; color: #ffd700;"></i>
                </div>
                <div class="stat-number" style="font-size: 48px; font-weight: 700; color: #ffd700; margin-bottom: 10px; display: block;"><?php echo $total_users; ?></div>
                <div class="stat-label" style="font-size: 16px; color: rgba(255,255,255,0.9); font-weight: 500;">Pengguna Aktif</div>
            </div>
            <div class="stat-item" style="text-align: center; padding: 40px 30px; background: rgba(255,255,255,0.15); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s ease;">
                <div style="width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; backdrop-filter: blur(10px);">
                    <i class="fas fa-clock" style="font-size: 28px; color: #ffd700;"></i>
                </div>
                <div class="stat-number" style="font-size: 48px; font-weight: 700; color: #ffd700; margin-bottom: 10px; display: block;">24/7</div>
                <div class="stat-label" style="font-size: 16px; color: rgba(255,255,255,0.9); font-weight: 500;">Akses Online</div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section" style="padding: 80px 0; background: white;">
    <div class="container">
        <div class="section-header-modern" style="text-align: center; margin-bottom: 60px;">
            <div class="section-badge" style="display: inline-flex; align-items: center; gap: 8px; background: #f8f9ff; color: #5DADE2; padding: 8px 16px; border-radius: 20px; margin-bottom: 20px; font-size: 14px; font-weight: 500;">
                <i class="fas fa-phone-alt"></i>
                <span>Hubungi Kami</span>
            </div>
            <h2 style="font-size: 36px; font-weight: 700; color: #2c3e50; margin-bottom: 15px;">Hubungi Kami</h2>
            <p style="font-size: 18px; color: #7f8c8d; max-width: 500px; margin: 0 auto;">Punya pertanyaan atau saran? Jangan ragu untuk menghubungi tim E-Mading</p>
        </div>
        
        <div class="contact-content">
            <div class="contact-info" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div class="contact-item" style="display: flex; align-items: flex-start; gap: 20px; padding: 30px; background: #f8f9fa; border-radius: 20px; transition: all 0.3s ease; border-left: 4px solid #5DADE2;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #5DADE2, #3498DB); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-school" style="color: white; font-size: 24px;"></i>
                    </div>
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 10px; font-size: 20px; font-weight: 600;">SMK Bakti Nusantara 666</h4>
                        <p style="color: #7f8c8d; margin: 0; line-height: 1.6;">Jl. Raya Percobaan No.65, Cileunyi Kulon, Kec. Cileunyi, Kabupaten Bandung, Jawa Barat</p>
                        <div style="margin-top: 15px; display: flex; align-items: center; gap: 8px; color: #5DADE2; font-size: 14px;">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Lihat di Google Maps</span>
                        </div>
                    </div>
                </div>
                <div class="contact-item" style="display: flex; align-items: flex-start; gap: 20px; padding: 30px; background: #f8f9fa; border-radius: 20px; transition: all 0.3s ease; border-left: 4px solid #f093fb;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-envelope" style="color: white; font-size: 24px;"></i>
                    </div>
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 10px; font-size: 20px; font-weight: 600;">Email</h4>
                        <p style="color: #7f8c8d; margin: 0 0 10px 0; line-height: 1.6;">info@smkbaktinusantara.sch.id<br>admin@smkbaktinusantara.sch.id</p>
                        <div style="margin-top: 15px; display: flex; align-items: center; gap: 8px; color: #f093fb; font-size: 14px;">
                            <i class="fas fa-paper-plane"></i>
                            <span>Kirim Email</span>
                        </div>
                    </div>
                </div>
                <div class="contact-item" style="display: flex; align-items: flex-start; gap: 20px; padding: 30px; background: #f8f9fa; border-radius: 20px; transition: all 0.3s ease; border-left: 4px solid #4facfe;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-phone" style="color: white; font-size: 24px;"></i>
                    </div>
                    <div>
                        <h4 style="color: #2c3e50; margin-bottom: 10px; font-size: 20px; font-weight: 600;">Telepon</h4>
                        <p style="color: #7f8c8d; margin: 0 0 10px 0; line-height: 1.6;">(021) 123-4567<br>(021) 123-4568</p>
                        <div style="margin-top: 15px; display: flex; align-items: center; gap: 8px; color: #4facfe; font-size: 14px;">
                            <i class="fas fa-phone-alt"></i>
                            <span>Hubungi Sekarang</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 50px; text-align: center; padding: 40px; background: linear-gradient(135deg, #f8f9ff, #fff); border-radius: 20px; border: 1px solid #e8ecf3;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #5DADE2, #3498DB); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-clock" style="color: white; font-size: 32px;"></i>
                </div>
                <h3 style="color: #2c3e50; margin-bottom: 15px; font-size: 24px; font-weight: 600;">Jam Operasional</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div>
                        <h4 style="color: #5DADE2; margin-bottom: 8px; font-weight: 600;">Senin - Jumat</h4>
                        <p style="color: #7f8c8d; margin: 0;">07:00 - 16:00 WIB</p>
                    </div>
                    <div>
                        <h4 style="color: #5DADE2; margin-bottom: 8px; font-weight: 600;">Sabtu</h4>
                        <p style="color: #7f8c8d; margin: 0;">07:00 - 12:00 WIB</p>
                    </div>
                    <div>
                        <h4 style="color: #5DADE2; margin-bottom: 8px; font-weight: 600;">Minggu</h4>
                        <p style="color: #7f8c8d; margin: 0;">Tutup</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.feature:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.stat-item:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
}

.contact-item:hover {
    transform: translateY(-5px);
    background: white !important;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.point:hover {
    transform: translateX(10px);
    box-shadow: 0 5px 15px rgba(93, 173, 226, 0.2);
}

@media (max-width: 768px) {
    .vision-mission {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }
    
    .features-grid {
        grid-template-columns: 1fr !important;
    }
    
    .about-content {
        grid-template-columns: 1fr !important;
        text-align: center;
    }
    
    .hero-features {
        gap: 15px !important;
    }
    
    .feature-badge {
        padding: 8px 16px !important;
        font-size: 12px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
    }
    
    .contact-info {
        grid-template-columns: 1fr !important;
    }
}

/* Animation classes */
.fade-in-up {
    animation: fadeInUp 0.8s ease forwards;
    opacity: 0;
    transform: translateY(30px);
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.scale-in {
    animation: scaleIn 0.6s ease forwards;
    opacity: 0;
    transform: scale(0.8);
}

@keyframes scaleIn {
    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>

<script>
// Add scroll animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('fade-in-up');
        }
    });
}, observerOptions);

// Observe elements for animation
document.addEventListener('DOMContentLoaded', function() {
    const animatedElements = document.querySelectorAll('.feature, .stat-item, .contact-item, .point, .vision, .mission');
    
    animatedElements.forEach((element, index) => {
        element.style.animationDelay = `${index * 0.1}s`;
        observer.observe(element);
    });
    
    // Add counter animation for stats
    const statNumbers = document.querySelectorAll('.stat-number');
    statNumbers.forEach(stat => {
        const finalNumber = stat.textContent;
        if (!isNaN(finalNumber)) {
            let currentNumber = 0;
            const increment = Math.ceil(finalNumber / 50);
            
            const counter = setInterval(() => {
                currentNumber += increment;
                if (currentNumber >= finalNumber) {
                    stat.textContent = finalNumber;
                    clearInterval(counter);
                } else {
                    stat.textContent = currentNumber;
                }
            }, 30);
        }
    });
    
    // Add hover effects for contact items
    document.querySelectorAll('.contact-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transition = 'all 0.3s ease';
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>