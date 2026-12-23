<div class="mb-4">
	<h2 class="fw-bold mb-1">Edit Pelanggan</h2>
	<p class="text-secondary mb-0">Perbarui data pelanggan.</p>
</div>

<div class="row">
	<div class="col-12 col-lg-7">
		<div class="card border-0 shadow-sm">
			<div class="card-body p-4">
				<form action="<?php echo URL; ?>/pelanggan/update" method="post">
					<input type="hidden" name="pelanggan_id" value="<?php echo $data['row']['pelanggan_id']; ?>">
					<div class="mb-3">
						<label for="pelanggan_nama" class="form-label">Nama</label>
						<input type="text" class="form-control" id="pelanggan_nama" name="pelanggan_nama" value="<?php echo htmlspecialchars($data['row']['pelanggan_nama']); ?>">
					</div>
					<div class="mb-3">
						<label for="pelanggan_telepon" class="form-label">No. Telepon</label>
						<input type="text" class="form-control" id="pelanggan_telepon" name="pelanggan_telepon" value="<?php echo htmlspecialchars($data['row']['pelanggan_telepon']); ?>">
					</div>
					<div class="mb-3">
						<label for="pelanggan_alamat" class="form-label">Alamat</label>
						<textarea class="form-control" id="pelanggan_alamat" name="pelanggan_alamat" rows="4"><?php echo htmlspecialchars($data['row']['pelanggan_alamat']); ?></textarea>
					</div>
					<div class="d-flex gap-2">
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-floppy me-1"></i> Update
						</button>
						<a href="<?php echo URL; ?>/pelanggan" class="btn btn-secondary">
							<i class="bi bi-x-circle me-1"></i> Batal
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
