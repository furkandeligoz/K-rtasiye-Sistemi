
CREATE DATABASE KirtasiyeVeritabani CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE KirtasiyeVeritabani;




CREATE TABLE markalar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marka_adi VARCHAR(100) NOT NULL UNIQUE
);


CREATE TABLE urunler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barkod VARCHAR(50) NOT NULL UNIQUE,
    urun_adi VARCHAR(150) NOT NULL,
    marka_id INT,
    fiyat DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stok INT NOT NULL DEFAULT 0,
    FOREIGN KEY (marka_id) REFERENCES markalar(id) ON DELETE SET NULL
);


CREATE TABLE stok_kayit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    urun_id INT,
    eski_stok INT,
    yeni_stok INT,
    islem_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


DELIMITER $$ 
CREATE FUNCTION fn_MarkaUrunSayisi(p_marka_id INT) 
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE total_count INT;
    SELECT COUNT(*) INTO total_count FROM markalar WHERE marka_id = p_marka_id;
    RETURN total_count;
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE FUNCTION fn_StokDurumuMetni(p_stok INT) 
RETURNS VARCHAR(50)
DETERMINISTIC
BEGIN
    IF p_stok = 0 THEN
        RETURN 'Stok Tükendi!';
    ELSEIF p_stok < 10 THEN
        RETURN 'Kritik Seviye';
    ELSE
        RETURN 'Stok Yeterli';
    END IF;
END$$
DELIMITER ; 



DELIMITER $$ 
CREATE TRIGGER trg_UrunStokLog
BEFORE UPDATE ON urunler
FOR EACH ROW
BEGIN
    IF OLD.stok <> NEW.stok THEN
        INSERT INTO stok_kayit(urun_id, eski_stok, yeni_stok)
        VALUES (OLD.id, OLD.stok, NEW.stok);
    END IF;
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE TRIGGER trg_MarkaIsimDuzenle
BEFORE INSERT ON markalar
FOR EACH ROW
BEGIN
    SET NEW.marka_adi = UPPER(TRIM(NEW.marka_adi));
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_MarkaEkle(IN p_marka_adi VARCHAR(100))
BEGIN
    INSERT INTO markalar(marka_adi) VALUES (p_marka_adi);
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_MarkaGuncelle(IN p_id INT, IN p_marka_adi VARCHAR(100))
BEGIN
    UPDATE markalar SET marka_adi = UPPER(TRIM(p_marka_adi)) WHERE id = p_id;
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_MarkaSil(IN p_id INT)
BEGIN
    DELETE FROM markalar WHERE id = p_id;
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_MarkaListele()
BEGIN
    SELECT id, marka_adi, fn_MarkaUrunSayisi(id) AS urun_cesidi_sayisi FROM markalar;
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_UrunEkle(
    IN p_barkod VARCHAR(50), 
    IN p_urun_adi VARCHAR(150), 
    IN p_marka_id INT, 
    IN p_fiyat DECIMAL(10,2), 
    IN p_stok INT
)
BEGIN
    INSERT INTO urunler(barkod, urun_adi, marka_id, fiyat, stok) 
    VALUES (p_barkod, p_urun_adi, p_marka_id, p_fiyat, p_stok);
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_UrunGuncelle(
    IN p_id INT,
    IN p_barkod VARCHAR(50), 
    IN p_urun_adi VARCHAR(150), 
    IN p_marka_id INT, 
    IN p_fiyat DECIMAL(10,2), 
    IN p_stok INT
)
BEGIN
    UPDATE urunler 
    SET barkod = p_barkod, urun_adi = p_urun_adi, marka_id = p_marka_id, fiyat = p_fiyat, stok = p_stok
    WHERE id = p_id;
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_UrunSil(IN p_id INT)
BEGIN
    DELETE FROM urunler WHERE id = p_id;
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_UrunleriMarkayaGoreListele(IN p_marka_id INT)
BEGIN
    SELECT 
        p.id, 
        p.barkod, 
        p.urun_adi, 
        b.marka_adi, 
        p.fiyat, 
        p.stok,
        fn_StokDurumuMetni(p.stok) AS stok_durumu
    FROM urunler p
    JOIN markalar b ON p.marka_id = b.id
    WHERE p.marka_id = p_marka_id;
END$$
DELIMITER ; 


DELIMITER $$ 
CREATE PROCEDURE sp_TumUrunleriListele()
BEGIN
    SELECT p.id, p.barkod, p.urun_adi, b.marka_adi, p.marka_id, p.fiyat, p.stok FROM urunler p
    LEFT JOIN markalar b ON p.marka_id = b.id;
END$$
DELIMITER ;