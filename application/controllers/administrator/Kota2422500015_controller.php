<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kota2422500015_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('kota2422500015_model');
    }

    public function index()
    {
        $data['list_kota2422500015'] = $this->kota2422500015_model->get_all();
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/kota2422500015/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah_kota2422500015()
    {
        $data['title'] = 'Tambah Kota';

        $this->form_validation->set_rules('nama_kota015', 'Nama Kota', 'required');
        if (($this->form_validation->run() !== FALSE)) {
            $this->_simpan_kota();
        } else {
            $this->load->view('administrator/templates/header', $data);
            $this->load->view('administrator/templates/sidebar');
            $this->load->view('administrator/kota2422500015/tambah_kota2422500015');
            $this->load->view('administrator/templates/footer');
        }
    }

    private function _simpan_kota()
    {
        $data = [
            'nama_kota015'      => ucwords($this->input->post('nama_kota015')),
            'jenis_kota015'      => ucwords($this->input->post('jenis_kota015')),
            'provinsi015'      => ucwords($this->input->post('provinsi015')),
            'status015' => ucfirst($this->input->post('status015'))
        ];
        $simpan = $this->kota2422500015_model->simpan($data);
        if ($simpan) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    <div>
                        Berhasil menambahkan kota!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>
                        Gagal menambahkan kota!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        }
        redirect('administrator/kota2422500015');
    }

    public function hapus_kota2422500015($id)
    {
        
        $kota2422500015 = $this->kota2422500015_model->get_by_id($id);
        if ($kota2422500015) {
            $hapus = $this->kota2422500015_model->hapus($id);
            if ($hapus) {
                $this->session->set_flashdata('message', '
                    <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                            <use xlink:href="#check-circle-fill" />
                        </svg>
                        <div>
                            Berhasil menghapus kota!!
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                ');
            } else {
                $this->session->set_flashdata('message', '
                    <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>
                            Gagal menghapus kota!!
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                ');
            }
            redirect('administrator/kota2422500015');
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>
                        kota2422500015 tidak ditemukan!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
            redirect('administrator/kota2422500015');
        }
    }

    public function ubah_kota2422500015($id)
    {
        
        $kota2422500015 = $this->kota2422500015_model->get_by_id($id);
        if ($kota2422500015) {
            $this->form_validation->set_rules('nama_kota2422500015', 'Nama kota2422500015', 'required');
            if ($this->form_validation->run() !== FALSE) {
                $this->__ubah_kota2422500015($id);
            } else {
                $data['title'] = 'Ubah kota';
                $data['kota2422500015'] = $kota2422500015;
                $this->load->view('administrator/templates/header', $data);
                $this->load->view('administrator/templates/sidebar');
                $this->load->view('administrator/kota2422500015/ubah_kota2422500015', $data);
                $this->load->view('administrator/templates/footer');
            }
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>
                        kota2422500015 tidak ditemukan!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
            redirect('administrator/kota2422500015');
        }
    }

    private function __ubah_kota2422500015($id)
    {
        $data = [
            'nama_kota015'      => ucwords($this->input->post('nama_kota015')),
            'jenis_kota015'      => ucwords($this->input->post('jenis_kota015')),
            'provinsi015'      => ucwords($this->input->post('provinsi015')),
            'status015' => ucfirst($this->input->post('status015'))
        ];
        $ubah = $this->kota2422500015_model->ubah($data, $id);
        if ($ubah) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    <div>
                        Berhasil menambahkan kota2422500015!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>
                        Gagal menambahkan kota!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        }
        redirect('administrator/kota2422500015');
    }
}