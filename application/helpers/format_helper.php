<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper format tampilan.
 * Dimuat otomatis lewat application/config/autoload.php
 */

if ( ! function_exists('rupiah'))
{
	/**
	 * Mengubah angka menjadi format Rupiah.
	 * Contoh: rupiah(15000) -> "Rp 15.000"
	 */
	function rupiah($angka)
	{
		return 'Rp ' . number_format((float) $angka, 0, ',', '.');
	}
}

if ( ! function_exists('tanggal_indo'))
{
	/**
	 * Mengubah tanggal "2026-12-12" menjadi "12 Desember 2026".
	 */
	function tanggal_indo($tanggal)
	{
		$bulan = array(
			1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
			'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
		);

		$waktu = strtotime($tanggal);
		if ($waktu === FALSE)
		{
			return $tanggal;
		}

		return date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu)] . ' ' . date('Y', $waktu);
	}
}

if ( ! function_exists('bulan_indo'))
{
	/**
	 * Nama bulan + tahun, contoh: "Desember 2026".
	 */
	function bulan_indo($tanggal)
	{
		$hasil = explode(' ', tanggal_indo($tanggal));
		return $hasil[1] . ' ' . $hasil[2];
	}
}
