<?php
session_start();

$nama = trim($_POST['nama'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$email = trim($_POST['email'] ?? '');
$jawatan = trim($_POST['jawatan'] ?? '');
$kelayakan = trim($_POST['kelayakan'] ?? '');

$error = [];

if (empty($nama)) {
    $error['nama'] = "*Sila masukkan nama.";
}

if (empty($telefon)) {
    $error['telefon'] = "*Sila masukkan nombor telefon.";
}

if (empty($email)) {
    $error['email'] = "*Sila masukkan email.";
}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error['email'] = "*Format email tidak sah.";
}

if (empty($jawatan)) {
    $error['jawatan'] = "*Sila masukkan jawatan.";
}

if (empty($kelayakan)) {
    $error['kelayakan'] = "*Sila pilih kelayakan akademik.";
}

if (!empty($error)) {

    $_SESSION['error'] = $error;

    $_SESSION['old_input'] = [
        'nama' => $nama,
        'telefon' => $telefon,
        'email' => $email,
        'jawatan' => $jawatan,
        'kelayakan' => $kelayakan
    ];

    header("Location: index.php");
    exit();
}

$data = [
    'nama' => $nama,
    'telefon' => $telefon,
    'email' => $email,
    'jawatan' => $jawatan,
    'kelayakan' => $kelayakan
];

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "borang_kerja"
);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$check = $conn->prepare(
    "SELECT id FROM permohonan WHERE id = 1"
);

$check->execute();

$result = $check->get_result();

$rekod_wujud = $result->num_rows > 0;

$check->close();

if ($rekod_wujud) {

    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama = ?,
             telefon = ?,
             email = ?,
             jawatan = ?,
             kelayakan = ?
         WHERE id = 1"
    );

    $stmt->bind_param(
        "sssss",
        $nama,
        $telefon,
        $email,
        $jawatan,
        $kelayakan
    );

    $mesej = "Permohonan berjaya dikemas kini.";

}

else {

    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, telefon, email, jawatan, kelayakan)
        VALUES (1, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $nama,
        $telefon,
        $email,
        $jawatan,
        $kelayakan
    );

    $mesej = "Permohonan berjaya dihantar.";
}

if (!$stmt->execute()) {
    die("Ralat menyimpan permohonan.");
}

$stmt->close();
$conn->close();

$_SESSION['permohonan'] = $data;

$expiration = time() + (5 * 60);

setcookie("nama", $nama, $expiration, "/");
setcookie("telefon", $telefon, $expiration, "/");
setcookie("email", $email, $expiration, "/");
setcookie("jawatan", $jawatan, $expiration, "/");
setcookie("kelayakan", $kelayakan, $expiration, "/");

$_SESSION['success'] = $mesej;

header("Location: index.php?jenis=session");
exit();
?>