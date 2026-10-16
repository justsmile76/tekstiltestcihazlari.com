# tekstiltestcihazlari.com — SEO, GEO ve büyüme yol haritası

## Konumlandırma kararı

- **PRO-SER:** Türkiye odaklı, teklif/servis/kalibrasyon erişimi güçlü tekstil test cihazları çözüm markası.
- **TexLab:** geniş, çok dilli üretici kataloğu ve küresel ihracat markası; aynı metinler veya iddialar kopyalanmayacak.
- **Prowhite:** yanmazlık ve laboratuvar test teknolojilerinde daha teknik ürün/uygulama anlatımı sunuyor; PRO-SER sayfaları, Türkiye satış-sonrası destek ve gerçek proje gereksinimlerine odaklanacak.
- Her sayfada ürün, kullanım senaryosu, ilgili standart, teknik destek ve teklif çağrısı birlikte yer alacak.

## Mevcut bulgular

- Ürün, kategori, ürün detayı, teklif ve iletişim akışları çalışıyor; talepler MySQL'e kaydoluyor ve e-posta bildirimi gönderiliyor.
- `robots.txt` mevcut; XML sitemap ve Sitemap bildirimi yok.
- Sayfalarda tutarlı canonical, Open Graph, Twitter kartı ve JSON-LD şeması yok.
- Ürün detaylarında temel içerik var; standart, sektör, satın alma/servis kanıtı ve sık sorulan sorular içerik kümesi eksik.
- Yönetim paneli sayım veriyor; teklif/iletişim kayıtlarını işletilebilir biçimde listeleme ve durum yönetimi yok.

## Uygulama sırası

## Çalışma durak noktası — 16.10.2026

- Aşama 1 tamamlandı: dinamik `sitemap.xml`, `robots.txt` sitemap bildirimi ve temel canonical/meta altyapısı canlıda.
- Aşama 2 kısmen tamamlandı: ana, katalog, kategori ve ürün sayfalarında canonical/Open Graph/Twitter meta; ürün detayında `Product` JSON-LD var.
- Aşama 3 başlatıldı: `TXL-KMS-001` için örnek ürün detay sayfası, teknik özellikler, standartlar, teklif çağrısı ve “Aynı kategoriden” kartları canlıda.
- **Burada duruldu.** Kullanıcı onayı olmadan sonraki aşamaya geçilmeyecek; sonraki çalışma bu dosyadaki işaretlenmemiş maddelerden, öncelikle Aşama 2'nin kalan şema/erişilebilirlik kontrolleri veya kullanıcının yönlendireceği Aşama 3 ürün içeriği ile sürdürülecek.

### 0. Temel ölçüm ve teknik hazırlık

- [ ] Google Search Console ve Bing Webmaster Tools doğrulaması; GA4/Matomo ölçüm tercihi.
- [ ] Baseline kaydı: indekslenen URL, sorgu, tıklama, Core Web Vitals, form dönüşümü.
- [ ] Canlı hata günlüğü, HTTPS/tek alan adı yönlendirmesi, 404 ve robots kurallarının kontrolü.

### 1. Tarama ve indeksleme altyapısı

- [x] Dinamik `sitemap.xml`: ana sayfa, ürün listesi, aktif kategoriler ve aktif ürünler.
- [x] `robots.txt` içine sitemap bildirimi.
- [ ] Sitemap kapsamına standart ve yeni içerik sayfalarını ekleme; yönetim ve tek kullanımlık araçların indeks dışı kalmasını denetleme.
- [ ] Her herkese açık URL için canonical URL, doğru HTTP durumları ve kalıcı yönlendirme ilkesi.

### 2. Sayfa SEO altyapısı

- [x] Ortak `<head>` bileşeni: ana, katalog, kategori ve ürün sayfaları için canonical, Open Graph ve Twitter card.
- [ ] Kalan sayfalarda benzersiz title/meta description denetimi.
- [ ] JSON-LD: `Organization`, `WebSite`, `BreadcrumbList`, `FAQPage` ve uygun sayfalarda `ContactPage`; ürünlerde `Product` JSON-LD başlangıçta uygulandı.
- [ ] Görsel alt metinleri, ölçülü başlık hiyerarşisi, erişilebilir bağlantı metinleri ve performanslı görsel teslimi.

### 3. Ürün ve standart içerik kümesi

- [ ] 11 kategori için özgün giriş, kullanım alanları, standartlar, seçim rehberi ve SSS.
- [ ] Her ürün için özgün teknik özellik, ilgili standart, uygulama, teslim/servis bilgisi, görsel ve teklif CTA'sı.
- [ ] Standart sayfaları: ISO/ASTM/AATCC/EN/NFPA kodu → test amacı → uygun cihazlar → teklif bağlantısı.
- [ ] Sektör sayfaları: tekstil, konfeksiyon, otomotiv tekstili, teknik tekstil, halı, deri/ayakkabı.

### 4. GEO (yapay zekâ yanıt motorları) ve güven sinyalleri

- [ ] Her önemli sayfada kısa, açık cevap blokları: "Bu cihaz neyi ölçer?", "Hangi standartları destekler?", "Kimler için?".
- [ ] Kaynaklanabilir birincil kanıtlar: üretici/tedarikçi bilgisi, kalibrasyon/servis süreci, gerçek teknik doküman ve sertifika.
- [ ] Tutarlı marka kimliği, adres/telefon/e-posta, yayın-güncelleme tarihi ve uzmanlık sahipliği.
- [ ] İddiaları doğrulanamayan "en iyi", sertifika veya uyumluluk ifadelerinden kaçınma.

### 5. Dönüşüm ve satış operasyonu

- [ ] Yönetim panelinde teklif ve iletişim listesi, durum, not, takip tarihi ve filtreler.
- [ ] Ürün bazlı teklif formunda ürün kodu, standart ve kampanya/UTM kaydı.
- [ ] Telefon/WhatsApp/teklif formu tıklamalarının analitik olay olarak ölçülmesi.
- [ ] Otomatik ilk yanıt, teklif SLA raporu ve spam/tekrar talep takibi.

### 6. Yetki ve içerik büyümesi

- [ ] Aylık 2-4 teknik rehber: standart açıklamaları, test seçimi, bakım/kalibrasyon, sektör uygulamaları.
- [ ] PDF teknik föyler, kalibrasyon ve servis sayfaları; ilgili ürün ve standartlara iç bağlantılar.
- [ ] Referans proje/vaka çalışmaları için müşteri izniyle yayın planı.

### 7. Sürekli iyileştirme

- [ ] Aylık Search Console sorgu/URL raporu; düşük CTR başlık/açıklama iyileştirmesi.
- [ ] Üç aylık teknik SEO taraması ve bozuk bağlantı/404 temizliği.
- [ ] Altı aylık içerik, standart ve ürün verisi güncellemesi.

## İlk uygulanacak iş

**Aşama 1:** Dinamik sitemap, robots sitemap bildirimi ve ortak canonical/meta altyapısı. Bu altyapı tamamlanmadan içerik üretimi veya reklam çalışmasına geçilmez.
