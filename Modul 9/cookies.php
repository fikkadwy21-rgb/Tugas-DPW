<?php
// Memanfaatkan cookies untuk menyimpan data identitas

// Set cookies (harus sebelum output HTML)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["simpan"])) {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $nim = $_POST["nim"];
    
    // Set cookies yang berlaku selama 1 hari (86400 detik)
    setcookie("nama", $nama, time() + 86400, "/");
    setcookie("email", $email, time() + 86400, "/");
    setcookie("nim", $nim, time() + 86400, "/");
    
    // Redirect untuk menghindari form resubmission
    header("Location: cookies.php");
    exit();
}

// Hapus cookies
if (isset($_GET["hapus"])) {
    setcookie("nama", "", time() - 3600, "/");
    setcookie("email", "", time() - 3600, "/");
    setcookie("nim", "", time() - 3600, "/");
    header("Location: cookies.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies - Identitas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom right, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(to right, #667eea, #764ba2);
            padding: 25px;
            text-align: center;
            color: white;
        }
        
        .header h1 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .content {
            padding: 25px;
        }
        
        .data-display {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }
        
        .data-display h3 {
            margin-bottom: 15px;
            font-size: 1rem;
        }
        
        .data-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.3);
        }
        
        .data-item:last-child {
            border-bottom: none;
        }
        
        .data-item span:first-child {
            opacity: 0.9;
        }
        
        .data-item span:last-child {
            font-weight: bold;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: scale(1.02);
        }
        
        .btn-delete {
            background: #e74c3c;
            margin-top: 10px;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        .empty-message {
            text-align: center;
            color: #888;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍪 Cookies Identitas</h1>
            <p>Penyimpanan data dengan Cookies</p>
        </div>
        
        <div class="content">
            <?php if (isset($_COOKIE["nama"]) && !empty($_COOKIE["nama"])) { ?>
                
                <div class="data-display">
                    <h3>📋 Data Tersimpan:</h3>
                    <div class="data-item">
                        <span>Nama:</span>
                        <span><?php echo htmlspecialchars($_COOKIE["nama"]); ?></span>
                    </div>
                    <div class="data-item">
                        <span>Email:</span>
                        <span><?php echo htmlspecialchars($_COOKIE["email"]); ?></span>
                    </div>
                    <div class="data-item">
                        <span>NIM:</span>
                        <span><?php echo htmlspecialchars($_COOKIE["nim"]); ?></span>
                    </div>
                </div>
                
                <a href="?hapus=1" class="btn btn-delete" onclick="return confirm('Hapus cookies?')">
                    🗑️ Hapus Cookies
                </a>
                
            <?php } else { ?>
                
                <div class="empty-message">
                    <p>Belum ada cookies.<br>Silakan isi form di bawah:</p>
                </div>
                
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form-group">
                        <label for="nama">Nama:</label>
                        <input type="text" id="nama" name="nama" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nim">NIM:</label>
                        <input type="text" id="nim" name="nim" required>
                    </div>
                    
                    <button type="submit" name="simpan" class="btn">
                        💾 Simpan ke Cookies
                    </button>
                </form>
                
            <?php } ?>
        </div>
    </div>
</body>
</html>