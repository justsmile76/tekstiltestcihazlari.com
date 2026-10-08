<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PRO-SER tekstil test cihazı kategorileri.">
    <title>Ürünler | PRO-SER</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#102b3f;--deep:#071e2c;--teal:#008c95;--mist:#f4f8f8;--line:#dce7e8}*{box-sizing:border-box}body{margin:0;color:var(--ink);font:400 16px/1.6 'DM Sans',Arial,sans-serif}.container{width:min(1160px,calc(100% - 40px));margin:auto}a{text-decoration:none;color:inherit}.nav{height:82px;display:flex;align-items:center;justify-content:space-between;gap:28px}.brand{font:800 1.55rem/1 Manrope;letter-spacing:-1px;color:var(--deep)}.brand span{color:var(--teal)}.brand small{display:block;margin-top:6px;color:#69808a;font:600 .56rem 'DM Sans';letter-spacing:1.8px}.links{display:flex;gap:24px;align-items:center;font-size:.88rem;font-weight:700}.links a:hover{color:var(--teal)}.button{display:inline-flex;justify-content:center;align-items:center;padding:12px 19px;border-radius:4px;background:var(--teal);color:#fff;font-size:.85rem;font-weight:700}.hero{padding:80px 0 65px;background:var(--deep);color:#fff}.eyebrow{color:#55d5cf;font-size:.75rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase}.eyebrow:before{content:'— '}h1,h2,h3{font-family:Manrope,sans-serif;line-height:1.12;margin:0}h1{max-width:700px;font-size:clamp(2.4rem,5vw,4.3rem);letter-spacing:-2.5px;margin:14px 0 18px}.hero p{max-width:620px;margin:0;color:#c9d9df;font-size:1.05rem}.categories{padding:72px 0 96px}.head{display:flex;justify-content:space-between;gap:30px;align-items:end;margin-bottom:30px}.head h2{font-size:clamp(1.8rem,3vw,2.6rem);letter-spacing:-1.5px}.head p{max-width:400px;margin:0;color:#58707b}.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.card{position:relative;display:block;min-height:200px;padding:27px;background:var(--mist);border:1px solid var(--line);border-radius:4px;transition:.2s}.card:hover{background:var(--deep);border-color:var(--deep);color:#fff;transform:translateY(-4px)}.card small{color:var(--teal);font-weight:700;letter-spacing:1px}.card h3{font-size:1.22rem;margin:40px 0 9px}.card p{color:#607781;font-size:.86rem;margin:0}.card:hover p{color:#c8dce2}.card i{position:absolute;right:24px;bottom:20px;color:var(--teal);font-style:normal;font-size:1.3rem}.empty{padding:32px;background:var(--mist);border:1px solid var(--line);border-radius:4px}.footer{padding:24px 0;background:var(--deep);color:#aebfc6;font-size:.8rem}@media(max-width:800px){.nav{height:70px}.links{gap:14px}.cards{grid-template-columns:1fr 1fr}}@media(max-width:510px){.container{width:calc(100% - 30px)}.links a:not(.button){display:none}.cards{grid-template-columns:1fr}.hero{padding:60px 0 50px}.head{display:block}.head p{margin-top:15px}}
    </style>
</head>
<body>
<header class="container nav">
    <a class="brand" href="{{ route('home') }}">PRO<span>-</span>SER<small>TEKSTİL TEST CİHAZLARI</small></a>
    <nav class="links"><a href="{{ route('products.index') }}">Ürünler</a><a href="{{ route('standards.index') }}">Standartlar</a><a href="{{ route('services') }}">Hizmetler</a><a href="{{ route('contact') }}">İletişim</a><a class="button" href="{{ route('quote.create') }}">Teklif Al</a></nav>
</header>
<main>
    <section class="hero"><div class="container"><span class="eyebrow">Ürün kategorileri</span><h1>Test ihtiyacınıza uygun cihazları keşfedin.</h1><p>Tekstil, deri ve teknik malzemeler için test süreçlerinize göre yapılandırılmış cihaz kategorileri.</p></div></section>
    <section class="container categories"><div class="head"><div><span class="eyebrow">Kategoriler</span><h2>Tüm ürün grupları</h2></div><p>İhtiyacınıza uygun kategoriyi seçerek ilgili test çözümlerini inceleyin.</p></div>
        <div class="cards">
            @forelse ($categories as $category)
                <a class="card" href="{{ route('products.category', $category->slug) }}"><small>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</small><h3>{{ $category->name_tr }}</h3>@if ($category->description_tr)<p>{{ $category->description_tr }}</p>@endif<i>↗</i></a>
            @empty
                <p class="empty">Henüz görüntülenecek aktif ürün kategorisi bulunmuyor.</p>
            @endforelse
        </div>
    </section>
</main>
<footer class="footer"><div class="container">© {{ date('Y') }} PRO-SER. Tüm hakları saklıdır.</div></footer>
</body>
</html>
