<div class="mb-4">
	<h2 class="fw-bold mb-1">Edit Supplier</h2>
	<p class="text-secondary mb-0">Perbarui data supplier.</p>
</div>

<div class="row">
	<div class="col-12 col-lg-7">
		<div class="card border-0 shadow-sm">
			<div class="card-body p-4">
				<form action="<?php echo URL; ?>/supplier/update" method="post">
					<input type="hidden" name="supplier_id" value="<?php echo $data['row']['supplier_id']; ?>">
					<div class="mb-3">
						<label for="supplier_nama" class="form-label">Nama Peternakan</label>
						<input type="text" class="form-control" id="supplier_nama" name="supplier_nama" value="<?php echo htmlspecialchars($data['row']['supplier_nama']); ?>">
					</div>
					<div class="mb-3">
						<label for="supplier_kontak" class="form-label">Kontak / Telepon</label>
						<input type="text" class="form-control" id="supplier_kontak" name="supplier_kontak" value="<?php echo htmlspecialchars($data['row']['supplier_kontak']); ?>">
					</div>
					<div class="mb-3">
						<label for="supplier_alamat" class="form-label">Alamat</label>
						<textarea class="form-control" id="supplier_alamat" name="supplier_alamat" rows="4"><?php echo htmlspecialchars($data['row']['supplier_alamat']); ?></textarea>
					</div>
					<div class="d-flex gap-2">
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-floppy me-1"></i> Update
						</button>
						<a href="<?php echo URL; ?>/supplier" class="btn btn-secondary">
							<i class="bi bi-x-circle me-1"></i> Batal
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
