<?php
include 'database/connection.php';

require_once 'function/AboutFunction.php';

if (isset($_POST['hapus'])) {
  $id = $_POST['id'];
  if (delete($id) > 0) {
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href = 'index.php?page=about';
            </script>";
  } else {
    echo "<script>alert('Data gagal ditambahkan!');</script>";
  }
}

?>
<style>
  th,
  td {
    text-align: center;
  }
</style>
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Data</p>
        <h1 class="h3 mb-1">About</h1>
        <p class="text-muted mb-0">Berisi data untuk halaman about personal profile</p>
      </div>
    </div>
    <a class="btn btn-primary btn-md" href="index.php?page=about-tambah">Tambah Data</a>
  </div>

  <section class="panel mt-4">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i><span>Advanced Table</span></h2>
        <p class="text-muted mb-0">Searchable responsive table for about data.</p>
      </div>
      <input class="form-control form-control-sm table-search" type="search" placeholder="Search..." data-table-search="ordersTable" aria-label="Search">
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
        <thead>
          <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $data = mysqli_query($conn, "SELECT * FROM about_section");
          while ($row = mysqli_fetch_assoc($data)) {
          ?>
            <tr>
              <td><?= $i++; ?></td>
              <td><?= ($row['judul']); ?></td>
              <td><?= ($row['deskripsi']); ?></td>
              <td><?= ($row['gambar']); ?></td>
              <td class="d-flex justify-content-center">
                <a href="index.php?page=about-update&id=<?= $row['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                <form action="" method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button type="submit" name="hapus" class="btn btn-danger btn-sm ms-2"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </section>
</div>