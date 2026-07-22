# MÜSİAD Şube Değerlendirme Sistemi

81 şubenin faaliyet verilerini merkezi olarak toplamak, aylık bazda puanlamak ve karşılaştırmalı raporlar üretmek için geliştirilmiş web tabanlı bir değerlendirme uygulamasıdır. Laravel altyapısı üzerine kuruludur.

---

## Uygulama Ne İşe Yarar?

Sistem, MÜSİAD birimlerinin şubelerini belirli kategorilere ve dönemlere göre puanlamasını sağlar. Her birim kendi kullanıcı girişiyle sisteme bağlanır, değerlendirme dönemleri oluşturur, kategoriler tanımlar ve şubelerin aylık performansını girer. Girilen veriler otomatik olarak puana dönüştürülür, harita ve grafiklerle görselleştirilir ve Excel çıktısı olarak dışa aktarılabilir.

### Temel Kullanım Amaçları
- Şubelerin faaliyet verilerini **tek merkezde** toplamak
- Verileri **aylık ve kategori bazında** puanlamak
- Şubeleri **karşılaştırmalı** olarak değerlendirmek
- Sonuçları **harita, tablo ve Excel** formatında raporlamak

---

## Çalışma Mantığı (Temel Akış)

Uygulama, baştan sona aşağıdaki mantıkla ilerler:

1. **Giriş (Login)** — Kullanıcı biriminizi seçer ve şifresini girer. Sistem birim bazlı oturum açar.
   > Birimler: *Teşkilatlanma*, *Dış İlişkiler*, *Genç MÜSİAD*

2. **Dönem (Değerlendirme Periyodu)** — Her birim kendi değerlendirme dönemlerini oluşturur. Dönem 12 aylık tam yıl olabilir ya da özel seçilmiş aylardan oluşabilir. Dönemler *AÇIK* veya *KAPALI* durumda tutulabilir.

3. **Kategoriler** — Her dönem için değerlendirme başlıkları (kategoriler) tanımlanır. Her kategorinin bir maksimum puanı ve hedefi vardır (sabit hedef veya üye sayısına oranlı hedef). Kategoriler bir dönemden diğerine kopyalanabilir.

4. **Şubeler** — Yurt içi ve yurt dışı şubeler tanımlanır (il/ilçe veya ülke/şehir bilgisiyle). Üye sayısı, aktiflik durumu gibi bilgiler yönetilir.

5. **Puanlama** — Değerlendirmenin kalbi. Her şube için, her ay ve her kategori bazında veri girilir. Bu veriler tek bir esnek **JSON yapısında** (`veriler`) saklanır. Sistem, doldurulmuş hücre oranına göre otomatik **tamamlanma yüzdesi** hesaplar.

6. **Raporlar** — Girilen veriler kategori bazında puana çevrilir; Türkiye haritası (il sınırları) üzerinde ve tablolarda görselleştirilir; şubeler karşılaştırılır.

7. **Excel Dışa Aktarım** — Üç tür çıktı üretilebilir:
   - **Karne** — tek şubenin dönem karnesi
   - **Toplu** — tüm şubelerin toplu dökümü
   - **Karşılaştırma** — şubeler arası karşılaştırma tablosu

---

## Teknik Yapı

| Bileşen | Açıklama |
|---|---|
| **Çatı (Framework)** | Laravel |
| **Veritabanı** | SQLite (varsayılan) · MySQL'e geçişe hazır |
| **Kimlik doğrulama** | Birim bazlı oturum (session) + bcrypt parola hash |
| **Frontend** | Blade şablonları, saf JavaScript, Leaflet (harita) |
| **Excel** | phpoffice/phpspreadsheet + özel XLSX üretici |

### Veri Modeli (Özet)
- **Donem** — değerlendirme dönemi (birim, yıl, seçili aylar, durum)
- **Kategori** — döneme bağlı değerlendirme başlığı (maksimum puan, hedef)
- **Sube** — şube bilgileri (konum, üye sayısı, aktiflik)
- **Puanlama** — şube + dönem bazında aylık verileri tutan JSON kaydı

---

## Kurulum

```bash
# 1. Bağımlılıkları yükleyin
composer install

# 2. Ortam dosyasını hazırlayın
cp .env.example .env
php artisan key:generate

# 3. Veritabanını oluşturun (SQLite dosyası hazır gelir)
php artisan migrate

# 4. Uygulamayı başlatın
php artisan serve
```

> **Gereksinim:** Uygulama **PHP 8.4+** ile çalışır. Daha eski sürümlerde bağımlılık kontrolü hata verir.

### MySQL'e Geçiş
`.env` dosyasında `DB_CONNECTION=mysql` yapıp ilgili `DB_*` satırlarının yorumunu kaldırmanız yeterlidir. Şema yapısı her iki veritabanıyla da uyumludur.

### Güvenlik Ayarları
Birim giriş şifreleri `config/birimler.php` üzerinden yönetilir ve `.env` ile override edilebilir. **Üretim ortamında varsayılan şifreler mutlaka değiştirilmelidir** (`.env.example` içindeki yönergelere bakın) ve `APP_DEBUG=false` yapılmalıdır.

---

## Projede Yapılan Düzenlemeler

Aşağıdaki çalışma; uygulamanın **güvenliğini artırmak, veri bütünlüğünü sağlamak, kod tabanını sadeleştirmek ve bakım maliyetini düşürmek** amacıyla gerçekleştirilmiştir.

- **Veritabanı yapısı güncellendi.** Puanlama kayıtları daha esnek ve yönetilebilir bir JSON veri modeline taşındı.
- **Veritabanı varsayılanı SQLite olarak değiştirildi.** İstenildiğinde MySQL'e geçiş yapılabilecek şekilde yapı korundu.
- **Veri bütünlüğü artırıldı.** Foreign key ve unique kısıtları eklenerek hatalı veya mükerrer kayıtların oluşması engellendi.
- **CSRF koruması tüm POST istekleri için aktif hale getirildi.** Daha önce muaf tutulan API istekleri de güvenlik kapsamına alındı.
- **Frontend tarafına otomatik CSRF token yönetimi eklendi.** Böylece tüm istekler merkezi olarak güvenli hale getirildi.
- **Kimlik doğrulama mekanizması güçlendirildi.** Sabit şifreler kaldırılarak güvenli parola hash (bcrypt) yapısına geçildi.
- **Brute-force saldırılarına karşı giriş deneme limiti eklendi.** Aynı IP ve birim için dakikada en fazla 5 başarısız girişe izin veriliyor.
- **Oturum güvenliği artırıldı.** Giriş ve çıkışta session yenileniyor, belirli süre işlem yapılmadığında oturum otomatik sonlandırılıyor.
- **Birim bilgileri ve güvenlik ayarları yapılandırma dosyasına taşındı.** Böylece kod değiştirmeden yönetilebilir hale getirildi.
- **Kullanıcı giriş doğrulamaları güçlendirildi.** Şube, dönem ve puanlama işlemlerinde eksik veya hatalı veri girişleri engellendi.
- **Dönem eşleştirme mekanizması iyileştirildi.** Yaklaşık (LIKE) arama yerine doğrudan ve güvenilir eşleştirme kullanılmaya başlandı.
- **Puanlama kayıtlarında veri doğrulama ve hata kontrolü artırıldı.** Beklenmeyen veri girişlerinde sistemin hata vermesi önlendi.
- **Kullanılmayan route ve API endpoint'leri temizlendi.** Projede aktif olmayan ve erişilmeyen servisler kaldırıldı.
- **Harita modülündeki dosya yolu problemleri giderildi.** İl sınırlarının yüklenmesini engelleyen 404 hatası çözüldü.
- **JavaScript dosya yapısı Laravel standartlarına uygun hale getirildi.** Statik dosyaların doğru şekilde servis edilmesi sağlandı.
- **Kullanılmayan kodlar, eski scriptler ve gereksiz dosyalar projeden kaldırıldı.** Kod tabanı sadeleştirildi ve bakım kolaylaştırıldı.
- **Ortam (environment) yapılandırmaları güncellendi.** Üretim ortamı için daha güvenli varsayılan ayarlar ve örnek yapılandırmalar eklendi.

### Genel Değerlendirme
Yapılan çalışmaların temel amacı; uygulamanın güvenliğini artırmak, veri bütünlüğünü sağlamak, kod tabanını sadeleştirmek ve bakım maliyetini düşürmek olmuştur. Bu kapsamda güvenlik açıkları giderilmiş, doğrulama mekanizmaları güçlendirilmiş, gereksiz kodlar temizlenmiş ve uygulama Laravel standartlarına daha uygun hale getirilmiştir.

### Kalan Tek Adım
Uygulamanın çalıştırılacağı **PHP 8.4+** ortamında veritabanı migrasyonlarının çalıştırılmasıdır:

```bash
php artisan migrate
```

Bunun dışında tüm değişiklikler kaynak kod seviyesinde tamamlanmıştır.
