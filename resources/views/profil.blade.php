<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Poppins", sans-serif;
            color: #333;
        }

        .card {
            width: 380px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(90deg, #007bff, #00c6ff);
            color: white;
            text-align: center;
            padding: 20px;
        }

        .avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            margin: 20px auto;
            display: block;
            border: 4px solid #00aaff;
        }

        .card-body {
            background: #fff;
            text-align: center;
            padding: 20px 25px;
        }

        .card-body h4 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .card-body p {
            color: #555;
            margin-bottom: 8px;
        }

        .btn-back {
            margin-top: 15px;
            background-color: #007bff;
            border: none;
        }

        .btn-back:hover {
            background-color: #0056b3;
        }

        .footer {
            font-size: 0.85rem;
            color: #666;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="card-header">
            <h4>🎓 Profil Mahasiswa</h4>
        </div>
        <div class="card-body">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="avatar" class="avatar">
            <h4>{{ ucfirst($nama) }}</h4>
            <p>Mahasiswa Bisnis Digital</p>
            <p><strong>Politeknik Negeri Jember</strong></p>
            <a href="/" class="btn btn-primary btn-back">Kembali ke Beranda</a>
        </div>
        <div class="footer">
            <p>© 2025 — Data ditampilkan dengan Laravel Route Parameter</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
