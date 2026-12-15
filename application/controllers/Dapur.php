<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dapur extends CI_Controller {

  public function __construct() {
    parent::__construct();
    if (!$this->session->userdata('logged_in')) {
      redirect('auth');
    }
    // dapur & kasir boleh membuka monitor (kasir hanya melihat)
    if (!in_array($this->session->userdata('role'), ['dapur', 'kasir'])) {
      redirect('dashboard');
    }
  }

  public function index() {
    $this->load->view('dapur/index');
  }

  public function daftar() {
    $pesanan = $this->db->select('id, kode,nama_pelanggan, meja, jenis_pesanan, status, dibuat')
                        ->where_in('status', ['baru', 'diproses', 'selesai'])
                        ->where('sembunyi_dapur', 0)
                        ->order_by("FIELD(status, 'baru', 'diproses', 'selesai')", '', FALSE)
                        ->order_by('id', 'ASC')
                        ->get('pesanan')->result();
    foreach ($pesanan as $p) {
      $p->item = $this->db->select('nama, qty')
                          ->get_where('pesanan_detail', ['pesanan_id' => $p->id])->result();
    }
    $this->_json($pesanan);
  }

  public function ubah() {
    $this->_hanya_dapur();

    $id     = (int) $this->input->post('id');
    $status = $this->input->post('status');

    if (!in_array($status, ['diproses', 'selesai'])) {
      return $this->_json(['ok' => FALSE]);
    }
    // urutan wajib: baru -> diproses -> selesai
    $dari = ($status == 'diproses') ? 'baru' : 'diproses';
    $this->db->where(['id' => $id, 'status' => $dari])->update('pesanan', ['status' => $status]);
    $this->_json(['ok' => TRUE]);
  }

  // Sembunyikan satu pesanan selesai dari layar dapur (data tetap ada untuk laporan)
  public function hapus() {
    $this->_hanya_dapur();

    $id = (int) $this->input->post('id');
    $this->db->where(['id' => $id, 'status' => 'selesai'])
             ->update('pesanan', ['sembunyi_dapur' => 1]);
    $this->_json(['ok' => TRUE]);
  }

  // Sembunyikan semua pesanan selesai sekaligus
  public function hapus_semua() {
    $this->_hanya_dapur();

    $this->db->where('status', 'selesai')
             ->update('pesanan', ['sembunyi_dapur' => 1]);
    $this->_json(['ok' => TRUE]);
  }

  // hanya role dapur yang boleh mengubah / menghapus
  private function _hanya_dapur() {
    if ($this->session->userdata('role') !== 'dapur') {
      $this->output->set_status_header(403)
                   ->set_content_type('application/json')
                   ->set_output(json_encode(['ok' => FALSE]))
                   ->_display();
      exit;
    }
  }

  private function _json($data) {
    $this->output->set_content_type('application/json')->set_output(json_encode($data));
  }
}