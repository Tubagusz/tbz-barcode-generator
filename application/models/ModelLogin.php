<?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class ModelLogin extends CI_Model {

    public function proseslogin($user,$pass)
    {
        $this->db-> select('username,password');
        $this->db-> from('user');
        $this->db-> where('username', $user);
        $this->db-> where('password', $pass);

        $query=$this->db->get();

        if($query->num_rows()===1)
        {
            return $query->result();
        }
        else
        {
           return false;
        }
    }
}