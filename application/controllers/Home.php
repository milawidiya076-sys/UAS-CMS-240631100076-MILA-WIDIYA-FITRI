<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER halaman utama (landing page).
 * Mengambil ringkasan dari model lalu mengirimnya ke view home/index.
 */
class Home extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pengeluaran_model');
	}

	public function index()
	{
		$ringkasan       = $this->Pengeluaran_model->ringkasan_kategori();
$ringkasan_bulan = $this->Pengeluaran_model->ringkasan_kategori_bulan_ini();

$data = array(
	'title'           => 'Beranda',
	'active'          => 'home',
	'total_semua'     => $this->Pengeluaran_model->total(),
	'jumlah_catatan'  => $this->Pengeluaran_model->hitung(),
	'total_bulan_ini' => $this->Pengeluaran_model->total_bulan_ini(),
	'ringkasan'       => $ringkasan,
	'kategori_atas'   => ! empty($ringkasan_bulan) ? $ringkasan_bulan[0] : NULL,
	'terbaru'         => $this->Pengeluaran_model->terbaru(3),
);

		$this->load->view('templates/header', $data);
		$this->load->view('home/index', $data);
		$this->load->view('templates/footer', $data);
	}
}
