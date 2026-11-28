<?php
session_start();
require_once 'db.php';

if(isset($_POST['register'])){
    $fname    = trim($_POST['firstname']);
    $lname    = trim($_POST['lastname']);
    $phone    = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if($password !== $confirm){
        $error = "Password tidak sama!";
    } else {
        // Cek username sudah ada
        $cek = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $cek->execute([$username]);
        if($cek->fetch()){
            $error = "Username sudah dipakai!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $nama = $fname . ' ' . $lname;
            $stmt = $pdo->prepare("INSERT INTO users (nama, firstname, lastname, no_hp, phone, username, password, role) VALUES (?,?,?,?,?,?,?,'user')");
            $stmt->execute([$nama, $fname, $lname, $phone, $phone, $username, $hash]);

            // Add ke tabel anggota juga
            $cekAnggota = $pdo->prepare("SELECT id FROM anggota WHERE username = ?");
            $cekAnggota->execute([$username]);
            if(!$cekAnggota->fetch()){
                $stmt2 = $pdo->prepare("INSERT INTO anggota (nama, no_hp, username, password) VALUES (?,?,?,?)");
                $stmt2->execute([$nama, $phone, $username, $hash]);
            }

            $success = "Registrasi berhasil! Silakan login.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>

/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(40px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes float {
    0%   { transform: translateY(0px) translateX(0px); }
    50%  { transform: translateY(-40px) translateX(25px); }
    100% { transform: translateY(0px) translateX(0px); }
}

body {
    font-family: 'Georgia', serif;
    background: linear-gradient(rgba(60,40,30,0.8), rgba(60,40,30,0.8)),
    url('https://images.unsplash.com/photo-1507842217343-583bb7270b66');
    background-size: cover;
    background-position: center;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

body::before {
    content: "";
    position: absolute;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(255,255,255,0.15), transparent 70%);
    top: -100px;
    left: -100px;
    animation: float 12s ease-in-out infinite;
}

body::after {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background-image: url("https://grainy-gradients.vercel.app/noise.svg");
    opacity: 0.08;
    pointer-events: none;
}

.container {
    position: relative;
    z-index: 1;
    width: 380px;
    padding: 40px;
    border-radius: 20px;
    background: rgba(255, 248, 220, 0.15);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 15px 40px rgba(0,0,0,0.5);
    text-align: center;
    animation: fadeIn 1s ease;
}

.container h2 {
    color: #f5e6cc;
    margin-bottom: 20px;
}

form {
    display: flex;
    flex-direction: column;
}

input {
    padding: 12px;
    margin: 6px 0;
    border-radius: 10px;
    border: none;
    background: rgba(255,255,255,0.2);
    color: white;
    outline: none;
    transition: 0.3s;
}

input::placeholder { color: rgba(255,255,255,0.7); }

input:focus {
    background: rgba(255,255,255,0.3);
    transform: scale(1.03);
}

button {
    margin-top: 15px;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(45deg, #8b6b4a, #c2a67d);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(194,166,125,0.7);
}

button:active { transform: scale(0.95); }

a { color: #f5e6cc; text-decoration: none; font-weight: bold; }
a:hover { text-decoration: underline; }
p { margin-top: 10px; color: #f5e6cc; }

</style>
</head>

<body>

<div class="container">
    <h2>Register</h2>

    <form method="POST">
        <input type="text"     name="firstname" placeholder="First Name"       required>
        <input type="text"     name="lastname"  placeholder="Last Name"        required>
        <input type="text"     name="phone"     placeholder="Phone Number"     required>
        <input type="text"     name="username"  placeholder="Username"         required>
        <input type="password" name="password"  placeholder="Password"         required>
        <input type="password" name="confirm"   placeholder="Confirm Password" required>
        <button name="register">Register</button>
    </form>

    <?php 
    if(isset($error))   echo "<p style='color:#ffb3b3'>$error</p>";
    if(isset($success)) echo "<p style='color:#b6ffb3'>$success</p>";
    ?>

    <p>Already have account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
