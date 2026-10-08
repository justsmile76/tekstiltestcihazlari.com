# Hata Durumunda Yapılacaklar

1. Yalnızca bildirilen hatayı ele alın ve mümkünse yeniden üretin.
2. Hata mesajını, ilgili logu ve kök nedeni inceleyin; tahminle değişiklik yapmayın.
3. Hata ile ilişkili en az sayıda dosyayı değiştirin.
4. Hata mesajını gizlemeyin; güvenlik kontrolünü kapatmayın veya geçici bypass kullanmayın.
5. Veri kaybı, geri dönüşü zor işlem, şema geçmişi ya da dış sistem değişikliği öncesinde kullanıcıdan onay alın.
6. Önce başarısız olan doğrulamayı, sonra uygun ek testleri çalıştırın.
7. İlgisiz özellik veya düzenleme eklemeyin.
8. İki kanıtlı düzeltme denemesinden sonra sorun sürüyorsa bulguyu ve gereken bilgiyi kısa biçimde bildirin.

Kısa sonuç biçimi: kök neden, değişiklik, doğrulama ve kalan risk.

## Çalışma ortamı süreç başlatma hatası

- `CreateProcess`, `helper_unknown_error`, `setup refresh` veya benzeri süreç başlatma hatalarında önce aynı komutu en basit biçimiyle yeniden deneyin.
- Hata sürerse çalışma dizinini ve komut kabuğunu açıkça belirterek tekrar deneyin; proje dosyalarına veya koda değişiklik yapmayın.
- Sorunun sandbox/izin kaynaklı olduğu kanıtlanırsa `require_escalated` ile, kullanıcıya kısa gerekçe ve onay sorusu ile yeniden çalıştırın.
- Yetkili deneme başarılıysa sonraki ilgili komutlarda aynı güvenli yetki yaklaşımını kullanın; başarısızsa hata mesajını, kullanılan dizini ve komutu raporlayın.
