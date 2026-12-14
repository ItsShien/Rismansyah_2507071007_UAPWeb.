<?php
require_once 'helpers.php';
wajibLogin();
require_once 'koneksi.php';

$errors = [];
$kode = '';
$namaAlat = '';
$kategori = '';
$jumlah = '';
$kondisi = '';
$tanggal = '';
$jam = '';
$perlengkapanTerpilih = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim(isset($_POST['kode_alat']) ? $_POST['kode_alat'] : '');
    $namaAlat = trim(isset($_POST['nama_alat']) ? $_POST['nama_alat'] : '');
    $kategori = trim(isset($_POST['kategori']) ? $_POST['kategori'] : '');
    $jumlah = trim(isset($_POST['jumlah']) ? $_POST['jumlah'] : '');
    $kondisi = trim(isset($_POST['kondisi']) ? $_POST['kondisi'] : '');
    $tanggal = trim(isset($_POST['tanggal_pinjam']) ? $_POST['tanggal_pinjam'] : '');
    $jam = trim(isset($_POST['jam_pinjam']) ? $_POST['jam_pinjam'] : '');
    $perlengkapanTerpilih = isset($_POST['perlengkapan']) && is_array($_POST['perlengkapan']) ? $_POST['perlengkapan'] : [];

    if ($kode === '' || $namaAlat === '' || $kategori === '' || $jumlah === '' || $kondisi === '' || $tanggal === '' || $jam === '') {
        $errors[] = 'Lengkapi semua kolom wajib.';
    }
    if (!in_array($kategori, $kategoriAlat, true)) {
        $errors[] = 'Kategori yang dipilih tidak valid.';
    }
    if (!in_array($kondisi, ['Baik', 'Perlu Kalibrasi'], true)) {
        $errors[] = 'Pilih kondisi alat yang valid.';
    }
    if ($jumlah !== '' && (!ctype_digit($jumlah) || (int) $jumlah < 1)) {
        $errors[] = 'Jumlah harus berupa angka minimal 1.';
    }
    if ($tanggal !== '' && !tanggalValid($tanggal)) {
        $errors[] = 'Tanggal pinjam tidak valid.';
    }
    if ($jam !== '' && !jamValid($jam)) {
        $errors[] = 'Jam pinjam tidak valid.';
    }
    $daftarPerlengkapan = ['Kabel Power', 'Tas/Case', 'Manual Book'];
    foreach ($perlengkapanTerpilih as $item) {
        if (!in_array($item, $daftarPerlengkapan, true)) {
            $errors[] = 'Pilihan perlengkapan tidak valid.';
            break;
        }
    }

    if (!$errors) {
        $perlengkapan = implode(', ', $perlengkapanTerpilih);
        $stmt = $koneksi->prepare('INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $jumlahInt = (int) $jumlah;
        $stmt->bind_param('sssissss', $kode, $namaAlat, $kategori, $jumlahInt, $kondisi, $perlengkapan, $tanggal, $jam);
        $stmt->execute();
        header('Location: index.php?status=tambah');
        exit;
    }
}

$judulHalaman = 'Tambah Peminjaman';
require 'header.php';
?>
<main class="page-wrap narrow-wrap">
    <section class="page-heading">
        <div><p class="eyebrow">Inventaris Laboratorium</p><h1>Tambah Peminjaman</h1></div>
    </section>
    <?php if ($errors): ?>
        <div class="notice error" role="alert"><?php foreach ($errors as $error): ?><p><?= h($error); ?></p><?php endforeach; ?></div>
    <?php endif; ?>
    <form class="card form-card inventory-form" method="POST" action="tambah.php">
        <fieldset>
            <legend>Detail Alat yang Dipinjam</legend>
            <label for="kode-alat">Kode alat</label>
            <input type="text" id="kode-alat" name="kode_alat" maxlength="20" list="kode-alat-saran" value="<?= h($kode); ?>" required>
            <datalist id="kode-alat-saran">
                <option value="LAB-PRJ-01"><option value="LAB-RTR-02"><option value="LAB-LAN-03"><option value="LAB-MTR-04">
            </datalist>

            <label for="nama-alat">Nama alat</label>
            <input type="text" id="nama-alat" name="nama_alat" maxlength="100" value="<?= h($namaAlat); ?>" required>

            <label for="kategori">Kategori perangkat</label>
            <select id="kategori" name="kategori" required>
                <option value="">Pilih kategori</option>
                <?php foreach ($kategoriAlat as $opsiKategori): ?>
                    <option value="<?= h($opsiKategori); ?>"<?= $kategori === $opsiKategori ? ' selected' : ''; ?>><?= h($opsiKategori); ?></option>
                <?php endforeach; ?>
            </select>

            <label for="jumlah">Jumlah unit</label>
            <input type="number" id="jumlah" name="jumlah" min="1" value="<?= h($jumlah); ?>" required>

            <span class="field-label">Kondisi alat</span>
            <div class="choice-row">
                <label class="choice"><input type="radio" name="kondisi" value="Baik"<?= $kondisi === 'Baik' ? ' checked' : ''; ?> required> Baik</label>
                <label class="choice"><input type="radio" name="kondisi" value="Perlu Kalibrasi"<?= $kondisi === 'Perlu Kalibrasi' ? ' checked' : ''; ?>> Perlu Kalibrasi</label>
            </div>

            <span class="field-label">Kelengkapan tambahan</span>
            <div class="choice-row choice-wrap">
                <?php foreach (['Kabel Power', 'Tas/Case', 'Manual Book'] as $item): ?>
                    <label class="choice"><input type="checkbox" name="perlengkapan[]" value="<?= h($item); ?>"<?= in_array($item, $perlengkapanTerpilih, true) ? ' checked' : ''; ?>> <?= h($item); ?></label>
                <?php endforeach; ?>
            </div>

            <label for="tanggal-pinjam">Tanggal pinjam</label>
            <input type="date" id="tanggal-pinjam" name="tanggal_pinjam" value="<?= h($tanggal); ?>" required>

            <label for="jam-pinjam">Jam pinjam</label>
            <input type="time" id="jam-pinjam" name="jam_pinjam" value="<?= h($jam); ?>" required>
            <input type="hidden" name="petugas" value="<?= h($_SESSION['user']['nama']); ?>">
        </fieldset>
        <div class="form-actions"><button class="button" type="submit">Simpan Peminjaman</button><a class="button button-light" href="index.php">Batal</a></div>
    </form>
</main>
<?php require 'footer.php'; ?>
