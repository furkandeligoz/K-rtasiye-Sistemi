<?php
include 'database_islem.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'marka_ekle') {
            $dal->markaEkle($_POST['marka_adi']);
        } elseif ($_POST['action'] === 'urun_guncelle') {
            $dal->urunGuncelle($_POST['id'], $_POST['barkod'], $_POST['urun_adi'], $_POST['marka_id'], $_POST['fiyat'], $_POST['stok']);
        } elseif ($_POST['action'] === 'urun_sil') {
            $dal->urunSil($_POST['id']);
        }
        header("Location: duzenle.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Düzenleme Sekmesi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="nav-buttons">
        <a href="urunler.php" class="btn btn-purple">Ürünler</a>
        <a href="urun_ekle.php" class="btn btn-green">Ürün Ekle</a>
        <a href="duzenle.php" class="btn btn-red">Düzenle</a>
    </div>

    <div class="grid-2">
        
        <div class="col card">
            <h2>Markaları Yönet</h2>
            <form action="duzenle.php" method="POST" style="margin-bottom: 25px;">
                <input type="hidden" name="action" value="marka_ekle">
                <div class="form-group">
                    <label>Yeni Marka İsmi Ekle:</label>
                    <input type="text" name="marka_adi" placeholder="Örn: Adel, BIC..." required>
                </div>
                <button type="submit" class="btn btn-purple" style="padding:10px 20px; font-size:14px; width:100%;">Marka Ekle</button>
            </form>

            <h3>Mevcut Markalar</h3>
            <table style="font-size: 14px;">
                <thead>
                    <tr><th>Marka Adı</th></tr>
                </thead>
                <tbody>
                    <?php 
                    $markalar = $dal->markalariListele();
                    foreach ($markalar as $m) {
                        echo "<tr><td>" . htmlspecialchars($m['marka_adi']) . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="col card" style="flex: 2;">
            <h2>Ürünleri ve Stokları Düzenle / Sil</h2>
            <table>
                <thead>
                    <tr>
                        <th>Ürün Bilgileri</th>
                        <th>Fiyat & Stok Ayarı</th>
                        <th>Eylemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $tumUrunler = $dal->tumUrunleriListele();
                    foreach ($tumUrunler as $u): 
                    ?>
                        <tr>
                            <form action="duzenle.php" method="POST">
                                <input type="hidden" name="action" value="urun_guncelle">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <input type="hidden" name="marka_id" value="<?= $u['marka_id'] ?>">
                                <td>
                                    <label style="font-size:11px; color:#888;">Barkod:</label><br>
                                    <input type="text" name="barkod" value="<?= htmlspecialchars($u['barkod']) ?>" style="background:#2D2D2D; color:white; border:1px solid #444; padding:4px; margin-bottom:5px;" required><br>
                                    <label style="font-size:11px; color:#888;">Ürün Adı:</label><br>
                                    <input type="text" name="urun_adi" value="<?= htmlspecialchars($u['urun_adi']) ?>" style="background:#2D2D2D; color:white; border:1px solid #444; padding:4px;" required><br>
                                    <small style="color:#8A2BE2;">Marka: <?= htmlspecialchars($u['marka_adi'] ?? 'Yok') ?></small>
                                </td>
                                <td>
                                    Fiyat (₺):<br>
                                    <input type="number" name="fiyat" step="0.01" value="<?= $u['fiyat'] ?>" style="width:70px; background:#2D2D2D; color:white; border:1px solid #444; padding:4px; margin-bottom:5px;" required><br>
                                    Stok (Adet):<br>
                                    <input type="number" name="stok" value="<?= $u['stok'] ?>" style="width:70px; background:#2D2D2D; color:white; border:1px solid #444; padding:4px;" required>
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-green" style="padding: 6px 10px; font-size:12px; margin-bottom:5px; width:100%;">Güncelle</button>
                            </form>
                            <form action="duzenle.php" method="POST" onsubmit="return confirm('Bu ürünü silmek istediğinize emin misiniz?');">
                                <input type="hidden" name="action" value="urun_sil">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn btn-red" style="padding: 6px 10px; font-size:12px; width:100%;">Sil</button>
                            </form>
                                </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
</body>
</html>