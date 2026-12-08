<?php
require_once __DIR__ . '/../../database/connection.php';

// Proses hapus data jika tombol hapus ditekan
if (isset($_POST['hapus']) && isset($_POST['id'])) {
  $id = (int) $_POST['id'];
  mysqli_query($conn, "DELETE FROM contact_section WHERE id = $id");
  echo "<script>alert('Data berhasil dihapus!'); window.location='index.php?page=contact';</script>";
  exit;
}
?>

<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Data</p>
        <h1 class="h3 mb-1">Contact</h1>
        <p class="text-muted mb-0">Kelola informasi kontak dan lihat pesan yang masuk dari pengunjung.</p>
      </div>
    </div>

  </div>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i><span>Advanced Table</span></h2>
        <p class="text-muted mb-0">Searchable responsive table for orders and customer data.</p>
      </div>
      <input class="form-control form-control-sm table-search" type="search" placeholder="Search orders" data-table-search="ordersTable" aria-label="Search orders">
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pengirim</th>
            <th>Email</th>
            <th>Subjek</th>
            <th>Pesan</th>

          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $data = mysqli_query($conn, "SELECT * FROM contact_section ORDER BY id DESC");
          while ($row = mysqli_fetch_assoc($data)) {
          ?>
            <tr>
              <td><?= $i++; ?></td>
              <td><?= htmlspecialchars($row['nama_pengirim']) ?></td>
              <td><?= htmlspecialchars($row['email_pengirim']) ?></td>
              <td><?= htmlspecialchars($row['subjek']) ?></td>
              <td><?= htmlspecialchars($row['pesan']) ?></td>
              <td class="d-flex justify-content-center">
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </section>
</div>