<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
}
$user_id = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bill_type = $_POST['bill_type'];
    $bill_number = $_POST['bill_number'];
    $amount = $_POST['amount'];
    $pin = $_POST['pin'];
    $stmt = $pdo->prepare("SELECT pin, balance FROM users u JOIN wallets w ON u.id = w.user_id WHERE u.id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    if (password_verify($pin, $user['pin'])) {
        if ($user['balance'] >= $amount) {
            $pdo->prepare("UPDATE wallets SET balance = balance - ? WHERE user_id = ?")->execute([$amount, $user_id]);
            $pdo->prepare("INSERT INTO bills (user_id, bill_type, amount, bill_number, status) VALUES (?, ?, ?, ?, 'paid')")->execute([$user_id, $bill_type, $amount, $bill_number]);
            echo "<script>alert('Bill paid successfully');</script>";
        } else {
            echo "<script>alert('Insufficient balance');</script>";
        }
    } else {
        echo "<script>alert('Invalid PIN');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Payment — JazzCash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root { --primary:#d4af37; --primary-600:#c49a2c; --dark:#0c0c0d; --card:#111113; --text:#e8e8e8; --muted:#a3a3a3; --border:#232326; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', Arial, sans-serif; color: var(--text); background: radial-gradient(1200px 600px at 10% 10%, #1a1a1c 20%, var(--dark) 60%), linear-gradient(160deg, #0b0b0c 0%, #121214 100%); min-height: 100vh; }
        .navbar { position: sticky; top: 0; z-index: 50; background: rgba(12,12,13,0.85); backdrop-filter: blur(8px); border-bottom: 1px solid var(--border); }
        .nav-inner { max-width: 1000px; margin: 0 auto; padding: 14px 20px; display:flex; align-items:center; justify-content:space-between; }
        .brand { display:flex; align-items:center; gap:10px; font-weight:700; }
        .logo { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(145deg, var(--primary), #f9e7a1); box-shadow: 0 0 24px rgba(212,175,55,0.35); display:grid; place-items:center; color:#111; }
        .btn-primary { background: var(--primary); color: #111; padding: 10px 16px; border-radius: 10px; border: 1px solid #f1d77b; box-shadow: 0 8px 30px rgba(212,175,55,0.25); font-weight: 600; cursor: pointer; }
        .wrap { max-width: 1000px; margin: 30px auto; padding: 0 20px; display:grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .card { background: linear-gradient(180deg, #111113 0%, #0b0b0c 100%); border: 1px solid var(--border); border-radius: 16px; padding: 22px; }
        label { font-size: 13px; color: var(--muted); }
        input, select { width: 100%; padding: 12px; margin-top: 6px; margin-bottom: 12px; border-radius: 10px; background: #0b0b0c; border: 1px solid var(--border); color: var(--text); }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-inner">
            <div class="brand"><div class="logo"><i class="fa-solid fa-wallet"></i></div> JazzCash</div>
            <div>
                <button class="btn-primary" onclick="redirect('dashboard.php')"><i class="fa-solid fa-grid-2"></i> Dashboard</button>
            </div>
        </div>
    </nav>
    <div class="wrap">
        <div class="card">
            <h2>Pay Bills</h2>
            <form method="POST">
                <label>Bill Type</label>
                <select name="bill_type" required>
                    <option value="electricity">Electricity</option>
                    <option value="gas">Gas</option>
                    <option value="water">Water</option>
                    <option value="internet">Internet</option>
                </select>
                <label>Bill Number</label>
                <input type="text" name="bill_number" placeholder="Bill Number" required>
                <label>Amount</label>
                <input type="number" name="amount" placeholder="Amount" required>
                <label>4-digit PIN</label>
                <input type="password" name="pin" placeholder="Enter PIN" required>
                <button class="btn-primary" type="submit">Pay Bill</button>
            </form>
        </div>
        <div class="card">
            <h2>Mobile Recharge</h2>
            <form method="POST" action="recharge.php">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <label>Amount</label>
                <input type="number" name="amount" placeholder="Amount" required>
                <label>Provider</label>
                <select name="provider" required>
                    <option value="jazz">Jazz</option>
                    <option value="zong">Zong</option>
                    <option value="ufone">Ufone</option>
                </select>
                <label>4-digit PIN</label>
                <input type="password" name="pin" placeholder="Enter PIN" required>
                <button class="btn-primary" type="submit">Recharge</button>
            </form>
        </div>
    </div>
    <script>
        function redirect(url) { window.location.href = url; }
    </script>
</body>
</html>