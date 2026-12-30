# Tarif Sitesi – Yemek Tarifi Paylaşım ve Malzeme Arama

PHP (PDO) + MySQL ile yazılmış tarif paylaşım sitesi. Eldeki malzemelere göre tarif filtreleme, porsiyon başına kalori hesabı ve favorilere ekleme özellikleri vardır.

- **GitHub Pages (tanıtım ve demo sayfası):** https://ozlembekmez21-del.github.io/YEMEK_TARifi/
- **GitHub deposu:** https://github.com/ozlembekmez21-del/YEMEK_TARifi

## İçindekiler

0. [Giriş ve Bildirim Notu](#giriş-ve-bildirim-notu)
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

## Giriş ve Bildirim Notu

**Değerlendirme yapacak kişi için not:**

- Uygulama PHP + MySQL gerektirdiği için GitHub Pages'te çalışmaz. Pages adresinde projenin tanıtımı ve tarayıcıda çalışan bir demosu (malzemeye göre arama, kalori filtresi, favoriler) vardır. Tam sürüm [Kurulum](#kurulum) adımlarıyla yerelde (XAMPP) çalıştırılır; giriş sayfası `http://localhost/tarif-sitesi/giris.php` adresindedir.
- **Yönetici (admin) girişi:** `admin@tarif.local` / `Admin123!`
- **Kullanıcı girişi:** `Kayıt ol` sayfasından hesap oluşturulur; yeni hesaplar her zaman `kullanici` rolünü alır. Admin menüleri (Kullanıcılar, Malzemeler) bu rolde görünmez ve `admin.php` adresi yazılsa bile "yalnızca yöneticiler erişebilir" yanıtı döner.
- Güvenlik gereği yönetici şifresi yayına almadan önce değiştirilmelidir.

**Sitenin gösterdiği bildirim mesajları** (işlem sonrası sayfanın üstünde yeşil bilgi kutusu, hata durumunda kırmızı kutu):

| İşlem | Bildirim |
|---|---|
| Başarılı giriş | "Hoş geldiniz, kullanıcı adı." |
| Hatalı giriş | "E-posta veya şifre hatalı." (hangisinin yanlış olduğu belirtilmez) |
| Kayıt | "Kayıt tamamlandı. Giriş yapabilirsiniz." |
| Tarif ekleme/güncelleme | "Tarif kaydedildi." |
| Tarif silme | "Tarif silindi." |
| Favori | "Favorilere eklendi." / "Favorilerden çıkarıldı." |
| Admin işlemleri | "Rol güncellendi.", "Kullanıcı ve tarifleri silindi.", "Malzeme kaydedildi.", "Malzeme silindi." |
| Form hatası | Hatalı alanlar kırmızı kutuda madde madde listelenir. |

## Özellikler

- **Malzemeye göre arama:** Elinizdeki malzemeleri işaretleyin; tarifler eşleşme oranına göre sıralanır veya yalnızca elinizdekilerle yapılabilenler listelenir.
- **Kalori bilgisi:** Her tarifin kalorisi, malzeme gramı × malzemenin 100 g kalorisi ile hesaplanır (toplam ve porsiyon başına). Listede maksimum kaloriye göre filtrelenebilir.
- **Favoriler:** Giriş yapan kullanıcılar tarifleri favorilerine ekleyip çıkarabilir, "Favorilerim" sayfasında görür.
- **Tarif paylaşımı:** Kullanıcılar tarif ekler, düzenler, siler. Listede olmayan malzeme tarif formundan eklenebilir.
- **Yönetim:** Admin kullanıcı rollerini, kullanıcıları ve malzemeleri yönetir; her tarifi düzenleyip silebilir.

## Değerlendirme kriterlerinin karşılanması

| Kriter | Karşılandığı yer |
|---|---|
| Veritabanı tasarımı (PDO) | [1. Veritabanı Tasarımı (PDO)](#1-veritabanı-tasarımı-pdo) |
| Oturum ve yetkilendirme | [2. Oturum ve Yetkilendirme](#2-oturum-ve-yetkilendirme) |
| Tam CRUD işlemleri | [3. Tam CRUD İşlemleri](#3-tam-crud-i̇şlemleri) |
| Güvenlik ve veri doğrulama | [4. Güvenlik ve Veri Doğrulama](#4-güvenlik-ve-veri-doğrulama) |
| GitHub teslimi ve dokümantasyon | Kaynak kodlar, `database.sql` ve ekran görüntülü bu README bu depodadır; tanıtım sayfası GitHub Pages ile yayınlanır. |

### 1. Veritabanı Tasarımı (PDO)

**Bağlantı** (`config/db.php`): PDO ile kurulur, hatalar istisna olarak yakalanır, gerçek prepared statement kullanılır.

```php
$pdo = new PDO('mysql:host=localhost;dbname=tarif_sitesi;charset=utf8mb4', $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
```

**Tablolar (5 adet, ilişkili):**

| Tablo | Amaç | Önemli alanlar ve kısıtlar |
|---|---|---|
| `kullanicilar` | Kullanıcı hesapları | `kullanici_adi` ve `email` UNIQUE, `sifre` (hash), `rol` ENUM('admin','kullanici') |
| `tarifler` | Ana içerik | `kullanici_id` → `kullanicilar` (ON DELETE CASCADE), başlık, yapılış, porsiyon, süre |
| `malzemeler` | Malzeme listesi | `ad` UNIQUE, `kalori_100g` |
| `tarif_malzemeler` | Detay / ilişki tablosu | Bileşik birincil anahtar (`tarif_id`, `malzeme_id`), `gram`; tarif silinince CASCADE, kullanılan malzeme silinmeye çalışılınca RESTRICT |
| `favoriler` | Kullanıcı–tarif favorileri | Bileşik birincil anahtar (`kullanici_id`, `tarif_id`), her iki yabancı anahtar CASCADE |

İlişkiler: `kullanicilar` 1—N `tarifler`; `tarifler` N—N `malzemeler` (`tarif_malzemeler` üzerinden); `kullanicilar` N—N `tarifler` (`favoriler` üzerinden). Şema ve örnek veri `database.sql` dosyasındadır.

### 2. Oturum ve Yetkilendirme

- **Oturum:** `includes/functions.php` içinde `session_start()` ile başlar; giriş yapan kullanıcının `uid`, `ad` ve `rol` bilgisi `$_SESSION` içinde tutulur.
- **Giriş** (`giris.php`): E-posta ile kullanıcı bulunur, `password_verify()` ile doğrulanır, başarılıysa `session_regenerate_id(true)` çağrılır (oturum sabitleme saldırısına karşı).
- **Çıkış** (`cikis.php`): `$_SESSION` boşaltılır ve `session_destroy()` çağrılır.
- **Kayıt** (`kayit.php`): Şifre `password_hash($sifre, PASSWORD_DEFAULT)` ile saklanır; düz metin şifre veritabanında bulunmaz. Yeni hesap her zaman `kullanici` rolüyle açılır.
- **İki rol:** `admin` ve `kullanici`.
- **Erişim kontrolü:** `giris_zorunlu()` giriş yapmamış kullanıcıyı `giris.php`'ye yönlendirir; `admin_zorunlu()` admin olmayanlara 403 döndürür. Tarifi düzenleme/silme yalnızca sahibine veya admin'e açıktır (sunucu tarafında kontrol edilir; menüde düğmenin gizlenmesine güvenilmez).

### 3. Tam CRUD İşlemleri

| İşlem | Dosya | SQL |
|---|---|---|
| **Create** (ekleme) | `tarif_form.php` | `INSERT INTO tarifler`, malzemeler için `INSERT INTO tarif_malzemeler` |
| **Read** (listeleme/filtreleme) | `index.php`, `tarif.php`, `favoriler.php` | `SELECT` + `JOIN` + `GROUP BY`; ada, kaloriye ve eldeki malzemelere göre filtre |
| **Update** (güncelleme) | `tarif_form.php?id=` | `UPDATE tarifler`; malzeme satırları silinip yeniden eklenir |
| **Delete** (silme) | `tarif_sil.php` | `DELETE FROM tarifler` (bağlı malzeme ve favori kayıtları CASCADE ile silinir) |

- Tarif ekleme ve güncelleme **transaction** (`beginTransaction`, `commit`, `rollBack`) içinde yapılır; hata olursa yarım kayıt kalmaz.
- Admin için ek CRUD: `malzemeler.php` (malzeme ekle/güncelle/sil) ve `admin.php` (rol değiştir, kullanıcı sil).
- Silme ve favori işlemleri yalnızca POST ile çalışır ve CSRF jetonu ister.

### 4. Güvenlik ve Veri Doğrulama

| Tehdit | Önlem |
|---|---|
| SQL Injection | Tüm sorgular PDO **prepared statements** ile çalışır; kullanıcı girdisi sorguya doğrudan eklenmez. |
| XSS | Ekrana basılan her değer `htmlspecialchars()` ile (`e()` fonksiyonu) kaçışlanır. |
| CSRF | Tüm POST formlarında oturuma bağlı jeton vardır; `hash_equals()` ile doğrulanır. |
| Şifre güvenliği | `password_hash()` / `password_verify()`; hatalı girişte genel hata mesajı verilir. |
| Yetkisiz erişim | `giris_zorunlu()`, `admin_zorunlu()` ve sahiplik kontrolü (403). |

**Form doğrulama kuralları (sunucu tarafında):**

| Alan | Kural |
|---|---|
| Kullanıcı adı | 3-30 karakter; yalnızca harf, rakam, alt çizgi; benzersiz |
| E-posta | `FILTER_VALIDATE_EMAIL`, en çok 120 karakter; benzersiz |
| Şifre | En az 6 karakter, tekrar alanıyla aynı olmalı |
| Tarif başlığı | 3-120 karakter |
| Açıklama | En çok 255 karakter |
| Yapılış | En az 10 karakter |
| Porsiyon / süre | 1-50 / 1-1440 dakika |
| Malzeme miktarı | 0'dan büyük, en çok 5000 g; en az bir malzeme seçilmeli |
| Yeni malzeme | Ad en çok 60 karakter, kalori 0-900 kcal/100 g |

Geçersiz girişte form, girilen değerlerle birlikte hata listesiyle yeniden gösterilir.

## Kullanılan teknolojiler

PHP 8 · PDO · MySQL/MariaDB · oturum (SESSION) · HTML/CSS. Tanıtım ve demo sayfası için HTML, CSS ve JavaScript.

## Kurulum

1. Projeyi XAMPP/WAMP `htdocs` klasörüne (ör. `htdocs/tarif-sitesi`) veya PHP destekli bir sunucuya kopyalayın (PHP 8.0+, MySQL/MariaDB).
2. XAMPP Control Panel'den **Apache** ve **MySQL**'i başlatın.
3. `http://localhost/phpmyadmin` adresinde **SQL** sekmesine `database.sql` içeriğini yapıştırın veya **İçe Aktar** ile `database.sql` dosyasını yükleyin (`tarif_sitesi` veritabanını oluşturur, örnek veri ekler).
4. `config/db.php` içindeki kullanıcı adı/şifreyi kendi ortamınıza göre düzenleyin (XAMPP varsayılanı: `root`, şifresiz).
5. Tarayıcıdan `http://localhost/tarif-sitesi/` adresini açın.

## Veritabanı tasarımı

Ayrıntılı tablo açıklaması [1. Veritabanı Tasarımı (PDO)](#1-veritabanı-tasarımı-pdo) bölümündedir.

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

## Güvenlik önlemleri

Önlemler ve doğrulama kuralları [4. Güvenlik ve Veri Doğrulama](#4-güvenlik-ve-veri-doğrulama) bölümünde tablo hâlinde verilmiştir.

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

