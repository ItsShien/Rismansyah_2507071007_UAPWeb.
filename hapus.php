<?php
require_once 'helpers.php';
wajibLogin();
require_once 'koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID peminjaman tidak valid.');
}

$stmt = $koneksi->prepare('SELECT id, kode_alat, nama_alat FROM peminjaman WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) {
    http_response_code(404);
    exit('Data peminjaman tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hapus = $koneksi->prepare('DELETE FROM peminjaman WHERE id = ?');
    $hapus->bind_param('i', $id);
    $hapus->execute();
    header('Location: index.php?status=hapus');
    exit;
}

$judulHalaman = 'Konfirmasi Hapus';
require 'header.php';
?>
<main class="page-wrap narrow-wrap">
    <section class="card confirmation-card">
        <p class="eyebrow">Konfirmasi Tindakan</p>
        <h1>Hapus catatan peminjaman?</h1>
        <p>Anda akan menghapus <strong><?= h($data['kode_alat']); ?> &mdash; <?= h($data['nama_alat']); ?></strong>. Tindakan ini tidak dapat dibatalkan.</p>
        <form class="delete-form" method="POST" action="hapus.php?id=<?= (int) $id; ?>">
            <button class="button button-danger" type="submit">Ya, Hapus</button>
            <a class="button button-light" href="index.php">Batal</a>
        </form>
    </section>
</main>
<?php require 'footer.php'; ?>
