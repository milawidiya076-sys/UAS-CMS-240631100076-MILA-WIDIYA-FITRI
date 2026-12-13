<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- ============ HERO ============ -->
<section class="hero">
	<div class="container">
		<div class="row gx-4 gx-lg-5 gy-5 align-items-end">
			<div class="col-lg-8">
				<p class="kicker reveal">Edisi <?= bulan_indo(date('Y-m-d')) ?> &middot; Rubrik Keuangan</p>
				<h1 class="display-head">
					<span class="line"><span>Setiap rupiah</span></span>
					<span class="line"><span>punya <em>cerita.</em></span></span>
				</h1>
			</div>
			<div class="col-lg-4">
				<p class="lead-text reveal">
					Jurnal Saku Widiya membantu mahasiswa mencatat pengeluaran harian, mulai dari nasi kantin,
					fotokopi modul, sampai bayar kos, agar akhir bulan tidak lagi terasa misterius.
				</p>
				<div class="d-flex flex-wrap gap-2 reveal">
					<a href="<?= site_url('pengeluaran/tambah') ?>" class="btn btn-maroon">Mulai Mencatat</a>
					<a href="<?= site_url('pengeluaran') ?>" class="btn btn-line">Buka Buku Catatan &rarr;</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ============ ANGKA UTAMA ============ -->
<section class="figures">
	<div class="container">
		<div class="row g-0">
			<div class="col-md-4 figure-cell reveal">
				<p class="kicker">Bulan ini</p>
				<p class="figure-num" data-count="<?= $total_bulan_ini ?>" data-prefix="Rp "><?= rupiah($total_bulan_ini) ?></p>
				<p class="figure-note">Total pengeluaran <?= bulan_indo(date('Y-m-d')) ?></p>
			</div>
			<div class="col-md-4 figure-cell reveal" style="--delay: .12s">
				<p class="kicker">Tercatat</p>
				<p class="figure-num" data-count="<?= $jumlah_catatan ?>"><?= $jumlah_catatan ?></p>
				<p class="figure-note">Catatan di dalam buku</p>
			</div>
			<div class="col-md-4 figure-cell reveal" style="--delay: .24s">
				<p class="kicker">Paling boros</p>
				<p class="figure-num figure-word"><?= $kategori_atas ? html_escape($kategori_atas->kategori) : '&mdash;' ?></p>
				<p class="figure-note">
					<?= $kategori_atas ? rupiah($kategori_atas->total) . ' dari ' . $kategori_atas->jumlah . ' catatan' : 'Belum ada data' ?>
				</p>
			</div>
		</div>
	</div>
</section>

<!-- ============ PENGANTAR (gaya artikel) ============ -->
<section class="essay">
	<div class="container">
		<div class="row gx-4 gx-lg-5 gy-5">
			<div class="col-lg-4">
				<p class="kicker reveal">Catatan Redaksi</p>
				<h2 class="section-head reveal">Uang saku jarang hilang. Ia hanya tidak dicatat.</h2>
			</div>
			<div class="col-lg-8">
				<div class="essay-columns reveal">
					<p class="dropcap">
						Banyak mahasiswa merasa uang sakunya cepat habis tanpa tahu ke mana perginya.
						Pengeluaran kecil seperti kopi, parkir, dan print tugas sering terlupa,
						padahal jika dijumlah dalam sebulan nilainya cukup besar.
					</p>
					<p>
						Aplikasi ini hadir sebagai buku catatan digital yang sederhana. Setiap pengeluaran
						dicatat lengkap dengan tanggal, kategori, keterangan, dan nominal, lalu disimpan
						di database sehingga bisa ditinjau, diubah, atau dihapus kapan saja.
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ============ RUBRIK / FITUR ============ -->
<section class="rubrik">
	<div class="container">
		<div class="rubrik-head reveal">
			<p class="kicker">Daftar Isi</p>
			<h2 class="section-head">Tiga kebiasaan kecil</h2>
		</div>
		<div class="row g-0">
			<article class="col-md-4 rubrik-item reveal">
				<span class="rubrik-no">01</span>
				<h3>Catat</h3>
				<p>Isi tanggal, kategori, keterangan, dan nominal. Kolom wajib dicek agar tidak ada yang kosong.</p>
				<a href="<?= site_url('pengeluaran/tambah') ?>">Tambah catatan &rarr;</a>
			</article>
			<article class="col-md-4 rubrik-item reveal" style="--delay: .12s">
				<span class="rubrik-no">02</span>
				<h3>Tinjau</h3>
				<p>Lihat semua catatan dalam satu tabel, saring per kategori, dan baca totalnya secara langsung.</p>
				<a href="<?= site_url('pengeluaran') ?>">Lihat buku catatan &rarr;</a>
			</article>
			<article class="col-md-4 rubrik-item reveal" style="--delay: .24s">
				<span class="rubrik-no">03</span>
				<h3>Rapikan</h3>
				<p>Salah ketik nominal? Ubah catatannya. Tidak perlu lagi? Hapus setelah konfirmasi.</p>
				<a href="<?= site_url('pengeluaran') ?>">Kelola catatan &rarr;</a>
			</article>
		</div>
	</div>
</section>

<!-- ============ ANATOMI PENGELUARAN ============ -->
<section class="anatomy">
	<div class="container">
		<div class="row gx-4 gx-lg-5 gy-5">
			<div class="col-lg-4">
				<p class="kicker reveal">Infografik</p>
				<h2 class="section-head reveal">Anatomi pengeluaran</h2>
				<p class="reveal">Porsi tiap kategori dari seluruh catatan, sebesar <strong><?= rupiah($total_semua) ?></strong>.</p>
			</div>
			<div class="col-lg-8">
				<?php if (empty($ringkasan)): ?>
					<p class="empty-note">Belum ada catatan. Infografik akan muncul setelah data pertama ditambahkan.</p>
				<?php else: ?>
					<ul class="bars">
						<?php foreach ($ringkasan as $i => $r):
							$persen = $total_semua > 0 ? round($r->total / $total_semua * 100) : 0; ?>
							<li class="bar-row reveal" style="--delay: <?= $i * 0.08 ?>s">
								<div class="bar-label">
									<span><?= html_escape($r->kategori) ?></span>
									<span class="mono"><?= rupiah($r->total) ?> &middot; <?= $persen ?>%</span>
								</div>
								<div class="bar-track"><span class="bar-fill <?= $i === 0 ? 'is-top' : '' ?>" style="--w: <?= $persen ?>%"></span></div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- ============ CATATAN TERBARU ============ -->
<section class="latest">
	<div class="container">
		<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4 reveal">
			<div>
				<p class="kicker">Terbit Terakhir</p>
				<h2 class="section-head mb-0">Catatan terbaru</h2>
			</div>
			<a class="btn btn-line" href="<?= site_url('pengeluaran') ?>">Semua catatan &rarr;</a>
		</div>

		<?php if (empty($terbaru)): ?>
			<p class="empty-note">Belum ada catatan.</p>
		<?php else: ?>
			<div class="row g-4">
				<?php foreach ($terbaru as $i => $t): ?>
					<article class="col-md-4 reveal" style="--delay: <?= $i * 0.12 ?>s">
						<div class="entry-card">
							<p class="entry-meta"><?= tanggal_indo($t->tanggal) ?> &middot; <?= html_escape($t->kategori) ?></p>
							<h3 class="entry-title"><?= html_escape($t->keterangan) ?></h3>
							<p class="entry-amount"><?= rupiah($t->nominal) ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- ============ KUTIPAN ============ -->
<section class="pullquote">
	<div class="container">
		<blockquote class="reveal">
			<p>&ldquo;Hal kecil yang dicatat setiap hari akan menjadi gambaran besar di akhir bulan.&rdquo;</p>
			<footer>Prinsip redaksi Jurnal Saku Widiya</footer>
		</blockquote>
	</div>
</section>

<!-- ============ AJAKAN ============ -->
<section class="cta">
	<div class="container text-center reveal">
		<p class="kicker">Halaman Kosong Menunggu</p>
		<h2 class="display-sm">Catat pengeluaran pertamamu hari ini.</h2>
		<a href="<?= site_url('pengeluaran/tambah') ?>" class="btn btn-maroon btn-lg mt-3">+ Catat Pengeluaran</a>
	</div>
</section>
