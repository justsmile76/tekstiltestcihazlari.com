# Genel Proje Talimatları

Bu dosyayı proje kökünde tutun. Her görevde önce bu dosyayı, varsa proje durum belgesini ve görevle ilgili yerel kuralları inceleyin.

## Öncelik sırası

1. Kullanıcının açık talimatı
2. Güvenlik, gizlilik ve çalışma ortamı kuralları
3. Projeye ait `AGENTS.md`, README ve yerel kurallar
4. Bu genel paket

## Çalışma ilkeleri

- Yalnızca istenen işi ve doğrudan etkilenen dosyaları ele alın.
- Mevcut mimariyi, bağımlılıkları, adlandırmayı ve çalışma düzenini koruyun; gerekmedikçe yeniden yazım yapmayın.
- Değişiklik öncesinde ilgili kodu ve yapılandırmayı inceleyin.
- Küçük, geri alınabilir ve doğrulanabilir değişiklikleri tercih edin.
- Yeni bağımlılık, harici servis, veri şeması, migration veya erişim yetkisi gerektiren değişikliklerde zorunluluğu doğrulayın; etkisi önemliyse kullanıcıdan onay isteyin.
- Gizli bilgi, erişim anahtarı ve kişisel veriyi kodda, belgede, logda veya yanıtta paylaşmayın.
- Değişiklikten sonra işin kapsamına uygun en küçük doğrulamayı çalıştırın; yapılamayan doğrulamayı açıkça belirtin.
- Gerçek kanıt olmadan tamamlandığını söylemeyin.

## İletişim

- İnceleme veya öneri istendiyse dosya değiştirmeyin.
- Uygulama istendiyse kısa bir planla ilerleyin; kullanıcı onay şartı koymuşsa uygulamadan önce onayı bekleyin.
- Sonuçta yapılan değişikliği, etkilenen dosyaları ve doğrulamayı kısa biçimde bildirin.

## Dosya erişimi ve süreç başlatma hataları

- `CreateProcess`, `helper_unknown_error`, `setup refresh` veya dosya/klasör erişim hatalarında önce aynı salt okunur komutu basit biçimiyle yeniden deneyin.
- Hata sürerse çalışma dizinini ve komut kabuğunu açıkça belirterek tekrar deneyin. Bu aşamalarda proje dosyalarını değiştirmeyin.
- Hata sürüyorsa ve gereken işlem salt okunursa, erişilecek tam dosya/klasör yolunu ve salt okunur amacı gerekçede açıkça belirterek `require_escalated` isteyin. Bu izin mekanizması onay akışına tabidir; yetkiyi genişletmeyin.
- Yetkili deneme başarılıysa aynı görevdeki sonraki ilgili salt okunur erişimlerde de `require_escalated` kullanın; her seferinde aynı başlatma denemelerini tekrarlamayın. Başarısızsa hata mesajını, kullanılan dizini ve komutu raporlayın.
- Metin dosyalarını okurken encoding'i açıkça belirtin (tercihen UTF-8). Çıktı bozuk karakter gösteriyorsa içeriği değiştirmeden önce encoding'i doğrulayın ve uygun encoding ile yeniden okuyun.
- Salt okunur erişim aracı da aynı süreç başlatma hatasını verirse, bunu izin hatasından ayırın: alternatif yerel aracı bir kez deneyin; yine başarısızsa araç/sandbox engelini ve kanıtı raporlayın. Dosya içeriğini görmeden kural veya içerik varsaymayın.
