<?php

$portfolioDb = null;

if (isset($conn) && $conn instanceof mysqli && !mysqli_connect_errno()) {
    $portfolioDb = $conn;
} elseif (isset($koneksi) && $koneksi instanceof mysqli && !mysqli_connect_errno()) {
    $portfolioDb = $koneksi;
}

$possibleConnFiles = array(
    __DIR__ . '/admin/config/koneksi.php',
    __DIR__ . '/admin/koneksi.php',
    __DIR__ . '/config/koneksi.php',
    __DIR__ . '/koneksi.php',
);
foreach ($possibleConnFiles as $connFile) {
    if (file_exists($connFile)) {
        require_once $connFile;
        if (isset($conn) && $conn instanceof mysqli && !mysqli_connect_errno()) {
            $portfolioDb = $conn;
            break;
        }
        if (isset($koneksi) && $koneksi instanceof mysqli && !mysqli_connect_errno()) {
            $portfolioDb = $koneksi;
            break;
        }
    }
}

if (!$portfolioDb) {
    $portfolioDb = @mysqli_connect('localhost', 'root', '', 'pp-nita');
} elseif (!@mysqli_select_db($portfolioDb, 'pp-nita')) {
    $fallbackConn = @mysqli_connect('localhost', 'root', '', 'pp-nita');
    if ($fallbackConn) {
        $portfolioDb = $fallbackConn;
    }
}

if (!function_exists('pickPortfolioField')) {
    function pickPortfolioField($row, $candidates, $default = '')
    {
        if (!is_array($row)) {
            return $default;
        }
        foreach ($candidates as $col) {
            if (isset($row[$col]) && trim((string) $row[$col]) !== '') {
                return trim((string) $row[$col]);
            }
        }
        return $default;
    }
}

if (!function_exists('getPortfolioFilterClass')) {
    function getPortfolioFilterClass($kategori, $judul = '', $deskripsi = '')
    {
        $kat = strtolower(trim((string) $kategori));
        $teks = strtolower(trim($judul . ' ' . $deskripsi));

        // 1. Jika kolom kategori terisi di database, prioritaskan nilai tersebut
        if ($kat !== '') {
            if (strpos($kat, 'sertif') !== false || strpos($kat, 'sertifikat') !== false) {
                return 'filter-sertifikat';
            }
            if (strpos($kat, 'pramuka') !== false) {
                return 'filter-pramuka';
            }
            if (strpos($kat, 'kegiatan') !== false || strpos($kat, 'lain') !== false) {
                return 'filter-kegiatan-lainnya';
            }
        }

        // 2. Jika kolom kategori kosong, cek kata kunci pada judul dan deskripsi
        // Utamakan sertifikat agar "sertif kemah bahari" masuk ke Sertifikat, bukan Pramuka
        if (strpos($teks, 'sertif') !== false || strpos($teks, 'sertifikat') !== false) {
            return 'filter-sertifikat';
        }
        if (strpos($teks, 'pramuka') !== false || strpos($teks, 'kemah bahari') !== false) {
            return 'filter-pramuka';
        }

        return 'filter-kegiatan-lainnya';
    }
}

if (!function_exists('getPortfolioGalleryName')) {
    function getPortfolioGalleryName($filterClass)
    {
        if ($filterClass === 'filter-pramuka') {
            return 'portfolio-gallery-pramuka';
        }
        if ($filterClass === 'filter-sertifikat') {
            return 'portfolio-gallery-sertifikat';
        }
        return 'portfolio-gallery-kegiatan-lainnya';
    }
}

if (!function_exists('resolvePortfolioImageSrc')) {
    function resolvePortfolioImageSrc($gambarRaw)
    {
        $clean = trim((string) $gambarRaw);
        $clean = str_replace('\\', '/', $clean);

        if ($clean === '') {
            return 'admin/asset/img/default.jpg';
        }

        $clean = preg_replace('#^(\./|\.\./)+#', '', $clean);

        if (strpos($clean, 'admin/asset/img/') === 0) {
            return $clean;
        }

        return 'admin/asset/img/' . basename($clean);
    }
}

if (!function_exists('getAllPortfolio')) {
    function getAllPortfolio($db)
    {
        if (!$db || !($db instanceof mysqli)) {
            return array();
        }

        $sql = "SELECT * FROM `portfolio_section` ORDER BY `id` DESC";
        $result = @mysqli_query($db, $sql);

        if ($result === false) {
            $result = @mysqli_query($db, "SELECT * FROM `portfolio_section`");
        }

        if ($result === false) {
            return array();
        }

        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_free_result($result);
        return $rows;
    }
}

$portfolioItems = getAllPortfolio($portfolioDb);
?>

<section id="portfolio" class="portfolio section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>My Portfolio</h2>
        <p>
            Beberapa kegiatan dan karya pilihan yang mencerminkan hal positif dan pengalaman saya.
        </p>
    </div>
    <!-- End Section Title -->

    <div class="container">
        <div
            class="isotope-layout"
            data-default-filter="*"
            data-layout="masonry"
            data-sort="original-order">
            <ul
                class="portfolio-filters isotope-filters"
                data-aos="fade-up"
                data-aos-delay="100">
                <li data-filter="*" class="filter-active">All</li>
                <li data-filter=".filter-pramuka">Pramuka</li>
                <li data-filter=".filter-sertifikat">Sertifikat</li>
                <li data-filter=".filter-kegiatan-lainnya">Kegiatan lain</li>
            </ul>
            <!-- End Portfolio Filters -->

            <div
                class="row gy-4 isotope-container"
                data-aos="fade-up"
                data-aos-delay="200">
                <?php if (!empty($portfolioItems)): ?>
                    <?php foreach ($portfolioItems as $item): ?>
                        <?php
                        $kategoriRaw = pickPortfolioField($item, array('kategori', 'category', 'jenis', 'tipe'), '');
                        $judulRaw    = pickPortfolioField($item, array('judul', 'title', 'nama', 'nama_kegiatan'), 'Portfolio');
                        $deskRaw     = pickPortfolioField($item, array('deskripsi', 'description', 'keterangan', 'isi'), '');
                        $gambarRaw   = pickPortfolioField($item, array('gambar', 'image', 'foto', 'file_gambar'), '');

                        $filterClass = getPortfolioFilterClass($kategoriRaw, $judulRaw, $deskRaw);
                        $galleryName = getPortfolioGalleryName($filterClass);
                        $imgSrc      = resolvePortfolioImageSrc($gambarRaw);

                        $judulSafe  = htmlspecialchars($judulRaw, ENT_QUOTES, 'UTF-8');
                        $deskSafe   = htmlspecialchars($deskRaw, ENT_QUOTES, 'UTF-8');
                        $imgSrcSafe = htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8');
                        ?>
                        <div
                            class="col-lg-4 col-md-6 portfolio-item isotope-item <?php echo $filterClass; ?>">
                            <div class="portfolio-content h-100">
                                <img
                                    src="<?php echo $imgSrcSafe; ?>"
                                    class="img-fluid"
                                    alt="<?php echo $judulSafe; ?>" />
                                <div class="portfolio-info">
                                    <h4><?php echo $judulSafe; ?></h4>
                                    <p><?php echo $deskSafe; ?></p>
                                    <a
                                        href="<?php echo $imgSrcSafe; ?>"
                                        title="<?php echo $judulSafe; ?>"
                                        data-gallery="<?php echo $galleryName; ?>"
                                        class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                                </div>
                            </div>
                        </div>
                        <!-- End Portfolio Item -->
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>Belum ada data portfolio yang tersimpan di database.</p>
                    </div>
                <?php endif; ?>
            </div>
            <!-- End Portfolio Container -->
        </div>
    </div>
</section>