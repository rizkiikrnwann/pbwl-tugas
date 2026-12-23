<section class="hero rounded-4 p-4 p-md-5 mb-5">
	<div class="row align-items-center g-4">
		<div class="col-12 col-lg-7">
			<span class="badge text-bg-primary mb-3"><i class="bi bi-droplet-fill me-1"></i> 100% Susu Kambing Murni</span>
			<h1 class="display-5 fw-bold">Milkkyy, susu kambing segar untuk keluarga sehat.</h1>
			<p class="lead text-secondary">
				Susu kambing pilihan dari peternakan lokal, diolah higienis dan dikemas segar
				setiap hari. Lembut di perut, kaya nutrisi, dan cocok untuk semua usia.
			</p>
			<div class="d-flex flex-wrap gap-2">
				<a href="#katalog" class="btn btn-primary btn-lg">
					<i class="bi bi-cup-straw me-1"></i> Lihat Produk
				</a>
				<a href="<?php echo URL; ?>/auth/login" class="btn btn-outline-secondary btn-lg">
					<i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
				</a>
			</div>
		</div>
		<div class="col-12 col-lg-5 text-center">
			<img src="<?php echo AST; ?>/img/milkkyy.png" class="hero-logo" alt="Milkkyy">
		</div>
	</div>
</section>

<section class="mb-5">
	<div class="row g-3 text-center">
		<div class="col-12 col-md-4">
			<div class="card border-0 shadow-sm h-100">
				<div class="card-body p-4">
					<i class="bi bi-droplet-fill fs-1 text-primary"></i>
					<h5 class="fw-bold mt-2">Segar &amp; Murni</h5>
					<p class="text-secondary mb-0">Tanpa campuran, langsung dari peternakan pilihan.</p>
				</div>
			</div>
		</div>
		<div class="col-12 col-md-4">
			<div class="card border-0 shadow-sm h-100">
				<div class="card-body p-4">
					<i class="bi bi-heart-fill fs-1 text-primary"></i>
					<h5 class="fw-bold mt-2">Baik untuk Tubuh</h5>
					<p class="text-secondary mb-0">Mudah dicerna dan kaya kalsium serta protein.</p>
				</div>
			</div>
		</div>
		<div class="col-12 col-md-4">
			<div class="card border-0 shadow-sm h-100">
				<div class="card-body p-4">
					<i class="bi bi-truck fs-1 text-primary"></i>
					<h5 class="fw-bold mt-2">Siap Antar</h5>
					<p class="text-secondary mb-0">Dikemas rapi dan dikirim dalam keadaan dingin.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="katalog">
	<h2 class="fw-bold mb-1">Produk Kami</h2>
	<p class="text-secondary mb-4">Pilihan susu kambing Milkkyy yang tersedia.</p>

	<?php if (count($data['rows']) == 0) { ?>
		<div class="alert alert-light border">
			<i class="bi bi-info-circle text-primary me-2"></i> Produk belum tersedia.
		</div>
	<?php } ?>

	<div class="row g-3">
		<?php foreach ($data['rows'] as $row) { ?>
			<div class="col-12 col-sm-6 col-lg-4">
				<div class="card border-0 shadow-sm h-100">
					<div class="card-body p-4">
						<div class="d-flex justify-content-between align-items-start mb-2">
							<i class="bi bi-cup-straw fs-2 text-primary"></i>
							<?php if ($row['produk_stok'] > 0) { ?>
								<span class="badge text-bg-success">Tersedia</span>
							<?php } else { ?>
								<span class="badge text-bg-secondary">Habis</span>
							<?php } ?>
						</div>
						<h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['produk_nama']); ?></h5>
						<p class="text-secondary mb-3"><?php echo htmlspecialchars($row['produk_ukuran']); ?></p>
						<div class="fs-5 fw-bold text-primary">Rp <?php echo number_format($row['produk_harga'], 0, ',', '.'); ?></div>
					</div>
				</div>
			</div>
		<?php } ?>
	</div>
</section>
