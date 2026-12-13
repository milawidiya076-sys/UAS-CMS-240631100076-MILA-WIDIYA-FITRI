<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<section class="page-head">
	<div class="container">
		<p class="kicker reveal">Arsip &middot; <?= $kategori_aktif ? html_escape($kategori_aktif) : 'Semua Kategori' ?></p>
		<div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
			<h1 class="page-title reveal">Buku <em>Catatan</em></h1>
			<a href="<?= site_url('pengeluaran/tambah') ?>" class="btn btn-maroon reveal">+ Catat Pengeluaran</a>
		</div>
	</div>
</section>

<section class="ledger">
	<div class="container">

		<!-- Ringkasan -->
		<div class="ledger-summary reveal">
			<div>
				<span class="kicker">Total</span>
				<span class="ledger-total"><?= rupiah($total) ?></span>
			</div>
			<div>
				<span class="kicker">Jumlah catatan</span>
				<span class="ledger-total"><?= $jumlah ?></span>
			</div>
		</div>

		<!-- Filter kategori -->
		<nav class="filter-chips reveal" aria-label="Saring berdasarkan kategori">
			<a href="<?= site_url('pengeluaran') ?>" class="chip <?= ! $kategori_aktif ? 'active' : '' ?>">Semua</a>
			<?php foreach ($kategori_list as $k): ?>
				<a href="<?= site_url('pengeluaran') . '?kategori=' . urlencode($k) ?>"
				   class="chip <?= $kategori_aktif === $k ? 'active' : '' ?>"><?= html_escape($k) ?></a>
			<?php endforeach; ?>
		</nav>

		<!-- Tabel data -->
		<?php if (empty($daftar)): ?>
			<div class="empty-note reveal">
				Belum ada catatan<?= $kategori_aktif ? ' untuk kategori ini' : '' ?>.
				<a href="<?= site_url('pengeluaran/tambah') ?>">Tambahkan sekarang &rarr;</a>
			</div>
		<?php else: ?>
			<div class="table-responsive reveal">
				<table class="table table-ledger align-middle">
					<thead>
						<tr>
							<th scope="col">No</th>
							<th scope="col">Tanggal</th>
							<th scope="col">Kategori</th>
							<th scope="col">Keterangan</th>
							<th scope="col" class="text-end">Nominal</th>
							<th scope="col" class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 1; foreach ($daftar as $row): ?>
							<tr>
								<td class="mono text-muted-ink"><?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></td>
								<td class="text-nowrap"><?= tanggal_indo($row->tanggal) ?></td>
								<td><span class="tag"><?= html_escape($row->kategori) ?></span></td>
								<td class="cell-desc"><?= html_escape($row->keterangan) ?></td>
								<td class="text-end mono text-nowrap"><?= rupiah($row->nominal) ?></td>
								<td class="text-end text-nowrap">
									<a href="<?= site_url('pengeluaran/edit/' . $row->id_pengeluaran) ?>" class="btn btn-sm btn-line">Ubah</a>
									<button type="button" class="btn btn-sm btn-danger-line"
									        data-bs-toggle="modal" data-bs-target="#modalHapus"
									        data-url="<?= site_url('pengeluaran/hapus/' . $row->id_pengeluaran) ?>"
									        data-nama="<?= html_escape($row->keterangan) ?>">Hapus</button>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- Modal konfirmasi hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulModalHapus" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content modal-editorial">
			<div class="modal-header">
				<h2 class="modal-title" id="judulModalHapus">Hapus catatan?</h2>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
			</div>
			<div class="modal-body">
				Catatan <strong id="hapusNama">ini</strong> akan dihapus permanen dari database
				dan tidak bisa dikembalikan.
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-line" data-bs-dismiss="modal">Batal</button>
				<form method="post" action="" id="formHapus" class="m-0">
					<button type="submit" class="btn btn-maroon">Ya, hapus</button>
				</form>
			</div>
		</div>
	</div>
</div>
