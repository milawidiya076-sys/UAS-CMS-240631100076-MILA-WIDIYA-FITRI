<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MODEL — semua urusan dengan tabel `pengeluaran` ada di sini.
 * Controller tidak menulis query sendiri; ia cukup memanggil method model.
 */
class Pengeluaran_model extends CI_Model {

	private $tabel = 'pengeluaran';

	/** Daftar kategori yang boleh dipilih di form. */
	public $kategori_list = array(
		'Makan & Minum',
		'Transportasi',
		'Kos & Tagihan',
		'Akademik',
		'Hiburan',
		'Lainnya',
	);

	public function __construct()
	{
		parent::__construct();
	}

	// ---------------------------------------------------------------
	// READ
	// ---------------------------------------------------------------

	/** Ambil semua data (bisa difilter per kategori), terbaru di atas. */
	public function get_all($kategori = NULL)
	{
		if ( ! empty($kategori))
		{
			$this->db->where('kategori', $kategori);
		}

		$this->db->order_by('tanggal', 'DESC');
		$this->db->order_by('id_pengeluaran', 'DESC');

		return $this->db->get($this->tabel)->result();
	}

	/** Ambil satu baris berdasarkan primary key. NULL jika tidak ada. */
	public function get_by_id($id)
	{
		return $this->db->get_where($this->tabel, array('id_pengeluaran' => $id))->row();
	}

	/** Jumlah nominal (bisa difilter per kategori). */
	public function total($kategori = NULL)
	{
		if ( ! empty($kategori))
		{
			$this->db->where('kategori', $kategori);
		}

		$this->db->select_sum('nominal');
		$hasil = $this->db->get($this->tabel)->row();

		return (int) $hasil->nominal;
	}

	/** Banyaknya catatan (bisa difilter per kategori). */
	public function hitung($kategori = NULL)
	{
		if ( ! empty($kategori))
		{
			$this->db->where('kategori', $kategori);
		}

		return $this->db->count_all_results($this->tabel);
	}

	/** Total pengeluaran pada bulan berjalan. */
	public function total_bulan_ini()
	{
		$this->db->select_sum('nominal');
		$this->db->where('YEAR(tanggal)', date('Y'), FALSE);
		$this->db->where('MONTH(tanggal)', date('n'), FALSE);
		$hasil = $this->db->get($this->tabel)->row();

		return (int) $hasil->nominal;
	}

	/** Total per kategori, diurutkan dari yang terbesar. */
	public function ringkasan_kategori()
	{
		$this->db->select('kategori, SUM(nominal) AS total, COUNT(*) AS jumlah');
		$this->db->group_by('kategori');
		$this->db->order_by('total', 'DESC');

		return $this->db->get($this->tabel)->result();
	}

	/** Beberapa catatan paling baru (untuk halaman utama). */
	public function terbaru($batas = 3)
	{
		$this->db->order_by('tanggal', 'DESC');
		$this->db->order_by('id_pengeluaran', 'DESC');
		$this->db->limit($batas);

		return $this->db->get($this->tabel)->result();
	}

	// ---------------------------------------------------------------
	// CREATE, UPDATE, DELETE
	// ---------------------------------------------------------------

	public function insert($data)
	{
		return $this->db->insert($this->tabel, $data);
	}

	public function update($id, $data)
	{
		$this->db->where('id_pengeluaran', $id);
		return $this->db->update($this->tabel, $data);
	}

	public function delete($id)
	{
		$this->db->where('id_pengeluaran', $id);
		return $this->db->delete($this->tabel);
	}

/** Total per kategori khusus bulan berjalan. */
public function ringkasan_kategori_bulan_ini()
{
	$this->db->select('kategori, SUM(nominal) AS total, COUNT(*) AS jumlah');
	$this->db->where('YEAR(tanggal)', date('Y'), FALSE);
	$this->db->where('MONTH(tanggal)', date('n'), FALSE);
	$this->db->group_by('kategori');
	$this->db->order_by('total', 'DESC');

	return $this->db->get($this->tabel)->result();
	}
}
