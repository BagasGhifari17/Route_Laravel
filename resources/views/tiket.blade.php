<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Wisata Pantai</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(180deg, #a0e9ff 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Poppins", sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* Background wave and sun */
        body::before {
            content: "";
            position: absolute;
            background: url('https://i.ibb.co/XDbRbqD/beach-bg.jpg') no-repeat center/cover;
            top: 0;
            left: 0;
            width: 100%;
            height: 50%;
            z-index: 0;
            opacity: 0.9;
        }

        .sun {
            position: absolute;
            top: 50px;
            right: 120px;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, #ffde59 0%, #ffb347 70%);
            border-radius: 50%;
            box-shadow: 0 0 30px rgba(255, 200, 50, 0.8);
            z-index: 1;
            animation: pulse 3s infinite ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.9; }
            50% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); opacity: 0.9; }
        }

        .ticket-card {
            position: relative;
            z-index: 2;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            padding: 30px;
            width: 400px;
            text-align: center;
            overflow: hidden;
        }

        .ticket-header {
            background: linear-gradient(90deg, #0099ff, #00ccff);
            color: #fff;
            padding: 18px 0;
            border-radius: 16px 16px 0 0;
        }

        .ticket-body {
            padding: 25px 15px;
            background: linear-gradient(180deg, #f0faff, #ffffff);
        }

        .ticket-body h3 {
            color: #0077b6;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .ticket-body p {
            font-size: 1.2rem;
            margin: 10px 0;
        }

        .ticket-footer {
            font-size: 0.9rem;
            color: #555;
            margin-top: 10px;
        }

        .btn-back {
            margin-top: 15px;
            background: #0096c7;
            border: none;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #0077b6;
        }

        /* Decorative wave bottom */
        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 120px;
            background: url('https://i.ibb.co/nwK0cR1/wave.svg') repeat-x;
            background-size: contain;
            animation: waveMove 6s linear infinite;
            opacity: 0.9;
        }

        @keyframes waveMove {
            0% { background-position-x: 0; }
            100% { background-position-x: 1000px; }
        }
    </style>
</head>
<body>
    <div class="sun"></div>
    <div class="ticket-card">
        <div class="ticket-header">
            <h4>🏖️ Tiket Wisata Pantai</h4>
        </div>
        <div class="ticket-body">
            <h3>{{ ucfirst($tempat) }}</h3>
            <p>Harga Tiket: <strong>Rp {{ number_format($harga, 0, ',', '.') }}</strong></p>
            <p>🌅 Selamat menikmati keindahan pantai!</p>
            <a href="/" class="btn btn-primary btn-back">Kembali ke Beranda</a>
        </div>
        <div class="ticket-footer">
            <p>Terima kasih telah berkunjung ke wisata kami 🌴</p>
        </div>
    </div>

    <div class="wave"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
