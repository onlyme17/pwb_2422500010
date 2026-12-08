<div class="content-wrapper" style="min-height:600px;padding:20px;">
    <section class="content-header"><h1>Daftar Pesanan</h1></section>
    <section class="content">
        <div class="card"><div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead><tr><th>No</th><th>ID Pesanan</th><th>Tanggal</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Status Pembayaran</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (empty($list_pesanan)): ?>
                    <tr><td colspan="8" class="text-center">Belum ada data pesanan.</td></tr>
                <?php else: $no=1; foreach ($list_pesanan as $order): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>#<?php echo (int) $order['id_pesanan']; ?></td>
                        <td><?php echo html_escape($order['tanggal']); ?></td>
                        <td><?php echo html_escape($order['nama'] ?? '-'); ?><br><small><?php echo html_escape($order['email'] ?? ''); ?></small></td>
                        <td>
                            <?php if (!empty($order['items'])): ?><ul>
                                <?php foreach ($order['items'] as $item): ?>
                                    <li><?php echo html_escape($item['nama_produk']); ?> — Rp <?php echo number_format((int)$item['harga'],0,',','.'); ?> × <?php echo (int)$item['jumlah']; ?></li>
                                <?php endforeach; ?>
                            </ul><?php else: ?>Tidak ada item<?php endif; ?>
                        </td>
                        <td>Rp <?php echo number_format((int)$order['total_bayar'],0,',','.'); ?></td>
                        <td><?php echo html_escape($order['status_pembayaran']); ?></td>
                        <td><a class="btn btn-success btn-sm" target="_blank" href="<?php echo base_url('admin/pesanan/cetak/' . (int)$order['id_pesanan']); ?>">Cetak Struk</a></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div></div>
    </section>
</div>
