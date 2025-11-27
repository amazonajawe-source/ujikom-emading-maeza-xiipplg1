    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-newspaper"></i> E-Mading</h3>
                    <p>Platform digital untuk berbagi informasi sekolah</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <a href="index.php">Beranda</a>
                    <a href="posts.php">Postingan</a>
                    <a href="categories.php">Kategori</a>
                    <a href="about.php">Tentang</a>
                </div>
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <p><i class="fas fa-envelope"></i> info@emading.sch.id</p>
                    <p><i class="fas fa-phone"></i> (021) 123-4567</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 E-Mading. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Login</h3>
                <span class="close" onclick="closeLoginModal()">&times;</span>
            </div>
            <div class="login-options">
                <a href="login.php" class="login-option-btn multiuser-option">
                    <i class="fas fa-users"></i>
                    <span>Login Multiuser</span>
                </a>
            </div>
        </div>
    </div>

    <script src="js/emading.js"></script>
    <script src="js/notifications.js"></script>
    <script src="js/force-refresh.js"></script>
    <?php if(isset($additional_js)): ?>
        <?php foreach($additional_js as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>