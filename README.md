# Tarif Sitesi – Yemek Tarifi Paylaşım ve Malzeme Arama

PHP (PDO) + MySQL ile yazılmış tarif paylaşım sitesi. Eldeki malzemelere göre tarif filtreleme, porsiyon başına kalori hesabı ve favorilere ekleme özellikleri vardır.

- **GitHub Pages (tanıtım ve demo sayfası):** https://ozlembekmez21-del.github.io/YEMEK_TARifi/
- **GitHub deposu:** https://github.com/ozlembekmez21-del/YEMEK_TARifi

> GitHub Pages yalnızca statik sayfa yayınlayabildiği için bu adreste projenin tanıtımı ve tarayıcıda çalışan bir demosu (malzemeye göre arama, kalori filtresi, favoriler) bulunur. Giriş, tarif paylaşma ve yönetim özellikleri PHP + MySQL gerektirir; [Kurulum](#kurulum) adımlarıyla yerel sunucuda (XAMPP) çalıştırılır.

## İçindekiler

1. [Özellikler](#özellikler)
2. [Değerlendirme kriterlerinin karşılanması](#değerlendirme-kriterlerinin-karşılanması)
3. [Kullanılan teknolojiler](#kullanılan-teknolojiler)
4. [Kurulum](#kurulum)
5. [Veritabanı tasarımı](#veritabanı-tasarımı)
6. [Roller ve yetkiler](#roller-ve-yetkiler)
7. [Güvenlik önlemleri](#güvenlik-önlemleri)
8. [Klasör yapısı](#klasör-yapısı)
9. [Ekran görüntüleri](#ekran-görüntüleri)
10. [Sık karşılaşılan sorunlar](#sık-karşılaşılan-sorunlar)

## Özellikler

- **Malzemeye göre arama:** Elinizdeki malzemeleri işaretleyin; tarifler eşleşme oranına göre sıralanır veya yalnızca elinizdekilerle yapılabilenler listelenir.
- **Kalori bilgisi:** Her tarifin kalorisi, malzeme gramı × malzemenin 100 g kalorisi ile hesaplanır (toplam ve porsiyon başına). Listede maksimum kaloriye göre filtrelenebilir.
- **Favoriler:** Giriş yapan kullanıcılar tarifleri favorilerine ekleyip çıkarabilir, "Favorilerim" sayfasında görür.
- **Tarif paylaşımı:** Kullanıcılar tarif ekler, düzenler, siler. Listede olmayan malzeme tarif formundan eklenebilir.
- **Yönetim:** Admin kullanıcı rollerini, kullanıcıları ve malzemeleri yönetir; her tarifi düzenleyip silebilir.

## Değerlendirme kriterlerinin karşılanması

| Kriter | Nasıl karşılandı |
|---|---|
| Veritabanı tasarımı (PDO) | 5 ilişkili tablo (`kullanicilar`, `tarifler`, `malzemeler`, `tarif_malzemeler`, `favoriler`); bağlantı `config/db.php` içinde PDO ile kurulur. |
| Oturum ve yetkilendirme | SESSION tabanlı giriş/çıkış (`giris.php`, `cikis.php`), şifreler `password_hash()` ile saklanır, `admin` ve `kullanici` olmak üzere 2 rol vardır. |
| Tam CRUD işlemleri | Tarif ekleme (`tarif_form.php`), listeleme/filtreleme (`index.php`), güncelleme (`tarif_form.php?id=`), silme (`tarif_sil.php`). Admin için ayrıca malzeme CRUD'u (`malzemeler.php`) ve kullanıcı yönetimi (`admin.php`). |
| Güvenlik ve veri doğrulama | Prepared statements (SQL Injection), `htmlspecialchars()` (XSS), CSRF jetonu, sunucu tarafı form doğrulama. |
| GitHub teslimi ve dokümantasyon | Kaynak kodlar, `database.sql` dosyası ve ekran görüntülü bu README GitHub deposundadır; tanıtım sayfası GitHub Pages ile yayınlanır. |

## Kullanılan teknolojiler

PHP 8 · PDO · MySQL/MariaDB · oturum (SESSION) · HTML/CSS. Tanıtım ve demo sayfası için HTML, CSS ve JavaScript.

## Kurulum

1. Projeyi XAMPP/WAMP `htdocs` klasörüne (ör. `htdocs/tarif-sitesi`) veya PHP destekli bir sunucuya kopyalayın (PHP 8.0+, MySQL/MariaDB).
2. XAMPP Control Panel'den **Apache** ve **MySQL**'i başlatın.
3. `http://localhost/phpmyadmin` adresinde **SQL** sekmesine `database.sql` içeriğini yapıştırın veya **İçe Aktar** ile `database.sql` dosyasını yükleyin (`tarif_sitesi` veritabanını oluşturur, örnek veri ekler).
4. `config/db.php` içindeki kullanıcı adı/şifreyi kendi ortamınıza göre düzenleyin (XAMPP varsayılanı: `root`, şifresiz).
5. Tarayıcıdan `http://localhost/tarif-sitesi/` adresini açın.

**Yönetici hesabı:** `admin@tarif.local` / `Admin123!` (yayına almadan önce değiştirin). Yeni kayıt olanlar `kullanici` rolü alır.

## Veritabanı tasarımı

`kullanicilar` 1—N `tarifler` N—N `malzemeler` (ara tablo `tarif_malzemeler`, gram bilgisi ile) ve `favoriler` (kullanıcı—tarif, N—N). Yabancı anahtarlar `ON DELETE CASCADE` / `RESTRICT` ile tanımlıdır. Şema ve örnek veri `database.sql` dosyasındadır.

```
kullanicilar (id, kullanici_adi, email, sifre, rol)
tarifler (id, kullanici_id, baslik, aciklama, yapilis, porsiyon, sure)
malzemeler (id, ad, kalori_100g)
tarif_malzemeler (tarif_id, malzeme_id, gram)
favoriler (kullanici_id, tarif_id)
```

## Roller ve yetkiler

| İşlem | Ziyaretçi | Kullanıcı | Admin |
|---|---|---|---|
| Tarifleri görme, filtreleme | ✔ | ✔ | ✔ |
| Kayıt olma, giriş yapma | ✔ | – | – |
| Tarif ekleme, favori işlemleri | – | ✔ | ✔ |
| Kendi tarifini düzenleme/silme | – | ✔ | ✔ |
| Başkasının tarifini düzenleme/silme | – | – | ✔ |
| Kullanıcı rolü değiştirme/silme, malzeme yönetimi | – | – | ✔ |

Yeni kayıt olan herkes `kullanici` rolü alır. Rol yükseltme yalnızca admin panelinden yapılır; admin sayfalarına doğrudan adres yazılsa bile `admin_zorunlu()` yetkisiz erişimi engeller.

## Güvenlik önlemleri

- Tüm SQL sorguları PDO **prepared statements** ile çalışır (`EMULATE_PREPARES` kapalı) → SQL Injection koruması.
- Çıktılar `htmlspecialchars()` ile (`e()` yardımcı fonksiyonu) kaçışlanır → XSS koruması.
- Şifreler `password_hash()` / `password_verify()` ile saklanır; girişte `session_regenerate_id()` kullanılır.
- Tüm POST formlarında CSRF jetonu vardır; silme ve favori işlemleri yalnızca POST kabul eder.
- Sunucu tarafı doğrulama: kullanıcı adı/e-posta/şifre, başlık, porsiyon, süre, gram ve kalori aralıkları.
- Yetki kontrolü: tarifi yalnızca sahibi veya admin düzenleyip silebilir.

## Klasör yapısı

```
config/db.php        PDO bağlantısı
includes/            functions.php (oturum, yetki, CSRF), header.php, footer.php
assets/style.css     Stil dosyası
index.php            Tarif listesi + filtreler (malzeme, kalori, ad)
tarif.php            Tarif detayı, kalori tablosu, favori düğmesi
tarif_form.php       Tarif ekleme / güncelleme
tarif_sil.php        Tarif silme
favori.php, favoriler.php
giris.php, kayit.php, cikis.php
admin.php            Kullanıcı rolleri / silme (admin)
malzemeler.php       Malzeme CRUD (admin)
database.sql         Şema + örnek veri
docs/index.html      GitHub Pages tanıtım ve demo sayfası
```

## Ekran görüntüleri

| Tarif listesi ve filtre | Tarif detayı |
|---|---|
| ![Tarif listesi](docs/liste.png) | ![Tarif detayı](docs/detay.png) |

| Tarif ekleme formu | Admin paneli |
|---|---|
| ![Tarif ekleme formu](docs/form.png) | ![Admin paneli](docs/admin.png) |

## Sık karşılaşılan sorunlar

| Sorun | Çözüm |
|---|---|
| "Veritabanına bağlanılamadı" | MySQL'in çalıştığını, `database.sql`'in içe aktarıldığını ve `config/db.php` bilgilerinin doğru olduğunu kontrol edin. |
| phpMyAdmin'de içe aktarırken `<?php` veya `<!DOCTYPE` hatası | `.php` ve `.html` dosyaları phpMyAdmin'e verilmez; yalnızca `database.sql` içe aktarılır. Olmuyorsa SQL sekmesine içeriği yapıştırın. |
| `#1046 No database selected` uyarısı | SQL sekmesinde ilk komutlarda çıkabilir, zararsızdır; tablolar `tarif_sitesi` içinde oluşur. |
| "Failed opening required ... functions.php" | `includes/` klasörü `htdocs/tarif-sitesi/` içinde eksik veya bir klasör içeride kalmış; dosya yolunu kontrol edin. |
| Sayfa stilsiz görünüyor | `assets/style.css` dosyasının `assets` klasöründe olduğundan emin olun. |
| Apache başlamıyor | 80 portunu başka bir program kullanıyor olabilir; XAMPP'te portu değiştirin veya o programı kapatın. |
| Kayıt olurken hata | Kullanıcı adı 3-30 karakter olmalı ve yalnızca harf, rakam, alt çizgi içermelidir (Türkçe karakter ve boşluk olmaz). |
| GitHub Pages'te sayfa yerine README görünüyor | Yayın klasöründe adı tam olarak `index.html` olan dosya olmalı (`index (1).html` çalışmaz). |
| Pages adresi eski sürümü gösteriyor | Birkaç dakika bekleyip **Ctrl+F5** ile yenileyin. |
