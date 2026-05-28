<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Proses Pendaftaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Pendaftaran</h2>
        
        <form method="POST" action="">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required>
            
            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="tempat">Tempat Lahir:</label>
            <input type="text" id="tempat" name="tempat" required>
            
            <label for="ttl">Tanggal Lahir:</label>
            <input type="date" id="ttl" name="ttl" required>
            
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="3" required></textarea>
            
            <label for="gender">Jenis Kelamin:</label>
            <select id="gender" name="gender" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            
            <button type="submit">Daftar</button>
        </form>
        
        <hr>
        
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST") { ?>
            <h2>Hasil Pendaftaran</h2>
            <p>Ini parameter dari GET: <?php print_r($_GET); ?></p>
            <p>Ini parameter dari POST: <?php print_r($_POST); ?></p>
            
            <p>Selamat datang <b><?php echo isset($_POST["nama"]) ? $_POST["nama"] : ""; ?></b></p>
            <p>NIM: <?php echo isset($_POST["nim"]) ? $_POST["nim"] : ""; ?></p>
            <p>Email: <?php echo isset($_POST["email"]) ? $_POST["email"] : ""; ?></p>
            <p>Tempat, tanggal Lahir: <?php echo isset($_POST["tempat"]) ? $_POST["tempat"] : ""; ?>, <?php echo isset($_POST["ttl"]) ? $_POST["ttl"] : ""; ?></p>
            <p>Alamat: <?php echo isset($_POST["alamat"]) ? $_POST["alamat"] : ""; ?></p>
            <p>Jenis Kelamin: <?php echo isset($_POST["gender"]) ? $_POST["gender"] : ""; ?></p>
        <?php } ?>
    </div>
</body>
</html>