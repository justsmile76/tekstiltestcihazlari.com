<!doctype html>
<html lang="tr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Yönetim Paneli</title></head>
<body>
<header>
    <h1>Yönetim Paneli</h1>
    <p>Hoş geldiniz, {{ $admin->name }}.</p>
    <form method="post" action="{{ route('admin.logout') }}">@csrf <button type="submit">Çıkış Yap</button></form>
</header>
<main>
    <section aria-label="Özet">
        <h2>Özet</h2>
        <ul>
            <li>Ürünler: {{ $stats['products'] }}</li>
            <li>Kategoriler: {{ $stats['categories'] }}</li>
            <li>Standartlar: {{ $stats['standards'] }}</li>
            <li>Teklifler: {{ $stats['quotes'] }}</li>
            <li>İletişim Mesajları: {{ $stats['messages'] }}</li>
        </ul>
    </section>
    <nav aria-label="Yönetim modülleri">
        <h2>Yönetim</h2>
        <ul>
            <li>Ürünler</li><li>Kategoriler</li><li>Standartlar</li><li>Medya</li><li>Teklifler</li><li>İletişim</li>
        </ul>
    </nav>
</main>
</body>
</html>
