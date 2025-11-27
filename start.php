<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Mading Setup Guide</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f6fa; }
        .container { max-width: 800px; margin: 50px auto; padding: 20px; }
        .setup-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #2c3e50; font-size: 32px; margin-bottom: 10px; }
        .header p { color: #7f8c8d; font-size: 16px; }
        .step { margin-bottom: 25px; padding: 20px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #3498db; }
        .step h3 { color: #2c3e50; margin-bottom: 10px; }
        .step p { color: #555; line-height: 1.6; margin-bottom: 10px; }
        .code { background: #2c3e50; color: #ecf0f1; padding: 15px; border-radius: 5px; font-family: 'Courier New', monospace; margin: 10px 0; }
        .credentials { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .credentials h4 { color: #27ae60; margin-bottom: 10px; }
        .credential-item { margin-bottom: 8px; }
        .btn { display: inline-block; padding: 12px 25px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; transition: background 0.3s; }
        .btn:hover { background: #2980b9; }
        .btn-success { background: #27ae60; }
        .btn-success:hover { background: #229954; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin: 10px 0; border: 1px solid #ffeaa7; }
    </style>
</head>
<body>
    <div class="container">
        <div class="setup-card">
            <div class="header">
                <h1>🎯 E-Mading Multiuser Setup</h1>
                <p>Panduan lengkap setup sistem e-mading dengan login multiuser</p>
            </div>

            <div class="step">
                <h3>📋 Step 1: Setup Database</h3>
                <p>Import database menggunakan file setup.sql:</p>
                <div class="code">mysql -u root -p &lt; setup.sql</div>
                <p>Atau buka phpMyAdmin dan import file <strong>setup.sql</strong></p>
            </div>

            <div class="step">
                <h3>⚙️ Step 2: Konfigurasi Database</h3>
                <p>Edit file <strong>config/database.php</strong> sesuai setting MySQL Anda:</p>
                <div class="code">$host = 'localhost';<br>$dbname = 'maeza_ujikom';<br>$username = 'root';  // Sesuaikan<br>$password = '';      // Sesuaikan</div>
            </div>

            <div class="step">
                <h3>🌐 Step 3: Setup Web Server</h3>
                <p>Letakkan folder <strong>MAEZA UJIKOM</strong> di:</p>
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <li><strong>XAMPP:</strong> htdocs/MAEZA UJIKOM</li>
                    <li><strong>WAMP:</strong> www/MAEZA UJIKOM</li>
                    <li><strong>LAMP:</strong> /var/www/html/MAEZA UJIKOM</li>
                </ul>
            </div>

            <div class="step">
                <h3>🔑 Demo Credentials</h3>
                <div class="credentials">
                    <h4>Login Credentials:</h4>
                    <div class="credential-item"><strong>Admin:</strong> admin@example.com / admin123</div>
                    <div class="credential-item"><strong>Guru:</strong> guru@example.com / guru123</div>
                    <div class="credential-item"><strong>Siswa:</strong> siswa@example.com / siswa123</div>
                </div>
            </div>

            <div class="warning">
                <strong>⚠️ Penting:</strong> Pastikan MySQL server sudah running dan kredensial database sudah benar sebelum mengakses website.
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="btn">🏠 Halaman Utama</a>
                <a href="login.php" class="btn btn-success">🔐 Login Multiuser</a>
            </div>
        </div>

        <div class="setup-card">
            <h3>🎯 Fitur Sistem</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                <div style="padding: 15px; background: #e8f4fd; border-radius: 8px;">
                    <h4 style="color: #2980b9;">🛡️ Admin</h4>
                    <p>Mengelola seluruh sistem, approve artikel siswa, statistik lengkap</p>
                </div>
                <div style="padding: 15px; background: #e8f5e8; border-radius: 8px;">
                    <h4 style="color: #27ae60;">👨🏫 Guru</h4>
                    <p>Tulis artikel langsung publish, kelola artikel sendiri</p>
                </div>
                <div style="padding: 15px; background: #fff3e0; border-radius: 8px;">
                    <h4 style="color: #f39c12;">🎓 Siswa</h4>
                    <p>Tulis artikel perlu approval, lihat status artikel</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>