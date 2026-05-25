<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Surat extends CI_Controller {
	
	public function index()
	{
		$id_user = $this->session->userdata('id_user');
		$data['detail_surat'] = $this->db->query("SELECT * FROM tbl_surat t WHERE t.id_user='$id_user' order by t.id_surat")->result();
		$this->load->view('v_header');
		$this->load->view('v_data_surat',$data);
		$this->load->view('v_footer');
	}
    function tambah_surat()
	{
		$id_user = $this->session->userdata('id_user');
		$data['user'] = $this->db->query("SELECT * FROM tbl_user u WHERE u.id_user='$id_user' order by u.id_user")->result();
		$this->load->view('v_header');
		$this->load->view('v_tambah_surat',$data);
		$this->load->view('v_footer');
	}

	function tambah_surat_act()
	{
	
		$nisn= $this->input->post('nisn');
		$nama = $this->input->post('nama');
		$tanggal = $this->input->post('tanggal');
		$kelas = $this->input->post('kelas');
		$jam = $this->input->post('jam');
		$keterangan = $this->input->post('keterangan');
		$status = $this->input->post('status');

		$this->form_validation->set_rules('keterangan', 'keterangan', 'required');

		if ($this->form_validation->run() != false) {
		
			$data = array(
				'id_user' => $this->session->userdata('id_user'),
				'nisn' => $nisn,
				'nama' => $nama,
				'tanggal' => $tanggal,
				'kelas' => $kelas,
				'jam' => $jam,
				'keterangan' => $keterangan,
				'status' => 'Belum Disetujui'
			);
			$this->m_surat->insert_data($data, 'tbl_surat');
			redirect(base_url() . 'surat');
		} else {
			$this->load->view('v_header');
			$this->load->view('v_tambah_surat');
			$this->load->view('v_footer');
		}
	}
	function batal_izin($id_user)
	{
		$where = array('id_surat' => $id_user);
		$this->m_surat->delete_data($where, 'tbl_surat');
		redirect(base_url() . 'surat');
	}
}
