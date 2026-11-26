<?php
/**
 * includes/footer.php  (Server A - rs_client)
 * ---------------------------------------------------------------
 * Penutup halaman: footer, overlay mobile, dan pemuatan skrip.
 */

// Pilih sumber skrip: lokal bila ada, jika tidak pakai CDN
$urlBsJs  = asetVendor('bootstrap.bundle.min.js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js');
$urlChart = asetVendor('chart.umd.js', 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js');
?>
        </main>

        <footer class="footer-app">
            &copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &middot; Sistem Informasi Rumah Sakit Berbasis SOA
        </footer>
    </div><!-- /.app-main -->
</div><!-- /.app -->

<div class="overlay"></div>

<script src="<?= e($urlBsJs) ?>"></script>
<script src="<?= e($urlChart) ?>"></script>
<script src="<?= e(BASE_URL) ?>/assets/js/app.js"></script>
</body>
</html>
