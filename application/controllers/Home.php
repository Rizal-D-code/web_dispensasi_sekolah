<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	function __construct()
	{
		parent::__construct();
		//cek login
		if ($this->session->userdata('id_user') != TRUE) {

			$url = base_url();
			redirect('auth');
		}
	}

	public function index()
	{
		$id = $this->session->userdata('id_user');
		$data['surat'] = $this->db->query("SELECT * FROM tbl_surat t WHERE t.id_user='$id' order by t.id_surat desc limit 1")->result();
		$this->load->view('v_header');
		$this->load->view('v_home',$data);
		$this->load->view('v_footer');
	}
}
