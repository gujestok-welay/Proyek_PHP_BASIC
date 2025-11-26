<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
// cek koneksi
require 'functions.php';

// ambil data dari URL dan validasi
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// Cek apakah ID valid
if ($id <= 0) {
    die("ID tidak valid!");
}

// query data mhs based on id
$mhs = getById("$id");



// Cek tombol submit
if (isset($_POST["submit"])) {
    if (update($_POST) > 0) {
        echo "<script> alert('Data diubah!'); document.location.href = 'index.php'; </script>";
    } else {
        echo "<script> alert('Data gagal diubah!'); document.location.href = 'index.php'; </script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
            padding: 40px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 28px;
        }

        hr {
            margin: 20px 0 30px 0;
            border: none;
            height: 3px;
            background: linear-gradient(to right, #f39c12, #e74c3c);
            border-radius: 2px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: #2980b9;
            text-decoration: underline;
        }

        .back-link::before {
            content: "← ";
        }

        .current-image-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
            border: 2px dashed #dee2e6;
        }

        .current-image-section h3 {
            color: #495057;
            font-size: 16px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .current-image-section img {
            max-width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            border: 3px solid white;
        }

        form {
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 15px;
        }

        label .required {
            color: #e74c3c;
            margin-left: 3px;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #f9f9f9;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #f39c12;
            background-color: white;
            box-shadow: 0 0 8px rgba(243, 156, 18, 0.3);
        }

        input[type="file"] {
            padding: 10px;
            cursor: pointer;
        }

        input[type="file"]::-webkit-file-upload-button {
            background-color: #f39c12;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        input[type="file"]::-webkit-file-upload-button:hover {
            background-color: #e67e22;
        }

        .file-note {
            font-size: 13px;
            color: #7f8c8d;
            margin-top: 5px;
            font-style: italic;
        }

        .btn-container {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        button[type="submit"] {
            flex: 1;
            padding: 14px 0;
            background: linear-gradient(135deg, #f39c12, #e74c3c);
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.4);
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(243, 156, 18, 0.6);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        .btn-cancel {
            flex: 1;
            padding: 14px 0;
            background-color: #95a5a6;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-cancel:hover {
            background-color: #7f8c8d;
            transform: translateY(-2px);
        }

        .info-badge {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 20px 10px;
            }

            .container {
                padding: 25px 20px;
            }

            h1 {
                font-size: 24px;
            }

            .current-image-section img {
                max-width: 150px;
                height: 150px;
            }

            .btn-container {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="index.php" class="back-link">Kembali ke Daftar Mahasiswa</a>

        <h1>Update Data Mahasiswa</h1>
        <hr>

        <!-- Tampilkan gambar saat ini -->
        <div class="current-image-section">
            <h3>📷 Foto Saat Ini</h3>
            <img src="gambar/<?= $mhs["Gambar"]; ?>" alt="Foto <?= $mhs["nama"]; ?>">
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $mhs["id"]; ?>">

            <div class="form-group">
                <label for="nama">
                    Nama Lengkap<span class="required">*</span>
                </label>
                <input type="text" name="nama" id="nama" value="<?= $mhs["nama"]; ?>" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label for="NPM">
                    NIM / NPM<span class="required">*</span>
                </label>
                <input type="text" name="NPM" id="NPM" value="<?= $mhs["NPM"]; ?>" placeholder="Masukkan NIM/NPM" required>
            </div>

            <div class="form-group">
                <label for="Prodi">
                    Jurusan / Program Studi<span class="required">*</span>
                </label>
                <input type="text" name="Prodi" id="Prodi" value="<?= $mhs["Prodi"]; ?>" placeholder="Masukkan jurusan" required>
            </div>

            <div class="form-group">
                <label for="gambar">
                    Foto Mahasiswa
                    <span class="info-badge">Opsional</span>
                </label>
                <input type="file" name="gambar" id="gambar" accept="image/*">
                <p class="file-note">* Kosongkan jika tidak ingin mengubah foto</p>
            </div>

            <div class="btn-container">
                <button type="submit" name="submit">💾 Update Data</button>
                <a href="index.php" class="btn-cancel">✕ Batal</a>
            </div>
        </form>
    </div>
</body>

</html>