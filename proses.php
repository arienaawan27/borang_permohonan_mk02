<?php
session_start();

$nama = trim($_POST['nama']);
$telefon = trim($_POST['telefon']);
$email = trim($_POST['email']);
$jawatan = trim($_POST['jawatan']);
$kelayakan = trim($_POST['kelayakan']);

$error = [];

if(empty($nama)){
    $error['nama'] = "*Sila masukkan nama.";
}

if(empty($telefon)){
    $error['telefon'] = "*Sila masukkan nombor telefon.";
}

if(empty($email)){
    $error['email'] = "*Sila masukkan email.";
}

if(empty($jawatan)){
    $error['jawatan'] = "*Sila masukkan jawatan.";
}

if(empty($kelayakan)){
    $error['kelayakan'] = "*Sila pilih kelayakan akademik.";
}

if(!empty($error)){

    $_SESSION['error'] = $error;

    header("Location:index.php");
    exit();
}

$data = [
    'nama' => $nama,
    'telefon' => $telefon,
    'email' => $email,
    'jawatan' => $jawatan,
    'kelayakan' => $kelayakan
];

$_SESSION['permohonan'] = $data;

setcookie("nama", $nama, time()+60, "/");
setcookie("telefon", $telefon, time()+60, "/");
setcookie("email", $email, time()+60, "/");
setcookie("jawatan", $jawatan, time()+60, "/");
setcookie("kelayakan", $kelayakan, time()+60, "/");

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "borang_kerja"
);

if (!$conn->connect_error) {

    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (nama, telefon, email, jawatan, kelayakan)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $nama,
        $telefon,
        $email,
        $jawatan,
        $kelayakan
    );

    $stmt->execute();

    $stmt->close();
    $conn->close();
}

header("Location:index.php");
exit();
?>