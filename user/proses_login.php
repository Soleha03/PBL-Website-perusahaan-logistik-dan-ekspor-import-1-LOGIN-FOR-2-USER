<?php
session_start();
require('admin/koneksi.php'); 

$username = trim($_POST['username']);
$password = $_POST['password'];

function verify_password_flexible($input, $stored) {
    if (password_verify($input, $stored)) return true; // bcrypt
    if (md5($input) === $stored) return true;          // md5
    if ($input === $stored) return true;               // plaintext
    return false;
}

// --- Cek admin ---
$q_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
if (mysqli_num_rows($q_admin) > 0) {
    $admin = mysqli_fetch_assoc($q_admin);
    if (verify_password_flexible($password, $admin['password'])) {
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role'] = "admin";
        header("Location: admin/index.php");
        exit;
    } else {
        echo "Password salah untuk Admin! <a href='login_utama.php'>Coba lagi</a>";
        exit;
    }
}

// --- Cek user ---
$q_user = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$username'");
if (mysqli_num_rows($q_user) > 0) {
    $user = mysqli_fetch_assoc($q_user);
    if (verify_password_flexible($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['nama'];
        $_SESSION['role'] = "user";
        header("Location: user/dashboard.php");
        exit;
    } else {
        echo "Password salah untuk User! <a href='login.php'>Coba lagi</a>";
        exit;
    }
}

echo "Login gagal! Akun tidak ditemukan. <a href='login_utama.php'>Coba lagi</a>";
?>
