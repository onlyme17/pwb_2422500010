<div class="container-site">
    <div class="section-title">
        <h2>Detail Pesanan #<?php echo (int) $order['id_pesanan']; ?></h2>
        <a href="<?php echo base_url('pesanan'); ?>">Kembali ke Histori Pesanan</a>
    </div>

    <div style="background:#fff;border:1px solid #e5e9ef;border-radius:8px;padding:18px;overflow-x:auto;">
        <p><strong>Tanggal:</strong> <?php echo html_escape(isset($order['tanggal']) ? $order['tanggal'] : '-'); ?></p>
        <p><strong>Status:</strong> <?php echo html_escape(isset($order['status']) ? ucfirst($order['status']) : 'Baru'); ?></p>
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="text-align:left;border-bottom:1px solid #dee2e6;">
                    <th style="padding:10px;">Produk</th>
                    <th style="padding:10px;">Harga</th>
                    <th style="padding:10px;">Jumlah</th>
                    <th style="padding:10px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($order['produk'] as $item): ?>
                <tr style="border-bottom:1px solid #edf0f2;">
                    <td style="padding:10px;"><?php echo html_escape($item['nama_produk']); ?></td>
                    <td style="padding:10px;">Rp <?php echo number_format((int) $item['harga'], 0, ',', '.'); ?></td>
                    <td style="padding:10px;"><?php echo (int) $item['jumlah']; ?></td>
                    <td style="padding:10px;">Rp <?php echo number_format((int) $item['subtotal'], 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div style="text-align:right;margin-top:18px;font-size:18px;">
            <strong>Total: Rp <?php echo number_format((int) $order['total'], 0, ',', '.'); ?></strong>
        </div>
    </div>
</div>
