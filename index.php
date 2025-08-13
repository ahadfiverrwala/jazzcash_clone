<?php
require 'db.php';
if (isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JazzCash — Digital Payments</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root {
            --primary: #d4af37;
            --primary-600: #c49a2c;
            --dark: #0c0c0d;
            --dark-2: #151516;
            --card: #111113;
            --text: #e8e8e8;
            --muted: #a3a3a3;
            --border: #232326;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Poppins', Arial, sans-serif;
            color: var(--text);
            background: radial-gradient(1200px 600px at 10% 10%, #1a1a1c 20%, var(--dark) 60%),
                        linear-gradient(160deg, #0b0b0c 0%, #121214 100%);
            min-height: 100vh;
        }
        .navbar {
            position: sticky; top: 0; z-index: 50;
            background: rgba(12,12,13,0.85);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
        }
        .nav-inner { max-width: 1200px; margin: 0 auto; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; color: var(--text); }
        .brand .logo { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(145deg, var(--primary), #f9e7a1); box-shadow: 0 0 24px rgba(212,175,55,0.35); display: grid; place-items: center; color: #111; }
        .nav-actions a { color: var(--text); text-decoration: none; margin-left: 18px; opacity: 0.9; }
        .btn-primary { background: var(--primary); color: #111; padding: 10px 16px; border-radius: 10px; border: 1px solid #f1d77b; box-shadow: 0 8px 30px rgba(212,175,55,0.25); font-weight: 600; }
        .btn-primary:hover { background: var(--primary-600); }

        .hero { max-width: 1200px; margin: 40px auto; padding: 40px 20px; display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 26px; align-items: center; }
        .hero-card { background: radial-gradient(800px 400px at 10% 10%, #1a1a1c 10%, var(--card) 60%); border: 1px solid var(--border); border-radius: 16px; padding: 36px; position: relative; overflow: hidden; }
        .accent { position: absolute; inset: -40px; background: radial-gradient(400px 140px at 10% 10%, rgba(212,175,55,0.18), transparent 50%); pointer-events: none; }
        .title { font-size: 38px; margin: 0 0 12px; letter-spacing: 0.3px; }
        .subtitle { color: var(--muted); margin: 0 0 22px; }
        .cta { display: flex; gap: 12px; }

        .features { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .feature { background: linear-gradient(180deg, #101012 0%, #0b0b0c 100%); border: 1px solid var(--border); border-radius: 14px; padding: 18px; display: flex; gap: 14px; align-items: center; }
        .feature i { color: var(--primary); width: 24px; text-align: center; }
        .feature h4 { margin: 0 0 4px; font-size: 16px; }
        .feature p { margin: 0; color: var(--muted); font-size: 13px; }

        .grid { max-width: 1200px; margin: 10px auto 60px; padding: 0 20px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .card { background: linear-gradient(180deg, #111113 0%, #0b0b0c 100%); border: 1px solid var(--border); border-radius: 14px; padding: 18px; }
        .card h3 { margin: 0 0 8px; font-size: 16px; }
        .card p { margin: 0; color: var(--muted); font-size: 13px; }

        @media (max-width: 960px) { .hero { grid-template-columns: 1fr; } .grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .grid { grid-template-columns: 1fr; } .title { font-size: 30px; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-inner">
            <div class="brand">
                <div class="logo"><i class="fa-solid fa-wallet"></i></div>
                <span>JazzCash</span>
            </div>
            <div class="nav-actions">
                <a href="login.php">Login</a>
                <a class="btn-primary" href="signup.php">Create Account</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-card">
            <div class="accent"></div>
            <h1 class="title">Fast, secure and modern digital payments</h1>
            <p class="subtitle">Transfer money, pay bills and manage your wallet with a polished VIP experience in a gold-on-black theme.</p>
            <div class="cta">
                <button class="btn-primary" onclick="redirect('signup.php')"><i class="fa-solid fa-bolt"></i> Get Started</button>
                <a href="login.php" style="color: var(--text); text-decoration:none; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--border);">Already have an account?</a>
            </div>
        </div>
        <div class="features">
            <div class="feature"><i class="fa-solid fa-money-bill-transfer"></i><div><h4>Money Transfer</h4><p>Send and receive funds instantly.</p></div></div>
            <div class="feature"><i class="fa-solid fa-file-invoice"></i><div><h4>Bill Payments</h4><p>Pay utilities in seconds.</p></div></div>
            <div class="feature"><i class="fa-solid fa-mobile-screen"></i><div><h4>Mobile Recharge</h4><p>Top-up any network quickly.</p></div></div>
            <div class="feature"><i class="fa-solid fa-shield"></i><div><h4>Secure Wallet</h4><p>Bank-grade encryption and PIN.</p></div></div>
        </div>
    </section>

    <section class="grid">
        <div class="card"><h3>Reliability</h3><p>99.9% uptime for transactions.</p></div>
        <div class="card"><h3>Speed</h3><p>Lightning-fast confirmations.</p></div>
        <div class="card"><h3>Support</h3><p>We’ve got your back 24/7.</p></div>
        <div class="card"><h3>Security</h3><p>Multi-factor and strong hashing.</p></div>
    </section>

    <script>
        function redirect(url) { window.location.href = url; }
    </script>
</body>
</html>