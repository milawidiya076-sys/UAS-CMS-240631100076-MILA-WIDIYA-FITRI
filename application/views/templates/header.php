<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($title) ?> · Jurnal Saku Widiya</title>

	<!-- Font editorial: Fraunces (judul), Newsreader (isi), IBM Plex Mono (angka & label) -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- Gaya sendiri -->
	<link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">

	<!-- Tanda bahwa JavaScript aktif (dipakai untuk animasi scroll) -->
	<script>document.documentElement.classList.add('js');</script>
</head>
<body>

<div class="scroll-progress" aria-hidden="true"><span></span></div>

<header class="masthead" id="masthead">
	<div class="masthead-strip">
		<div class="container d-flex justify-content-between">
			<span>Vol. 01 &mdash; <?= tanggal_indo(date('Y-m-d')) ?></span>
			<span class="d-none d-sm-inline">Catatan Pengeluaran Mahasiswa</span>
		</div>
	</div>

	<nav class="navbar navbar-expand-md">
		<div class="container">
			<a class="brand" href="<?= site_url() ?>">Jurnal Saku <em>Widiya</em></a>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
			        aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
				<span class="burger"></span>
			</button>

			<div class="collapse navbar-collapse" id="menuUtama">
				<ul class="navbar-nav ms-auto align-items-md-center">
					<li class="nav-item">
						<a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= site_url() ?>">Beranda</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?= $active === 'pengeluaran' ? 'active' : '' ?>" href="<?= site_url('pengeluaran') ?>">Buku Catatan</a>
					</li>
					<li class="nav-item ms-md-3 mt-2 mt-md-0">
						<a class="btn btn-maroon" href="<?= site_url('pengeluaran/tambah') ?>">+ Catat Pengeluaran</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>
</header>

<?php if ($this->session->flashdata('sukses')): ?>
	<div class="container mt-4">
		<div class="alert alert-editorial alert-dismissible fade show" role="alert">
			<span class="alert-label">Berhasil</span>
			<?= html_escape($this->session->flashdata('sukses')) ?>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
		</div>
	</div>
<?php endif; ?>

<main>
