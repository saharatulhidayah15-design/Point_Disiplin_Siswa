<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI DISILIN | SMKN 1 SolSel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        body, html { height: 100%; margin: 0; font-family: 'Outfit', sans-serif; overflow: hidden; }

        .hero-wrapper {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('Whatsapp Image 2026-06-16 at 14.59.55.jpeg') no-repeat center center;
            background-size: cover;
            position: relative;
        }

        /* Overlay Gelap Elegan untuk menonjolkan teks */
        .hero-wrapper::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.6));
        }

        .glass-card {
            position: relative;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            padding: 4rem;
            border-radius: 40px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            text-align: center;
            max-width: 600px;
        }

        h1 { font-weight: 900; letter-spacing: -2px; color: #fff; font-size: 3.5rem; }
        
        .divider { width: 80px; height: 4px; background: #38bdf8; margin: 20px auto; border-radius: 2px; }

        .btn-premium {
            background: #fff;
            color: #0f172a;
            padding: 18px 40px;
            border-radius: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.4s ease;
            border: none;
            margin-top: 20px;
        }

        .btn-premium:hover {
            background: #38bdf8;
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(56, 189, 248, 0.3);
        }
    </style>
</head>
<body>

<section class="hero-wrapper">
    <div class="glass-card">
        <h1 class="mb-0">SI DISIPLIN</h1>
        <div class="divider"></div>
        <p class="text-white-50 fs-5 mb-4">Sistem Informasi dan Point Kedisiplinan Siswa <br> <strong>SMKN 1 Solok Selatan</strong></p>
        <a href="index.php" class="btn btn-premium">Masuk ke Sistem</a>
    </div>
</section>

</body>
</html>