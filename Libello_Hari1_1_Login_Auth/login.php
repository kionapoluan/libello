<?php
// 1. Set durasi session (1 hari = 86400 detik)
ini_set('session.gc_maxlifetime', 86400);
session_set_cookie_params(86400);

session_start();
require_once 'db.php';

// 2. CEK STATUS: Kalau sudah login, jangan kasih akses ke page ini
if (isset($_SESSION['role'])) {
    $target = ($_SESSION['role'] === 'admin') ? 'index_admin.php' : 'index_user.php';
    header("Location: $target");
    exit;
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Data Admin Hardcoded
    $admins = [
        'Kezia'     => ['password' => 'kezia123',     'id' => 1],
        'Stephanie' => ['password' => 'stephanie123', 'id' => 2],
        'Naila'     => ['password' => 'naila123',     'id' => 3],
        'Ahmad'     => ['password' => 'ahmad123',     'id' => 4]
    ];

    // --- PROSES LOGIN ADMIN ---
    if (isset($admins[$username]) && $password === $admins[$username]['password']) {
        $_SESSION['role']     = 'admin';
        $_SESSION['username'] = $username;
        $_SESSION['admin_id'] = $admins[$username]['id'];

        // Simpan History (Optional)
        try {
            $stmtH = $pdo->prepare("INSERT INTO login_history (user_id, username, role, login_time, ip_address, user_agent) VALUES (?, ?, ?, NOW(), ?, ?)");
            $stmtH->execute([$admins[$username]['id'], $username, 'admin', $_SERVER['REMOTE_ADDR'] ?? 'unknown', $_SERVER['HTTP_USER_AGENT'] ?? 'unknown']);
        } catch (Exception $e) {}

        header("Location: index_admin.php");
        exit;
    }

    // --- PROSES LOGIN USER (DATABASE) ---
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    // Cek password hash atau plain text (fallback)
    if ($data && (password_verify($password, $data['password']) || $password === $data['password'])) {
        $_SESSION['role']     = $data['role'] ?? 'user';
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['name']     = $data['nama'] ?? $data['username'];

        try {
            $stmtH = $pdo->prepare("INSERT INTO login_history (user_id, username, role, login_time, ip_address, user_agent) VALUES (?, ?, ?, NOW(), ?, ?)");
            $stmtH->execute([$data['id'], $data['username'], $_SESSION['role'], $_SERVER['REMOTE_ADDR'] ?? 'unknown', $_SERVER['HTTP_USER_AGENT'] ?? 'unknown']);
        } catch (Exception $e) {}

        $target = ($_SESSION['role'] === 'admin') ? 'index_admin.php' : 'index_user.php';
        header("Location: $target");
        exit;
    }

    $error = "Wrong username or password!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Libello Library</title>
    <style>
        /* CSS lo udah keren banget bub, gue pertahankan 100% */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }
        
        body {
            font-family: 'Georgia', serif;
            background: linear-gradient(rgba(60,40,30,0.8), rgba(60,40,30,0.8)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66');
            background-size: cover; background-position: center;
            height: 100vh; display: flex; justify-content: center; align-items: center; overflow: hidden;
        }
        .container {
            position: relative; z-index: 1; width: 370px; padding: 40px;
            border-radius: 20px; background: rgba(255, 248, 220, 0.15);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 15px 40px rgba(0,0,0,0.5);
            text-align: center; animation: fadeIn 1s ease;
        }
        h2 { color: #f5e6cc; margin-bottom: 25px; letter-spacing: 1px; }
        form { display: flex; flex-direction: column; }
        input {
            padding: 12px; margin: 8px 0; border-radius: 10px; border: none;
            background: rgba(255,255,255,0.2); color: white; outline: none; transition: 0.3s;
        }
        input:focus { background: rgba(255,255,255,0.3); transform: scale(1.03); }
        button {
            margin-top: 20px; padding: 12px; border-radius: 10px; border: none;
            background: linear-gradient(45deg, #8b6b4a, #c2a67d); color: white;
            font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        button:hover { transform: scale(1.05); box-shadow: 0 0 15px rgba(194,166,125,0.7); }
        a { color: #f5e6cc; text-decoration: none; font-weight: bold; }
        p { margin-top: 12px; color: #f5e6cc; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <?php if(isset($error)): ?>
            <p style="color:#ffb3b3; font-size: 0.9rem; margin-top: 15px;"><?= $error ?></p>
        <?php endif; ?>
        <p>No account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>