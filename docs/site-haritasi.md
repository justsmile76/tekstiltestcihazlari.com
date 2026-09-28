# Site Haritası ve URL Kuralları

## Yayındaki Türkçe URL'ler

- `/`
- `/urunler`
- `/urunler/{kategori-slug}`
- `/urun/{urun-slug}`
- `/standartlar`
- `/standart/{standart-kodu}`
- `/hakkimizda`
- `/hizmetler`
- `/blog`
- `/blog/{yazi-slug}`
- `/iletisim`
- `/teklif-al`
- `/admin`

## URL Kuralları

- Tüm halka açık URL'ler küçük harfli ASCII slug kullanır.
- Türkçe karakterler slug içinde ASCII karşılığına dönüştürülür.
- Ürün, kategori, standart ve blog için benzersiz slug zorunludur.
- Kategori URL'si `/urunler/{kategori-slug}`, ürün URL'si `/urun/{urun-slug}` biçimindedir.
- Standart kodu URL'de küçük harfle kullanılır: `ISO 12947` -> `/standart/iso-12947`.
- Sorgu parametreli kalıcı adresler kullanılmaz.
- İngilizce URL'ler TR/EN altyapısı TASK'ında `/en/...` önekiyle ayrıca tanımlanacaktır.
- Eski indeksli URL'lerin 301 eşleme listesi canlıya geçiş öncesinde hazırlanacaktır.