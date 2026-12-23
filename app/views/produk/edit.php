<div class="mb-4">
	<h2 class="fw-bold mb-1">Edit Produk</h2>
	<p class="text-secondary mb-0">Perbarui data produk.</p>
</div>

<div class="row">
	<div class="col-12 col-lg-7">
		<div class="card border-0 shadow-sm">
			<div class="card-body p-4">
				<form action="<?php echo URL; ?>/produk/update" method="post">
					<input type="hidden" name="produk_id" value="<?php echo $data['row']['produk_id']; ?>">
					<div class="mb-3">
						<label for="produk_kode" class="form-label">Kode Produk</label>
						<input type="text" class="form-control" id="produk_kode" name="produk_kode" value="<?php echo htmlspecialchars($data['row']['produk_kode']); ?>">
					</div>
					<div class="mb-3">
						<label for="produk_nama" class="form-label">Nama Produk</label>
						<input type="text" class="form-control" id="produk_nama" name="produk_nama" value="<?php echo htmlspecialchars($data['row']['produk_nama']); ?>">
					</div>
					<div class="mb-3">
						<label for="produk_ukuran" class="form-label">Ukuran (contoh: 250 ml)</label>
						<input type="text" class="form-control" id="produk_ukuran" name="produk_ukuran" value="<?php echo htmlspecialchars($data['row']['produk_ukuran']); ?>">
					</div>
					<div class="mb-3">
						<label for="produk_harga" class="form-label">Harga (Rp)</label>
						<input type="number" class="form-control" id="produk_harga" name="produk_harga" min="0" value="<?php echo htmlspecialchars($data['row']['produk_harga']); ?>">
					</div>
					<div class="mb-3">
						<label for="produk_stok" class="form-label">Stok</label>
						<input type="number" class="form-control" id="produk_stok" name="produk_stok" min="0" value="<?php echo htmlspecialchars($data['row']['produk_stok']); ?>">
					</div>
					<div class="d-flex gap-2">
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-floppy me-1"></i> Update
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
