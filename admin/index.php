<?php
session_start();

// proteksi halaman jika belum login akan otomatis ke halaman login
if (!isset($_SESSION['login'])) {
  header("location: pages/login/index.php");
  exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<?php include('partials/head.php') ?>

<body>
  <div class="admin-shell">
    <!-- sidebar start -->
    <?php include('components/sidebar.php') ?>
    <!-- sidebar end -->

    <div class="admin-main">
      <!-- header start -->
      <?php include('components/header.php') ?>
      <!-- header end -->

      <main class="dashboard-content">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
        //  fungsinya untuk mengubah halaman inti admin
        switch ($page) {
          //menamai halaman yg mau diarahkan
          // dashboard 
          case 'dashboard':
            // halaman yg dibuka
            include 'pages/dashboard.php';
            // menahan unlimited looping
            break;
          // about page
          case 'about':
            include 'pages/about/about.php';
            break;
          // about-tambah
          case 'about-tambah':
            include 'pages/about/tambah.php';
            break;
          // about update
          case 'about-update':
            include 'pages/about/update.php';
            break;
          // contact
          case 'contact':
            include 'pages/contact/contact.php';
            break;
          // hero page
          case 'hero':
            include 'pages/hero/hero.php';
            break;
          // hero tambah
          case 'hero-tambah':
            include 'pages/hero/tambah.php';
            break;
          // hero update
          case 'hero-update':
            include 'pages/hero/update.php';
            break;
          // portfolio
          case 'portfolio':
            include 'pages/portfolio/portfolio.php';
            break;
          // portfolio tambah

          case 'portfolio-tambah':
            include 'pages/portfolio/tambah.php';
            break;

          // portfolio update
          case 'portfolio-update':
            include 'pages/portfolio/update.php';
            break;

          default:
            include 'pages/dashboard.php';
            break;
        }
        ?>
      </main>

      <!-- footer start -->
      <?php include('components/footer.php') ?>
      <!-- footer end -->
    </div>
  </div>

  <!-- Script Start -->
  <?php include('partials/script.php') ?>
  <!-- Script End -->
</body>

</html>