<?php
session_start();

$error = $_SESSION['error'] ?? [];
unset($_SESSION['error']);

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

$jenis = $_GET['jenis'] ?? '';

$nama = '';
$telefon = '';
$email = '';
$jawatan = '';
$kelayakan = '';

if (isset($_SESSION['old_input'])) {

    $data = $_SESSION['old_input'];

    $nama = $data['nama'] ?? '';
    $telefon = $data['telefon'] ?? '';
    $email = $data['email'] ?? '';
    $jawatan = $data['jawatan'] ?? '';
    $kelayakan = $data['kelayakan'] ?? '';

    unset($_SESSION['old_input']);
}

elseif ($jenis == "session") {

    if (isset($_SESSION['permohonan'])) {

        $data = $_SESSION['permohonan'];

        $nama = $data['nama'];
        $telefon = $data['telefon'];
        $email = $data['email'];
        $jawatan = $data['jawatan'];
        $kelayakan = $data['kelayakan'];
    }
}

elseif ($jenis == "cookies") {

    $nama = $_COOKIE['nama'] ?? '';
    $telefon = $_COOKIE['telefon'] ?? '';
    $email = $_COOKIE['email'] ?? '';
    $jawatan = $_COOKIE['jawatan'] ?? '';
    $kelayakan = $_COOKIE['kelayakan'] ?? '';
}

// MYSQL
elseif ($jenis == "mysql") {

    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "borang_kerja"
    );

    if ($conn->connect_error) {
        die("Database connection failed.");
    }

    $stmt = $conn->prepare(
        "SELECT nama, telefon, email, jawatan, kelayakan
         FROM permohonan
         WHERE id = 1"
    );

    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        $nama = $row['nama'];
        $telefon = $row['telefon'];
        $email = $row['email'];
        $jawatan = $row['jawatan'];
        $kelayakan = $row['kelayakan'];
    }

    $stmt->close();
    $conn->close();
}

function papar($value) {

    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

require 'borang.view.php';
?>