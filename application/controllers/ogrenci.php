<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ogrenci extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Veritabanı modelini yükler
        $this->load->model('Not_model');
    }

    public function index() {
        // Form gönderilmişse (POST işlemi)
        if ($this->input->post()) {
            $vize = $this->input->post('vize');
            $final = $this->input->post('final');
            
            // Hesaplama: Vize %40 + Final %60
            $gecme_notu = ($vize * 0.4) + ($final * 0.6);

            $data = array(
                'ogrenci_adi' => $this->input->post('ogrenci_adi'),
                'ders_adi'    => $this->input->post('ders_adi'),
                'vize'        => $vize,
                'final'       => $final,
                'gecme_notu'  => $gecme_notu
            );

            // Veriyi veritabanına kaydet
            $this->Not_model->not_ekle($data);

            // Klasör ismini 'ogrenci_proje' olarak düzelttiğimiz için yönlendirmeyi güncelledik
            redirect('ogrenci'); 
        }

        // Verileri veritabanından çek ve görünüme gönder
        $sonuclar['ogrenciler'] = $this->Not_model->tum_notlari_getir();
        $this->load->view('ogrenci_view', $sonuclar);
    }
}