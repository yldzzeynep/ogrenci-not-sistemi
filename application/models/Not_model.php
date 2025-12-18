<?php
class Not_model extends CI_Model {
    public function not_ekle($data) {
        return $this->db->insert('ogrenci_not', $data);
    }

    public function tum_notlari_getir() {
        return $this->db->get('ogrenci_not')->result();
    }
}