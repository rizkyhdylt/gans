<?php
require_once '../config.php';
requirePetani();

$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['gambar'])) {
    $file = $_FILES['gambar'];
    $selected_model = $_POST['model_type'] ?? 'mobilenet';

    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($file['type'], $allowed_types)) {
        $error = 'File harus berupa gambar (JPG, JPEG, atau PNG)!';
    } elseif ($file['size'] > $max_size) {
        $error = 'Ukuran file maksimal 5MB!';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Terjadi kesalahan saat upload file!';
    } else {
        $upload_dir = '../uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $file_name = 'diagnosa_' . time() . '_' . uniqid() . '.' . $file_extension;
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            $safe_script_path = escapeshellarg(MODEL_SCRIPT);
            $safe_file_path = escapeshellarg($file_path);
            $safe_model_type = escapeshellarg($selected_model); 

            $python_command = PYTHON_PATH . ' -X utf8 ' . $safe_script_path . ' ' . $safe_file_path . ' ' . $safe_model_type . ' 2>&1';

            $output_json = shell_exec($python_command);
            
            $prediction = json_decode($output_json, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                if (isset($prediction['error'])) {
                    $error = 'Error dari Sistem AI: ' . $prediction['error'];
                } 
                elseif (isset($prediction['penyakit'])) {
                    $hasil_prediksi = $prediction['penyakit'];
                    $akurasi = floatval($prediction['kepercayaan']);

                    $conn = getConnection();
                    $stmt = $conn->prepare("INSERT INTO diagnosa_gambar (id_user, nama_file, hasil_prediksi, akurasi) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("issd", $_SESSION['user_id'], $file_name, $hasil_prediksi, $akurasi);
                    $stmt->execute();
                    $diagnosa_id = $stmt->insert_id;
                    $stmt->close();

                    $stmt = $conn->prepare("SELECT * FROM penyakit WHERE nama_penyakit LIKE ?");
                    $search_term = $hasil_prediksi;
                    $stmt->bind_param("s", $search_term);
                    $stmt->execute();
                    $penyakit_result = $stmt->get_result();
                    $penyakit_detail = $penyakit_result->fetch_assoc();
                    $stmt->close();
                    $conn->close();

                    $result = [
                        'id' => $diagnosa_id,
                        'gambar' => $file_name,
                        'prediksi' => $hasil_prediksi,
                        'akurasi' => $akurasi,
                        'detail' => $penyakit_detail,
                        'model_used' => ($selected_model == 'cnn') ? 'CNN Biasa' : 'MobileNetV2'
                    ];
                } else {
                    $error = 'Respon AI tidak valid. Output: ' . htmlspecialchars($output_json);
                }
            } else {
                $json_start = strrpos($output_json, '{');
                if ($json_start !== false) {
                    $clean_json = substr($output_json, $json_start);
                    $prediction_retry = json_decode($clean_json, true);
                    
                    if (isset($prediction_retry['penyakit'])) {
                        $error = 'Terjadi gangguan pada output AI, silakan coba lagi. (Debug: Warning detected)';
                    } else {
                        $error = 'Gagal memproses output AI. Raw: ' . htmlspecialchars($output_json);
                    }
                } else {
                    $error = 'Gagal memproses output AI. Raw: ' . htmlspecialchars($output_json);
                }
            }
        } else {
            $error = 'Gagal memindahkan file upload!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnosa Gambar - Diagnosa Kakao</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: linear-gradient(180deg, #2e7d32 0%, #1b5e20 100%); padding: 0; position: fixed; height: 100vh; overflow-y: auto; box-shadow: 2px 0 10px rgba(0,0,0,0.1); z-index: 1000; }
        .sidebar-header { padding: 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { color: white; font-size: 16px; font-weight: 600; margin-bottom: 8px; }
        .sidebar-header p { color: rgba(255,255,255,0.7); font-size: 13px; }
        .menu-item { display: flex; align-items: center; padding: 15px 25px; color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.2s; font-size: 15px; border-left: 3px solid transparent; }
        .menu-item:hover { background: rgba(255,255,255,0.1); color: white; }
        .menu-item.active { background: rgba(255,255,255,0.15); color: white; border-left-color: white; font-weight: 600; }
        .menu-item .icon { margin-right: 12px; font-size: 20px; width: 24px; }
        .main-content { flex: 1; margin-left: 260px; padding: 40px 50px; }
        .welcome-card-fixed { background: white; border-radius: 12px; padding: 30px 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px; text-align: center; }
        .welcome-card-fixed h1 { color: #2e7d32; font-size: 28px; margin-bottom: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; }
        .welcome-card-fixed p { color: #666; font-size: 15px; }
        .upload-section { background: white; border-radius: 12px; padding: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px; }
        .upload-section h2 { color: #2e7d32; font-size: 24px; margin-bottom: 15px; }
        .upload-description { color: #666; margin-bottom: 30px; font-size: 15px; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #f5c6cb; word-wrap: break-word; }
        .upload-area { border: 3px dashed #b2dfdb; border-radius: 15px; padding: 50px 40px; text-align: center; cursor: pointer; transition: all 0.3s; background: #f8fdf9; margin-bottom: 30px; }
        .upload-area:hover, .upload-area.dragover { border-color: #2e7d32; background: #e8f5e9; }
        .upload-icon { font-size: 50px; color: #2e7d32; margin-bottom: 15px; }
        .upload-area h3 { color: #1b5e20; font-size: 18px; font-weight: 600; margin-bottom: 8px; }
        .upload-area p { color: #666; font-size: 13px; }
        .hidden { display: none; }
        .preview-container { text-align: center; position: relative; margin-bottom: 30px; }
        .preview-img { max-width: 100%; max-height: 450px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15); border: 1px solid #eee; }
        .btn-ganti-gambar { position: absolute; top: 15px; right: 15px; background: rgba(46, 125, 50, 0.8); color: white; border: none; padding: 10px 15px; font-size: 14px; border-radius: 8px; cursor: pointer; transition: all 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .btn-ganti-gambar:hover { background: #1b5e20; }
        .loading { text-align: center; padding: 20px; margin-bottom: 20px; }
        .spinner { border: 4px solid #e0e0e0; border-top: 4px solid #2e7d32; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto 15px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .upload-button { background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%); color: white; border: none; padding: 15px 40px; font-size: 16px; border-radius: 50px; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; transition: all 0.3s; box-shadow: 0 4px 12px rgba(46, 125, 50, 0.3); font-weight: 600; }
        .upload-button:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(46, 125, 50, 0.4); }
        .upload-button:disabled { background: #bdbdbd; cursor: not-allowed; box-shadow: none; }
        .tips-section { margin-top: 30px; background: #e8f5e9; border-left: 5px solid #a5d6a7; padding: 30px; border-radius: 12px; }
        .tips-section h3 { color: #1b5e20; font-size: 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .tips-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .tip-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); border: 1px solid #e0e0e0; }
        .tip-card h4 { color: #2e7d32; font-size: 16px; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; font-weight: 600; }
        .tip-card p { color: #666; font-size: 14px; line-height: 1.6; }
        .result-card { background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%); color: white; padding: 40px; border-radius: 20px; margin-top: 0; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); }
        .result-header { text-align: center; margin-bottom: 30px; }
        .result-header h3 { font-size: 36px; margin-bottom: 15px; font-weight: 700; }
        .accuracy { font-size: 52px; font-weight: bold; margin: 10px 0; }
        .result-detail { background: rgba(255, 255, 255, 0.9); color: #333; padding: 30px; border-radius: 15px; margin-top: 25px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1); }
        .result-detail h4 { color: #1b5e20; margin-bottom: 15px; font-size: 20px; font-weight: 600; border-bottom: 2px solid #a5d6a7; padding-bottom: 8px; }
        .result-detail p { line-height: 1.8; margin-bottom: 20px; color: #444; }
        .result-actions { text-align: center; margin-top: 30px; display: flex; gap: 15px; justify-content: center; }
        .btn-link { background: white; color: #2e7d32; text-decoration: none; padding: 15px 35px; border-radius: 50px; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); border: 1px solid #eee; }
        .btn-link:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15); background: #f1f8e9; }
        
        .model-selection {
            margin-bottom: 25px;
            text-align: center;
        }
        .model-select {
            padding: 12px 20px;
            border: 2px solid #b2dfdb;
            border-radius: 8px;
            font-size: 15px;
            background-color: white;
            color: #333;
            cursor: pointer;
            outline: none;
            transition: border-color 0.3s;
            width: 100%;
            max-width: 350px;
        }
        .model-select:focus {
            border-color: #2e7d32;
        }
        .model-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2e7d32;
        }
        .badge-model {
            background: rgba(255,255,255,0.25);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-top: 5px;
            display: inline-block;
            border: 1px solid rgba(255,255,255,0.4);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Selamat datang,</h2>
            <p><?= htmlspecialchars($_SESSION['nama']) ?></p>
        </div>
        <a href="dashboard.php" class="menu-item"> <span class="icon">🏠</span> Dashboard </a>
        <a href="upload.php" class="menu-item active"> <span class="icon">📷</span> Diagnosa Gambar </a>
        <a href="riwayat.php" class="menu-item"> <span class="icon">🔄</span> Riwayat Diagnosa </a>
        <a href="katalog_petani.php" class="menu-item"> <span class="icon">📚</span> Katalog Penyakit </a>
        <a href="logout.php" class="menu-item" style="margin-top: 20px;"> <span class="icon">🚪</span> Logout </a>
    </div>

    <div class="main-content">
        <div class="welcome-card-fixed">
            <h1>🌿 Selamat Datang di Sistem Diagnosa Kakao</h1>
            <p>Diagnosa penyakit tanaman kakao Anda dengan mudah dan akurat</p>
        </div>

        <?php if (!$result): ?>
            <div class="upload-section">
                 <h2>Upload Gambar Buah Kakao</h2>
                 <p class="upload-description">Unggah foto buah kakao yang ingin didiagnosa. Sistem akan menganalisis gambar menggunakan AI.</p>

                <?php if ($error): ?>
                    <div class="error"><strong>❌ Error:</strong> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" id="uploadForm">
                    
                    <div class="model-selection">
                        <label for="model_type" class="model-label">Pilih Model :</label>
                        <select name="model_type" id="model_type" class="model-select">
                            <option value="mobilenet">MobileNetV2</option>
                            <option value="cnn">CNN</option>
                        </select>
                    </div>

                    <div class="upload-area" id="uploadArea">
                        <div class="upload-icon">📤</div>
                        <h3>Klik atau Seret Gambar ke Sini</h3>
                        <p>Format: JPG, JPEG, PNG (Maks. 5MB)</p>
                        <input type="file" id="fileInput" name="gambar" accept="image/jpeg,image/jpg,image/png" required style="display: none;">
                    </div>

                    <div class="preview-container hidden" id="previewContainer">
                        <img id="previewImg" class="preview-img" src="" alt="Pratinjau">
                        <button type="button" class="btn-ganti-gambar" id="changeImageBtn">Ganti Gambar</button>
                    </div>

                    <div class="loading hidden" id="loading">
                        <div class="spinner"></div>
                        <p>Sedang menganalisis gambar...</p>
                    </div>

                    <center>
                        <button type="submit" class="upload-button" id="submitBtn" disabled>
                            <span>🔍</span> <span>Diagnosa Sekarang</span>
                        </button>
                    </center>
                </form>

                <div class="tips-section" id="tipsSection">
                    <h3>💡 Tips Mengambil Foto yang Baik</h3>
                    <div class="tips-grid">
                       <div class="tip-card">
                            <h4>📸 Pencahayaan Cukup</h4>
                            <p>Ambil foto di tempat yang terang atau gunakan cahaya alami. Hindari foto yang terlalu gelap atau silau.</p>
                        </div>
                        <div class="tip-card">
                            <h4>🎯 Fokus pada Objek</h4>
                            <p>Pastikan kamera fokus pada buah kakao. Objek utama harus terlihat jelas dan tidak buram.</p>
                        </div>
                        <div class="tip-card">
                            <h4>📏 Jarak yang Tepat</h4>
                            <p>Ambil foto dari jarak yang cukup dekat sehingga detail penyakit terlihat jelas, namun tetap menampilkan seluruh buah.</p>
                        </div>
                        <div class="tip-card">
                            <h4>🔄 Sudut Pandang</h4>
                            <p>Ambil foto dari sudut yang menampilkan area yang terinfeksi dengan jelas. Hindari sudut miring yang berlebihan.</p>
                        </div>
                        <div class="tip-card">
                            <h4>🌈 Warna Alami</h4>
                            <p>Hindari penggunaan filter. Gunakan warna asli agar sistem dapat mengidentifikasi penyakit dengan akurat.</p>
                        </div>
                        <div class="tip-card">
                            <h4>📱 Kualitas Gambar</h4>
                            <p>Gunakan kamera dengan resolusi yang baik. Pastikan gambar tidak pecah atau terlalu kecil (minimal 500x500 pixel).</p>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="upload-section" style="margin-bottom: 30px;">
                <h2>Gambar yang Dianalisis</h2>
                <div style="text-align: center; margin-top: 20px;">
                    <img src="../uploads/<?= htmlspecialchars($result['gambar']) ?>" class="preview-img" alt="Gambar diagnosa">
                </div>
            </div>

            <div class="result-card">
                <div class="result-header">
                    <h3><?= htmlspecialchars($result['prediksi']) ?></h3>
                    <div class="accuracy"><?= number_format($result['akurasi'], 1) ?>%</div>
                    <p>Tingkat Kepercayaan</p>
                    <span class="badge-model">Model: <?= htmlspecialchars($result['model_used']) ?></span>
                </div>

                <?php if ($result['detail']): ?>
                    <div class="result-detail">
                        <h4>🔍 Gejala:</h4>
                        <p><?= nl2br(htmlspecialchars($result['detail']['gejala'])) ?></p>
                        <h4>💊 Solusi:</h4>
                        <p><?= nl2br(htmlspecialchars($result['detail']['solusi'])) ?></p>
                    </div>
                <?php else: ?>
                     <div class="result-detail"><p style="text-align: center; color: #777;">Detail gejala belum tersedia untuk penyakit ini.</p></div>
                <?php endif; ?>

                <div class="result-actions">
                    <a href="upload.php" class="btn-link"><span>🔄</span><span>Diagnosa Lagi</span></a>
                    <a href="riwayat.php" class="btn-link"><span>📊</span><span>Lihat Riwayat</span></a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Script tetap sama
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const previewContainer = document.getElementById('previewContainer');
        const previewImg = document.getElementById('previewImg');
        const submitBtn = document.getElementById('submitBtn');
        const uploadForm = document.getElementById('uploadForm');
        const loading = document.getElementById('loading');
        const changeImageBtn = document.getElementById('changeImageBtn');
        const tipsSection = document.getElementById('tipsSection');

        uploadArea.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    uploadArea.classList.add('hidden');
                    if(tipsSection) tipsSection.classList.add('hidden');
                    previewContainer.classList.remove('hidden');
                    submitBtn.disabled = false;
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        changeImageBtn.addEventListener('click', function() {
            fileInput.value = null;
            uploadArea.classList.remove('hidden');
            if(tipsSection) tipsSection.classList.remove('hidden');
            previewContainer.classList.add('hidden');
            previewImg.src = "";
            submitBtn.disabled = true;
        });

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation(); }, false);
            document.body.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation(); }, false);
        });
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => uploadArea.classList.add('dragover'), false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('dragover'), false);
        });
        uploadArea.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length > 0) {
                fileInput.files = files;
                fileInput.dispatchEvent(new Event('change'));
            }
        }, false);

        uploadForm.addEventListener('submit', function() {
            previewContainer.classList.add('hidden');
            loading.classList.remove('hidden');
            submitBtn.disabled = true;
            if(tipsSection) tipsSection.classList.add('hidden');
        });
    </script>
</body>
</html>