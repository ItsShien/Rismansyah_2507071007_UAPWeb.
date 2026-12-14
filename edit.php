<?php
require_once 'helpers.php';
wajibLogin();
require_once 'koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID peminjaman tidak valid.');
}

$ambil = $koneksi->prepare('SELECT * FROM peminjaman WHERE id = ?');
$ambil->bind_param('i', $id);
$ambil->execute();
$data = $ambil->get_result()->fetch_assoc();
if (!$data) {
    http_response_code(404);
    exit('Data peminjaman tidak ditemukan.');
}

$errors = [];
$daftarPerlengkapan = ['Kabel Power', 'Tas/Case', 'Manual Book'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim(isset($_POST['kode_alat']) ? $_POST['kode_alat'] : '');
    $namaAlat = trim(isset($_POST['nama_alat']) ? $_POST['nama_alat'] : '');
    $kategori = trim(isset($_POST['kategori']) ? $_POST['kategori'] : '');
    $jumlah = trim(isset($_POST['jumlah']) ? $_POST['jumlah'] : '');
    $kondisi = trim(isset($_POST['kondisi']) ? $_POST['kondisi'] : '');
    $tanggal = trim(isset($_POST['tanggal_pinjam']) ? $_POST['tanggal_pinjam'] : '');
    $jam = trim(isset($_POST['jam_pinjam']) ? $_POST['jam_pinjam'] : '');
    $pilihan = isset($_POST['perlengkapan']) && is_array($_POST['perlengkapan']) ? $_POST['perlengkapan'] : [];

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
    foreach ($pilihan as $item) {
        if (!in_array($item, $daftarPerlengkapan, true)) {
            $errors[] = 'Pilihan perlengkapan tidak valid.';
            break;
        }
    }

    if (!$errors) {
        $perlengkapan = implode(', ', $pilihan);
        $jumlahInt = (int) $jumlah;
        $stmt = $koneksi->prepare('UPDATE peminjaman SET kode_alat = ?, nama_alat = ?, kategori = ?, jumlah = ?, kondisi = ?, perlengkapan = ?, tanggal_pinjam = ?, jam_pinjam = ? WHERE id = ?');
        $stmt->bind_param('sssissssi', $kode, $namaAlat, $kategori, $jumlahInt, $kondisi, $perlengkapan, $tanggal, $jam, $id);
        $stmt->execute();
        header('Location: index.php?status=edit');
        exit;
    }

    $data['kode_alat'] = $kode;
    $data['nama_alat'] = $namaAlat;
    $data['kategori'] = $kategori;
    $data['jumlah'] = $jumlah;
    $data['kondisi'] = $kondisi;
    $data['tanggal_pinjam'] = $tanggal;
    $data['jam_pinjam'] = $jam;
    $data['perlengkapan'] = implode(', ', $pilihan);
} else {
    $pilihan = $data['perlengkapan'] === '' ? [] : explode(', ', $data['perlengkapan']);
}

$judulHalaman = 'Edit Peminjaman';
require 'header.php';
?>
<main class="page-wrap narrow-wrap">
    <section class="page-heading">
        <div><p class="eyebrow">Perbarui Catatan</p><h1>Edit Peminjaman</h1></div>
        <a class="button button-light" href="index.php">Kembali</a>
    </section>
    <?php if ($errors): ?>
        <div class="notice error" role="alert"><?php foreach ($errors as $error): ?><p><?= h($error); ?></p><?php endforeach; ?></div>
    <?php endif; ?>
    <form class="card form-card inventory-form" method="POST" action="edit.php?id=<?= (int) $id; ?>">
        <fieldset>
            <legend>Edit Detail Alat</legend>
            <label for="kode-alat">Kode alat</label>
            <input type="text" id="kode-alat" name="kode_alat" maxlength="20" list="kode-alat-saran" value="<?= h($data['kode_alat']); ?>" required>
            <datalist id="kode-alat-saran"><option value="LAB-PRJ-01"><option value="LAB-RTR-02"><option value="LAB-LAN-03"><option value="LAB-MTR-04"></datalist>

            <label for="nama-alat">Nama alat</label>
            <input type="text" id="nama-alat" name="nama_alat" maxlength="100" value="<?= h($data['nama_alat']); ?>" required>

            <label for="kategori">Kategori perangkat</label>
            <select id="kategori" name="kategori" required>
                <option value="">Pilih kategori</option>
                <?php foreach ($kategoriAlat as $opsiKategori): ?>
                    <option value="<?= h($opsiKategori); ?>"<?= $data['kategori'] === $opsiKategori ? ' selected' : ''; ?>><?= h($opsiKategori); ?></option>
                <?php endforeach; ?>
            </select>

            <label for="jumlah">Jumlah unit</label>
            <input type="number" id="jumlah" name="jumlah" min="1" value="<?= h($data['jumlah']); ?>" required>

            <span class="field-label">Kondisi alat</span>
            <div class="choice-row">
                <label class="choice"><input type="radio" name="kondisi" value="Baik"<?= $data['kondisi'] === 'Baik' ? ' checked' : ''; ?> required> Baik</label>
                <label class="choice"><input type="radio" name="kondisi" value="Perlu Kalibrasi"<?= $data['kondisi'] === 'Perlu Kalibrasi' ? ' checked' : ''; ?>> Perlu Kalibrasi</label>
            </div>

            <span class="field-label">Kelengkapan tambahan</span>
            <div class="choice-row choice-wrap">
                <?php foreach ($daftarPerlengkapan as $item): ?>
                    <label class="choice"><input type="checkbox" name="perlengkapan[]" value="<?= h($item); ?>"<?= in_array($item, $pilihan, true) ? ' checked' : ''; ?>> <?= h($item); ?></label>
                <?php endforeach; ?>
            </div>

            <label for="tanggal-pinjam">Tanggal pinjam</label>
            <input type="date" id="tanggal-pinjam" name="tanggal_pinjam" value="<?= h($data['tanggal_pinjam']); ?>" required>

            <label for="jam-pinjam">Jam pinjam</label>
            <input type="time" id="jam-pinjam" name="jam_pinjam" value="<?= h(substr($data['jam_pinjam'], 0, 5)); ?>" required>
            <input type="hidden" name="petugas" value="<?= h($_SESSION['user']['nama']); ?>">
        </fieldset>
        <div class="form-actions"><button class="button" type="submit">Simpan Perubahan</button><a class="button button-light" href="index.php">Batal</a></div>
    </form>
</main>
<?php require 'footer.php'; ?>
