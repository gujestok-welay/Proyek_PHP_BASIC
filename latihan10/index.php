<?php
require 'functions.php';
$mahasiswa = query("SELECT * FROM mahasiswa_ukim");

if (isset($_POST["cari"])) {
    if (empty($_POST["keyword"])) {
        echo "<script>
                alert('tidak boleh kosong');
            </script>";
    } else {
        $mahasiswa = cari($_POST["keyword"]);
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - UKIM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background Particles */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Header Section */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            text-align: center;
            font-size: 42px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            font-weight: 800;
            letter-spacing: -1px;
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {

            0%,
            100% {
                filter: drop-shadow(0 0 5px rgba(102, 126, 234, 0.5));
            }

            50% {
                filter: drop-shadow(0 0 20px rgba(102, 126, 234, 0.8));
            }
        }

        .subtitle {
            text-align: center;
            color: #666;
            font-size: 16px;
            margin-bottom: 25px;
        }

        hr {
            border: none;
            height: 4px;
            background: linear-gradient(to right, #667eea, #764ba2, #667eea);
            border-radius: 2px;
            margin-bottom: 30px;
            animation: shimmer 3s ease-in-out infinite;
            background-size: 200% 100%;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        /* Search Section */
        .search-section {
            display: flex;
            gap: 15px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .search-box {
            position: relative;
            flex: 1;
            max-width: 500px;
        }

        input[type="text"] {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 3px solid transparent;
            border-radius: 50px;
            font-size: 16px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            transform: translateY(-2px);
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            color: #667eea;
        }

        button[type="submit"] {
            padding: 15px 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        button[type="submit"]:hover::before {
            width: 300px;
            height: 300px;
        }

        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        button[type="submit"]:active {
            transform: translateY(-1px);
        }

        /* Add Button */
        .btn-tambah {
            display: inline-block;
            padding: 15px 35px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
            transition: all 0.3s ease;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .btn-tambah:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(245, 87, 108, 0.6);
            animation: none;
        }

        .btn-tambah::before {
            content: '+ ';
            font-size: 20px;
            font-weight: bold;
        }

        .btn-logout {
            display: inline-block;
            padding: 15px 35px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
            transition: all 0.3s ease;
            animation: pulse 2s ease-in-out infinite;
        }

        .btn-logout:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.6);
            animation: none;
        }

        .btn-logout::before {
            content: '🚪 ';
            font-size: 20px;
            font-weight: bold;
        }

        /* Table Section */
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow-x: auto;
            animation: fadeIn 0.8s ease-out 0.2s both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px;
            text-align: center;
            font-weight: 700;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        th:first-child {
            border-top-left-radius: 15px;
        }

        th:last-child {
            border-top-right-radius: 15px;
        }

        tr {
            transition: all 0.3s ease;
        }

        tbody tr {
            animation: slideIn 0.5s ease-out backwards;
        }

        tbody tr:nth-child(1) {
            animation-delay: 0.1s;
        }

        tbody tr:nth-child(2) {
            animation-delay: 0.15s;
        }

        tbody tr:nth-child(3) {
            animation-delay: 0.2s;
        }

        tbody tr:nth-child(4) {
            animation-delay: 0.25s;
        }

        tbody tr:nth-child(5) {
            animation-delay: 0.3s;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        tbody tr:hover {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
        }

        td img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #667eea;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        td img:hover {
            transform: scale(1.3) rotate(5deg);
            border-color: #f5576c;
            box-shadow: 0 8px 25px rgba(245, 87, 108, 0.4);
        }

        /* Action Buttons */
        .action-btn {
            display: inline-block;
            padding: 8px 20px;
            margin: 0 5px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-edit {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(79, 172, 254, 0.4);
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 172, 254, 0.6);
        }

        .btn-delete {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(250, 112, 154, 0.4);
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(250, 112, 154, 0.6);
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.5s, height 0.5s;
        }

        .action-btn:hover::before {
            width: 200px;
            height: 200px;
        }

        /* Stats Badge */
        .stats-badge {
            display: inline-block;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.3);
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 25px;
            }

            h1 {
                font-size: 28px;
            }

            .search-section {
                flex-direction: column;
            }

            .search-box {
                max-width: 100%;
            }

            table {
                font-size: 14px;
            }

            td,
            th {
                padding: 10px 5px;
            }

            td img {
                width: 60px;
                height: 60px;
            }

            .action-btn {
                padding: 6px 12px;
                font-size: 12px;
                margin: 2px;
            }
        }

        /* Loading Animation */
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🎓 Daftar Mahasiswa UKIM</h1>
            <p class="subtitle">Sistem Manajemen Data Mahasiswa</p>
            <hr>

            <div class="search-section">
                <form action="index.php" method="post" style="display: flex; gap: 15px; flex: 1; max-width: 600px;">
                    <div class="search-box">
                        <span class="search-icon">🔍</span>
                        <input type="text" name="keyword" autofocus placeholder="Cari nama, NIM, atau jurusan...">
                    </div>
                    <button type="submit" name="cari">Cari</button>
                </form>
                <a href="insert.php" class="btn-tambah">Tambah Data</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>

            <div style="text-align: center;">
                <span class="stats-badge">📊 Total: <?= count($mahasiswa); ?> Mahasiswa</span>
            </div>
        </div>

        <div class="table-container">
            <?php if (count($mahasiswa) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($mahasiswa as $mhs): ?>
                            <tr>
                                <td><strong><?= $i; ?></strong></td>
                                <td><strong><?= htmlspecialchars($mhs["nama"]); ?></strong></td>
                                <td><?= htmlspecialchars($mhs["NPM"]); ?></td>
                                <td><?= htmlspecialchars($mhs["Prodi"]); ?></td>
                                <td>
                                    <img src="gambar/<?= htmlspecialchars($mhs["Gambar"]); ?>" alt="Foto <?= htmlspecialchars($mhs["nama"]); ?>" title="<?= htmlspecialchars($mhs["nama"]); ?>">
                                </td>
                                <td>
                                    <a href="update.php?id=<?= $mhs["id"]; ?>" class="action-btn btn-edit">✏️ Edit</a>
                                    <a href="delete.php?id=<?= $mhs["id"]; ?>" class="action-btn btn-delete" onclick="return confirm('⚠️ Apakah Anda yakin ingin menghapus data <?= htmlspecialchars($mhs["nama"]); ?>?');">🗑️ Hapus</a>
                                </td>
                            </tr>
                            <?php $i++; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h3>Tidak Ada Data</h3>
                    <p>Belum ada data mahasiswa atau data tidak ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>