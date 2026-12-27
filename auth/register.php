<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (is_logged_in()) redirect('pages/dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['nomor_telepon'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirmation'] ?? '';
    try {
        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Nama dan email yang valid wajib diisi.');
        if (strlen($password) < 8) throw new RuntimeException('Password minimal 8 karakter.');
        if ($password !== $confirm) throw new RuntimeException('Konfirmasi password tidak sama.');
        $check = stmt_execute(db(), 'SELECT id FROM users WHERE email=? LIMIT 1', 's', [$email]);
        $exists = $check->get_result()->fetch_assoc(); $check->close();
        if ($exists) throw new RuntimeException('Email sudah terdaftar. Silakan login atau gunakan email lain.');
        $hash = password_hash($password, PASSWORD_DEFAULT);
        stmt_execute(db(), 'INSERT INTO users(nama,nomor_telepon,email,password) VALUES(?,?,?,?)', 'ssss', [$nama,$telepon,$email,$hash]);
        $id = (int)db()->insert_id;
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id; $_SESSION['nama'] = $nama; $_SESSION['email'] = $email;
        unset($_SESSION['csrf_token']);
        set_flash('success', 'Pendaftaran berhasil! Akun langsung aktif dan kamu sudah masuk.');
        redirect('pages/dashboard.php');
    } catch (mysqli_sql_exception $e) { $error = 'Email sudah digunakan atau pendaftaran gagal.'; }
      catch (Throwable $e) { $error = $e->getMessage(); }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Daftar | <?= e(APP_NAME) ?></title><link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>"></head>
<body class="login-page"><div class="login-card"><div class="login-brand"><div class="brand-mark">I</div><h1>Buat akun InventarisKu</h1><p>Daftar dan mulai kelola inventaris sekarang juga.</p></div>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" autocomplete="off"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label>Nama lengkap *</label><input name="nama" maxlength="100" required value="<?= e($_POST['nama'] ?? '') ?>"></div>
<div class="field"><label>Nomor telepon</label><input name="nomor_telepon" maxlength="30" value="<?= e($_POST['nomor_telepon'] ?? '') ?>" placeholder="Opsional"></div>
<div class="field"><label>Alamat email *</label><input type="email" name="email" maxlength="150" required value="<?= e($_POST['email'] ?? '') ?>"></div>
<div class="field"><label>Password *</label><input type="password" name="password" minlength="8" required autocomplete="new-password"><small>Minimal 8 karakter.</small></div>
<div class="field"><label>Konfirmasi password *</label><input type="password" name="password_confirmation" minlength="8" required autocomplete="new-password"></div>
<button class="btn" type="submit">Daftar & Masuk →</button></form>
<p class="login-foot">Sudah punya akun? <a href="login.php">Login di sini</a></p></div></body></html>
