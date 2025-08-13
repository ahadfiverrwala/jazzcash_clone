<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $pin = $_POST['pin'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password']) && password_verify($pin, $user['pin'])) {
            $_SESSION['user_id'] = $user['id'];
            echo "<script>window.location.href='dashboard.php';</script>";
        } else {
            echo "<script>alert('Invalid credentials');</script>";
        }
    } catch (PDOException $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — JazzCash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root { --primary:#d4af37; --primary-600:#c49a2c; --dark:#0c0c0d; --card:#111113; --text:#e8e8e8; --muted:#a3a3a3; --border:#232326; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', Arial, sans-serif; color: var(--text); background: radial-gradient(1200px 600px at 10% 10%, #1a1a1c 20%, var(--dark) 60%), linear-gradient(160deg, #0b0b0c 0%, #121214 100%); min-height: 100vh; display:grid; place-items:center; padding: 24px; }
        .auth { width: 100%; max-width: 420px; background: linear-gradient(180deg, #111113 0%, #0b0b0c 100%); border: 1px solid var(--border); border-radius: 16px; padding: 26px; }
        .brand { display:flex; align-items:center; gap:10px; margin-bottom: 8px; }
        .logo { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(145deg, var(--primary), #f9e7a1); box-shadow: 0 0 24px rgba(212,175,55,0.35); display:grid; place-items:center; color:#111; }
        h2 { margin: 8px 0 14px; }
        label { font-size: 13px; color: var(--muted); }
        input { width: 100%; padding: 12px; margin-top: 6px; margin-bottom: 12px; border-radius: 10px; background: #0b0b0c; border: 1px solid var(--border); color: var(--text); }
        .btn-primary { width:100%; background: var(--primary); color: #111; padding: 12px; border-radius: 10px; border: 1px solid #f1d77b; box-shadow: 0 8px 30px rgba(212,175,55,0.25); font-weight: 600; cursor: pointer; }
        .btn-primary:hover { background: var(--primary-600); }
        .alt { margin-top: 12px; text-align: center; }
        .alt a { color: var(--text); text-decoration: none; border: 1px solid var(--border); padding: 8px 12px; border-radius: 10px; display:inline-block; margin-top:8px; }
    </style>
</head>
<body>
    <div class="auth">
        <div class="brand"><div class="logo"><i class="fa-solid fa-wallet"></i></div> <strong>JazzCash</strong></div>
        <h2>Welcome back</h2>
        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
            <label>4-digit PIN</label>
            <input type="password" name="pin" placeholder="Enter your PIN" required>
            <button class="btn-primary" type="submit">Login</button>
        </form>
        <div class="alt">
            <span>New here?</span>
            <a href="javascript:redirect('signup.php')">Create an account</a>
        </div>
    </div>
    <script>
        function redirect(url) { window.location.href = url; }
    </script>
</body>
</html>