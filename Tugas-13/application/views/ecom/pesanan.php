<div class="container-site">
    <div class="section-title">
        <h2>Histori Pesanan</h2>
    </div>

    <?php if ($this->session->flashdata('message')): ?>
        <div class="alert"><?php echo $this->session->flashdata('message'); ?></div>
    <?php endif; ?>

    <?php if (empty($pesanan)): ?>
        <div class="profile-panel">
            <p>Belum ada pesanan. Silakan pilih produk dan lakukan checkout terlebih dahulu.</p>
            <a class="btn btn-primary" href="<?php echo base_url('produk'); ?>">Lihat Produk</a>
        </div>
    <?php else: ?>
        <?php foreach ($pesanan as $order):
            $payment = $this->db->where('pesanan_id', (int) $order['id_pesanan'])->get('pembayaran')->row_array();
        ?>
            <section style="background:#fff;border:1px solid #e5e9ef;border-radius:8px;margin:0 0 18px;overflow:hidden;">
                <div style="padding:14px 18px;background:#f1f3f5;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                    <div>
                        <strong>Pesanan #<?php echo (int) $order['id_pesanan']; ?></strong><br>
                        <small style="color:#6c757d;">
                            Tanggal:
                            <?php echo html_escape(isset($order['tanggal']) ? $order['tanggal'] : '-'); ?>
                        </small>
                    </div>
                    <span style="background:#0d6efd;color:#fff;padding:4px 9px;border-radius:12px;font-size:12px;">
                        <?php echo (int) $order['jumlah_jenis_produk']; ?> jenis produk
                    </span>
                </div>

                <div style="padding:14px 18px;overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="border-bottom:1px solid #dee2e6;text-align:left;">
                                <th style="padding:9px;">Produk</th>
                                <th style="padding:9px;">Harga</th>
                                <th style="padding:9px;">Jumlah</th>
                                <th style="padding:9px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($order['produk'] as $item): ?>
                            <tr style="border-bottom:1px solid #edf0f2;">
                                <td style="padding:9px;">
                                    <strong><?php echo html_escape($item['nama_produk']); ?></strong>
                                </td>
                                <td style="padding:9px;">Rp <?php echo number_format((int) $item['harga'], 0, ',', '.'); ?></td>
                                <td style="padding:9px;"><?php echo (int) $item['jumlah']; ?></td>
                                <td style="padding:9px;">Rp <?php echo number_format((int) $item['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="padding:13px 18px;background:#f8f9fa;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div>
                        <small style="color:#6c757d;">Total Pesanan</small><br>
                        <strong style="font-size:18px;color:#0d6efd;">Rp <?php echo number_format((int) $order['total'], 0, ',', '.'); ?></strong>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <a href="<?php echo base_url('pesanan/detail/' . (int) $order['id_pesanan']); ?>"
                           style="display:inline-block;padding:8px 13px;background:#0d6efd;color:#fff;border-radius:4px;text-decoration:none;">
                            Lihat Detail
                        </a>
                        <?php if ($payment && $payment['status'] === 'Bayar'): ?>
                            <button type="button" disabled style="padding:8px 13px;background:#6c757d;color:#fff;border:0;border-radius:4px;">Sudah Bayar</button>
                        <?php else: ?>
                            <a href="<?php echo base_url('pembayaran/' . (int) $order['id_pesanan']); ?>"
                               style="display:inline-block;padding:8px 13px;background:#198754;color:#fff;border-radius:4px;text-decoration:none;">
                                Bayar Pesanan
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
