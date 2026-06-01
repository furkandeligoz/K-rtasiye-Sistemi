<?php
include 'database_islem.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürünler Sekmesi</title>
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
        <h2>Markalar</h2>
        <p style="text-align:center; color:#aaa;">Ürün detaylarını listelemek istediğiniz markaya tıklayın:</p>
        
        <div style="text-align: center; margin-top: 20px; margin-bottom: 30px;">
            <?php 
            $markalar = $dal->markalariListele();
            foreach ($markalar as $marka): 
            ?>
                <a href="urunler.php?marka_id=<?= $marka['id'] ?>" class="marka-kutu">
                    <?= htmlspecialchars($marka['marka_adi']) ?> (<?= $marka['urun_cesidi_sayisi'] ?> Ürün)
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (isset($_GET['marka_id'])): ?>
            <h3>Seçilen Markanın Ürün Detayları</h3>
            <table>
                <thead>
                    <tr>
                        <th>Barkod</th>
                        <th>Ürün Adı</th>
                        <th>Satış Fiyatı</th>
                        <th>Mevcut Stok</th>
                        <th>Stok Durumu (Fonksiyon)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $seciliUrunler = $dal->markaUrunleriniListele($_GET['marka_id']);
                    if (empty($seciliUrunler)): 
                    ?>
                        <tr><td colspan="5" style="text-align:center; color:#ff0000;">Bu markaya ait ürün henüz girilmemiştir.</td></tr>
                    <?php 
                    else:
                        foreach ($seciliUrunler as $urun): 
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($urun['barkod']) ?></td>
                            <td><?= htmlspecialchars($urun['urun_adi']) ?></td>
                            <td><?= number_format($urun['fiyat'], 2) ?> ₺</td>
                            <td><?= $urun['stok'] ?> Adet</td>
                            <td><strong><?= htmlspecialchars($urun['stok_durumu']) ?></strong></td>
                        </tr>
                    <?php 
                        endforeach; 
                    endif;
                    ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>