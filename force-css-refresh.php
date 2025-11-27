<!DOCTYPE html>
<html>
<head>
    <title>Force CSS Refresh</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
</head>
<body>
    <h2>🔄 Force CSS Refresh</h2>
    <p>CSS telah diupdate dengan ukuran yang lebih proporsional:</p>
    <ul>
        <li>Logo: <strong>60px</strong> (ukuran ideal)</li>
        <li>Judul: <strong>24px</strong></li>
        <li>Nama sekolah: <strong>12px</strong></li>
        <li>Login box: <strong>450px max-width</strong></li>
    </ul>
    
    <p><strong>Cara melihat perubahan:</strong></p>
    <ol>
        <li>Tekan <code>Ctrl+Shift+Delete</code> untuk clear cache</li>
        <li>Atau tekan <code>Ctrl+F5</code> untuk hard refresh</li>
        <li>Atau buka Developer Tools (F12) → Network → centang "Disable cache"</li>
    </ol>
    
    <p><a href="login.php?v=<?php echo time(); ?>" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">🔗 Test Login (Force Refresh)</a></p>
    
    <script>
        // Auto redirect dengan timestamp untuk force refresh
        setTimeout(function() {
            window.location.href = 'login.php?v=' + Date.now();
        }, 3000);
    </script>
</body>
</html>