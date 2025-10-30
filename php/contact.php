<?php
include 'koneksi.php';
$subject = $_POST['subject'];
$message = $_POST['message'];

$query = "INSERT INTO contact (subject, message) VALUES ('$subject', '$message')";

if (mysqli_query($koneksi, $query)) {
    echo "Pesan berhasil dikirim!";
} else {
    echo "Gagal mengirim pesan: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
