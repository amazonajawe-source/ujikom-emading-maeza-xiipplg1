<?php
session_start();
require_once '../includes/security.php';
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    secure_redirect('../login.php');
}

$id = (int)($_GET['id'] ?? 0);
$error = '';
$success = '';

// Get user data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        secure_redirect('admin.php');
    }
} catch(PDOException $e) {
    secure_redirect('admin.php');
}

// Handle form submission
if($_POST) {
    $username = sanitize_input($_POST['username'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $role = sanitize_input($_POST['role'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if($username && $email && $role) {
        try {
            if($password) {
                // Update with new password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, role = ?, password = ? WHERE id = ?");
                $result = $stmt->execute([$username, $email, $role, $hashed_password, $id]);
            } else {
                // Update without password change
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?");
                $result = $stmt->execute([$username, $email, $role, $id]);
            }
            
            if($result) {
                $success = 'User berhasil diupdate!';
                // Refresh data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$id]);
                $user = $stmt->fetch();
            } else {
                $error = 'Gagal mengupdate user';
            }
        } catch(PDOException $e) {
            $error = 'Database error atau email sudah digunakan';
        }
    } else {
        $error = 'Username, email, dan role harus diisi';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin</title>
    <link rel="stylesheet" href="../css/admin-style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Admin SMK</h3>
            </div>
            <nav class="sidebar-nav">
                <a href="admin.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="admin.php" class="active"><i class="fas fa-users"></i> Pengguna</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1>Edit Pengguna</h1>
            </header>

            <div class="content">
                <?php if($error): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" class="edit-form">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" required>
                            <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="guru" <?php echo ($user['role'] == 'guru') ? 'selected' : ''; ?>>Guru</option>
                            <option value="siswa" <?php echo ($user['role'] == 'siswa') ? 'selected' : ''; ?>>Siswa</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Password Baru (kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" name="password" placeholder="Masukkan password baru">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-save">Update User</button>
                        <a href="admin.php" class="btn-cancel">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>