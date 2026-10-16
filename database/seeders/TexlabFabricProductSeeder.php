<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Models\Standard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TexlabFabricProductSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'kumas-test-cihazlari')->firstOrFail();
        $products = [
            ['TXL-KMS-001','Kumaş Mukavemet Test Cihazı','Fabric Tensile Strength Tester','Kopma yükü, uzama oranı ve kopma noktası ölçümü için CRE prensipli test cihazı.','mukavemettt.webp',['ASTM D5034','ASTM D5035','ISO 13934-1']],
            ['TXL-KMS-002','Krokmetre — Sürtme Haslığı Test Cihazı','Crockmeter — Colour Fastness to Rubbing','Kuru ve yaş sürtünmede renk haslığı testi için motor tahrikli krokmetre.','krokmetre.webp',['AATCC 8','ISO 105-X12']],
            ['TXL-KMS-003','Dairesel Krokmetre (Sürtme Haslığı)','Rotary Crockmeter','Baskılı kumaşlarda döner harekette sürtünme haslığı testi.','crockmeter_rotary.webp',['ISO 105-X16','AATCC 116']],
            ['TXL-KMS-004','Elmendorf Yırtılma Test Cihazı','Elmendorf Tear Resistance Tester','Balistik sarkaç yöntemiyle yırtılma mukavemeti ölçümü.','elmendorf.webp',['ASTM D1424','ISO 13937-1']],
            ['TXL-KMS-005','Patlama Mukavemeti Test Cihazı','Bursting Strength Tester','Bilyalı sistem ile patlama mukavemeti testi; maksimum 7000 kPa.','patlatma.webp',['ASTM D3786','ISO 13938-2']],
            ['TXL-KMS-006','Boncuklanma (Pilling) Test Cihazı — ICI','ICI Pilling Box Tester','Giyim koşullarında boncuklanma ve ilmek çekme testi için iki kutulu sistem.','pilling.webp',['ASTM D3512','ISO 12945-1']],
            ['TXL-KMS-007','Martindale Aşınma ve Boncuklanma Test Cihazı','Martindale Abrasion & Pilling Tester','Aşınma ve boncuklanma testini bir arada yapan sekiz istasyonlu Martindale sistemi.','martindaleX8.webp',['ISO 12945-2','ASTM D4966']],
            ['TXL-KMS-008','Hava Geçirgenlik Test Cihazı','Air Permeability Tester','Dijital ve otomatik basınç regülasyonlu hava geçirgenliği testi.','hava_gecirgenlik.webp',['ASTM D737','ISO 9237']],
            ['TXL-KMS-009','Su Geçirmezlik Test Cihazı (Hidrostatik)','Hydrostatic Water Resistance Tester','Artan su basıncında kumaş su geçirmezliği ölçümü.','su_gecirgenlik_1.webp',['ISO 811','AATCC 127']],
            ['TXL-KMS-010','Püskürtmeli Su İticilik Cihazı','Spray Rating Tester','Kumaş yüzeyi ıslanma direnci ölçümü.','SPRAY_RATING.webp',['AATCC 22','ISO 4920']],
            ['TXL-KMS-011','Bundesmann Su İticilik Test Cihazı','Bundesmann Water Repellency Tester','Simüle yağmur koşullarında su iticilik ve absorbsiyon testi.','bundesmann.webp',['ISO 9865']],
            ['TXL-KMS-012','Su Buharı Geçirgenlik Test Cihazı (MVTR)','Water Vapour Permeability Tester (MVTR)','Tekstil materyallerinin nem buharı iletim hızı ölçümü.','SU_BUHARI_GECIRGENLIGI_TEST_CIHAZI.webp',['ISO 11092','ASTM E96']],
        ];
        foreach ($products as $index => [$code, $nameTr, $nameEn, $description, $image, $standards]) {
            $url = "https://www.texlabinstruments.com/optimized_images/webp/{$image}";
            $media = Media::updateOrCreate(['path' => $url], ['disk' => 'remote', 'filename' => $image, 'mime_type' => 'image/webp', 'alt_tr' => $nameTr]);
            $product = Product::updateOrCreate(['code' => $code], ['cover_media_id' => $media->id, 'name_tr' => $nameTr, 'name_en' => $nameEn, 'slug' => Str::slug($code . '-' . $nameTr), 'short_description_tr' => $description, 'is_active' => true, 'sort_order' => $index + 1]);
            $product->categories()->syncWithoutDetaching([$category->id]);
            foreach ($standards as $standardCode) {
                $standard = Standard::updateOrCreate(['code' => $standardCode], ['organization' => Str::before($standardCode, ' '), 'slug' => Str::slug($standardCode), 'is_active' => true]);
                $product->standards()->syncWithoutDetaching([$standard->id]);
            }
        }
    }
}
