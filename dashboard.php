<?php
require_once 'helpers.php';
wajibLogin();
require_once 'koneksi.php';

$jumlahData = (int) $koneksi->query('SELECT COUNT(*) AS total FROM peminjaman')->fetch_assoc()['total'];
$judulHalaman = 'Dashboard';
require 'header.php';
?>
<main class="page-wrap">
    <section class="welcome-panel">
        <div>
            <p class="eyebrow">Dashboard Asisten</p>
            <h1>Selamat datang, <?= h($_SESSION['user']['nama']); ?>.</h1>
            <p>Kelola peminjaman inventaris <?= h(namaLaboratorium()); ?>.</p>
        </div>
        <a class="button" href="tambah.php">Catat Peminjaman</a>
    </section>

    <section class="stats-grid" aria-label="Ringkasan data">
        <article class="card stat-card">
            <span class="status-badge">Terkini</span>
            <p class="stat-label">Total catatan peminjaman</p>
            <p class="stat-number"><?= $jumlahData; ?></p>
            <a href="index.php">Lihat seluruh data</a>
        </article>
        <article class="card stat-card">
            <span class="status-badge status-open">Aktif</span>
            <p class="stat-label">Asisten yang masuk</p>
            <p class="stat-number stat-name"><?= h($_SESSION['user']['nama']); ?></p>
        </article>
    </section>

    <section class="content-grid">
        <article class="card">
            <h2>Jadwal Piket Asisten</h2>
            <div class="table-scroll">
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th rowspan="2" scope="col">Hari</th>
                            <th colspan="2" scope="colgroup">Sesi Pagi</th>
                            <th rowspan="2" scope="col">Sesi Siang</th>
                            <th rowspan="2" scope="col">Penanggung Jawab</th>
                        </tr>
                        <tr>
                            <th scope="col">Jam mulai</th>
                            <th scope="col">Jam selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th rowspan="3" scope="rowgroup">Senin - Rabu</th>
                            <td>08:00</td><td>11:30 WIB</td><td>13:00 - 16:00 WIB</td>
                            <td rowspan="3">Asisten Divisi Jaringan</td>
                        </tr>
                        <tr><td>08:00</td><td>11:30 WIB</td><td>13:00 - 16:00 WIB</td></tr>
                        <tr><td>08:00</td><td>11:30 WIB</td><td>13:00 - 16:00 WIB</td></tr>
                        <tr>
                            <th rowspan="2" scope="rowgroup">Kamis - Jumat</th>
                            <td>08:00</td><td>11:00 WIB</td><td>13:30 - 16:00 WIB</td>
                            <td rowspan="2">Asisten Divisi Pemrograman</td>
                        </tr>
                        <tr><td>08:00</td><td>11:00 WIB</td><td>13:30 - 16:00 WIB</td></tr>
                        <tr class="table-note"><td colspan="5"><strong>Catatan:</strong> Peminjaman di luar jam operasional wajib izin Kepala Lab.</td></tr>
                    </tbody>
                </table>
            </div>
        </article>

        <aside class="card info-card">
            <h2>Informasi Laboratorium</h2>
            <p>Pastikan jumlah dan kondisi alat sesuai sebelum diserahkan kepada peminjam.</p>
            <p><a href="index.php#tata-tertib">Baca tata tertib peminjaman</a></p>
            <h3>Kategori Alat</h3>
            <ul class="category-list">
                <?php foreach ($kategoriAlat as $kategori): ?>
                    <li><?= h($kategori); ?></li>
                <?php endforeach; ?>
            </ul>
        </aside>
    </section>
</main>
<?php require 'footer.php'; ?>
