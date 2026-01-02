<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = htmlspecialchars(trim($_POST['nama'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $nohp = htmlspecialchars(trim($_POST['nohp'] ?? ''));
    $massage = htmlspecialchars(trim($_POST['pesan'] ?? ''));

    if ($name === '') {
        die("❌ Nama tidak boleh kosong");
    }

    if (strpos($email, '@') === false) {
        die("❌ Email harus menggunakan @");
    }

    if (!preg_match('/^[0-9]+$/', $nohp)) {
        die("❌ Nomor HP harus berupa angka");
    }

    echo "<h2>Terima kasih $name</h2>";
    echo "<p>Email: $email</p>";
    echo "<p>No HP: $nohp</p>";
    echo "<p>Pesan kamu: $massage</p>";
    echo "<br><a href='index.php'>Kembali</a>";

} else {
    echo "Metode Request tidak valid";
}
?>
