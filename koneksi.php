<?php
const NAMA_LAB = 'Laboratorium Komputer Jurusan Ilmu Komputer';
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'db_uap_simlab';

$namaLabGlobal = NAMA_LAB;
$kategoriAlat = [
    'Komputer',
    'Jaringan',
    'Multimedia',
    'Elektronika',
    'Audio',
    'Lainnya',
];

function namaLaboratorium()
{
    global $namaLabGlobal;
    return $namaLabGlobal;
}

function nomorUrut()
{
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$koneksi->set_charset('utf8mb4');
