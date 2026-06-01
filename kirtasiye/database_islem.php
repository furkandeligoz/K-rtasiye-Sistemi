<?php

include 'database.php';
include 'header.php'; 

class KirtasiyeDAL {
    private $db;

    public function __construct($pdoInstance) {
        $this->db = $pdoInstance;
    }

    public function markaEkle($marka_adi) {
        $stmt = $this->db->prepare("CALL sp_MarkaEkle(?)");
        $stmt->execute([$marka_adi]);
    }

    public function markaGuncelle($id, $marka_adi) {
        $stmt = $this->db->prepare("CALL sp_MarkaGuncelle(?, ?)");
        $stmt->execute([$id, $marka_adi]);
    }

    public function markaSil($id) {
        $stmt = $this->db->prepare("CALL sp_MarkaSil(?)");
        $stmt->execute([$id]);
    }

    public function markalariListele() {
        $stmt = $this->db->prepare("CALL sp_MarkaListele()");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function urunEkle($barkod, $urun_adi, $marka_id, $fiyat, $stok) {
        $stmt = $this->db->prepare("CALL sp_UrunEkle(?, ?, ?, ?, ?)");
        $stmt->execute([$barkod, $urun_adi, $marka_id, $fiyat, $stok]);
    }

    public function urunGuncelle($id, $barkod, $urun_adi, $marka_id, $fiyat, $stok) {
        $stmt = $this->db->prepare("CALL sp_UrunGuncelle(?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $barkod, $urun_adi, $marka_id, $fiyat, $stok]);
    }

    public function urunSil($id) {
        $stmt = $this->db->prepare("CALL sp_UrunSil(?)");
        $stmt->execute([$id]);
    }

    public function markaUrunleriniListele($marka_id) {
        $stmt = $this->db->prepare("CALL sp_UrunleriMarkayaGoreListele(?)");
        $stmt->execute([$marka_id]);
        return $stmt->fetchAll();
    }

    public function tumUrunleriListele() {
        $stmt = $this->db->prepare("CALL sp_TumUrunleriListele()");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

$dal = new KirtasiyeDAL($pdo);
?>