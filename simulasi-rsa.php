<?php
// Inisialisasi variabel
$result = '';
$inputText = '';
$inputKey = '';
$action = 'encrypt';

// Proses form jika ada request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputText = $_POST['message'] ?? '';
    $inputKey = $_POST['key'] ?? '';
    $action = $_POST['action'] ?? 'encrypt';

    if (!empty($inputText) && !empty($inputKey)) {
        $keyLen = strlen($inputKey);
        
        if ($action == 'encrypt') {
            // ENKRIPSI: Plaintext -> XOR -> Hexadecimal Cipher
            for ($i = 0; $i < strlen($inputText); $i++) {
                $xor_val = ord($inputText[$i]) ^ ord($inputKey[$i % $keyLen]);
                $result .= str_pad(dechex($xor_val), 2, '0', STR_PAD_LEFT);
            }
        } else {
            // DEKRIPSI: Hexadecimal Cipher -> XOR -> Plaintext
            $hexText = str_replace(' ', '', $inputText);
            for ($i = 0; $i < strlen($hexText); $i += 2) {
                $hex_pair = substr($hexText, $i, 2);
                $xor_val = hexdec($hex_pair) ^ ord($inputKey[($i / 2) % $keyLen]);
                $result .= chr($xor_val);
            }
        }
    } else {
        $result = "Peringatan: Pesan dan Kata Kunci harus diisi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Program Kriptografi XOR</title>
    <style>
        /* CSS standar, tidak terlihat seperti template modern AI */
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #e2e2e2;
            color: #000;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            width: 90%;
            max-width: 600px;
            margin: 0 auto; /* Posisi di tengah atas, bukan tengah layar */
            padding: 20px;
            border: 1px solid #a0a0a0;
        }
        h3 {
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
        }
        input[type="text"], select {
            width: 95%;
            padding: 8px;
            border: 1px solid #777;
            background-color: #fdfdfd;
        }
        button {
            padding: 8px 16px;
            background-color: #0056b3;
            color: white;
            border: 1px solid #004494;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #004494;
        }
        .output-box {
            margin-top: 25px;
            background-color: #f9f9f9;
            border: 1px dashed #555;
            padding: 15px;
        }
        .output-box p {
            margin: 0 0 10px 0;
            font-weight: bold;
        }
        .result-text {
            font-family: "Courier New", Courier, monospace;
            font-size: 16px;
            color: #b30000;
            word-break: break-all;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Aplikasi Enkripsi & Dekripsi XOR</h3>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Masukkan Pesan (Teks Asli / Cipher):</label>
            <input type="text" name="message" value="<?php echo htmlspecialchars($inputText); ?>" required>
        </div>

        <div class="form-group">
            <label>Kata Kunci (Key):</label>
            <input type="text" name="key" value="<?php echo htmlspecialchars($inputKey); ?>" required>
        </div>

        <div class="form-group">
            <label>Pilih Aksi:</label>
            <select name="action">
                <option value="encrypt" <?php echo ($action == 'encrypt') ? 'selected' : ''; ?>>Enkripsi (Plain -> Cipher)</option>
                <option value="decrypt" <?php echo ($action == 'decrypt') ? 'selected' : ''; ?>>Dekripsi (Cipher -> Plain)</option>
            </select>
        </div>

        <button type="submit">Proses Kriptografi</button>
    </form>

    <?php if ($result !== ''): ?>
    <div class="output-box">
        <p>Hasil Proses:</p>
        <div class="result-text"><?php echo htmlspecialchars($result); ?></div>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
