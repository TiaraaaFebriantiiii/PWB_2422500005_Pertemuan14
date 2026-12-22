<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Input Pengiriman Pesanan #<?= htmlspecialchars($pesanan['id_pesanan'] ?? '') ?></h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                    <form method="post">
                        <div class="mb-3">
                            <label for="tanggal_kirim" class="form-label">Tanggal Kirim</label>
                            <input type="date" class="form-control" name="tanggal_kirim" id="tanggal_kirim" value="<?= htmlspecialchars($pengiriman['tanggal_kirim'] ?? date('Y-m-d')) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="ekspedisi" class="form-label">Ekspedisi</label>
                            <input type="text" class="form-control" name="ekspedisi" id="ekspedisi" value="<?= htmlspecialchars($pengiriman['ekspedisi'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="no_resi" class="form-label">No Resi</label>
                            <input type="text" class="form-control" name="no_resi" id="no_resi" value="<?= htmlspecialchars($pengiriman['no_resi'] ?? '') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-danger">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>