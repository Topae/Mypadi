<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller {

    public function index()
    {
        $this->load->helper('url');
        $data = [
            'app_name' => 'MyPadi',
            'page_title' => 'MyPadi - Sistem Pakar Diagnosa Penyakit Padi'
        ];
        $this->load->view('landingpage', $data);
    }
}