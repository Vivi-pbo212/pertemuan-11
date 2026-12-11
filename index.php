<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/BukuRepository.php';

use App\BukuRepository;
use App\Database;

$pdo = Database::getConnection();
$repo = new BukuRepository($pdo);

$pesanSukses = '';
$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'tambah';

    try {
        if ($aksi === 'tambah') {
            $kodeBuku = trim((string) ($_POST['kode_buku'] ?? ''));
            $judul = trim((string) ($_POST['judul'] ?? ''));
            $penulis = trim((string) ($_POST['penulis'] ?? ''));
            $tahunTerbit = (int) ($_POST['tahun_terbit'] ?? 0);

            if ($kodeBuku === '' || $judul === '' || $penulis === '' || $tahunTerbit < 1900 || $tahunTerbit > 2100) {
                throw new InvalidArgumentException('Lengkapi semua field dengan format yang valid.');
            }

            $repo->create([
                'kode_buku' => $kodeBuku,
                'judul' => $judul,
                'penulis' => $penulis,
                'tahun_terbit' => $tahunTerbit,
            ]);
            $pesanSukses = 'Data buku berhasil ditambahkan.';
        } elseif ($aksi === 'hapus') {
            $idHapus = (int) ($_POST['id'] ?? 0);
            if ($idHapus > 0) {
                $repo->delete($idHapus);
                $pesanSukses = 'Data buku berhasil dihapus.';
            }
        }
    } catch (Throwable $e) {
        $pesanError = $e->getMessage();
    }
}

$daftarBuku = $repo->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 11 - CRUD PDO</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 24px auto; padding: 0 16px; }
        form.tambah { display: grid; gap: 10px; margin-bottom: 24px; padding: 16px; border: 1px solid #ccc; border-radius: 6px; }
        input, button { padding: 8px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f3f4f6; }
        .sukses { color: #166534; background: #dcfce7; padding: 10px; border-radius: 4px; margin-bottom: 12px; }
        .error { color: #991b1b; background: #fee2e2; padding: 10px; border-radius: 4px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Manajemen Data Buku (PDO OOP)</h1>

    <?php if ($pesanSukses !== ''): ?>
        <div class="sukses"><?= htmlspecialchars($pesanSukses, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($pesanError !== ''): ?>
        <div class="error"><?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form class="tambah" method="POST">
        <input type="hidden" name="aksi" value="tambah">
        <label>
            Kode Buku:
            <input type="text" name="kode_buku" required placeholder="Contoh: BK-003">
        </label>
        <label>
            Judul Buku:
            <input type="text" name="judul" required placeholder="Masukkan judul buku">
        </label>
        <label>
            Penulis:
            <input type="text" name="penulis" required placeholder="Nama penulis">
        </label>
        <label>
            Tahun Terbit:
            <input type="number" name="tahun_terbit" min="1900" max="2100" value="2026" required>
        </label>
        <button type="submit">Simpan Data</button>
    </form>

    <h2>Daftar Data</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($daftarBuku === []): ?>
                <tr>
                    <td colspan="6">Belum ada data.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($daftarBuku as $buku): ?>
                    <tr>
                        <td><?= (int) $buku['id'] ?></td>
                        <td><?= htmlspecialchars((string) $buku['kode_buku'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $buku['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $buku['penulis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $buku['tahun_terbit'] ?></td>
                        <td>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $buku['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
