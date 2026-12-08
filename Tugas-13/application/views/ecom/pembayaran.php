<div class="container-site">
    <h2>Pembayaran Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
        <div class="alert"><?php echo html_escape($this->session->flashdata('message')); ?></div>
    <?php endif; ?>
    <?php if (!empty($error_upload)): ?><?php echo $error_upload; ?><?php endif; ?>

    <section class="profile-panel">
        <h3>Pesanan #<?php echo (int) $pesanan['id_pesanan']; ?></h3>
        <p><strong>Tanggal:</strong> <?php echo html_escape($pesanan['tanggal']); ?></p>
        <p><strong>Total Tagihan:</strong>
            <span style="color:#0d6efd;font-weight:bold;">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
        </p>

        <?php if ($pembayaran && $pembayaran['status'] === 'Bayar'): ?>
            <div style="padding:12px;background:#d1e7dd;color:#0f5132;border-radius:4px;">
                Bukti pembayaran sudah diterima. Status: <strong>Bayar</strong>.
            </div>
            <?php if (!empty($pembayaran['bukti_bayar'])): ?>
                <p style="margin-top:12px;">Bukti: <?php echo html_escape($pembayaran['bukti_bayar']); ?></p>
            <?php endif; ?>
        <?php else: ?>
            <form method="post" enctype="multipart/form-data" action="<?php echo base_url('pembayaran/' . (int) $pesanan['id_pesanan']); ?>">
                <div class="field">
                    <label for="bukti_bayar">Bukti Pembayaran (JPG, JPEG, PNG, PDF; maksimal 2 MB)</label>
                    <input type="file" name="bukti_bayar" id="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" required>
                </div>
                <button type="submit" class="submit-btn">Unggah Bukti Pembayaran</button>
            </form>
        <?php endif; ?>
        <p style="margin-top:16px;"><a href="<?php echo base_url('pesanan'); ?>">Kembali ke Histori Pesanan</a></p>
    </section>
</div>
