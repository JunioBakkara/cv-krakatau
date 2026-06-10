<?php
/**
 * config/functions.php
 * Bootstrap aplikasi: session, koneksi DB, dan helper bersama.
 * Selalu include file ini di bagian paling atas setiap halaman.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/koneksi.php';

/* Path absolut root project di filesystem (untuk simpan file upload). */
define('ROOT_FS', dirname(__DIR__));

/* ------------------------------------------------------------------ */
/*  Keamanan & util tampilan                                          */
/* ------------------------------------------------------------------ */

/** Escape output ke HTML (cegah XSS). */
function e($str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

/** Format angka menjadi Rupiah. */
function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/** Redirect lalu hentikan eksekusi. */
function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

/* ------------------------------------------------------------------ */
/*  Flash message (pesan sekali tampil)                               */
/* ------------------------------------------------------------------ */

function set_flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/** Render flash sebagai HTML alert (panggil di template). */
function render_flash(): string
{
    $f = get_flash();
    if (!$f) {
        return '';
    }
    $cls = $f['type'] === 'success' ? 'alert-success'
         : ($f['type'] === 'error' ? 'alert-error' : 'alert-info');
    return '<div class="alert ' . $cls . '">' . e($f['msg']) . '</div>';
}

/* ------------------------------------------------------------------ */
/*  Autentikasi & proteksi halaman                                    */
/* ------------------------------------------------------------------ */

function is_login(): bool
{
    return isset($_SESSION['user']);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function user_role(): ?string
{
    return $_SESSION['user']['role'] ?? null;
}

/**
 * Wajib login. $role: null = role apapun, 'customer' / 'admin' = role tertentu.
 * $base = prefix path ke root ('' jika halaman di root, '../' jika di subfolder).
 */
function require_login(?string $role = null, string $base = ''): void
{
    if (!is_login()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        redirect($base . 'login.php');
    }
    if ($role !== null && user_role() !== $role) {
        set_flash('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        // arahkan ke dashboard sesuai role
        if (user_role() === 'admin') {
            redirect($base . 'admin/dashboard.php');
        }
        redirect($base . 'customer/dashboard.php');
    }
}

/* ------------------------------------------------------------------ */
/*  Generator kode pesanan: KRT-YYYY-00001                            */
/* ------------------------------------------------------------------ */

function buat_kode_pesanan(int $id): string
{
    return 'KRT-' . date('Y') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
}

/* ------------------------------------------------------------------ */
/*  Upload file                                                       */
/* ------------------------------------------------------------------ */

/**
 * Tangani upload file dengan validasi ekstensi & ukuran.
 * @return string|null  Path relatif (mis. "uploads/desain/xxx.pdf") atau null bila tidak ada file.
 * @throws RuntimeException bila file tidak valid.
 */
function upload_file(array $file, string $subdir, array $allowed_ext, int $max_mb = 20): ?string
{
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gagal mengunggah file (kode: ' . $file['error'] . ').');
    }

    $max_bytes = $max_mb * 1024 * 1024;
    if ($file['size'] > $max_bytes) {
        throw new RuntimeException("Ukuran file melebihi {$max_mb} MB.");
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext, true)) {
        throw new RuntimeException('Format file tidak diizinkan. Hanya: ' . implode(', ', $allowed_ext) . '.');
    }

    $dir_fs = ROOT_FS . '/uploads/' . $subdir;
    if (!is_dir($dir_fs)) {
        mkdir($dir_fs, 0775, true);
    }

    $newname = $subdir . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest_fs = $dir_fs . '/' . $newname;

    if (!move_uploaded_file($file['tmp_name'], $dest_fs)) {
        throw new RuntimeException('Gagal menyimpan file ke server.');
    }

    return 'uploads/' . $subdir . '/' . $newname;
}

/* ------------------------------------------------------------------ */
/*  Daftar status (sumber tunggal kebenaran)                          */
/* ------------------------------------------------------------------ */

function status_tracking_list(): array
{
    return [
        'Pesanan Masuk',
        'Sedang Diproses',
        'Desain Dicek',
        'Sedang Dicetak',
        'Finishing',
        'Siap Diambil',
        'Sedang Dikirim',
        'Selesai',
    ];
}

function status_pembayaran_list(): array
{
    return [
        'Menunggu Pembayaran',
        'Menunggu Verifikasi',
        'Pembayaran Diterima',
        'Pembayaran Ditolak',
    ];
}

/** Kelas CSS badge untuk status pembayaran. */
function badge_pembayaran(string $status): string
{
    return [
        'Menunggu Pembayaran' => 'badge-wait',
        'Menunggu Verifikasi' => 'badge-info',
        'Pembayaran Diterima' => 'badge-success',
        'Pembayaran Ditolak'  => 'badge-danger',
    ][$status] ?? 'badge-wait';
}

/** Kelas CSS badge untuk status pesanan. */
function badge_pesanan(string $status): string
{
    if ($status === 'Selesai') return 'badge-success';
    if ($status === 'Pesanan Masuk') return 'badge-wait';
    return 'badge-info';
}
?>
