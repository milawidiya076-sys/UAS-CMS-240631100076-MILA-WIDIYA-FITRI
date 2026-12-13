<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Satu view dipakai untuk TAMBAH dan EDIT.
 * - $mode = 'tambah' -> form kosong
 * - $mode = 'edit'   -> form terisi data lama ($item)
 * set_value() mempertahankan isian ketika validasi gagal.
 */
$lama = function ($kolom, $bawaan = '') use ($item) {
	return $item ? $item->$kolom : $bawaan;
};
?>

<section class="page-head">
	<div class="container">
		<p class="kicker reveal"><?= $mode === 'tambah' ? 'Entri Baru' : 'Revisi Entri #' . $item->id_pengeluaran ?></p>
		<h1 class="page-title reveal"><?= $mode === 'tambah' ? 'Catat <em>pengeluaran</em>' : 'Ubah <em>catatan</em>' ?></h1>
	</div>
</section>

<section class="form-section">
	<div class="container">
		<div class="row gx-4 gx-lg-5 gy-5">
			<div class="col-lg-7">
				<?= form_open($aksi, array('class' => 'form-editorial reveal', 'novalidate' => 'novalidate')) ?>

					<div class="row g-4">
						<div class="col-sm-6">
							<label for="tanggal" class="form-label">Tanggal <span class="req">*</span></label>
							<input type="date" id="tanggal" name="tanggal"
							       class="form-control <?= form_error('tanggal') ? 'is-invalid' : '' ?>"
							       value="<?= set_value('tanggal', $lama('tanggal', date('Y-m-d'))) ?>">
							<?= form_error('tanggal') ?>
						</div>

						<div class="col-sm-6">
							<label for="kategori" class="form-label">Kategori <span class="req">*</span></label>
							<select id="kategori" name="kategori"
							        class="form-select <?= form_error('kategori') ? 'is-invalid' : '' ?>">
								<option value="">&mdash; Pilih kategori &mdash;</option>
								<?php foreach ($kategori_list as $k): ?>
									<option value="<?= html_escape($k) ?>" <?= set_select('kategori', $k, $lama('kategori') === $k) ?>>
										<?= html_escape($k) ?>
									</option>
								<?php endforeach; ?>
							</select>
							<?= form_error('kategori') ?>
						</div>

						<div class="col-12">
							<label for="keterangan" class="form-label">Keterangan <span class="req">*</span></label>
							<input type="text" id="keterangan" name="keterangan" maxlength="255"
							       placeholder="Contoh: Fotokopi modul praktikum"
							       class="form-control <?= form_error('keterangan') ? 'is-invalid' : '' ?>"
							       value="<?= set_value('keterangan', $lama('keterangan')) ?>">
							<?= form_error('keterangan') ?>
						</div>

						<div class="col-sm-6">
							<label for="nominal" class="form-label">Nominal (Rp) <span class="req">*</span></label>
							<input type="number" id="nominal" name="nominal" min="1" step="1" inputmode="numeric"
							       placeholder="15000"
							       class="form-control mono <?= form_error('nominal') ? 'is-invalid' : '' ?>"
							       value="<?= set_value('nominal', $lama('nominal')) ?>">
							<?= form_error('nominal') ?>
						</div>
					</div>

					<div class="form-actions">
						<button type="submit" class="btn btn-maroon">
							<?= $mode === 'tambah' ? 'Simpan Catatan' : 'Simpan Perubahan' ?>
						</button>
						<a href="<?= site_url('pengeluaran') ?>" class="btn btn-line">Batal</a>
					</div>

				<?= form_close() ?>
			</div>

			<aside class="col-lg-5">
				<div class="side-note reveal" style="--delay: .12s">
					<p class="kicker">Panduan Pengisian</p>
					<ol>
						<li>Kolom bertanda <span class="req">*</span> wajib diisi.</li>
						<li>Tulis nominal tanpa titik, misalnya <span class="mono">15000</span>.</li>
						<li>Pilih kategori yang paling dekat dengan jenis pengeluaran.</li>
					</ol>
				</div>
			</aside>
		</div>
	</div>
</section>
