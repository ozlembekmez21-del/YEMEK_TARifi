# Tarif Sitesi – Yemek Tarifi Paylaşım ve Malzeme Arama

PHP (PDO) + MySQL ile yazılmış tarif paylaşım sitesi. Eldeki malzemelere göre tarif filtreleme, porsiyon başına kalori hesabı ve favorilere ekleme özellikleri vardır.

## Özellikler
- **Malzemeye göre arama:** Elinizdeki malzemeleri işaretleyin; tarifler eşleşme oranına göre sıralanır veya yalnızca elinizdekilerle yapılabilenler listelenir.
- **Kalori:** Her tarifin kalorisi, malzeme gramı × malzemenin 100 g kalorisi ile hesaplanır (toplam ve porsiyon başına). Listede maksimum kaloriye göre filtrelenebilir.
- **Favoriler:** Giriş yapan kullanıcılar tarifleri favorilerine ekleyip çıkarabilir.
- **Tarif paylaşımı:** Kullanıcılar tarif ekler, düzenler, siler. Listede olmayan malzeme tarif formundan eklenebilir.
- **Roller:** `admin` (kullanıcı ve malzeme yönetimi, her tarifi düzenleme/silme) ve `kullanici`.

## Veritabanı (5 tablo)
`kullanicilar` 1—N `tarifler` N—N `malzemeler` (ara tablo `tarif_malzemeler`, gram bilgisi ile) ve `favoriler` (kullanıcı—tarif, N—N). Yabancı anahtarlar `ON DELETE CASCADE` / `RESTRICT` ile tanımlıdır.

## Kurulum
1. Projeyi XAMPP/WAMP `htdocs` klasörüne veya PHP destekli bir sunucuya kopyalayın (PHP 8.0+, MySQL/MariaDB).
2. phpMyAdmin'de `database.sql` dosyasını içe aktarın (`tarif_sitesi` veritabanını oluşturur, örnek veri ekler).
3. `config/db.php` içindeki kullanıcı adı/şifreyi kendi ortamınıza göre düzenleyin.
4. Tarayıcıdan `http://localhost/tarif-sitesi/` adresini açın.

**Yönetici hesabı:** `admin@tarif.local` / `Admin123!` (yayına almadan önce değiştirin). Yeni kayıt olanlar `kullanici` rolü alır; rol, admin panelinden değiştirilir.

## Güvenlik
- Tüm SQL sorguları PDO **prepared statements** ile çalışır (`EMULATE_PREPARES` kapalı).
- Çıktılar `htmlspecialchars()` ile (`e()` yardımcı fonksiyonu) kaçışlanır → XSS koruması.
- Şifreler `password_hash()` / `password_verify()` ile saklanır; girişte `session_regenerate_id()` kullanılır.
- Tüm POST formlarında CSRF jetonu vardır; silme ve favori işlemleri yalnızca POST kabul eder.
- Sunucu tarafı doğrulama: kullanıcı adı/e-posta/şifre, başlık, porsiyon, süre, gram ve kalori aralıkları.
- Yetki kontrolü: tarifi yalnızca sahibi veya admin düzenleyip silebilir; admin sayfaları `admin_zorunlu()` ile korunur.

## Dosya yapısı
```
config/db.php        PDO bağlantısı
includes/            functions.php (oturum, yetki, CSRF), header.php, footer.php
index.php            Tarif listesi + filtreler (malzeme, kalori, ad)
tarif.php            Tarif detayı, kalori tablosu, favori düğmesi
tarif_form.php       Tarif ekleme / güncelleme
tarif_sil.php        Tarif silme
favori.php, favoriler.php
giris.php, kayit.php, cikis.php
admin.php            Kullanıcı rolleri / silme (admin)
malzemeler.php       Malzeme CRUD (admin)
database.sql         Şema + örnek veri
```

## Ekran görüntüleri
Projeyi çalıştırdıktan sonra `docs/` klasörüne ekran görüntülerini ekleyip aşağıya bağlayın:

| Ekran | Dosya |
|---|---|
| Tarif listesi ve filtre | `docs/liste.png` |
| Tarif detayı | `docs/detay.png` |
| Tarif ekleme formu | `docs/form.png` |
| Admin paneli | `docs/admin.png` |

![Tarif listesi](docs/liste.png)
