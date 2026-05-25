<?php
defined('BASEPATH') or exit ('No Direct Script Access Allowed');

class m_surat extends CI_Model{

	public function login($tbl, $username, $password) {
		$this->db->select('*');
		$this->db->from($tbl);
		$this->db->where('username', $username);
		$this->db->where('password', md5($password));

		$data = $this->db->get();

		if ($data->num_rows() == 1) {
			return $data->row();
		} else {
			return false;
		}
	}

	function edit_data($where,$table){
		return $this->db->get_where($table,$where);
	}

	function get_data($table){
		return $this->db->get($table);
	}

	function insert_data($data,$table){
		$this->db->insert($table,$data);
	}
	
	
	function delete_data($where,$table){
		$this->db->where($where);
		$this->db->delete($table);
	}
	function update_data($where,$data,$table){
		$this->db->where($where);
		$this->db->update($table,$data);
	}


	public function kosongkan_data($table){
		return $this->db->truncate($table);
	}

	function data_user($id_user)
	{

		$this->load->database();
		$this->db->where('id_user', $id_user);
		return $this->db->get("tbl_user")->result();
	}

	public function setujuSurat()
    {
        $data = array(
            'status' => 'Disetujui'
        );
        $this->db->set('status', $data['status']);
        $this->db->where('id_surat', $this->input->get('id'));
        $this->db->update('tbl_surat');
        $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>Surat Disetujui</div>');
        redirect('admin/data_surat');
    }

	public function tolakSurat()
    {
        $data = array(
            'status' => 'Ditolak'
        );
        $this->db->set('status', $data['status']);
        $this->db->where('id_surat', $this->input->get('id'));
        $this->db->update('tbl_surat');
        $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>Surat Ditolak</div>');
        redirect('admin/data_surat');
    }

    public function batalSurat()
    {
        $data = array(
            'status' => 'Belum Disetujui'
        );
        $this->db->set('status', $data['status']);
        $this->db->where('id_surat', $this->input->get('id'));
        $this->db->update('tbl_surat');
        $this->session->set_flashdata('msg', '<div class="alert alert-warning alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>Surat Dibatalkan</div>');
        redirect('admin/data_surat');
    }

	
	}
							
	/* End of file M_Surat.php */
	
