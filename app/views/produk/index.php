<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
	<div>
		<h2 class="fw-bold mb-1">Produk</h2>
		<p class="text-secondary mb-0">Daftar produk susu kambing Milkkyy.</p>
	</div>
	<a href="<?php echo URL; ?>/produk/input" class="btn btn-primary align-self-start">
		<i class="bi bi-plus-circle me-1"></i> Input Produk
	</a>
</div>

<div class="card border-0 shadow-sm">
	<div class="table-responsive">
		<table class="table table-hover align-middle mb-0">
			<thead class="table-light">
				<tr>
					<th>NO</th>
					<th>KODE</th>
					<th>NAMA PRODUK</th>
					<th>UKURAN</th>
					<th>HARGA</th>
					<th>STOK</th>
					<th>AKSI</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($data['rows'] as $row) { ?>
					<tr>
						<td><?php echo $row['produk_id']; ?></td>
						<td><?php echo htmlspecialchars($row['produk_kode']); ?></td>
						<td><?php echo htmlspecialchars($row['produk_nama']); ?></td>
						<td><?php echo htmlspecialchars($row['produk_ukuran']); ?></td>
						<td>Rp <?php echo number_format($row['produk_harga'], 0, ',', '.'); ?></td>
						<td><?php echo htmlspecialchars($row['produk_stok']); ?></td>
						<td>
							<div class="d-flex gap-2">
								<a href="<?php echo URL; ?>/produk/edit/<?php echo $row['produk_id']; ?>" class="btn btn-warning btn-sm">
									<i class="bi bi-pencil-square"></i> Edit
								</a>
								<a href="<?php echo URL; ?>/produk/delete/<?php echo $row['produk_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">
									<i class="bi bi-trash"></i> Delete
								</a>
							</div>
						</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>
