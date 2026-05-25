<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }


    public function index()
    {

        $this->load->view('v_login');
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() != false) {
            $where = array('username' => $username, 'password' => md5($password));

            $data = $this->m_surat->edit_data($where, 'tbl_user');
            $d = $this->m_surat->edit_data($where, 'tbl_user')->row();
            $cek = $data->num_rows();
            if ($cek > 0) {
                $this->session->set_userdata('tbl_user', TRUE);
                $session = array('id_user' => $d->id_user, 'username' => $d->username, 'nama' => $d->nama,'status' => 'login');
                $this->session->set_userdata($session);
                redirect(base_url() . 'Home');
            } else {
                $data = $this->m_surat->edit_data($where, 'tbl_admin');
                $d = $this->m_surat->edit_data($where, 'tbl_admin')->row();
                $cek = $data->num_rows();
                if ($cek > 0) {
                    $this->session->set_userdata('tbl_admin', TRUE);
                    $session = array('id_admin' => $d->id_admin, 'username' => $d->username, 'status' => 'login');
                    $this->session->set_userdata($session);
                    redirect(base_url() . 'admin');
                } else {
                    $this->session->set_flashdata(
                        'alert',
                        ' <div class="alert alert-danger">
                         Username atau Password Salah</a>.
                     </div>'
                    );
                    redirect(base_url('auth'));
                }
            }
        }
    }


    function register()
    {
        $this->load->view('v_register');
    }

    function register_proccess()
    {

        $nisn = $this->input->post('nisn');
        $nama = $this->input->post('nama');
        $no_hp = $this->input->post('no_hp');
        $kelas = $this->input->post('kelas');
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $this->form_validation->set_rules('username', 'Username', 'required');

        if ($this->form_validation->run() != false) {
            $data = array(

                'nisn' => $nisn,
                'nama' => $nama,
                'no_hp' => $no_hp,
                'kelas' => $kelas,
                'username' => $username,
                'password' => md5($password)
            );
            $this->m_surat->insert_data($data, 'tbl_user');
            redirect(base_url() . 'auth');
        }
    }

    function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url() . 'auth?pesan=logout');
    }

}
