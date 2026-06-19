<?php
$old = $_POST;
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
                        <form action="" method="post" class="row g-3">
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
