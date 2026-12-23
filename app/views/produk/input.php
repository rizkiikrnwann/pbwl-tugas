<div class="mb-4">
	<h2 class="fw-bold mb-1">Input Produk</h2>
	<p class="text-secondary mb-0">Masukkan produk susu baru.</p>
</div>

<div class="row">
	<div class="col-12 col-lg-7">
		<div class="card border-0 shadow-sm">
			<div class="card-body p-4">
				<form action="<?php echo URL; ?>/produk/simpan" method="post">
					<div class="mb-3">
						<label for="produk_kode" class="form-label">Kode Produk</label>
						<input type="text" class="form-control" id="produk_kode" name="produk_kode">
					</div>
					<div class="mb-3">
						<label for="produk_nama" class="form-label">Nama Produk</label>
						<input type="text" class="form-control" id="produk_nama" name="produk_nama">
					</div>
					<div class="mb-3">
						<label for="produk_ukuran" class="form-label">Ukuran (contoh: 250 ml)</label>
						<input type="text" class="form-control" id="produk_ukuran" name="produk_ukuran">
					</div>
					<div class="mb-3">
						<label for="produk_harga" class="form-label">Harga (Rp)</label>
						<input type="number" class="form-control" id="produk_harga" name="produk_harga" min="0">
					</div>
					<div class="mb-3">
						<label for="produk_stok" class="form-label">Stok</label>
						<input type="number" class="form-control" id="produk_stok" name="produk_stok" min="0">
					</div>
					<div class="d-flex gap-2">
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-floppy me-1"></i> Simpan
						</button>
						<a href="<?php echo URL; ?>/produk" class="btn btn-secondary">
							<i class="bi bi-x-circle me-1"></i> Batal
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
