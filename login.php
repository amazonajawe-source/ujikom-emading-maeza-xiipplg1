<?php
session_start();
require_once 'includes/security.php';

// Cek koneksi database
try {
    require_once 'config/database.php';
} catch(Exception $e) {
    log_error('Database connection failed: ' . $e->getMessage());
    die('Sistem sedang dalam perbaikan. Silakan coba lagi nanti.');
}

// Redirect jika sudah login (kecuali jika baru logout)
if(isset($_SESSION['user_id']) && !isset($_GET['logout'])) {
    switch($_SESSION['role']) {
        case 'admin':
            header('Location: pages/admin.php');
            break;
        case 'guru':
            header('Location: pages/guru.php');
            break;
        case 'siswa':
            header('Location: pages/siswa.php');
            break;
    }
    exit();
}

$error = '';
$success = '';

// Check for logout success message
if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $success = 'Anda telah berhasil keluar dari sistem. Terima kasih!';
}

if($_POST) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $error = 'Token keamanan tidak valid';
    } else {
        $email = sanitize_input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = sanitize_input($_POST['role'] ?? '');
        
        if($email && $password && $role) {
        try {
            // Cek apakah user ada
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
            $stmt->execute([$email, $role]);
            $user = $stmt->fetch();
            
            if($user) {
                // Debug: tampilkan info untuk troubleshooting
                // echo "Debug: User found, checking password...<br>";
                // echo "Input password: $password<br>";
                // echo "Stored hash: " . $user['password'] . "<br>";
                
                // Verifikasi password
                if(password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Redirect berdasarkan role
                    switch($role) {
                        case 'admin':
                            secure_redirect('pages/admin.php');
                            break;
                        case 'guru':
                            secure_redirect('pages/guru.php');
                            break;
                        case 'siswa':
                            secure_redirect('pages/siswa.php');
                            break;
                    }
                } else {
                    $error = 'Password salah';
                }
            } else {
                $error = 'Email tidak ditemukan atau role tidak sesuai';
            }
        } catch(PDOException $e) {
            log_error('Login error: ' . $e->getMessage());
            $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        }
        } else {
            $error = 'Semua field harus diisi';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Mading</title>
    <link rel="stylesheet" href="css/multiuser-login.css">
    <link rel="stylesheet" href="css/logo-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <div class="login-header">
                <img src="logo.png" alt="Logo SMK" class="logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <i class="fas fa-school logo-fallback" style="display:none;"></i>
                <h2>E-Mading SMK</h2>
                <p class="school-name">BAKTI NUSANTARA 666</p>
                <p>Sistem E-Mading - Masuk sesuai dengan role Anda</p>
            </div>
            
            <?php if($error): ?>
                <div class="error-alert"><?php echo sanitize_input($error); ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-alert">
                    <i class="fas fa-check-circle"></i>
                    <?php echo sanitize_input($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="role-selection">
                    <label class="role-option">
                        <input type="radio" name="role" value="admin" required>
                        <div class="role-card admin">
                            <i class="fas fa-user-shield"></i>
                            <span>Admin</span>
                        </div>
                    </label>
                    <label class="role-option">
                        <input type="radio" name="role" value="guru" required>
                        <div class="role-card guru">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Guru</span>
                        </div>
                    </label>
                    <label class="role-option">
                        <input type="radio" name="role" value="siswa" required>
                        <div class="role-card siswa">
                            <i class="fas fa-user-graduate"></i>
                            <span>Siswa</span>
                        </div>
                    </label>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" required value="<?php echo sanitize_input($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                    <i class="fas fa-eye toggle-password" onclick="togglePassword(this)"></i>
                </div>
                
                <button type="submit" class="login-btn">
                    <span>Masuk</span>
                    <i class="fas fa-sign-in-alt"></i>
                </button>
                
                <div class="signup-section">
                    <p>Belum punya akun?</p>
                    <a href="signup.php" class="signup-btn">
                        <span>Daftar Sekarang</span>
                        <i class="fas fa-user-plus"></i>
                    </a>
                </div>
                

            </form>
        </div>
        
        <div class="background-animation">
            <div class="floating-shape shape1"></div>
            <div class="floating-shape shape2"></div>
            <div class="floating-shape shape3"></div>
        </div>
    </div>
    
    <script>
        function togglePassword(icon) {
            const input = icon.previousElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Role selection styling
        document.querySelectorAll('input[name="role"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.role-card').forEach(card => {
                    card.classList.remove('selected');
                });
                this.nextElementSibling.classList.add('selected');
            });
        });
        
        // Auto hide success alert after 2 seconds
        const successAlert = document.querySelector('.success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                successAlert.style.transform = 'translateY(-20px)';
                successAlert.style.transition = 'all 0.5s ease-out';
                setTimeout(() => {
                    successAlert.style.display = 'none';
                }, 500);
            }, 2000);
        }
    </script>
</body>
</html>