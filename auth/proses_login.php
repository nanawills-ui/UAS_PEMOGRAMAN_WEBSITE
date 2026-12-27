<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('auth/login.php');
verify_csrf();
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = stmt_execute(db(), "SELECT id,nama,email,password FROM users WHERE email=? LIMIT 1", "s", [$email]);
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['email'] = $user['email'];
    unset($_SESSION['csrf_token']);
    redirect('pages/dashboard.php');
}
redirect('auth/login.php?error=1');
