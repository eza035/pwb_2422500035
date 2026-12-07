<style>
.product-img {
    width: 60px;
    height: auto;
    object-fit: cover;
}
</style>

<div class="container mb-4 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php if (!empty($pesanan)): ?>
        <?php foreach ($pesanan as $order): ?>
            <?php $jumlah_jenis = count($order['produk']); ?>
            <div class="card mb-4 shadow-sm border-light">
                <!-- Header per Pesanan -->
                <div class="card-header bg-light d-flex justify-content-between align-items-start py-3">
                    <div>
                        <h5 class="mb-1">Pesanan #<?= $order['id_pesanan'] ?></h5>
                        <small class="text-muted">
                            Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                        </small>
                    </div>
                    <span class="badge bg-primary rounded-pill px-3 py-2">
                        <?= $jumlah_jenis ?> jenis produk
                    </span>
                </div>

                <!-- Tabel Produk dalam Pesanan Ini -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-4">Produk</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Jumlah</th>
                                    <th scope="col">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['produk'] as $item): ?>
                                    <?php
                                    $harga = $item['harga'] ?? 0;
                                    $jumlah = $item['jumlah'] ?? 0;
                                    $subtotal = $harga * $jumlah;
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <?php if (!empty($item['gambar'])): ?>
                                                    <img src="<?= $item['gambar'] ?>"
                                                        alt="<?= htmlspecialchars($item['nama_produk']) ?>"
                                                        class="me-3 product-img rounded border">
                                                <?php endif; ?>
                                                <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                            </div>
                                        </td>
                                        <td>Rp <?= number_format($harga, 0, ',', '.') ?></td>
                                        <td><?= $jumlah ?></td>
                                        <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer per Pesanan: Total Pesanan & Status Pembayaran -->
                <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                    <div>
                        <small class="text-muted d-block">Total Pesanan</small>
                        <strong class="text-primary fs-5">
                            Rp <?= number_format($order['total_pesanan'] ?? 0, 0, ',', '.') ?>
                        </strong>
                    </div>
                    <div>
                        <button type="button" class="btn btn-secondary btn-sm px-3" disabled>
                            <i class="fas fa-check-circle me-1"></i> Sudah Bayar
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info">Anda belum memiliki pesanan.</div>
    <?php endif; ?>
</div>