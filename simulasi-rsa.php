<?php
session_start();

// --- LOGIKA UTAMA RSA ---
$config = array(
    "config" => "C:/xampp/php/extras/ssl/openssl.cnf", 
    "private_key_bits" => 2048,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
);

// Bangkitkan kunci otomatis jika belum ada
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
        pre { background: #2d2d2d; color: #00ff00; padding: 10px; border-radius: 8px; font-size: 0.7rem; max-height: 120px; overflow-y: auto; }
        .hasil-box { background: #fff; border: 2px dashed #0d6efd; border-radius: 10px; padding: 25px; font-size: 1.1rem; font-weight: bold; word-break: break-all; }
        .status-dot { height: 10px; width: 10px; background-color: #28a745; border-radius: 50%; display: inline-block; margin-right: 5px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">🔐 Aplikasi Kriptografi RSA</h1>
        <p class="text-muted">Gunakan Kunci Publik untuk mengunci, dan Kunci Privat untuk membuka.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h5 class="mb-4 d-flex align-items-center">
                        <span class="step-number bg-primary">1</span> Form Input
                    </h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pesan:</label>
                            <textarea name="teks" class="form-control" rows="5" required><?php echo isset($_POST['teks']) ? htmlspecialchars($_POST['teks']) : ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <select name="aksi" class="form-select">
                                <option value="enkripsi" <?php echo ($aksi_terpilih == 'enkripsi') ? 'selected' : ''; ?>>Enkripsi (Public Key)</option>
                                <option value="dekripsi" <?php echo ($aksi_terpilih == 'dekripsi') ? 'selected' : ''; ?>>Dekripsi (Private Key)</option>
                            </select>
                        </div>
                        <button type="submit" name="proses" class="btn btn-primary w-100 fw-bold">PROSES</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h5 class="mb-4 d-flex align-items-center">
                        <span class="step-number bg-info">2</span> Management Kunci
                    </h5>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="small fw-bold text-primary">Kunci Publik (Public Key):</label>
                            <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="copyKey()">Salin</button>
                        </div>
                        <pre id="pubKey"><code><?php echo htmlspecialchars($_SESSION['pubKey']); ?></code></pre>
                    </div>

                    <div class="p-3 bg-light rounded-3 border">
                        <div class="small mb-2"><span class="status-dot"></span> <b>Status Sistem:</b> Terenkripsi 2048-bit</div>
                        <div class="small text-muted mb-3">Kunci privat aman di server dan tidak diekspos ke publik untuk alasan keamanan.</div>
                        <div class="d-flex gap-2">
                            <a href="?" class="btn btn-sm btn-danger px-3">Reset & Buat Kunci Baru</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($hasil !== ""): ?>
        <div class="col-12 mt-4">
            <div class="card border-primary bg-white">
                <div class="card-body text-center p-4">
                    <h5 class="text-primary mb-3">
                        <span class="step-number bg-success">3</span> HASIL PROSES
                    </h5>
                    <div class="hasil-box shadow-sm">
                        <?php echo htmlspecialchars($hasil); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function copyKey() {
    const keyText = document.getElementById('pubKey').innerText;
    navigator.clipboard.writeText(keyText);
    alert('Kunci Publik berhasil disalin!');
}
</script>

</body>
</html>
