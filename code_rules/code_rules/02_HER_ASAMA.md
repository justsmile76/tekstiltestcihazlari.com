# Her Aşamada Uygulanacak Protokol

## 1. İncele

- `AGENTS.md`, ilgili yerel kuralları ve görevle ilişkili dosyaları okuyun.
- Mevcut davranışı, proje kapsamını ve kullanıcı isteğini doğrulayın.

## 2. Planla

- Değişikliği, etkilenecek dosyaları ve doğrulama yöntemini en fazla 5 maddede belirtin.
- Belirsizlik önemli bir karar doğuruyorsa uygulamadan önce kullanıcıdan yön isteyin.

## 3. Uygula

- En küçük çalışan değişikliği yapın.
- Projenin mevcut araçlarını ve yerleşik özelliklerini tercih edin.
- Gerekli güvenlik, doğrulama, yetkilendirme, yapılandırma ve veri değişikliklerini atlamayın.

## 4. Doğrula

1. Gerekirse mevcut hatayı veya davranışı yeniden üretin.
2. Doğrudan ilgili en küçük testi, lint'i, derlemeyi veya kontrolü çalıştırın.
3. Başarısızlıkta hata protokolünü uygulayın.
4. Uygun ve makul kapsamda ek doğrulama yapın.
5. Doğrulanamayan kısmı açıkça belirtin.

## 5. Raporla

- Yapılan değişiklik
- Değişen dosyalar
- Doğrulama sonucu
- Varsa manuel kontrol veya kalan risk
## 6. Güncelleme Kaydı

- Her projede yapılan gerçek değişiklikleri proje kökündeki `updates.txt` dosyasına ekleyin.
- `updates.txt` yoksa oluşturun; varsa mevcut içeriği koruyarak yeni kaydı dosyanın sonuna ekleyin.
- Her kayıt şu biçimde olmalıdır: `DD.MM.YYYY-HH.MM.SS -> Yapılan değişikliklerin kısa özeti. Doğrulama veya üretilen çıktı bilgisi.`