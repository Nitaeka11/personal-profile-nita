<?php
include 'database/connection.php';

// Proses Tambah Data About
function tambah($about)
{
    global $conn;
    // Kirim data judul ke dalam kolom judul
    $judul = htmlspecialchars($about['judul']);
    $deskripsi = htmlspecialchars($about['deskripsi']);
    $gambar = htmlspecialchars($about['gambar']);

    // Kirim file gambar lewat function uploadGambar
    $gambar = uploadGambar();
    if (!$gambar) {
        return false;
    }

    // Kirim semua data ke dalam tabel dan kolom (gunakan backtick pada hero-section)
    $query = "INSERT INTO `about_section` (judul, deskripsi, gambar)
    VALUES ('$judul', '$deskripsi', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // Cek apakah gambar sudah dipilih
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    // Buat nama file acak agar tidak bentrok
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Pindahkan file ke folder 'img/' (pastikan folder ini sudah dibuat)
    move_uploaded_file($tmpName, 'asset/img/' . $namaFileBaru);

    return $namaFileBaru;
}

function update($hero)
{
    global $conn;
    // lirim id nya ke proes update data
    $id = $hero['id'];
    $judul = htmlspecialchars($hero['judul']);
    $deskripsi = htmlspecialchars($hero['deskripsi']);
    $gambarLama = htmlspecialchars($hero['gambarLama']);

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        // kalau gambarnya gak ada,maka tampilan gagal
        if (!$gambar) {
            return false;
        }

        // Hapus file fisik gambar lama di folder asset/img/
        $pathGambarLama = __DIR__ . '/../../asset/img/' . $gambarLama;
        if (file_exists($pathGambarLama) && is_file($pathGambarLama)) {
            unlink($pathGambarLama);
        }
    }
    // jALANKAN QUERY UPPDATE DATA KE MYSQL/PHPMYADMIN
    $query = "UPDATE about_section SET
                judul = '$judul',
                deskripsi = '$deskripsi',
                gambar = '$gambar'
                
                WHERE id = '$id'";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function delete($id)
{
    global $conn;
    $idHapus = htmlspecialchars($id);

    // ambil data gambar dari database
    $result = mysqli_query($conn, "SELECT * FROM about_section WHERE id ='id'");
    $hero = mysqli_fetch_assoc($result);

    if ($hero) {
        $pathGambar = __DIR__ . '/asset/img' . $hero['gambar'];
        if (!empty($hero['gambar']) && file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }
    mysqli_query($conn, "DELETE FROM about_section WHERE id ='$id'");

    return mysqli_affected_rows($conn);
}
