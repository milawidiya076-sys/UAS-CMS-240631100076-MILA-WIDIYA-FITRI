<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER Pengeluaran — mengatur alur CRUD.
 *
 *   index()      -> READ   : daftar data
 *   tambah()     -> CREATE : form + simpan data baru
 *   edit($id)    -> UPDATE : form + simpan perubahan
 *   hapus($id)   -> DELETE : hapus data (hanya lewat POST dari modal konfirmasi)
 */
class Pengeluaran extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pengeluaran_model');
	}

	// ---------------------------------------------------------------
	// READ
	// ---------------------------------------------------------------
	public function index()
	{
		$kategori = $this->input->get('kategori', TRUE);

		// Abaikan filter yang tidak ada di daftar kategori
		if ( ! in_array($kategori, $this->Pengeluaran_model->kategori_list, TRUE))
		{
			$kategori = NULL;
		}

		$data = array(
			'title'          => 'Buku Catatan',
			'active'         => 'pengeluaran',
			'daftar'         => $this->Pengeluaran_model->get_all($kategori),
			'total'          => $this->Pengeluaran_model->total($kategori),
			'jumlah'         => $this->Pengeluaran_model->hitung($kategori),
			'kategori_list'  => $this->Pengeluaran_model->kategori_list,
			'kategori_aktif' => $kategori,
		);

		$this->load->view('templates/header', $data);
		$this->load->view('pengeluaran/index', $data);
		$this->load->view('templates/footer', $data);
	}

	// ---------------------------------------------------------------
	// CREATE
	// ---------------------------------------------------------------
	public function tambah()
	{
		$this->_aturan_validasi();

		// Form pertama kali dibuka ATAU validasi gagal -> tampilkan form
		if ($this->form_validation->run() === FALSE)
		{
			$data = array(
				'title'         => 'Catat Pengeluaran',
				'active'        => 'tambah',
				'mode'          => 'tambah',
				'aksi'          => site_url('pengeluaran/tambah'),
				'item'          => NULL,
				'kategori_list' => $this->Pengeluaran_model->kategori_list,
			);

			$this->load->view('templates/header', $data);
			$this->load->view('pengeluaran/form', $data);
			$this->load->view('templates/footer', $data);
			return;
		}

		// Validasi lolos -> simpan ke database
		$this->Pengeluaran_model->insert($this->_data_dari_form());
		$this->session->set_flashdata('sukses', 'Catatan pengeluaran baru berhasil ditambahkan.');
		redirect('pengeluaran');
	}

	// ---------------------------------------------------------------
	// UPDATE
	// ---------------------------------------------------------------
	public function edit($id = NULL)
	{
		$item = $this->Pengeluaran_model->get_by_id($id);
		if ( ! $item)
		{
			show_404();
		}

		$this->_aturan_validasi();

		if ($this->form_validation->run() === FALSE)
		{
			$data = array(
				'title'         => 'Ubah Catatan',
				'active'        => 'pengeluaran',
				'mode'          => 'edit',
				'aksi'          => site_url('pengeluaran/edit/' . $item->id_pengeluaran),
				'item'          => $item,
				'kategori_list' => $this->Pengeluaran_model->kategori_list,
			);

			$this->load->view('templates/header', $data);
			$this->load->view('pengeluaran/form', $data);
			$this->load->view('templates/footer', $data);
			return;
		}

		$this->Pengeluaran_model->update($id, $this->_data_dari_form());
		$this->session->set_flashdata('sukses', 'Catatan pengeluaran berhasil diubah.');
		redirect('pengeluaran');
	}

	// ---------------------------------------------------------------
	// DELETE
	// ---------------------------------------------------------------
	public function hapus($id = NULL)
	{
		// Hapus hanya boleh lewat tombol di modal konfirmasi (method POST)
		if ($this->input->method() !== 'post')
		{
			redirect('pengeluaran');
		}

		$item = $this->Pengeluaran_model->get_by_id($id);
		if ( ! $item)
		{
			show_404();
		}

		$this->Pengeluaran_model->delete($id);
		$this->session->set_flashdata('sukses', 'Catatan "' . $item->keterangan . '" berhasil dihapus.');
		redirect('pengeluaran');
	}

	// ---------------------------------------------------------------
	// Fungsi bantu (diawali "_" agar tidak bisa dibuka lewat URL)
	// ---------------------------------------------------------------

	/** Aturan validasi: kolom wajib tidak boleh kosong. */
	private function _aturan_validasi()
	{
		$kategori = implode(',', $this->Pengeluaran_model->kategori_list);

		$this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
		$this->form_validation->set_rules('kategori', 'Kategori', 'required|in_list[' . $kategori . ']');
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'required|trim|max_length[255]');
		$this->form_validation->set_rules('nominal', 'Nominal', 'required|integer|greater_than[0]');

		// Pesan error dalam Bahasa Indonesia
		$this->form_validation->set_message('required', '{field} wajib diisi.');
		$this->form_validation->set_message('in_list', 'Pilih {field} dari daftar yang tersedia.');
		$this->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');
		$this->form_validation->set_message('integer', '{field} harus berupa angka bulat.');
		$this->form_validation->set_message('greater_than', '{field} harus lebih dari 0.');

		$this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
	}

	/** Ambil isian form yang akan disimpan ke database. */
	private function _data_dari_form()
	{
		return array(
			'tanggal'    => $this->input->post('tanggal', TRUE),
			'kategori'   => $this->input->post('kategori'), // aman: sudah dicek in_list
			'keterangan' => $this->input->post('keterangan', TRUE),
			'nominal'    => (int) $this->input->post('nominal', TRUE),
		);
	}
}
