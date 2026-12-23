<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
	<div>
		<h2 class="fw-bold mb-1">Pelanggan</h2>
		<p class="text-secondary mb-0">Daftar pelanggan Milkkyy.</p>
	</div>
	<a href="<?php echo URL; ?>/pelanggan/input" class="btn btn-primary align-self-start">
		<i class="bi bi-person-plus me-1"></i> Input Pelanggan
	</a>
</div>

<div class="card border-0 shadow-sm">
	<div class="table-responsive">
		<table class="table table-hover align-middle mb-0">
			<thead class="table-light">
				<tr>
					<th>NO</th>
					<th>NAMA</th>
					<th>TELEPON</th>
					<th>ALAMAT</th>
					<th>AKSI</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($data['rows'] as $row) { ?>
					<tr>
						<td><?php echo $row['pelanggan_id']; ?></td>
						<td><?php echo htmlspecialchars($row['pelanggan_nama']); ?></td>
						<td><?php echo htmlspecialchars($row['pelanggan_telepon']); ?></td>
						<td><?php echo htmlspecialchars($row['pelanggan_alamat']); ?></td>
						<td>
							<div class="d-flex gap-2">
								<a href="<?php echo URL; ?>/pelanggan/edit/<?php echo $row['pelanggan_id']; ?>" class="btn btn-warning btn-sm">
									<i class="bi bi-pencil-square"></i> Edit
								</a>
								<a href="<?php echo URL; ?>/pelanggan/delete/<?php echo $row['pelanggan_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">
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
