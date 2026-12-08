<?php
include 'visitor/database/connection.php';

// Proses Tambah Data Hero
function tambah($contact)
{
    global $conn;
    // Kirim data nama lengkap ke dalam kolom nama lengkap
    $nama_pengirim = htmlspecialchars($contact['nama_pengirim']);
    $email_pengirim = htmlspecialchars($contact['email_pengirim']);
    $subjek = htmlspecialchars($contact['subjek']);
    $pesan = htmlspecialchars($contact['pesan']);

    // Kirim semua data ke dalam tabel dan kolom (gunakan backtick pada contact-section)
    $query = "INSERT INTO `contact_section` (nama_pengirim, email_pengirim, subjek, pesan)
    VALUES ('$nama_pengirim', '$email_pengirim', '$subjek', '$pesan')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}
