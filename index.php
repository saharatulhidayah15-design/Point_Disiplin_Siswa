<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | SI DISIPLIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Outfit', sans-serif; 
            height: 100vh;
            /* Tanpa gradient gelap, foto tampil apa adanya */
            background: url('Whatsapp Image 2026-06-16 at 14.59.55.jpeg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            /* Kartu putih transparan (frosted glass) */
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 3rem;
            border-radius: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            color: #1e293b; /* Teks berwarna gelap agar kontras dengan latar putih */
        }

        .form-control {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid #cbd5e1;
            border-radius: 12px;
        }

        .btn-login {
            background: #0f172a; /* Biru sangat gelap (hampir hitam) untuk kesan mewah */
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 12px;
            font-weight: 700;
            color: white;
            transition: 0.3s;
        }

        .btn-login:hover { background: #334155; }
        
        h3, p { color: #1e293b; }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="fw-bold text-center mb-1">Masuk Sistem</h3>
    <p class="text-secondary text-center mb-4">Silakan login untuk lanjut</p>
    
    <form action="proses_login.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Login Sebagai</label>
            <select name="level" class="form-control" required>
                <option value="" selected disabled>-- Pilih Hak Akses --</option>
                <option value="admin">admin</option>
                <option value="guru">guru</option>
                <option value="kepsek">kepsek</option>
                <option value="tu">stafkesiswaan</option>
            </select>
        </div>
        <button type="submit" class="btn btn-login">MASUK</button>
    </form>
</div>

</body>
</html>