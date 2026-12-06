<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
.cart-wrap{max-width:1100px;margin:28px auto;padding:0 18px}
.cart-panel{background:#fff;border:1px solid #e3e7eb;border-radius:8px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,.03)}
.cart-table{width:100%;border-collapse:collapse;min-width:720px}
.cart-table th,.cart-table td{padding:13px 10px;border-bottom:1px solid #e9ecef;text-align:center;vertical-align:middle}
.cart-table th:first-child,.cart-table td:first-child{text-align:left}
.cart-product{display:flex;align-items:center;gap:12px;min-width:220px}
.cart-product img{width:64px;height:64px;object-fit:contain;border:1px solid #eee;border-radius:5px;background:#fafafa}
.cart-qty{display:flex;align-items:center;justify-content:center;gap:6px}
.cart-qty input{width:65px;padding:7px;border:1px solid #ced4da;border-radius:4px;text-align:center}
.cart-action{border:0;border-radius:4px;padding:7px 10px;cursor:pointer}
.cart-update{background:#0d6efd;color:#fff}
.cart-delete{background:#dc3545;color:#fff}
.cart-summary{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:18px}
.cart-total{font-size:18px;font-weight:700}
.cart-empty{text-align:center;padding:35px 10px}
.cart-empty p{font-size:16px;color:#6c757d}
@media(max-width:700px){.cart-panel{padding:12px}.cart-wrap{padding:0 10px}.cart-summary{align-items:stretch}.cart-summary .btn-shop{width:100%;text-align:center}}
</style>
<section class="page-banner">
  <div>
    <h1>Keranjang Belanja</h1>
    <div class="crumb"><a href="<?php echo base_url(); ?>">Home</a> &nbsp;/&nbsp; <span>Keranjang</span></div>
  </div>
</section>
<main class="cart-wrap">
  <?php if ($this->session->flashdata('message')): ?>
    <div class="alert"><?php echo html_escape($this->session->flashdata('message')); ?></div>
  <?php endif; ?>
  <div class="cart-panel">
    <?php if (empty($items)): ?>
      <div class="cart-empty">
        <h2>Keranjang masih kosong</h2>
        <p>Silakan pilih produk terlebih dahulu sebelum melanjutkan belanja.</p>
        <a class="btn-shop" href="<?php echo base_url('produk'); ?>">Lihat Produk</a>
      </div>
    <?php else: ?>
      <div style="overflow-x:auto">
        <table class="cart-table">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Total</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td>
                  <div class="cart-product">
                    <?php if (!empty($item['gambar']) && is_file(FCPATH . 'uploads/produk/' . $item['gambar'])): ?>
                      <img src="<?php echo base_url('uploads/produk/' . rawurlencode($item['gambar'])); ?>" alt="<?php echo html_escape($item['nama']); ?>">
                    <?php else: ?>
                      <span style="display:inline-flex;width:64px;height:64px;align-items:center;justify-content:center;background:#f1f3f5;color:#6c757d;font-size:11px">Tanpa foto</span>
                    <?php endif; ?>
                    <strong><?php echo html_escape($item['nama']); ?></strong>
                  </div>
                </td>
                <td>Rp <?php echo number_format((float) $item['harga'], 0, ',', '.'); ?></td>
                <td>
                  <form class="cart-qty" action="<?php echo base_url('keranjang/ubah'); ?>" method="post">
                    <input type="hidden" name="id_keranjang_produk" value="<?php echo (int) $item['id_keranjang_produk']; ?>">
                    <input type="number" name="jumlah" min="1" max="<?php echo (int) $item['stok']; ?>" value="<?php echo (int) $item['jumlah']; ?>" required aria-label="Jumlah <?php echo html_escape($item['nama']); ?>">
                    <button class="cart-action cart-update" type="submit" title="Perbarui jumlah"><i class="fas fa-sync-alt"></i></button>
                  </form>
                </td>
                <td>Rp <?php echo number_format((float) $item['subtotal'], 0, ',', '.'); ?></td>
                <td>
                  <form action="<?php echo base_url('keranjang/hapus'); ?>" method="post" onsubmit="return confirm('Hapus produk ini dari keranjang?');">
                    <input type="hidden" name="id_keranjang_produk" value="<?php echo (int) $item['id_keranjang_produk']; ?>">
                    <button class="cart-action cart-delete" type="submit" title="Hapus produk"><i class="fas fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="cart-summary">
        <a class="btn-shop" href="<?php echo base_url('produk'); ?>">Lanjut Belanja</a>
        <div class="cart-total">Total Keseluruhan: Rp <?php echo number_format((float) $total, 0, ',', '.'); ?></div>
        <form action="<?php echo base_url('keranjang/checkout'); ?>" method="post" onsubmit="return confirm('Buat pesanan dari seluruh isi keranjang?');">
          <button class="btn-shop" type="submit" style="background:#198754;color:#fff">Checkout</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</main>
