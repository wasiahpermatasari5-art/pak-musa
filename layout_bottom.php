<?php
$ada_lokal_jq = is_dir(__DIR__ . '/adminlte/plugins/jquery');
$js_jq = $ada_lokal_jq
    ? 'adminlte/plugins/jquery/jquery.min.js'
    : 'https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js';

$ada_lokal_bs = is_dir(__DIR__ . '/adminlte/plugins/bootstrap/js');
$js_bs = $ada_lokal_bs
    ? 'adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js'
    : 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js';

$ada_lokal_lte_js = is_dir(__DIR__ . '/adminlte/dist/js');
$js_lte = $ada_lokal_lte_js
    ? 'adminlte/dist/js/adminlte.min.js'
    : 'https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js';
?>
      </div>
    </section>
  </div>

  <footer class="main-footer text-sm text-dark" style="background-color: #ffffff; border-top: 1px solid #d4d4d4;">
    <strong>CRUD Admin</strong> &copy; 2026 SMK Pembangunan.
  </footer>
</div>

<script src="<?= htmlspecialchars($js_jq) ?>"></script>
<script src="<?= htmlspecialchars($js_bs) ?>"></script>
<script src="<?= htmlspecialchars($js_lte) ?>"></script>
</body>
</html>