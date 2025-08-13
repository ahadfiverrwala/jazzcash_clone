<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout — JazzCash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root { --primary:#d4af37; --primary-600:#c49a2c; --dark:#0c0c0d; --card:#111113; --text:#e8e8e8; --muted:#a3a3a3; --border:#232326; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', Arial, sans-serif; color: var(--text); background: radial-gradient(1200px 600px at 10% 10%, #1a1a1c 20%, var(--dark) 60%), linear-gradient(160deg, #0b0b0c 0%, #121214 100%); min-height: 100vh; display:grid; place-items:center; padding:24px; }
        .card { background: linear-gradient(180deg, #111113 0%, #0b0b0c 100%); border: 1px solid var(--border); border-radius: 16px; padding: 26px; text-align:center; max-width: 420px; }
        .btn-primary { background: var(--primary); color: #111; padding: 10px 16px; border-radius: 10px; border: 1px solid #f1d77b; box-shadow: 0 8px 30px rgba(212,175,55,0.25); font-weight: 600; cursor: pointer; text-decoration: none; display:inline-block; margin-top:10px; }
        .logo { width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(145deg, var(--primary), #f9e7a1); box-shadow: 0 0 24px rgba(212,175,55,0.35); display:grid; place-items:center; color:#111; margin: 0 auto 10px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo"><i class="fa-solid fa-check"></i></div>
        <h2>Logged Out</h2>
        <p>You have been logged out successfully.</p>
        <a class="btn-primary" href="javascript:redirect('login.php')">Login Again</a>
    </div>
    <script>
        function redirect(url) { window.location.href = url; }
    </script>
</body>
</html>