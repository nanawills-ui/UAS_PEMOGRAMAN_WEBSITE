<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
$conn = db();
$currentId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'update_profile') {
            $nama = trim($_POST['nama'] ?? '');
            $telepon = trim($_POST['nomor_telepon'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';

            $stmt = stmt_execute($conn, "SELECT password FROM users WHERE id=?", "i", [$currentId]);
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$row || !password_verify($currentPassword, $row['password'])) {
                throw new RuntimeException('Password saat ini tidak sesuai.');
            }
            if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('Nama wajib diisi dan format email harus valid.');
            }
            if ($newPassword !== '' && strlen($newPassword) < 8) {
                throw new RuntimeException('Password baru minimal 8 karakter.');
            }
            $check = stmt_execute($conn, "SELECT id FROM users WHERE email=? AND id<>? LIMIT 1", "si", [$email, $currentId]);
            $duplicate = $check->get_result()->fetch_assoc();
            $check->close();
            if ($duplicate) throw new RuntimeException('Email sudah digunakan akun lain.');

            if ($newPassword !== '') {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                stmt_execute($conn, "UPDATE users SET nama=?,nomor_telepon=?,email=?,password=? WHERE id=?", "ssssi", [$nama,$telepon,$email,$hash,$currentId]);
            } else {
                stmt_execute($conn, "UPDATE users SET nama=?,nomor_telepon=?,email=? WHERE id=?", "sssi", [$nama,$telepon,$email,$currentId]);
            }
            $_SESSION['nama'] = $nama;
            $_SESSION['email'] = $email;
            set_flash('success', 'Profil berhasil diperbarui.');
            redirect('pages/profil.php');
        }

        if ($action === 'create_account') {
            $nama = trim($_POST['nama_akun'] ?? '');
            $telepon = trim($_POST['telepon_akun'] ?? '');
            $email = strtolower(trim($_POST['email_akun'] ?? ''));
            $password = $_POST['password_akun'] ?? '';
            if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
                throw new RuntimeException('Lengkapi nama, email valid, dan password minimal 8 karakter.');
            }
            $check = stmt_execute($conn, "SELECT id FROM users WHERE email=? LIMIT 1", "s", [$email]);
            $duplicate = $check->get_result()->fetch_assoc();
            $check->close();
            if ($duplicate) throw new RuntimeException('Email tersebut sudah terdaftar. Gunakan email lain.');
            $hash = password_hash($password, PASSWORD_DEFAULT);
            stmt_execute($conn, "INSERT INTO users(nama,nomor_telepon,email,password) VALUES(?,?,?,?)", "ssss", [$nama,$telepon,$email,$hash]);
            set_flash('success', 'Akun baru berhasil dibuat. Gunakan fitur Ganti Akun untuk masuk ke akun tersebut.');
            redirect('pages/profil.php');
        }

        if ($action === 'switch_account') {
            $targetId = (int)($_POST['target_id'] ?? 0);
            $password = $_POST['switch_password'] ?? '';
            $stmt = stmt_execute($conn, "SELECT id,nama,email,password FROM users WHERE id=? LIMIT 1", "i", [$targetId]);
            $target = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$target || !password_verify($password, $target['password'])) {
                throw new RuntimeException('Akun tidak ditemukan atau password salah.');
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$target['id'];
            $_SESSION['nama'] = $target['nama'];
            $_SESSION['email'] = $target['email'];
            set_flash('success', 'Berhasil berpindah ke akun ' . $target['nama'] . '.');
            redirect('pages/dashboard.php');
        }
        throw new RuntimeException('Aksi tidak dikenali.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Tidak dapat menyimpan data. Email mungkin sudah digunakan.');
    } catch (Throwable $e) {
        set_flash('danger', $e->getMessage());
    }
    redirect('pages/profil.php');
}

$stmt = stmt_execute($conn, "SELECT id,nama,nomor_telepon,email,created_at FROM users WHERE id=?", "i", [$currentId]);
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();
$accounts = $conn->query("SELECT id,nama,email,nomor_telepon,created_at FROM users ORDER BY nama ASC");
$page_title = 'Profil & Akun';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="profile-layout">
    <section class="panel">
        <div class="panel-head"><div><h3>Informasi Profil</h3><p>Perbarui identitas akun administrator yang sedang digunakan.</p></div><span class="badge badge-blue">Akun aktif</span></div>
        <form method="post" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="update_profile">
            <div class="field"><label>Nama lengkap *</label><input name="nama" maxlength="100" required value="<?= e($profile['nama']) ?>" placeholder="Nama administrator"></div>
            <div class="field"><label>Nomor telepon</label><input name="nomor_telepon" maxlength="30" value="<?= e($profile['nomor_telepon'] ?? '') ?>" placeholder="Contoh: 081234567890"></div>
            <div class="field"><label>Alamat email *</label><input type="email" name="email" maxlength="150" required value="<?= e($profile['email']) ?>"></div>
            <div class="field"><label>Password saat ini *</label><input type="password" name="current_password" required autocomplete="current-password" placeholder="Konfirmasi perubahan profil"><small>Wajib diisi untuk menyimpan perubahan profil.</small></div>
            <div class="field"><label>Password baru (opsional)</label><input type="password" name="new_password" minlength="8" autocomplete="new-password" placeholder="Kosongkan jika tidak ingin mengganti"><small>Minimal 8 karakter jika ingin mengganti password.</small></div>
            <button class="btn" type="submit">Simpan Perubahan Profil</button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head"><div><h3>Buat Akun Administrator</h3><p>Tambahkan pengguna lain yang dapat mengelola inventaris.</p></div></div>
        <form method="post" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create_account">
            <div class="field"><label>Nama lengkap *</label><input name="nama_akun" maxlength="100" required placeholder="Nama pengguna baru"></div>
            <div class="field"><label>Nomor telepon</label><input name="telepon_akun" maxlength="30" placeholder="Nomor telepon"></div>
            <div class="field"><label>Email *</label><input type="email" name="email_akun" maxlength="150" required placeholder="pengguna@email.com"></div>
            <div class="field"><label>Password awal *</label><input type="password" name="password_akun" minlength="8" required placeholder="Minimal 8 karakter"></div>
            <button class="btn btn-light" type="submit">＋ Buat Akun Baru</button>
        </form>
    </section>
</div>

<section class="panel">
    <div class="panel-head"><div><h3>Daftar Akun & Ganti Akun</h3><p>Data inventaris tetap sama saat kamu berpindah akun. Masukkan password akun tujuan untuk verifikasi.</p></div><span class="badge badge-blue"><?= (int)$accounts->num_rows ?> akun</span></div>
    <div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Nomor Telepon</th><th>Status</th><th>Ganti Akun</th></tr></thead><tbody>
    <?php if ($accounts && $accounts->num_rows): while ($account = $accounts->fetch_assoc()): ?>
        <tr>
            <td><div class="item-name"><?= e($account['nama']) ?></div></td>
            <td><?= e($account['email']) ?></td>
            <td><?= e($account['nomor_telepon'] ?: '-') ?></td>
            <td><?php if ((int)$account['id'] === $currentId): ?><span class="badge badge-green">Sedang digunakan</span><?php else: ?><span class="badge badge-blue">Tersedia</span><?php endif; ?></td>
            <td><?php if ((int)$account['id'] !== $currentId): ?>
                <form method="post" class="switch-form" onsubmit="return confirm('Beralih ke akun <?= e($account['nama']) ?>?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="switch_account"><input type="hidden" name="target_id" value="<?= (int)$account['id'] ?>">
                    <input type="password" name="switch_password" required placeholder="Password akun tujuan" aria-label="Password akun tujuan">
                    <button class="btn btn-sm" type="submit">Ganti</button>
                </form>
            <?php else: ?><span class="muted">Akun aktif</span><?php endif; ?></td>
        </tr>
    <?php endwhile; else: ?><tr><td colspan="5" class="empty">Belum ada akun lain.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
