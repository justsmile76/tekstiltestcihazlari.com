<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Models\Standard;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TexlabCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $html = Http::timeout(30)->get('https://www.texlabinstruments.com/')->throw()->body();
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        $scripts = $dom->getElementsByTagName('script');
        $catalog = null;
        $sourceScript = '';
        foreach ($scripts as $script) {
            $content = $script->textContent;
            if ($script->getAttribute('type') === 'application/ld+json' && str_contains($content, 'numberOfItems')) { $catalog = json_decode($content, true); }
            if (str_contains($content, 'const IMG_MAP')) { $sourceScript = $content; }
        }
        preg_match('/const IMG_MAP\\s*=\\s*(\\{.*?\\});/s', $sourceScript, $imageMatch);
        $imageMap = preg_replace('/,\\s*}/', '}', $imageMatch[1] ?? '{}');
        $images = json_decode($imageMap, true) ?: [];
        $categoryNames = ['Fabric Testing' => 'Kumaş Test Cihazları', 'Yarn Testing' => 'İplik Test Cihazları', 'Flammability Testing' => 'Yanmazlık Test Cihazları', 'Washing & Dyeing' => 'Yıkama & Boyama Cihazları', 'Fibre Testing' => 'Elyaf Test Cihazları', 'Carpet Testing' => 'Halı Test Cihazları', 'Universal Testing' => 'Universal Test Cihazları', 'General Laboratory' => 'Genel Laboratuvar Cihazları', 'Moisture & Climate' => 'Nem & İklim Cihazları', 'Membrane & Waterproofing' => 'Membran & Su Yalıtım Cihazları', 'Footwear & Leather' => 'Ayakkabı & Deri Test Cihazları', 'Consumables' => 'Tekstil Sarfları'];
        if (is_array($catalog['itemListElement'] ?? null)) {
            foreach ($catalog['itemListElement'] as $entry) {
                $item = $entry['item'] ?? []; $code = $item['sku'] ?? null;
                if (! $code) { continue; }
                $categoryName = $categoryNames[$item['category'] ?? ''] ?? ($item['category'] ?? 'Diğer Test Cihazları');
                $category = Category::updateOrCreate(['slug' => Str::slug($categoryName)], ['name_tr' => $categoryName, 'is_active' => true]);
                $mediaId = null;
                if (! empty($images[$code])) { $url = 'https://www.texlabinstruments.com'.$images[$code]; $mediaId = Media::updateOrCreate(['path' => $url], ['disk' => 'remote', 'filename' => basename($images[$code]), 'mime_type' => 'image/webp', 'alt_tr' => $item['alternateName'] ?? $item['name']])->id; }
                $product = Product::updateOrCreate(['code' => $code], ['cover_media_id' => $mediaId, 'name_tr' => $item['alternateName'] ?? $item['name'], 'name_en' => $item['name'] ?? null, 'slug' => Str::slug($code.'-'.($item['alternateName'] ?? $item['name'])), 'short_description_tr' => $item['description'] ?? null, 'is_active' => true, 'sort_order' => $entry['position'] ?? 0]);
                $product->categories()->syncWithoutDetaching([$category->id]);
                foreach ($item['additionalProperty'] ?? [] as $property) { $standardCode = $property['value'] ?? ''; if ($standardCode === '') continue; $standard = Standard::updateOrCreate(['code' => $standardCode], ['organization' => Str::before($standardCode, ' '), 'slug' => Str::slug($standardCode), 'is_active' => true]); $product->standards()->syncWithoutDetaching([$standard->id]); }
            }
            return;
        }
        $categoryOrder = 0;

        foreach ($xpath->query('//div[contains(concat(" ", normalize-space(@class), " "), " prod-card ")]') as $card) {
            if (! $card instanceof DOMElement) { continue; }

            $section = $this->ancestorWithClass($card, 'cat-section');
            $categoryName = $this->text($xpath, './/*[contains(concat(" ", normalize-space(@class), " "), " cat-section-title ")]', $section);
            $code = $this->text($xpath, './/*[contains(concat(" ", normalize-space(@class), " "), " pc-code ")]', $card);
            $nameTr = $this->text($xpath, './/*[contains(concat(" ", normalize-space(@class), " "), " pc-name ")]', $card);

            if (! $section || ! $categoryName || ! $code || ! $nameTr) { continue; }

            $category = Category::updateOrCreate(
                ['name_tr' => $categoryName],
                ['slug' => Str::slug($categoryName), 'is_active' => true, 'sort_order' => ++$categoryOrder],
            );
            $image = $xpath->query('.//img', $card)->item(0);
            $imageUrl = $image instanceof DOMElement ? 'https://www.texlabinstruments.com'.$image->getAttribute('src') : null;
            $mediaId = null;
            if ($imageUrl) {
                $mediaId = Media::updateOrCreate(['path' => $imageUrl], ['disk' => 'remote', 'filename' => basename(parse_url($imageUrl, PHP_URL_PATH)), 'mime_type' => 'image/webp', 'alt_tr' => $nameTr])->id;
            }
            $product = Product::updateOrCreate(
                ['code' => $code],
                ['cover_media_id' => $mediaId, 'name_tr' => $nameTr, 'name_en' => $this->text($xpath, './/*[contains(concat(" ", normalize-space(@class), " "), " pc-name-sub ")]', $card), 'slug' => Str::slug($code.'-'.$nameTr), 'short_description_tr' => $this->text($xpath, './/*[contains(concat(" ", normalize-space(@class), " "), " pc-desc ")]', $card), 'is_active' => true],
            );
            $product->categories()->syncWithoutDetaching([$category->id]);

            foreach ($xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " pc-std ")]', $card) as $standardNode) {
                $standardCode = trim($standardNode->textContent);
                if ($standardCode === '') { continue; }
                $standard = Standard::updateOrCreate(['code' => $standardCode], ['organization' => Str::before($standardCode, ' '), 'slug' => Str::slug($standardCode), 'is_active' => true]);
                $product->standards()->syncWithoutDetaching([$standard->id]);
            }
        }
    }

    private function ancestorWithClass(DOMElement $element, string $class): ?DOMElement
    {
        for ($node = $element->parentNode; $node instanceof DOMElement; $node = $node->parentNode) {
            if (str_contains(' '.$node->getAttribute('class').' ', ' '.$class.' ')) { return $node; }
        }
        return null;
    }

    private function text(DOMXPath $xpath, string $query, ?DOMElement $context): string
    {
        return $context ? trim($xpath->query($query, $context)->item(0)?->textContent ?? '') : '';
    }
}
