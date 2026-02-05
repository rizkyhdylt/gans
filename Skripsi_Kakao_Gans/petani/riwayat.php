<?php
require_once '../config.php';
requirePetani();

$conn = getConnection();

// Ambil riwayat diagnosa user
$stmt = $conn->prepare("SELECT dg.*, p.nama_penyakit, p.gejala, p.solusi 
                        FROM diagnosa_gambar dg 
                        LEFT JOIN penyakit p ON dg.hasil_prediksi LIKE CONCAT('%', p.nama_penyakit, '%')
                        WHERE dg.id_user = ? 
                        ORDER BY dg.tanggal DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$riwayat = $stmt->get_result();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Diagnosa - Diagnosa Kakao</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2e7d32 0%, #1b5e20 100%);
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h2 {
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .sidebar-header p {
            color: rgba(255,255,255,0.7);
            font-size: 13px;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: all 0.2s;
            font-size: 15px;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .menu-item.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left-color: white;
            font-weight: 600;
        }
        
        .menu-item .icon {
            margin-right: 12px;
            font-size: 20px;
            width: 24px;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 40px 50px;
        }
        
        .page-header {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .page-header h1 {
            color: #2e7d32;
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .page-header p {
            color: #666;
            font-size: 15px;
        }
        
        .history-grid {
            display: grid;
            gap: 20px;
        }
        
        .history-item {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 20px;
            align-items: center;
            transition: all 0.3s;
        }
        
        .history-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        
        .history-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .history-img:hover {
            transform: scale(1.05);
        }
        
        .history-content {
            flex: 1;
        }
        
        .history-disease {
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 8px;
            font-size: 20px;
        }
        
        .history-date {
            font-size: 14px;
            color: #666;
            margin-bottom: 12px;
        }
        
        .history-description {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .history-accuracy {
            background: #2e7d32;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 600;
        }
        
        .no-data {
            background: white;
            padding: 60px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .no-data-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .no-data h3 {
            color: #333;
            font-size: 22px;
            margin-bottom: 12px;
        }
        
        .no-data p {
            color: #666;
            margin-bottom: 25px;
        }
        
        .btn-primary {
            display: inline-block;
            padding: 12px 30px;
            background: #2e7d32;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: #1b5e20;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Selamat datang,</h2>
            <p><?= htmlspecialchars($_SESSION['nama']) ?></p>
        </div>
        
        <a href="dashboard.php" class="menu-item">
            <span class="icon">🏠</span>
            Dashboard
        </a>
        
        <a href="upload.php" class="menu-item">
            <span class="icon">📷</span>
            Diagnosa Gambar
        </a>
        
        <a href="riwayat.php" class="menu-item active">
            <span class="icon">🔄</span>
            Riwayat Diagnosa
        </a>
        
        <a href="katalog_petani.php" class="menu-item">
            <span class="icon">📚</span>
            Katalog Penyakit
        </a>
        
        <a href="logout.php" class="menu-item" style="margin-top: 20px;">
            <span class="icon">🚪</span>
            Logout
        </a>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1>🔄 Riwayat Diagnosa Anda</h1>
            <p>Lihat semua riwayat diagnosa penyakit kakao yang pernah Anda lakukan</p>
        </div>
        
        <?php if ($riwayat->num_rows > 0): ?>
            <div class="history-grid">
                <?php while ($row = $riwayat->fetch_assoc()): ?>
                    <div class="history-item">
                        <img src="../uploads/<?= htmlspecialchars($row['nama_file']) ?>" 
                             class="history-img" 
                             onclick="window.open(this.src)"
                             alt="Diagnosa">
                        
                        <div class="history-content">
                            <div class="history-disease"><?= htmlspecialchars($row['hasil_prediksi']) ?></div>
                            <div class="history-date">
                                📅 <?= date('d F Y', strtotime($row['tanggal'])) ?> • 
                                🕒 <?= date('H:i', strtotime($row['tanggal'])) ?> WIB
                            </div>
                            <?php if ($row['gejala']): ?>
                                <div class="history-description">
                                    <?= htmlspecialchars(substr($row['gejala'], 0, 150)) ?>...
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="history-accuracy">
                            <?= number_format($row['akurasi'], 1) ?>%
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-data">
                <div class="no-data-icon">📋</div>
                <h3>Belum Ada Riwayat Diagnosa</h3>
                <p>Anda belum melakukan diagnosa. Mulai diagnosa pertama Anda sekarang!</p>
                <a href="upload.php" class="btn-primary">🔍 Mulai Diagnosa</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>