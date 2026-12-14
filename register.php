<?php
require_once 'helpers.php';
require_once 'koneksi.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$pesan = '';
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim(isset($_POST['nama']) ? $_POST['nama'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($nama === '' || $email === '' || $password === '') {
        $pesan = 'Semua kolom wajib diisi.';
    } elseif (strlen($password) < 6) {
        $pesan = 'Password harus terdiri dari minimal 6 karakter.';
    } elseif (strlen($nama) > 50 || strlen($email) > 100) {
        $pesan = 'Nama maksimal 50 karakter dan email maksimal 100 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
    } else {
        $cek = $koneksi->prepare('SELECT id FROM users WHERE nama = ? LIMIT 1');
        $cek->bind_param('s', $nama);
        $cek->execute();
        $sudahAda = $cek->get_result()->fetch_assoc();

        if ($sudahAda) {
            $pesan = 'Nama tersebut sudah digunakan. Silakan pilih nama lain.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $simpan = $koneksi->prepare('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
            $simpan->bind_param('sss', $nama, $email, $hash);
            $simpan->execute();
            header('Location: auth.php?registered=1');
            exit;
        }
    }
}

$judulHalaman = 'Buat Akun Asisten';
require 'header.php';
?>
<main class="auth-layout">
    <section class="auth-intro">
        <p class="eyebrow">Akun Asisten Laboratorium</p>
        <h1>Buat akun SIM-LAB.</h1>
        <p>Daftarkan akun asisten untuk mulai mengelola inventaris dan data peminjaman laboratorium.</p>
        <a class="text-link" href="auth.php">Sudah punya akun? Login</a>
    </section>

    <section class="auth-forms" aria-label="Registrasi asisten">
        <?php if ($pesan !== ''): ?>
            <p class="notice error" role="alert"><?= h($pesan); ?></p>
        <?php endif; ?>
        <form class="card form-card" method="POST" action="register.php">
            <fieldset>
                <legend>Registrasi Asisten</legend>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" maxlength="50" value="<?= h($nama); ?>" autocomplete="name" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" value="<?= h($email); ?>" autocomplete="email" required>

                <label for="register-password">Password (minimal 6 karakter)</label>
                <input type="password" id="register-password" name="password" minlength="6" autocomplete="new-password" required>
                <button class="button button-secondary" type="submit">Buat Akun</button>
            </fieldset>
            <p class="auth-switch">Sudah terdaftar? <a href="auth.php">Login di sini</a></p>
        </form>
    </section>
</main>
<?php require 'footer.php'; ?>
