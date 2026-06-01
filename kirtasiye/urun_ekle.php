<?php
include 'database_islem.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dal->urunEkle($_POST['barkod'], $_POST['urun_adi'], $_POST['marka_id'], $_POST['fiyat'], $_POST['stok']);
    header("Location: urunler.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Ekle Sekmesi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="nav-buttons">
        <a href="urunler.php" class="btn btn-purple">Ürünler</a>
        <a href="urun_ekle.php" class="btn btn-green">Ürün Ekle</a>
        <a href="duzenle.php" class="btn btn-red">Düzenle</a>
    </div>

    <div class="card">
        <h2>Yeni Ürün Giriş Paneli</h2>
        <form action="urun_ekle.php" method="POST">
            <div class="form-group">
                <label>Barkod Numarası:</label>
                <input type="text" name="barkod" placeholder="Barkod kodu girin..." required>
            </div>
            <div class="form-group">
                <label>Ürün Adı:</label>
                <input type="text" name="urun_adi" placeholder="Ürün adını girin..." required>
            </div>
            <div class="form-group">
                <label>Markası:</label>
                <select name="marka_id" required>
                    <option value="">-- Marka Seçimi Yapın --</option>
                    <?php 
                    $markalar = $dal->markalariListele();
                    foreach ($markalar as $m) {
                        echo "<option value='{$m['id']}'>{$m['marka_adi']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Fiyatı (₺):</label>
                <input type="number" name="fiyat" step="0.01" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label>Başlangıç Stok Miktarı:</label>
                <input type="number" name="stok" placeholder="0" required>
            </div>
            <button type="submit" class="btn btn-green" style="width: 100%;">Ürünü Veritabanına Kaydet</button>
        </form>
    </div>
</div>
</body>
</html>