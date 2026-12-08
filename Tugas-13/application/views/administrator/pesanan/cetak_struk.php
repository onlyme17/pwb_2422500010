<div class="content-wrapper" style="min-height:600px;padding:24px;">
    <section class="content-header"><h1>Struk Pesanan #<?php echo (int)$pesanan['id_pesanan']; ?></h1></section>
    <section class="content">
        <div class="card"><div class="card-body">
            <p><strong>Tanggal:</strong> <?php echo html_escape($pesanan['tanggal']); ?></p>
            <p><strong>Pelanggan:</strong> <?php echo html_escape($pelanggan['nama'] ?? '-'); ?></p>
            <p><strong>Email:</strong> <?php echo html_escape($pelanggan['email'] ?? '-'); ?></p>
            <p><strong>Telepon:</strong> <?php echo html_escape($pelanggan['telepon'] ?? '-'); ?></p>
            <p><strong>Alamat:</strong> <?php echo nl2br(html_escape($pelanggan['alamat'] ?? '-')); ?></p>
            <p><strong>Status Pembayaran:</strong> <?php echo html_escape($pembayaran['status'] ?? 'Menunggu Pembayaran'); ?></p>
            <?php if (!empty($pembayaran['bukti_bayar'])): ?><p><strong>Bukti:</strong> <?php echo html_escape($pembayaran['bukti_bayar']); ?></p><?php endif; ?>
            <table class="table table-bordered">
                <thead><tr><th>No</th><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php $no=1; $sum=0; foreach ($items as $item):
                    $subtotal=(int)$item['harga']*(int)$item['jumlah']; $sum += $subtotal; ?>
                    <tr><td><?php echo $no++; ?></td><td><?php echo html_escape($item['nama_produk']); ?></td>
                    <td>Rp <?php echo number_format((int)$item['harga'],0,',','.'); ?></td>
                    <td><?php echo (int)$item['jumlah']; ?></td><td>Rp <?php echo number_format($subtotal,0,',','.'); ?></td></tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot><tr><th colspan="4" class="text-right">Total</th><th>Rp <?php echo number_format((int)$pesanan['total'],0,',','.'); ?></th></tr></tfoot>
            </table>
            <a href="<?php echo base_url('admin/pesanan'); ?>" class="btn btn-secondary">Kembali</a>
            <button type="button" onclick="window.print();" class="btn btn-success">Cetak</button>
        </div></div>
    </section>
</div>
