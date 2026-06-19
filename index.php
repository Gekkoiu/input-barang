<?php
require_once __DIR__ . '/koneksi.php';

$old = $_POST;
$alert = null;
$barangStmt = null;
$listError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'Idbarang' => trim($_POST['Idbarang'] ?? ''),
        'Nama' => trim($_POST['Nama'] ?? ''),
        'Kelompok' => trim($_POST['Kelompok'] ?? ''),
        'Stok' => (int) ($_POST['Stok'] ?? 0),
        'Harga' => (int) ($_POST['Harga'] ?? 0),
        'Satuan' => trim($_POST['Satuan'] ?? ''),
        'perdus' => (int) ($_POST['perdus'] ?? 0),
        'Margin1' => (int) ($_POST['Margin1'] ?? 0),
        'Supplyer' => trim($_POST['Supplyer'] ?? ''),
        'Batas_diskon' => (int) ($_POST['Batas_diskon'] ?? 0),
        'Jumlah_diskon' => (int) ($_POST['Jumlah_diskon'] ?? 0),
    ];

    $data['Harga1'] = (int) round($data['Harga'] * $data['Margin1'] / 100);
    $data['Jual'] = $data['Harga'] + $data['Harga1'];

    try {
        $sql = "INSERT INTO `Barang`
                (`Idbarang`, `Nama`, `Kelompok`, `Stok`, `Harga`, `Satuan`, `perdus`, `Margin1`, `Harga1`, `Jual`, `Supplyer`, `Batas_diskon`, `Jumlah_diskon`)
                VALUES
                (:Idbarang, :Nama, :Kelompok, :Stok, :Harga, :Satuan, :perdus, :Margin1, :Harga1, :Jual, :Supplyer, :Batas_diskon, :Jumlah_diskon)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

        $alert = [
            'type' => 'success',
            'message' => 'Data barang berhasil disimpan.',
        ];
        $old = [];
    } catch (PDOException $e) {
        $alert = [
            'type' => 'danger',
            'message' => 'Data barang gagal disimpan: ' . $e->getMessage(),
        ];
        $old = array_merge($old, [
            'Harga1' => $data['Harga1'],
            'Jual' => $data['Jual'],
        ]);
    }
}

try {
    $barangStmt = $pdo->query("SELECT
        `Idbarang`, `Nama`, `Kelompok`, `Stok`, `Harga`, `Satuan`, `perdus`,
        `Margin1`, `Harga1`, `Jual`, `Supplyer`, `Batas_diskon`, `Jumlah_diskon`
        FROM `Barang`
        ORDER BY `Idbarang` ASC");
} catch (PDOException $e) {
    $listError = 'Daftar barang gagal dimuat: ' . $e->getMessage();
}

function formatRupiah($nilai)
{
    return 'Rp ' . number_format((int) $nilai, 0, ',', '.');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h1 class="h4 mb-0">Form Input Data Barang</h1>
                    </div>
                    <div class="card-body">
                        <?php if ($alert): ?>
                            <div class="alert alert-<?= htmlspecialchars($alert['type']) ?> alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($alert['message']) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                        <?php endif; ?>

                        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" class="row g-3">
                            <div class="col-md-4">
                                <label for="Idbarang" class="form-label">No Barang</label>
                                <input type="text" class="form-control" id="Idbarang" name="Idbarang" maxlength="15" required value="<?= htmlspecialchars($old['Idbarang'] ?? '') ?>">
                            </div>

                            <div class="col-md-8">
                                <label for="Nama" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" id="Nama" name="Nama" maxlength="40" required value="<?= htmlspecialchars($old['Nama'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="Kelompok" class="form-label">Kelompok</label>
                                <input type="text" class="form-control" id="Kelompok" name="Kelompok" maxlength="3" required value="<?= htmlspecialchars($old['Kelompok'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="Supplyer" class="form-label">Supplier</label>
                                <input type="text" class="form-control" id="Supplyer" name="Supplyer" maxlength="5" required value="<?= htmlspecialchars($old['Supplyer'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="Satuan" class="form-label">Satuan</label>
                                <input type="text" class="form-control" id="Satuan" name="Satuan" maxlength="5" placeholder="pcs" required value="<?= htmlspecialchars($old['Satuan'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="Stok" class="form-label">Jumlah Stok</label>
                                <input type="number" class="form-control" id="Stok" name="Stok" min="0" required value="<?= htmlspecialchars($old['Stok'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="perdus" class="form-label">Jumlah Perdus</label>
                                <input type="number" class="form-control" id="perdus" name="perdus" min="0" required value="<?= htmlspecialchars($old['perdus'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="Harga" class="form-label">Harga Pokok</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="Harga" name="Harga" min="0" required value="<?= htmlspecialchars($old['Harga'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="Margin1" class="form-label">Margin %</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="Margin1" name="Margin1" min="0" required value="<?= htmlspecialchars($old['Margin1'] ?? '') ?>">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="Harga1" class="form-label">Harga Margin</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="Harga1" name="Harga1" min="0" readonly value="<?= htmlspecialchars($old['Harga1'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="Jual" class="form-label">Jual Reguler</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="Jual" name="Jual" min="0" readonly value="<?= htmlspecialchars($old['Jual'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="Batas_diskon" class="form-label">Batas Diskon Barang</label>
                                <input type="number" class="form-control" id="Batas_diskon" name="Batas_diskon" min="0" required value="<?= htmlspecialchars($old['Batas_diskon'] ?? '') ?>">
                            </div>

                            <div class="col-md-6">
                                <label for="Jumlah_diskon" class="form-label">Jumlah Diskon Rupiah</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="Jumlah_diskon" name="Jumlah_diskon" min="0" required value="<?= htmlspecialchars($old['Jumlah_diskon'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end gap-2 pt-3">
                                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <h2 class="h5 mb-3">Daftar Data Barang</h2>

                        <?php if ($listError): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($listError) ?>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover align-middle">
                                    <thead class="table-primary">
                                        <tr>
                                            <th scope="col">No Barang</th>
                                            <th scope="col">Nama Barang</th>
                                            <th scope="col">Kelompok</th>
                                            <th scope="col">Stok</th>
                                            <th scope="col">Harga Pokok</th>
                                            <th scope="col">Satuan</th>
                                            <th scope="col">Perdus</th>
                                            <th scope="col">Margin</th>
                                            <th scope="col">Harga Margin</th>
                                            <th scope="col">Jual Reguler</th>
                                            <th scope="col">Supplier</th>
                                            <th scope="col">Batas Diskon</th>
                                            <th scope="col">Jumlah Diskon</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $adaData = false; ?>
                                        <?php while ($barangStmt && $barang = $barangStmt->fetch()): ?>
                                            <?php $adaData = true; ?>
                                            <tr>
                                                <td><?= htmlspecialchars($barang['Idbarang']) ?></td>
                                                <td><?= htmlspecialchars($barang['Nama']) ?></td>
                                                <td><?= htmlspecialchars($barang['Kelompok']) ?></td>
                                                <td><?= htmlspecialchars($barang['Stok']) ?></td>
                                                <td><?= htmlspecialchars(formatRupiah($barang['Harga'])) ?></td>
                                                <td><?= htmlspecialchars($barang['Satuan']) ?></td>
                                                <td><?= htmlspecialchars($barang['perdus']) ?></td>
                                                <td><?= htmlspecialchars($barang['Margin1']) ?>%</td>
                                                <td><?= htmlspecialchars(formatRupiah($barang['Harga1'])) ?></td>
                                                <td><?= htmlspecialchars(formatRupiah($barang['Jual'])) ?></td>
                                                <td><?= htmlspecialchars($barang['Supplyer']) ?></td>
                                                <td><?= htmlspecialchars($barang['Batas_diskon']) ?></td>
                                                <td><?= htmlspecialchars(formatRupiah($barang['Jumlah_diskon'])) ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                        <?php if (!$adaData): ?>
                                            <tr>
                                                <td colspan="13" class="text-center text-muted">Belum ada data barang.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const hargaInput = document.getElementById('Harga');
        const marginInput = document.getElementById('Margin1');
        const hargaMarginInput = document.getElementById('Harga1');
        const jualInput = document.getElementById('Jual');

        function hitungHargaJual() {
            const harga = Number(hargaInput.value) || 0;
            const margin = Number(marginInput.value) || 0;
            const hargaMargin = Math.round(harga * margin / 100);
            const hargaJual = harga + hargaMargin;

            hargaMarginInput.value = hargaMargin;
            jualInput.value = hargaJual;
        }

        hargaInput.addEventListener('input', hitungHargaJual);
        marginInput.addEventListener('input', hitungHargaJual);
        hitungHargaJual();
    </script>
</body>
</html>
