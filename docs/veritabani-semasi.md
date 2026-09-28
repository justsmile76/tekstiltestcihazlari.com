# Veritabanı Şeması

## Yönetim ve güvenlik

- `admins`: Yönetim paneli kullanıcıları, rolü ve son giriş bilgileri.
- `admin_password_resets`: Süreli ve hash'lenmiş şifre sıfırlama token'ları.
- `admin_logs`: Yönetim panelindeki önemli işlemler.

## Katalog

- `categories`: Kendi kendine bağlı alt kategori yapısı.
- `products`: Türkçe/İngilizce ürün içeriği, SEO ve yayın durumları.
- `product_categories`: Ürün-kategori çoktan çoğa ilişkisi.
- `product_specs`: Sıralanabilir teknik özellikler.
- `standards`: ISO, ASTM, AATCC gibi standartlar.
- `product_standards`: Ürün-standart çoktan çoğa ilişkisi.

## Medya ve içerik

- `media`, `product_images`, `product_documents`, `catalogs`
- `pages`, `blog_categories`, `blog_posts`

## Talepler

- `quotes`: Ürüne bağlı fiyat teklifleri.
- `contact_messages`: İletişim formu kayıtları.
- `settings`: Yönetilebilir site ayarları.

## Uygulama notu

Migration dosyaları, cPanel'de oluşturulacak ayrı MySQL/MariaDB veritabanına bağlandıktan sonra `php artisan migrate --force` ile çalıştırılacaktır. Bu komut canlı ortam için ancak bağlantı bilgileri ve yedekleme doğrulandıktan sonra kullanılacaktır.