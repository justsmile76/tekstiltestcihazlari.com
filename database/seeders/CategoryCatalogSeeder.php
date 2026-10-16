<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoryCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_tr' => 'Elyaf Test Cihazları', 'slug' => 'elyaf-test-cihazlari', 'description_tr' => 'Elyaf mukavemeti, inceliği, ayırma ve numune hazırlama çözümleri.'],
            ['name_tr' => 'İplik Test Cihazları', 'slug' => 'iplik-test-cihazlari', 'description_tr' => 'İplik sarım, büküm, numara ve mukavemet test çözümleri.'],
            ['name_tr' => 'Kumaş Test Cihazları', 'slug' => 'kumas-test-cihazlari', 'description_tr' => 'Hava geçirgenliği, patlatma, aşınma ve mukavemet testleri.'],
            ['name_tr' => 'Yanmazlık Test Cihazları', 'slug' => 'yanmazlik-test-cihazlari', 'description_tr' => 'Malzeme ve tekstil ürünleri için yanmazlık test çözümleri.'],
            ['name_tr' => 'Halı Test Cihazları', 'slug' => 'hali-test-cihazlari', 'description_tr' => 'Halı dayanımı, aşınma ve görünüm değerlendirme çözümleri.'],
            ['name_tr' => 'Yıkama ve Boyama Test Cihazları', 'slug' => 'yikama-boyama-test-cihazlari', 'description_tr' => 'Yıkama, sürtünme, ışık ve renk haslığı test ekipmanları.'],
            ['name_tr' => 'Genel Laboratuvar Cihazları', 'slug' => 'genel-laboratuvar-cihazlari', 'description_tr' => 'Günlük laboratuvar ölçüm ve numune hazırlama cihazları.'],
            ['name_tr' => 'Ayakkabı ve Deri Test Cihazları', 'slug' => 'ayakkabi-deri-test-cihazlari', 'description_tr' => 'Deri ve ayakkabı malzemeleri için performans test çözümleri.'],
            ['name_tr' => 'Koruyucu Ekipman Test Cihazları', 'slug' => 'koruyucu-ekipman-test-cihazlari', 'description_tr' => 'Koruyucu malzemelerin güvenlik ve dayanım testleri.'],
            ['name_tr' => 'Tekstil Sarfları', 'slug' => 'tekstil-sarflari', 'description_tr' => 'Laboratuvar test süreçleri için sarf ve yardımcı malzemeler.'],
            ['name_tr' => 'Atık Arıtma ve Çevre Ölçüm', 'slug' => 'atik-aritma-cevre-olcum', 'description_tr' => 'Çevresel ölçüm ve atık arıtma süreçleri için ekipmanlar.'],
        ];

        foreach ($categories as $index => $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['is_active' => true, 'sort_order' => $index + 1],
            );
        }
    }
}
