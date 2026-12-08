<?php
require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../function/PortfolioFunction.php';

if (isset($_POST['hapus'])) {
  $id = (int) ($_POST['id'] ?? 0);
  if (function_exists('delete') && delete($id) > 0) {
    echo "<script>
                alert('Data berhasil dihapus!');
                document.location.href = 'index.php?page=portfolio';
              </script>";
  } else {
    echo "<script>
                alert('Data gagal dihapus!');
                document.location.href = 'index.php?page=portfolio';
              </script>";
  }
}

$data = mysqli_query($conn, "SELECT * FROM portfolio_section ORDER BY id DESC");
?>

<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading mb-4">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Data</p>
        <h1 class="h3 mb-1">Portfolio</h1>
        <p class="text-muted mb-0">Kelola data portfolio section.</p>
      </div>
    </div>
    <a class="btn btn-primary btn-md" href="index.php?page=portfolio-tambah">
      <i class="bi bi-plus-lg"></i> Tambah Data
    </a>
  </div>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i><span>Data Portfolio</span></h2>
        <p class="text-muted mb-0">Daftar data yang tersimpan pada tabel portfolio_section.</p>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Gambar</th>
            <th>Deskripsi</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          while ($row = mysqli_fetch_assoc($data)) {
          ?>
            <tr>
              <td><?= $i++; ?></td>
              <td><?= htmlspecialchars($row['judul'] ?? ''); ?></td>
              <td><?= htmlspecialchars($row['gambar'] ?? ''); ?></td>
              <td><?= htmlspecialchars($row['deskripsi'] ?? ''); ?></td>
              <td class="text-end">
                <div class="d-inline-flex justify-content-end gap-2">
                  <a class="btn btn-warning btn-sm" href="index.php?page=portfolio-update&id=<?= (int) $row['id']; ?>">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form method="POST" action="" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?= (int) $row['id']; ?>">
                    <button type="submit" name="hapus" class="btn btn-danger btn-sm">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </section>
</div>