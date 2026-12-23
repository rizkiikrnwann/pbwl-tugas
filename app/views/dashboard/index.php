<div class="mb-4">
	<h2 class="fw-bold mb-1">Dashboard</h2>
	<p class="text-secondary mb-0">Ringkasan toko susu kambing Milkkyy.</p>
</div>

<div class="alert alert-primary d-flex align-items-center" role="alert">
	<i class="bi bi-droplet-fill fs-4 me-3"></i>
	<div>Selamat datang, <?php echo htmlspecialchars($_SESSION['user_namalengkap']); ?>, di panel admin Milkkyy.</div>
</div>

<div class="row g-3">
	<div class="col-6 col-lg-3">
		<div class="card border-0 shadow-sm h-100">
			<div class="card-body d-flex align-items-center gap-3">
				<i class="bi bi-box-seam fs-1 text-primary"></i>
				<div>
					<div class="text-secondary small">Jenis Produk</div>
					<div class="fs-3 fw-bold"><?php echo $data['ringkasan']['produk']; ?></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-6 col-lg-3">
		<div class="card border-0 shadow-sm h-100">
			<div class="card-body d-flex align-items-center gap-3">
				<i class="bi bi-cup-straw fs-1 text-primary"></i>
				<div>
					<div class="text-secondary small">Total Stok</div>
					<div class="fs-3 fw-bold"><?php echo $data['ringkasan']['stok']; ?></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-6 col-lg-3">
		<div class="card border-0 shadow-sm h-100">
			<div class="card-body d-flex align-items-center gap-3">
				<i class="bi bi-people fs-1 text-primary"></i>
				<div>
					<div class="text-secondary small">Pelanggan</div>
					<div class="fs-3 fw-bold"><?php echo $data['ringkasan']['pelanggan']; ?></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-6 col-lg-3">
		<div class="card border-0 shadow-sm h-100">
			<div class="card-body d-flex align-items-center gap-3">
				<i class="bi bi-truck fs-1 text-primary"></i>
				<div>
					<div class="text-secondary small">Supplier</div>
					<div class="fs-3 fw-bold"><?php echo $data['ringkasan']['supplier']; ?></div>
				</div>
			</div>
		</div>
	</div>
</div>
