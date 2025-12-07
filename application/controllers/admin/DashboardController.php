<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DashboardController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); // <-- load URL helper
    }

    public function dashboard()
    {
        $data['page'] = 'admin/dashboard';
        $this->load->view('admin/layouts/app', $data);
    }
}
