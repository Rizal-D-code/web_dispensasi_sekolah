<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . "third_party/dompdf/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;
class Admin extends CI_Controller {
	function __construct()
	{
		parent::__construct();
		//cek login
		if ($this->session->userdata('id_admin') != TRUE) {

			$url = base_url();
			redirect('auth');
		}
        $this->load->model('m_surat');
	}

	public function index()
	{
		$data['surat'] = $this->m_surat->get_data('tbl_surat')->result();
		$this->load->view('admin/v_header');
		$this->load->view('admin/v_dashboard',$data);
		$this->load->view('admin/v_footer');
	}

    function data_siswa()
	{ 
        $data['siswa'] = $this->m_surat->get_data('tbl_user')->result();
		$this->load->view('admin/v_header');
		$this->load->view('admin/v_data_siswa',$data);
		$this->load->view('admin/v_footer');
	}

    function data_surat()
	{
		$data['surat'] = $this->db->query("select * from tbl_surat order by id_surat desc ")->result();
		$this->load->view('admin/v_header');
		$this->load->view('admin/v_transaksi_surat',$data);
		$this->load->view('admin/v_footer');
	}

	
	function cetak_surat($id_surat)
	{
		$where = array('id_surat' => $id_surat);
		$data['surat'] = $this->db->query("SELECT * FROM tbl_surat b WHERE b.id_surat=$id_surat")->result();

		$this->load->view('admin/v_cetak_surat',$data);
		
	}
	function hapus_surat($id)
    {
        $where = array('id_surat' => $id);
        $this->m_surat->delete_data($where, 'tbl_surat');
        redirect(base_url() . 'admin/data_surat');
    }
	public function setuju()
    {
        if ($this->session->userdata('id_admin')!= TRUE) {
            redirect('admin/data_surat');
        } else {
            $this->m_surat->setujuSurat();
        }
    }

    public function batal()
    {
        if ($this->session->userdata('id_admin') != TRUE) {
            redirect('admin/data_surat');
        } else {
            $this->m_surat->batalSurat();
        }
    }

 // function surat_diterima()
	// {
        
    //     $id_surat = $this->input->post('id_surat');
	// 	$nama = $this->input->post('nama');
	// 	$tanggal = $this->input->post('tanggal');
	// 	$kelas = $this->input->post('kelas');
	// 	$jam = $this->input->post('jam');
	// 	$keterangan = $this->input->post('keterangan');
	

	// 	$this->form_validation->set_rules('nama', 'nama', 'required');


	// 	if ($this->form_validation->run() != false) {

	// 		$where = array('id_surat' => $id_surat);
	// 		$data = array(

	// 			'id_surat' => $id_surat,
	// 			'nama' => $nama,
	// 			'tanggal' => $tanggal,
	// 			'kelas' => $kelas,
	// 			'jam' => $jam,
	// 			'keterangan' => $keterangan,
	// 			'status' => 'Diterima'


	// 		);
	// 		$this->m_surat->update_data($where, $data, 'tbl_surat');
	// 		redirect(base_url() . 'admin/data_surat');
	// 	} else {
			
	// 	$this->load->view('admin/v_header');
	// 	$this->load->view('admin/v_transaksi_surat');
	// 	$this->load->view('admin/v_footer');
	// 	}
	// }

   
	// function pdf($id_user)
	// {
	// 	$id_user = $this->session->userdata('id_user');
	// 	$data['surat'] = $this->m_surat->get_data('tbl_surat')->result();
		
	// 	{
	// 		$this->load->view('admin/v_cetak_surat', $data);

	// 		$paper_size  = 'A4'; // ukuran kertas
	// 		$orientation = 'landscape'; //tipe format kertas potrait atau landscape
	// 		$html = $this->output->get_output();

	// 		$options = new Options();
	// 		$options->set('IsRemoteEnabled',TRUE);

	// 		$pdf = new Dompdf($options);
	// 		$pdf->setpaper('A4','Landscape');
	// 		//Convert to PDF
	// 		$pdf->loadhtml($html);
	// 		$pdf->render();
	// 		$pdf->stream("Surat_Izin_$id_user.pdf", ['Attachment' => 0]);
	// 	}
	
	// }
}
