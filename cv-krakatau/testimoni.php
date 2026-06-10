<?php
// Ditampilkan di halaman utama (di-include oleh index.php).
// Hanya menampilkan testimoni dengan status 'tampil'.
require_once __DIR__ . '/config/functions.php';

$res = mysqli_query($conn, "SELECT * FROM testimoni WHERE status='tampil' ORDER BY id DESC");

while ($data = mysqli_fetch_assoc($res)) :
?>
<div class="testi-card reveal">
    <div class="testi-stars">
        <?= str_repeat('★', (int) $data['rating']) ?>
    </div>
    <p class="testi-text"><?= e($data['komentar']) ?></p>
    <div class="testi-author">
        <div class="testi-avatar"><?= strtoupper(substr($data['nama'], 0, 1)) ?></div>
        <div>
            <div class="testi-name"><?= e($data['nama']) ?></div>
            <div class="testi-role">Pelanggan CV. Krakatau</div>
        </div>
    </div>
</div>
<?php endwhile; ?>
