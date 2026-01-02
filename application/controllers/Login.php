<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index()
	{
		$this->load->view('login');
	}

	public function act()
	{
		$this->load->model('ModelLogin');
		if(isset($_POST['login'])){
			$user= $this->input->post('username',true);
			$pass= sha1($this->input->post('password',true));
			
			$cek= $this->ModelLogin->proseslogin($user,$pass);
		
			$data=$this->db->get_where('user',array('username'=>$user,'password'=>$pass))->row();
			if($data)
			{
				$session=array(
					'id_user'=>$data->id_user,
					'username'=>$data->username,
					'nama_user'=>$data->nama_user,
					'level'=>$data->level
				);
				$this->session->set_userdata('logged_in',$session);
				redirect('dashboard');
				
			}
		
			else
			
			{
				$this->session->set_flashdata('failed', '<div class="alert alert-danger">Username atau Password salah !</div>');
				redirect('/login');
			}
		
		}
	}
	
	
	function logout()
	{
		$this->session->unset_userdata('logged_in');
		session_destroy();
		redirect('/login');
	}
}
