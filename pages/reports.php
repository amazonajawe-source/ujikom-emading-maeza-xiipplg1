<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get statistics
$stats = [];

// Total users by role
$stmt = $pdo->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
$user_stats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Total articles by status
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM artikel GROUP BY status");
$article_stats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Articles by category
$stmt = $pdo->query("SELECT k.nama_kategori, COUNT(a.id_artikel) as count FROM kategori k 
                    LEFT JOIN artikel a ON k.id_kategori = a.id_kategori 
                    GROUP BY k.id_kategori ORDER BY count DESC");
$category_stats = $stmt->fetchAll();

// Top authors
$stmt = $pdo->query("SELECT u.username, u.role, COUNT(a.id_artikel) as article_count 
                    FROM users u LEFT JOIN artikel a ON u.id = a.id_user 
                    GROUP BY u.id ORDER BY article_count DESC LIMIT 10");
$top_authors = $stmt->fetchAll();

// Recent activities
$stmt = $pdo->query("SELECT a.judul, a.tanggal, a.status, u.username, k.nama_kategori 
                    FROM artikel a 
                    LEFT JOIN users u ON a.id_user = u.id 
                    LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
                    ORDER BY a.tanggal DESC LIMIT 20");
$recent_activities = $stmt->fetchAll();

// Monthly article trends (last 6 months)
$stmt = $pdo->query("SELECT DATE_FORMAT(tanggal, '%Y-%m') as month, COUNT(*) as count 
                    FROM artikel 
                    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) 
                    GROUP BY month ORDER BY month");
$monthly_trends = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f6fa; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #5DADE2 0%, #3498DB 100%); color: white; padding: 20px 0; margin-bottom: 30px; }
        .header h1 { text-align: center; }
        .back-btn { display: inline-block; background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin-bottom: 20px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 2.5rem; font-weight: bold; color: #5DADE2; margin-bottom: 10px; }
        .stat-label { color: #666; font-size: 14px; }
        
        .card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card h3 { margin-bottom: 20px; color: #333; }
        
        .chart-container { position: relative; height: 300px; margin-bottom: 20px; }
        
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .table th { background: #f8f9fa; font-weight: 600; }
        .table tr:hover { background: #f8f9fa; }
        
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .status-published { background: #27ae60; color: white; }
        .status-draft { background: #f39c12; color: white; }
        
        .role-badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .role-admin { background: #e74c3c; color: white; }
        .role-guru { background: #3498db; color: white; }
        .role-siswa { background: #27ae60; color: white; }
        
        .export-btn { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; }
        .export-btn:hover { opacity: 0.9; }
        
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .card { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>
    <div class="header no-print">
        <div class="container">
            <h1><i class="fas fa-chart-bar"></i> Laporan Sistem E-MADING 666</h1>
        </div>
    </div>

    <div class="container">
        <div class="no-print">
            <a href="admin.php" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
            <button onclick="window.print()" class="export-btn"><i class="fas fa-print"></i> Cetak Laporan</button>
        </div>
        
        <!-- Statistics Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo array_sum($user_stats); ?></div>
                <div class="stat-label">Total User</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $article_stats['published'] ?? 0; ?></div>
                <div class="stat-label">Artikel Published</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $article_stats['draft'] ?? 0; ?></div>
                <div class="stat-label">Artikel Draft</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($category_stats); ?></div>
                <div class="stat-label">Total Kategori</div>
            </div>
        </div>

        <!-- User Distribution Chart -->
        <div class="card">
            <h3><i class="fas fa-users"></i> Distribusi User</h3>
            <div class="chart-container">
                <canvas id="userChart"></canvas>
            </div>
        </div>

        <!-- Article by Category Chart -->
        <div class="card">
            <h3><i class="fas fa-tags"></i> Artikel per Kategori</h3>
            <div class="chart-container">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <!-- Monthly Trends -->
        <div class="card">
            <h3><i class="fas fa-chart-line"></i> Tren Artikel Bulanan</h3>
            <div class="chart-container">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Top Authors -->
        <div class="card">
            <h3><i class="fas fa-trophy"></i> Penulis Terpopuler</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Jumlah Artikel</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($top_authors as $index => $author): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($author['username']); ?></td>
                        <td>
                            <span class="role-badge role-<?php echo $author['role']; ?>">
                                <?php echo strtoupper($author['role']); ?>
                            </span>
                        </td>
                        <td><?php echo $author['article_count']; ?> artikel</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Activities -->
        <div class="card">
            <h3><i class="fas fa-clock"></i> Aktivitas Terbaru</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul Artikel</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent_activities as $activity): ?>
                    <tr>
                        <td><?php echo htmlspecialchars(substr($activity['judul'], 0, 50)) . '...'; ?></td>
                        <td><?php echo htmlspecialchars($activity['username']); ?></td>
                        <td><?php echo htmlspecialchars($activity['nama_kategori']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $activity['status']; ?>">
                                <?php echo strtoupper($activity['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($activity['tanggal'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // User Distribution Chart
        const userCtx = document.getElementById('userChart').getContext('2d');
        new Chart(userCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_keys($user_stats)); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($user_stats)); ?>,
                    backgroundColor: ['#e74c3c', '#3498db', '#27ae60']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($category_stats, 'nama_kategori')); ?>,
                datasets: [{
                    label: 'Jumlah Artikel',
                    data: <?php echo json_encode(array_column($category_stats, 'count')); ?>,
                    backgroundColor: '#5DADE2'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthly_trends, 'month')); ?>,
                datasets: [{
                    label: 'Artikel per Bulan',
                    data: <?php echo json_encode(array_column($monthly_trends, 'count')); ?>,
                    borderColor: '#5DADE2',
                    backgroundColor: 'rgba(93, 173, 226, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>