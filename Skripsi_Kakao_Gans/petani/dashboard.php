<?php
require_once '../config.php';
requirePetani();

$conn = getConnection();

// Hitung statistik petani
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM diagnosa_gambar WHERE id_user = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$total_diagnosa = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Diagnosa Kakao</title>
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
        
        /* Welcome Card */
        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            text-align: center;
        }
        
        .welcome-card h1 {
            color: #2e7d32;
            font-size: 32px;
            margin-bottom: 12px;
            font-weight: 600;
        }
        
        .welcome-card p {
            color: #666;
            font-size: 16px;
        }
        
        /* Action Button */
        .action-button {
            display: inline-block;
            width: 100%;
            max-width: 580px;
            padding: 20px 30px;
            background: #2e7d32;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.3);
            margin-bottom: 30px;
        }
        
        .action-button:hover {
            background: #1b5e20;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(46, 125, 50, 0.4);
        }
        
        .action-button .icon {
            margin-right: 10px;
            font-size: 22px;
        }
        
        /* Cards Grid */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }
        
        /* Stat Card (Green) */
        .stat-card {
            background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
            padding: 40px;
            border-radius: 12px;
            color: white;
            text-align: center;
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.3);
        }
        
        .stat-icon {
            font-size: 60px;
            margin-bottom: 20px;
            opacity: 0.9;
        }
        
        .stat-value {
            font-size: 56px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 18px;
            opacity: 0.95;
        }
        
        /* Info Cards */
        .info-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        
        .info-icon {
            width: 80px;
            height: 80px;
            background: #2196f3;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
        }
        
        .info-icon.green {
            background: #2e7d32;
        }
        
        .info-card h3 {
            color: #333;
            font-size: 22px;
            margin-bottom: 12px;
            font-weight: 600;
        }
        
        .info-card p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .info-card .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #2196f3;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .info-card .btn.green {
            background: #2e7d32;
        }
        
        .info-card .btn:hover {
            opacity: 0.9;
            transform: scale(1.05);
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
        
        <a href="dashboard.php" class="menu-item active">
            <span class="icon">🏠</span>
            Dashboard
        </a>
        
        <a href="upload.php" class="menu-item">
            <span class="icon">📷</span>
            Diagnosa Gambar
        </a>
        
        <a href="riwayat.php" class="menu-item">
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
        <div class="welcome-card">
            <h1>🍃 Selamat Datang di Sistem Diagnosa Kakao</h1>
            <p>Diagnosa penyakit tanaman kakao Anda dengan mudah dan akurat</p>
        </div>
        
        <div style="text-align: center; margin-bottom: 40px;">
            <a href="upload.php" class="action-button">
                <span class="icon">📷</span>
                Diagnosa dengan Gambar
            </a>
        </div>
        
        <div class="cards-container">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-value"><?= $total_diagnosa ?></div>
                <div class="stat-label">Total Diagnosa</div>
            </div>
            
            <div class="info-card">
                <div class="info-icon">📷</div>
                <h3>Diagnosa Gambar</h3>
                <p>Upload foto tanaman kakao untuk diagnosa otomatis menggunakan gambar</p>
                <a href="upload.php" class="btn">Mulai Diagnosa</a>
            </div>
            
            <div class="info-card">
                <div class="info-icon green">📚</div>
                <h3>Katalog Penyakit</h3>
                <p>Pelajari berbagai jenis penyakit kakao dan cara penanganannya</p>
                <a href="katalog_petani.php" class="btn green">Lihat Katalog</a>
            </div>
        </div>
    </div>
</body>
</html>