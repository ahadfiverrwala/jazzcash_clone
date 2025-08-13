<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
}
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ?");
$stmt->execute([$user_id]);
$wallet = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — JazzCash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root { --primary:#d4af37; --primary-600:#c49a2c; --dark:#0c0c0d; --card:#111113; --text:#e8e8e8; --muted:#a3a3a3; --border:#232326; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', Arial, sans-serif; color: var(--text); background: radial-gradient(1200px 600px at 10% 10%, #1a1a1c 20%, var(--dark) 60%), linear-gradient(160deg, #0b0b0c 0%, #121214 100%); min-height: 100vh; }
        .navbar { position: sticky; top: 0; z-index: 50; background: rgba(12,12,13,0.85); backdrop-filter: blur(8px); border-bottom: 1px solid var(--border); }
        .nav-inner { max-width: 1200px; margin: 0 auto; padding: 14px 20px; display:flex; align-items:center; justify-content:space-between; }
        .brand { display:flex; align-items:center; gap:10px; font-weight:700; }
        .logo { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(145deg, var(--primary), #f9e7a1); box-shadow: 0 0 24px rgba(212,175,55,0.35); display:grid; place-items:center; color:#111; }
        .nav-actions a { color: var(--text); text-decoration: none; margin-left: 16px; }
        .btn-primary { background: var(--primary); color: #111; padding: 10px 16px; border-radius: 10px; border: 1px solid #f1d77b; box-shadow: 0 8px 30px rgba(212,175,55,0.25); font-weight: 600; cursor: pointer; }
        .btn-primary:hover { background: var(--primary-600); }

        .wrap { max-width: 1200px; margin: 30px auto 60px; padding: 0 20px; }
        .balance { background: linear-gradient(180deg, #111113 0%, #0b0b0c 100%); border:1px solid var(--border); border-radius: 16px; padding: 24px; display:flex; align-items:center; justify-content:space-between; }
        .balance h2 { margin:0; font-size: 22px; color: var(--muted); font-weight: 500; }
        .balance .amount { font-size: 28px; font-weight: 700; }

        .grid { margin-top: 22px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .card { background: linear-gradient(180deg, #111113 0%, #0b0b0c 100%); border: 1px solid var(--border); border-radius: 14px; padding: 20px; }
        .card h3 { margin: 0 0 6px; font-size: 18px; }
        .card p { margin: 0 0 14px; color: var(--muted); font-size: 13px; }
        .card .action { display:flex; justify-content:flex-end; }

        @media (max-width: 900px) { .grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-inner">
            <div class="brand"><div class="logo"><i class="fa-solid fa-wallet"></i></div> JazzCash</div>
            <div class="nav-actions">
                <a href="account.php"><i class="fa-solid fa-user"></i> Account</a>
                <a href="logout.php" class="btn-primary"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="wrap">
        <div class="balance">
            <h2>Wallet Balance</h2>
            <div class="amount">PKR <?php echo $wallet['balance']; ?></div>
        </div>

        <div class="grid">
            <div class="card">
                <h3><i class="fa-solid fa-wallet" style="color:var(--primary);"></i> Wallet</h3>
                <p>Add or withdraw funds from your wallet.</p>
                <div class="action"><button class="btn-primary" onclick="redirect('wallet.php')">Manage Wallet</button></div>
            </div>
            <div class="card">
                <h3><i class="fa-solid fa-money-bill-transfer" style="color:var(--primary);"></i> Money Transfer</h3>
                <p>Send or receive funds securely.</p>
                <div class="action"><button class="btn-primary" onclick="redirect('transfer.php')">Transfer Now</button></div>
            </div>
            <div class="card">
                <h3><i class="fa-solid fa-file-invoice" style="color:var(--primary);"></i> Bill Payments</h3>
                <p>Pay utility bills effortlessly.</p>
                <div class="action"><button class="btn-primary" onclick="redirect('bill-payment.php')">Pay Bills</button></div>
            </div>
            <div class="card">
                <h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary);"></i> Transaction History</h3>
                <p>Review your recent transactions.</p>
                <div class="action"><button class="btn-primary" onclick="redirect('history.php')">View History</button></div>
            </div>
            <div class="card">
                <h3><i class="fa-solid fa-user-gear" style="color:var(--primary);"></i> Account Settings</h3>
                <p>Manage your personal information and PIN.</p>
                <div class="action"><button class="btn-primary" onclick="redirect('account.php')">Open Account</button></div>
            </div>
        </div>
    </div>
    <script>
        function redirect(url) { window.location.href = url; }
    </script>
</body>
</html>