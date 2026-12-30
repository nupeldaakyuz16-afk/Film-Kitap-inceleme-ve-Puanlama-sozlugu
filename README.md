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
- `[spoiler]...[/spoiler]` etiketiyle spoiler gizleme
- İzleme / okuma listesi
- Arama ve türe göre filtreleme
- Roller: Admin (başlık yönetimi, tüm incelemeleri silme) ve Kullanıcı

## Veritabanı
`kullanicilar`, `icerikler`, `incelemeler`, `liste`. Son iki tablo yabancı anahtarlarla ilk ikisine bağlıdır.

## Kurulum
Gereksinim: PHP 8 ve MySQL/MariaDB (ör. XAMPP).
1. Klasörü `htdocs/film-kitap-sozlugu` altına kopyalayın, Apache ve MySQL'i başlatın.
2. phpMyAdmin > İçe Aktar ile `database.sql` dosyasını yükleyin.
3. Gerekirse `config.php` içindeki veritabanı kullanıcı adı ve şifresini değiştirin.
4. `http://localhost/film-kitap-sozlugu/register.php` adresinden kayıt olun.
5. Admin yetkisi için phpMyAdmin'de çalıştırıp çıkış yapın ve tekrar girin:
   `UPDATE sozluk.kullanicilar SET rol='admin' WHERE kullanici_adi='KULLANICI_ADINIZ';`

## Güvenlik
PDO prepared statements, `htmlspecialchars()`, `password_hash()`, CSRF belirteci, oturum kimliği yenileme ve sunucu tarafında girdi doğrulama.

## Ekran Görüntüleri
![Ana sayfa](anasayfa.png)
![İnceleme ve spoiler](inceleme.png)
![Listem](liste.png)
![Yönetim](yonetim.png)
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
- `[spoiler]...[/spoiler]` etiketiyle spoiler gizleme
- İzleme / okuma listesi
- Arama ve türe göre filtreleme
- Roller: Admin (başlık yönetimi, tüm incelemeleri silme) ve Kullanıcı

## Veritabanı
`kullanicilar`, `icerikler`, `incelemeler`, `liste`. Son iki tablo yabancı anahtarlarla ilk ikisine bağlıdır.

## Kurulum
Gereksinim: PHP 8 ve MySQL/MariaDB (ör. XAMPP).
1. Klasörü `htdocs/film-kitap-sozlugu` altına kopyalayın, Apache ve MySQL'i başlatın.
2. phpMyAdmin > İçe Aktar ile `database.sql` dosyasını yükleyin.
3. Gerekirse `config.php` içindeki veritabanı kullanıcı adı ve şifresini değiştirin.
4. `http://localhost/film-kitap-sozlugu/register.php` adresinden kayıt olun.
5. Admin yetkisi için phpMyAdmin'de çalıştırıp çıkış yapın ve tekrar girin:
   `UPDATE sozluk.kullanicilar SET rol='admin' WHERE kullanici_adi='KULLANICI_ADINIZ';`

## Güvenlik
PDO prepared statements, `htmlspecialchars()`, `password_hash()`, CSRF belirteci, oturum kimliği yenileme ve sunucu tarafında girdi doğrulama.

## Ekran Görüntüleri
![Ana sayfa](anasayfa.png)
![İnceleme ve spoiler](inceleme.png)
![Listem](liste.png)
![Yönetim](yonetim.png)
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
- `[spoiler]...[/spoiler]` etiketiyle spoiler gizleme
- İzleme / okuma listesi
- Arama ve türe göre filtreleme
- Roller: Admin (başlık yönetimi, tüm incelemeleri silme) ve Kullanıcı

## Veritabanı
`kullanicilar`, `icerikler`, `incelemeler`, `liste`. Son iki tablo yabancı anahtarlarla ilk ikisine bağlıdır.

## Kurulum
Gereksinim: PHP 8 ve MySQL/MariaDB (ör. XAMPP).
1. Klasörü `htdocs/film-kitap-sozlugu` altına kopyalayın, Apache ve MySQL'i başlatın.
2. phpMyAdmin > İçe Aktar ile `database.sql` dosyasını yükleyin.
3. Gerekirse `config.php` içindeki veritabanı kullanıcı adı ve şifresini değiştirin.
4. `http://localhost/film-kitap-sozlugu/register.php` adresinden kayıt olun.
5. Admin yetkisi için phpMyAdmin'de çalıştırıp çıkış yapın ve tekrar girin:
   `UPDATE sozluk.kullanicilar SET rol='admin' WHERE kullanici_adi='KULLANICI_ADINIZ';`

## Güvenlik
PDO prepared statements, `htmlspecialchars()`, `password_hash()`, CSRF belirteci, oturum kimliği yenileme ve sunucu tarafında girdi doğrulama.

## Ekran Görüntüleri
![Ana sayfa](anasayfa.png)
![İnceleme ve spoiler](inceleme.png)
![Listem](liste.png)
![Yönetim](yonetim.png)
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
- `[spoiler]...[/spoiler]` etiketiyle spoiler gizleme
- İzleme / okuma listesi
- Arama ve türe göre filtreleme
- Roller: Admin (başlık yönetimi, tüm incelemeleri silme) ve Kullanıcı

## Veritabanı
`kullanicilar`, `icerikler`, `incelemeler`, `liste`. Son iki tablo yabancı anahtarlarla ilk ikisine bağlıdır.

## Kurulum
Gereksinim: PHP 8 ve MySQL/MariaDB (ör. XAMPP).
1. Klasörü `htdocs/film-kitap-sozlugu` altına kopyalayın, Apache ve MySQL'i başlatın.
2. phpMyAdmin > İçe Aktar ile `database.sql` dosyasını yükleyin.
3. Gerekirse `config.php` içindeki veritabanı kullanıcı adı ve şifresini değiştirin.
4. `http://localhost/film-kitap-sozlugu/register.php` adresinden kayıt olun.
5. Admin yetkisi için phpMyAdmin'de çalıştırıp çıkış yapın ve tekrar girin:
   `UPDATE sozluk.kullanicilar SET rol='admin' WHERE kullanici_adi='KULLANICI_ADINIZ';`

## Güvenlik
PDO prepared statements, `htmlspecialchars()`, `password_hash()`, CSRF belirteci, oturum kimliği yenileme ve sunucu tarafında girdi doğrulama.

## Ekran Görüntüleri
![Ana sayfa](anasayfa.png)
![İnceleme ve spoiler](inceleme.png)
![Listem](liste.png)
![Yönetim](yonetim.png)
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
- `[spoiler]...[/spoiler]` etiketiyle spoiler gizleme
- İzleme / okuma listesi
- Arama ve türe göre filtreleme
- Roller: Admin (başlık yönetimi, tüm incelemeleri silme) ve Kullanıcı

## Veritabanı
`kullanicilar`, `icerikler`, `incelemeler`, `liste`. Son iki tablo yabancı anahtarlarla ilk ikisine bağlıdır.

## Kurulum
Gereksinim: PHP 8 ve MySQL/MariaDB (ör. XAMPP).
1. Klasörü `htdocs/film-kitap-sozlugu` altına kopyalayın, Apache ve MySQL'i başlatın.
2. phpMyAdmin > İçe Aktar ile `database.sql` dosyasını yükleyin.
3. Gerekirse `config.php` içindeki veritabanı kullanıcı adı ve şifresini değiştirin.
4. `http://localhost/film-kitap-sozlugu/register.php` adresinden kayıt olun.
5. Admin yetkisi için phpMyAdmin'de çalıştırıp çıkış yapın ve tekrar girin:
   `UPDATE sozluk.kullanicilar SET rol='admin' WHERE kullanici_adi='KULLANICI_ADINIZ';`

## Güvenlik
PDO prepared statements, `htmlspecialchars()`, `password_hash()`, CSRF belirteci, oturum kimliği yenileme ve sunucu tarafında girdi doğrulama.

## Ekran Görüntüleri
![Ana sayfa](anasayfa.png)
![İnceleme ve spoiler](inceleme.png)
![Listem](liste.png)
![Yönetim](yonetim.png)
