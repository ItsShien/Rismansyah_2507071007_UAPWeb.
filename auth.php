<?php
require_once 'helpers.php';
require_once 'koneksi.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akun = trim(isset($_POST['akun']) ? $_POST['akun'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($akun === '' || $password === '') {
        $pesan = 'Nama/email dan password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $pesan = 'Password harus terdiri dari minimal 6 karakter.';
    } else {
        $stmt = $koneksi->prepare('SELECT id, nama, email, password FROM users WHERE nama = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $akun, $akun);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
            ];
            header('Location: dashboard.php');
            exit;
        }

        $pesan = 'Nama/email atau password tidak sesuai.';
    }
}

$judulHalaman = 'Login Asisten';
require 'header.php';
?>
<main class="auth-layout">
    <section class="auth-intro">
        <p class="eyebrow">Portal Asisten Laboratorium</p>
        <h1>Kelola peminjaman alat dengan tertib.</h1>
        <p>Login untuk mencatat, mencari, dan memperbarui inventaris praktikum Laboratorium Komputer.</p>
        <a class="text-link" href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">Kunjungi Universitas Lampung</a>
    </section>

    <section class="auth-forms" aria-label="Login asisten">
        <?php if (isset($_GET['registered'])): ?>
            <p class="notice success" role="status">Akun berhasil dibuat. Silakan login.</p>
        <?php endif; ?>
        <?php if ($pesan !== ''): ?>
            <p class="notice error" role="alert"><?= h($pesan); ?></p>
        <?php endif; ?>
        <form class="card form-card" method="POST" action="auth.php">
            <fieldset>
                <legend>Login Asisten</legend>
                <label for="akun">Nama atau email</label>
                <input type="text" id="akun" name="akun" autocomplete="username" required>

                <label for="login-password">Password</label>
                <input type="password" id="login-password" name="password" autocomplete="current-password" required>
                <button class="button" type="submit">Masuk</button>
            </fieldset>
        </form>
        <p class="auth-switch">Belum punya akun? <a href="register.php">Buat akun baru</a></p>
    </section>
</main>
<?php require 'footer.php'; ?>
