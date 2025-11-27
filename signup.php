<?php
session_start();
require_once 'includes/security.php';

try {
    require_once 'config/database.php';
} catch(Exception $e) {
    log_error('Database connection failed: ' . $e->getMessage());
    die('Sistem sedang dalam perbaikan. Silakan coba lagi nanti.');
}

if(isset($_SESSION['user_id'])) {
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

if($_POST) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan tidak valid';
    } else {
        $username = sanitize_input($_POST['username'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $role = sanitize_input($_POST['role'] ?? '');
        
        if(empty($username)) {
            $error = 'Username harus diisi';
        } elseif(empty($email)) {
            $error = 'Email harus diisi';
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid';
        } elseif(empty($password)) {
            $error = 'Password harus diisi';
        } elseif(strlen($password) < 6) {
            $error = 'Password minimal 6 karakter';
        } elseif($password !== $confirm_password) {
            $error = 'Konfirmasi password tidak cocok';
        } elseif(empty($role) || !in_array($role, ['guru', 'siswa'])) {
            $error = 'Role harus dipilih (Guru atau Siswa)';
        } else {
            try {
                // Cek email sudah ada
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if($stmt->rowCount() > 0) {
                    $error = 'Email sudah terdaftar';
                } else {
                    // Insert user baru
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                    $result = $stmt->execute([$username, $email, $hashed_password, $role]);
                    
                    if($result) {
                        $success = 'Pendaftaran berhasil! Silakan login dengan akun Anda.';
                    } else {
                        $error = 'Gagal mendaftar. Silakan coba lagi.';
                    }
                }
            } catch(PDOException $e) {
                log_error('Signup error: ' . $e->getMessage());
                $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - E-Mading</title>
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
                <h2>Daftar Akun</h2>
                <p class="school-name">BAKTI NUSANTARA 666</p>
                <p>Buat akun baru untuk mengakses E-Mading</p>
            </div>
            
            <?php if($error): ?>
                <div class="error-alert"><?php echo sanitize_input($error); ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-alert"><?php echo sanitize_input($success); ?></div>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="login.php" class="login-btn" style="display: inline-flex; text-decoration: none;">
                        <span>Login Sekarang</span>
                        <i class="fas fa-sign-in-alt"></i>
                    </a>
                </div>
            <?php else: ?>
            
            <form method="POST" class="login-form">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="role-selection">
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
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required value="<?php echo sanitize_input($_POST['username'] ?? ''); ?>">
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
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
                    <i class="fas fa-eye toggle-password" onclick="togglePassword(this)"></i>
                </div>
                
                <button type="submit" class="login-btn">
                    <span>Daftar</span>
                    <i class="fas fa-user-plus"></i>
                </button>
                
                <div class="signup-section">
                    <p>Sudah punya akun?</p>
                    <a href="login.php" class="signup-btn" style="background: #3498db;">
                        <span>Login Sekarang</span>
                        <i class="fas fa-sign-in-alt"></i>
                    </a>
                </div>
            </form>
            
            <?php endif; ?>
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

        document.querySelectorAll('input[name="role"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.role-card').forEach(card => {
                    card.classList.remove('selected');
                });
                this.nextElementSibling.classList.add('selected');
            });
        });
    </script>
</body>
</html>