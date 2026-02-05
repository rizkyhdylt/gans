<?php
require_once '../config.php';
requirePetani();

$conn = getConnection();

// Ambil semua data penyakit
$penyakit_list = $conn->query("SELECT * FROM penyakit ORDER BY id_penyakit");
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Penyakit - Diagnosa Kakao</title>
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
        
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }
        
        .disease-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .disease-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        
        .card-header {
            background: linear-gradient(135deg, #c2753d 0%, #8b5a2b 100%);
            padding: 25px;
        }
        
        .card-id {
            display: inline-block;
            background: rgba(255, 255, 255, 0.25);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            margin-bottom: 12px;
        }
        
        .card-title {
            color: white;
            font-size: 20px;
            font-weight: 600;
            line-height: 1.4;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        .section-title .icon {
            font-size: 18px;
            background: #e3f2fd;
            color: #1976d2;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }
        
        .description {
            color: #555;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 20px;
        }
        
        .solution-list {
            color: #555;
            font-size: 14px;
            line-height: 1.8;
        }
        
        .solution-list .check {
            color: #2e7d32;
            margin-right: 8px;
            font-weight: bold;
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
        
        <a href="riwayat.php" class="menu-item">
            <span class="icon">🔄</span>
            Riwayat Diagnosa
        </a>
        
        <a href="katalog_petani.php" class="menu-item active">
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
            <h1>📚 Katalog Penyakit Kakao</h1>
            <p>Pelajari berbagai jenis penyakit kakao, gejala, dan cara penanganannya</p>
        </div>
        
        <?php if ($penyakit_list->num_rows > 0): ?>
            <div class="catalog-grid">
                <?php while ($penyakit = $penyakit_list->fetch_assoc()): ?>
                    <div class="disease-card">
                        <div class="card-header">
                            <div class="card-id">P<?= str_pad($penyakit['id_penyakit'], 3, '0', STR_PAD_LEFT) ?></div>
                            <h3 class="card-title"><?= htmlspecialchars($penyakit['nama_penyakit']) ?></h3>
                        </div>
                        
                        <div class="card-body">
                            <div class="section-title">
                                <span class="icon">ℹ️</span>
                                <span>Deskripsi</span>
                            </div>
                            <div class="description">
                                <?= nl2br(htmlspecialchars($penyakit['gejala'])) ?>
                            </div>
                            
                            <div class="section-title">
                                <span class="icon">💡</span>
                                <span>Solusi Pengendalian</span>
                            </div>
                            <div class="solution-list">
                                <?php
                                $solusi_text = $penyakit['solusi'];
                                if (preg_match('/\d+\./', $solusi_text)) {
                                    $solusi_items = preg_split('/\d+\.\s*/', $solusi_text);
                                    foreach ($solusi_items as $item) {
                                        $item = trim($item);
                                        if (!empty($item)) {
                                            echo '<div style="margin-bottom: 8px;"><span class="check">✓</span>' . htmlspecialchars($item) . '</div>';
                                        }
                                    }
                                } else {
                                    echo '<div><span class="check">✓</span>' . nl2br(htmlspecialchars($solusi_text)) . '</div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-data">
                <div class="no-data-icon">📭</div>
                <h3>Belum Ada Data Penyakit</h3>
                <p>Katalog penyakit belum tersedia</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>