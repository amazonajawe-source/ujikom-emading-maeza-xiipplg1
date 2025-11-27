<?php
// Force refresh CSS dengan timestamp
$timestamp = time();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Force Refresh CSS</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box { background: #f0f0f0; padding: 15px; border-radius: 8px; margin: 10px 0; }
    </style>
</head>
<body>
    <h2>🔄 Force Refresh CSS</h2>
    
    <div class="box">
        <h3>Masalah: Logo tidak berubah ukuran</h3>
        <p><strong>Penyebab:</strong> Browser cache CSS lama</p>
    </div>
    
    <div class="box">
        <h3>✅ Solusi:</h3>
        <ol>
            <li><strong>Hard Refresh:</strong> Tekan <code>Ctrl+F5</code></li>
            <li><strong>Clear Cache:</strong> Tekan <code>Ctrl+Shift+Delete</code></li>
            <li><strong>Disable Cache:</strong> Buka Developer Tools (F12) → Network tab → centang "Disable cache"</li>
        </ol>
    </div>
    
    <div class="box">
        <h3>📝 Perubahan CSS:</h3>
        <ul>
            <li>Logo: 60px → <strong>50px</strong> dengan !important</li>
            <li>Judul: 28px → <strong>22px</strong></li>
            <li>Nama sekolah: 12px → <strong>11px</strong></li>
            <li>Margin dikurangi untuk layout compact</li>
        </ul>
    </div>
    
    <p>
        <a href="login.php?v=<?php echo $timestamp; ?>" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            🔗 Test Login (Force Refresh)
        </a>
    </p>
    
    <script>
        // Auto refresh setelah 2 detik
        setTimeout(function() {
            window.location.href = 'login.php?v=' + Date.now();
        }, 2000);
    </script>
</body>
</html>