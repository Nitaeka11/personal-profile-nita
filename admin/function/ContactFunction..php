<?php
require_once __DIR__ . '/database/connection.php';

function tambah($data)
{
    global $conn;

    $nama_pengirim  = mysqli_real_escape_string($conn, $data['nama_pengirim'] ?? '');
    $email_pengirim = mysqli_real_escape_string($conn, $data['email_pengirim'] ?? $data['email'] ?? '');
    $subjek         = mysqli_real_escape_string($conn, $data['subjek'] ?? '');
    $pesan          = mysqli_real_escape_string($conn, $data['pesan'] ?? '');

    $query = "INSERT INTO contact_section (nama_pengirim, email_pengirim, subjek, pesan)
              VALUES ('$nama_pengirim', '$email_pengirim', '$subjek', '$pesan')";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function update($data)
{
    global $conn;

    $id             = (int) ($data['id'] ?? 0);
    $nama_pengirim  = mysqli_real_escape_string($conn, $data['nama_pengirim'] ?? '');
    $email_pengirim = mysqli_real_escape_string($conn, $data['email_pengirim'] ?? $data['email'] ?? '');
    $subjek         = mysqli_real_escape_string($conn, $data['subjek'] ?? '');
    $pesan          = mysqli_real_escape_string($conn, $data['pesan'] ?? '');

    $query = "UPDATE contact_section SET
                nama_pengirim = '$nama_pengirim',
                email_pengirim = '$email_pengirim',
                subjek = '$subjek',
                pesan = '$pesan'
              WHERE id = $id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}
