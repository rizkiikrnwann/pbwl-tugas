<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
	<div>
		<h2 class="fw-bold mb-1">Supplier</h2>
		<p class="text-secondary mb-0">Daftar peternakan kambing pemasok susu.</p>
	</div>
	<a href="<?php echo URL; ?>/supplier/input" class="btn btn-primary align-self-start">
		<i class="bi bi-plus-circle me-1"></i> Input Supplier
	</a>
</div>

<div class="card border-0 shadow-sm">
	<div class="table-responsive">
		<table class="table table-hover align-middle mb-0">
			<thead class="table-light">
				<tr>
					<th>NO</th>
					<th>PETERNAKAN</th>
					<th>KONTAK</th>
					<th>ALAMAT</th>
					<th>AKSI</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($data['rows'] as $row) { ?>
					<tr>
						<td><?php echo $row['supplier_id']; ?></td>
						<td><?php echo htmlspecialchars($row['supplier_nama']); ?></td>
						<td><?php echo htmlspecialchars($row['supplier_kontak']); ?></td>
						<td><?php echo htmlspecialchars($row['supplier_alamat']); ?></td>
						<td>
							<div class="d-flex gap-2">
								<a href="<?php echo URL; ?>/supplier/edit/<?php echo $row['supplier_id']; ?>" class="btn btn-warning btn-sm">
									<i class="bi bi-pencil-square"></i> Edit
								</a>
								<a href="<?php echo URL; ?>/supplier/delete/<?php echo $row['supplier_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">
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
