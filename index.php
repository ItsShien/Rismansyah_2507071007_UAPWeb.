<?php
require_once 'helpers.php';
wajibLogin();
require_once 'koneksi.php';

$cari = trim(isset($_GET['cari']) ? $_GET['cari'] : '');
$kategori = trim(isset($_GET['kategori']) ? $_GET['kategori'] : '');
$kondisi = trim(isset($_GET['kondisi']) ? $_GET['kondisi'] : '');
$sql = 'SELECT * FROM peminjaman WHERE 1 = 1';
$params = [];
$types = '';

if ($cari !== '') {
    $sql .= ' AND (kode_alat LIKE ? OR nama_alat LIKE ? OR perlengkapan LIKE ?)';
    $kataKunci = '%' . $cari . '%';
    $params[] = $kataKunci;
    $params[] = $kataKunci;
    $params[] = $kataKunci;
    $types .= 'sss';
}
if ($kategori !== '') {
    $sql .= ' AND kategori = ?';
    $params[] = $kategori;
    $types .= 's';
}
if ($kondisi !== '') {
    $sql .= ' AND kondisi = ?';
    $params[] = $kondisi;
    $types .= 's';
}
$sql .= ' ORDER BY tanggal_pinjam DESC, jam_pinjam DESC, id DESC';
$stmt = $koneksi->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$hasil = $stmt->get_result();

$judulHalaman = 'Data Peminjaman';
require 'header.php';
?>
<main class="page-wrap">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Inventaris Laboratorium</p>
            <h1>Data Peminjaman</h1>
            <p>Telusuri catatan alat yang dipinjam dan kondisi pengembaliannya.</p>
        </div>
        <a class="button" href="tambah.php">+ Tambah Data</a>
    </section>

    <section class="card search-card" aria-label="Pencarian dan filter">
        <form class="search-form" method="GET" action="index.php">
            <label class="sr-only" for="cari">Cari kode, nama alat, atau perlengkapan</label>
            <input type="search" id="cari" name="cari" placeholder="Cari kode, nama alat, perlengkapan..." value="<?= h($cari); ?>">
            <label class="sr-only" for="kategori-filter">Filter kategori</label>
            <select id="kategori-filter" name="kategori">
                <option value="">Semua kategori</option>
                <?php foreach ($kategoriAlat as $opsiKategori): ?>
                    <option value="<?= h($opsiKategori); ?>"<?= $kategori === $opsiKategori ? ' selected' : ''; ?>><?= h($opsiKategori); ?></option>
                <?php endforeach; ?>
            </select>
            <label class="sr-only" for="kondisi-filter">Filter kondisi</label>
            <select id="kondisi-filter" name="kondisi">
                <option value="">Semua kondisi</option>
                <option value="Baik"<?= $kondisi === 'Baik' ? ' selected' : ''; ?>>Baik</option>
                <option value="Perlu Kalibrasi"<?= $kondisi === 'Perlu Kalibrasi' ? ' selected' : ''; ?>>Perlu Kalibrasi</option>
            </select>
            <button class="button" type="submit">Cari</button>
            <a class="button button-light" href="index.php">Reset</a>
        </form>
    </section>

    <section class="card data-card">
        <?php if (isset($_GET['status'])): ?>
            <?php
            $pesanStatus = [
                'tambah' => 'Data peminjaman berhasil ditambahkan.',
                'edit' => 'Data peminjaman berhasil diperbarui.',
                'hapus' => 'Data peminjaman berhasil dihapus.',
            ];
            ?>
            <?php if (isset($pesanStatus[$_GET['status']])): ?>
                <p class="notice success" role="status"><?= h($pesanStatus[$_GET['status']]); ?></p>
            <?php endif; ?>
        <?php endif; ?>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th><th>Kode Alat</th><th>Nama Alat</th><th>Kategori</th>
                        <th>Jumlah</th><th>Kondisi</th><th>Perlengkapan</th>
                        <th>Tanggal &amp; Jam</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($hasil->num_rows === 0): ?>
                    <tr><td class="empty-state" colspan="9">Belum ada data yang cocok dengan pencarian.</td></tr>
                <?php else: ?>
                    <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
                        <tr>
                            <td><?= nomorUrut(); ?></td>
                            <td><?= h($baris['kode_alat']); ?></td>
                            <td><?= h($baris['nama_alat']); ?></td>
                            <td><?= h($baris['kategori']); ?></td>
                            <td><?= (int) $baris['jumlah']; ?></td>
                            <td><span class="condition condition-<?= $baris['kondisi'] === 'Baik' ? 'good' : 'check'; ?>"><?= h($baris['kondisi']); ?></span></td>
                            <td><?= h($baris['perlengkapan'] !== '' ? $baris['perlengkapan'] : '-'); ?></td>
                            <td><?= h($baris['tanggal_pinjam']); ?><br><span class="muted"><?= h(substr($baris['jam_pinjam'], 0, 5)); ?></span></td>
                            <td class="action-cell">
                                <a class="action-link" href="edit.php?id=<?= (int) $baris['id']; ?>">Edit</a>
                                <a class="action-link danger-link" href="hapus.php?id=<?= (int) $baris['id']; ?>">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="content-grid lower-content">
        <article id="tata-tertib" class="card rules-card">
            <h2>Tata Tertib Peminjaman</h2>
            <ol>
                <li>Catat peminjaman sebelum alat dibawa keluar dari laboratorium.</li>
                <li>Periksa kondisi dan kelengkapan alat bersama petugas.</li>
                <li>Gunakan alat sesuai kebutuhan praktikum dan petunjuk penggunaan.</li>
                <li>Kembalikan alat tepat waktu dalam kondisi dan kelengkapan semula.</li>
                <li>Laporkan kerusakan atau kehilangan kepada Kepala Laboratorium.</li>
            </ol>
            <p><a href="dashboard.php">Kembali ke dashboard</a></p>
        </article>
        <aside class="card info-card">
            <h2>Kategori Perangkat</h2>
            <ul class="category-list">
                <?php foreach ($kategoriAlat as $kategoriItem): ?>
                    <li><?= h($kategoriItem); ?></li>
                <?php endforeach; ?>
            </ul>
            <p>Info kampus: <a href="https://www.unila.ac.id" target="_blank" rel="noopener noreferrer">unila.ac.id</a></p>
        </aside>
    </section>
</main>
<?php require 'footer.php'; ?>
