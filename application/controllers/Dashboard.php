<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
  public function index() {
    if (!$this->session->userdata('logged_in')) {
      redirect('auth');
    }

    switch ($this->session->userdata('role')) {
      case 'admin': redirect('beranda'); break;   // Melihat Dashboard
      case 'kasir': redirect('kasir');   break;   // Mencatat Pesanan
      case 'dapur': redirect('menu');    break;   // Mengelola Menu / Memperbarui Stok
      default:      redirect('auth');
    }
  }
}