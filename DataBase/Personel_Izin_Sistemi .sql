
-- Personel tablosu
CREATE TABLE Personel (
    ID INT IDENTITY(1,1) PRIMARY KEY,
    Ad NVARCHAR(50),
    Soyad NVARCHAR(50)
);

-- IzinTuru tablosu
CREATE TABLE IzinTuru (
    ID INT IDENTITY(1,1) PRIMARY KEY,
    IzinAdi NVARCHAR(50)
);

-- Izinler tablosu
CREATE TABLE Izinler (
    ID INT IDENTITY(1,1) PRIMARY KEY,
    PersonelID INT NOT NULL,
    IzinTurID INT NOT NULL,
    BaslangicTarihi DATE NOT NULL,
    BitisTarihi DATE NOT NULL,
    SaatBaslangic TIME,
    SaatBitis TIME,
    FOREIGN KEY (PersonelID) REFERENCES Personel(ID) ON DELETE CASCADE,
    FOREIGN KEY (IzinTurID) REFERENCES IzinTuru(ID) ON DELETE CASCADE
);

-- Izin türleri ekleme
INSERT INTO IzinTuru (IzinAdi) VALUES 
('Yıllık izin'),
('Saatlik izin'),
('Hastalık izni'),
('Mazeret izni');

-- Personel verileri
INSERT INTO Personel (Ad, Soyad) VALUES
('Ağahan', 'ÖZHAN'),
('Derviş', 'ZEREY'),
('Doğuş', 'ÜMİT'),
('Döndü', 'ŞAMDAN'),
('Emin', 'GEYİŞMEN'),
('Erdem', 'UYSAL'),
('Erdinç', 'AVAROĞLU'),
('Fatma', 'KARATAŞ'),
('Hadi', 'KAYA'),
('Kutluhan', 'KİBRİT'),
('Mehmet Sadık', 'FALAY'),
('Mehmet', 'TORUNLU'),
('Murat', 'KAYA'),
('Nesibe', 'KARATAŞ'),
('Nihat', 'ÖZEL'),
('Özlem', 'BEZGİN'),
('Sedat', 'AKDENİZ'),
('Seymen', 'ÇELİK'),
('Şaban', 'KOÇAK'),
('Şaban', 'ULUĞ'),
('Şaban', 'UMUTLU'),
('Ufuk', 'GÖKGÖZ'),
('Yakup', 'EKİCİ'),
('Yasemin', 'GÖKGÜN');

-- Basit örnek izin eklemeleri (sadece test amaçlı)
INSERT INTO Izinler (PersonelID, IzinTurID, BaslangicTarihi, BitisTarihi, SaatBaslangic, SaatBitis)
VALUES 
(1, 1, '2025-01-20', '2025-01-24', NULL, NULL),
(2, 2, '2025-02-10', '2025-02-10', '09:00', '11:00'),
(2, 1, '2025-03-15', '2025-03-20', NULL, NULL),
(3, 3, '2025-01-05', '2025-01-07', NULL, NULL),
(4, 2, '2025-01-10', '2025-01-10', '08:00', '12:00'),
(4, 2, '2025-01-11', '2025-01-11', '13:00', '17:00'),
(4, 1, '2025-02-01', '2025-02-05', NULL, NULL),
(5, 3, '2025-02-01', '2025-02-03', NULL, NULL),
(5, 2, '2025-03-01', '2025-03-01', '10:00', '14:00'),
(5, 1, '2025-04-10', '2025-04-15', NULL, NULL),
(6, 1, '2025-06-01', '2025-06-07', NULL, NULL);

-- Sorgular
-- 1. Tüm izinleri listele
SELECT p.Ad + ' ' + p.Soyad AS PersonelAdi, it.IzinAdi, i.BaslangicTarihi, i.BitisTarihi, i.SaatBaslangic, i.SaatBitis
FROM Izinler i
JOIN Personel p ON i.PersonelID = p.ID
JOIN IzinTuru it ON i.IzinTurID = it.ID;

-- 2. En çok izin alan personel
SELECT TOP 1 p.Ad + ' ' + p.Soyad AS PersonelAdi, COUNT(*) AS IzinSayisi
FROM Izinler i
JOIN Personel p ON i.PersonelID = p.ID
GROUP BY p.Ad, p.Soyad
ORDER BY IzinSayisi DESC;

-- 3. Belirli bir tarihte kim izinli?
DECLARE @Tarih DATE = '2025-01-21';
SELECT p.Ad + ' ' + p.Soyad AS PersonelAdi, it.IzinAdi
FROM Izinler i
JOIN Personel p ON i.PersonelID = p.ID
JOIN IzinTuru it ON i.IzinTurID = it.ID
WHERE @Tarih BETWEEN i.BaslangicTarihi AND i.BitisTarihi;
