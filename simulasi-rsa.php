<?php
session_start();

// --- LOGIKA UTAMA RSA ---
$config = array(
    "config" => "C:/xampp/php/extras/ssl/openssl.cnf", 
    "private_key_bits" => 2048,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
);

// Bangkitkan kunci otomatis dalam session
if (!isset($_SESSION['privKey'])) {
    $res = openssl_pkey_new($config);
    openssl_pkey_export($res, $priv, NULL, $config);
    $pub = openssl_pkey_get_details($res)["key"];
    $_SESSION['privKey'] = $priv;
    $_SESSION['pubKey'] = $pub;
}

$hasil = "";
$aksi_terpilih = "";

if (isset($_POST['proses'])) {
    $teks = trim($_POST['teks']);
    $aksi = $_POST['aksi'];
    $aksi_terpilih = $aksi;

    if ($aksi == "enkripsi") {
        openssl_public_encrypt($teks, $encrypted, $_SESSION['pubKey']);
        $hasil = base64_encode($encrypted);
    } else {
        $decoded = base64_decode($teks);
        if ($decoded && openssl_private_decrypt($decoded, $decrypted, $_SESSION['privKey'])) {
            $hasil = $decrypted;
        } else {
            $hasil = "Gagal Dekripsi! Data tidak valid atau kunci tidak cocok.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kriptografi RSA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .step-number { width: 30px; height: 30px; background: #0d6efd; color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 10px; }
        .hasil-box { background: #fff; border: 2px dashed #0d6efd; border-radius: 10px; padding: 25px; font-size: 1.1rem; font-weight: bold; word-break: break-all; min-height: 100px; display: flex; align-items: center; justify-content: center; }
        .container { max-width: 800px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">🔐 Aplikasi Kriptografi RSA</h1>
        <p class="text-muted">Masukkan pesan untuk dienkripsi atau didekripsi menggunakan algoritma RSA</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="mb-4 d-flex align-items-center">
                        <span class="step-number bg-primary">1</span> Form Input Pesan
                    </h5>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Masukkan Pesan (Teks Asli atau Cipher):</label>
                            <textarea name="teks" class="form-control" rows="4" placeholder="Ketik di sini..." required><?php echo isset($_POST['teks']) ? htmlspecialchars($_POST['teks']) : ''; ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label small fw-bold">Pilih Aksi:</label>
                                <select name="aksi" class="form-select">
                                    <option value="enkripsi" <?php echo ($aksi_terpilih == 'enkripsi') ? 'selected' : ''; ?>>Enkripsi (Gunakan Kunci Publik)</option>
                                    <option value="dekripsi" <?php echo ($aksi_terpilih == 'dekripsi') ? 'selected' : ''; ?>>Dekripsi (Gunakan Kunci Privat)</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                <button type="submit" name="proses" class="btn btn-primary w-100">Proses Kriptografi</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php if ($hasil !== ""): ?>
        <div class="col-md-10 mt-4">
            <div class="card">
                <div class="card-body text-center p-4">
                    <h5 class="text-primary mb-4 d-flex align-items-center justify-content-center">
                        <span class="step-number bg-success">2</span> Hasil Proses <?php echo ucfirst($aksi_terpilih); ?>
                    </h5>
                    <div class="hasil-box text-dark shadow-sm">
                        <?php echo htmlspecialchars($hasil); ?>
                    </div>
                    <div class="mt-3">
                        <a href="?" class="btn btn-sm btn-outline-secondary">Bersihkan / Reset Halaman</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <footer class="text-center mt-5 text-secondary">
        <small>&copy; 2026 Simulasi RSA Interaktif</small>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>