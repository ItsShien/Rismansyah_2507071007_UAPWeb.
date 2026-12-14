<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function wajibLogin()
{
    if (empty($_SESSION['user'])) {
        header('Location: auth.php');
        exit;
    }
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function tautanAktif($halaman)
{
    return basename($_SERVER['PHP_SELF']) === $halaman ? ' class="active"' : '';
}

function tanggalValid($tanggal)
{
    $tanggalObjek = DateTime::createFromFormat('!Y-m-d', $tanggal);
    return $tanggalObjek && $tanggalObjek->format('Y-m-d') === $tanggal;
}

function jamValid($jam)
{
    return (bool) preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $jam);
}
