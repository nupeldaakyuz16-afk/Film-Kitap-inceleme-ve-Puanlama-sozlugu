# Film ve Kitap İnceleme ve Puanlama Sözlüğü

Bu proje Dicle Üniversitesi Ergani MYO 2026-2027 Güz Dönemi İnternet Programcılığı 2 dersi kapsamında gerçekleştirilmiştir.

## İçindekiler
- [Özellikler](#özellikler)
- [Veritabanı](#veritabanı)
- [Kurulum](#kurulum)
- [Güvenlik](#güvenlik)
- [Ekran Görüntüleri](#ekran-görüntüleri)

## Özellikler
- 5 yıldız üzerinden puanlama ve inceleme (ekleme, güncelleme, silme)
- Spoiler gizleme etiketi
- İzleme / okuma listesi
- Arama ve türe göre filtreleme
- Roller: Admin ve Kullanıcı

## Veritabanı
`kullanicilar`, `icerikler`, `incelemeler`, `liste` tabloları. Son ikisi ilk ikisine yabancı anahtarla bağlıdır.

## Kurulum
1. Dosyaları `C:\xampp\htdocs\film-kitap-sozlugu` klasörüne kopyalayın.
2. XAMPP'ta Apache ve MySQL'i başlatın.
3. phpMyAdmin > İçe Aktar ile `database.sql` dosyasını yükleyin.
4. `http://localhost/film-kitap-sozlugu/register.php` adresinden kayıt olun.
5. Admin yapmak için: `UPDATE sozluk.kullanicilar SET rol='admin' WHERE kullanici_adi='KULLANICI_ADINIZ';`

## Güvenlik
PDO prepared statements, `htmlspecialchars()`, `password_hash()`, CSRF koruması ve girdi doğrulama.

## Ekran Görüntüleri
![Ana sayfa](anasayfa.png)
![İnceleme ve spoiler](inceleme.png)
![Listem](liste.png)
![Yönetim](yonetim.png)
