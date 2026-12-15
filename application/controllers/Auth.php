<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

  public function index() {
    if ($this->session->userdata('logged_in')) {
      redirect('dashboard');
    }
    $this->load->view('login');
  }

  public function proses() {
    $username = $this->input->post('username', TRUE);
    $password = $this->input->post('password');

    $user = $this->db->get_where('users', ['username' => $username])->row();

    if ($user && !$user->aktif) {
      $this->session->set_flashdata('error', 'Akun ini dinonaktifkan');
      redirect('auth');
    }

    if ($user && password_verify($password, $user->password)) {
      $this->session->set_userdata([
        'logged_in' => TRUE,
        'id'        => $user->id,
        'nama'      => $user->nama,
        'role'      => $user->role
      ]);
      redirect('dashboard');
    }

    $this->session->set_flashdata('error', 'Username atau password salah');
    redirect('auth');
  }

  public function logout() {
    $this->session->sess_destroy();
    redirect('auth');
  }
}
