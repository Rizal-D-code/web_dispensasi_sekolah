<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
	
	public function index()
	{
		$id_user = $this->session->userdata('id_user');
		$data['tbl_user'] = $this->db->query("SELECT * FROM tbl_user u WHERE u.id_user='$id_user' order by u.id_user")->result();
		$this->load->view('v_header');
		$this->load->view('v_data_profile',$data);
		$this->load->view('v_footer');
	}

	public function edit_profile($id_user)
	{ 
		$id_user = $this->session->userdata('id_user');
        $data = array(
            "tbl_user" => $this->m_surat->data_user($id_user)
        );
		$data['tbl_user1'] = "select * from tbl_user where id_user";
		$this->load->view('v_header');
		$this->load->view('v_edit_profile',$data);
		$this->load->view('v_footer');
	}


	function edit_profile_act()
	{
		
		$id_user = $this->input->post('id_user');
		$nama = $this->input->post('nama');
		$nisn = $this->input->post('nisn');
		
		$this->form_validation->set_rules('nama', 'Password Baru', 'required');

		if ($this->form_validation->run() != false) {

			$where = array('id_user' => $id_user);
			$data = array(

				'nama' => $nama,
				'nisn' => $nisn
				
			);


			$this->m_surat->update_data($where, $data, 'tbl_user');
			redirect(base_url() . 'Profile');
		} else {
			$this->load->view('v_header');
			$this->load->view('v_edit_profile');
			$this->load->view('v_footer');
		}
	}
}
