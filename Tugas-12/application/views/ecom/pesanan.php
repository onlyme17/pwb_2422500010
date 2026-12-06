<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="page-banner"><div><h1>Histori Pesanan</h1><div class="crumb"><a href="<?php echo base_url(); ?>">Home</a> &nbsp;/&nbsp; <span>Pesanan</span></div></div></section>
<main class="container-site">
<?php if ($this->session->flashdata('message')): ?><div class="alert"><?php echo html_escape($this->session->flashdata('message')); ?></div><?php endif; ?>
<?php if (empty($daftar_pesanan)): ?>
<div style="background:#fff;border:1px solid #e8edf2;border-radius:8px;padding:22px"><p>Belum ada pesanan.</p><a class="btn-shop" href="<?php echo base_url(); ?>">Mulai Belanja</a></div>
<?php else: ?>
<?php foreach ($daftar_pesanan as $pesanan): ?>
<section style="background:#fff;border:1px solid #e1e5e9;border-radius:8px;margin:18px 0;padding:0;overflow:hidden">
<header style="padding:15px 18px;background:#f5f7f9;border-bottom:1px solid #e1e5e9;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
<div><strong>Pesanan #<?php echo (int) $pesanan['id_pesanan']; ?></strong><div style="color:#6c757d;font-size:12px;margin-top:5px">Tanggal: <?php echo html_escape($pesanan['tanggal']); ?></div></div>
<span style="align-self:center;background:#e8f1ff;color:#0b5ed7;border-radius:14px;padding:4px 10px;font-size:12px"><?php echo count($pesanan['produk']); ?> item</span>
</header>
<div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse">
<thead><tr><th style="text-align:left;padding:11px;border-bottom:1px solid #ddd">Produk</th><th style="text-align:right;padding:11px;border-bottom:1px solid #ddd">Harga</th><th style="text-align:center;padding:11px;border-bottom:1px solid #ddd">Jumlah</th><th style="text-align:right;padding:11px;border-bottom:1px solid #ddd">Subtotal</th></tr></thead><tbody>
<?php foreach ($pesanan['produk'] as $item): ?>
<tr><td style="padding:11px;border-bottom:1px solid #eee"><div style="display:flex;align-items:center;gap:10px"><?php if (!empty($item['nama_gambar'])): ?><img src="<?php echo base_url('uploads/produk/' . rawurlencode($item['nama_gambar'])); ?>" alt="" style="width:54px;height:54px;object-fit:contain;background:#f8f9fa;border-radius:5px"><?php endif; ?><strong><?php echo html_escape($item['nama_produk'] ? $item['nama_produk'] : 'Produk #' . $item['produk_id']); ?></strong></div></td><td style="padding:11px;text-align:right;border-bottom:1px solid #eee">Rp <?php echo number_format((float) $item['harga'],0,',','.'); ?></td><td style="padding:11px;text-align:center;border-bottom:1px solid #eee"><?php echo (int) $item['jumlah']; ?></td><td style="padding:11px;text-align:right;border-bottom:1px solid #eee">Rp <?php echo number_format((float) $item['harga'] * (int) $item['jumlah'],0,',','.'); ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<footer style="padding:14px 18px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;background:#fafbfc"><div><span style="color:#6c757d;font-size:12px">Total Pesanan</span><div style="font-size:18px;font-weight:bold;color:#0d6efd">Rp <?php echo number_format((float) $pesanan['total'],0,',','.'); ?></div><small>Status: <?php echo html_escape($pesanan['status']); ?></small></div><a class="btn-shop" href="<?php echo base_url('pesanan/detail/' . (int) $pesanan['id_pesanan']); ?>">Lihat Detail</a></footer>
</section>
<?php endforeach; ?>
<?php endif; ?>
</main>
