<!doctype html>
<html lang="tr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Yönetici Girişi</title></head>
<body>
<main>
    <h1>Yönetici Girişi</h1>
    <form method="post" action="{{ route('admin.login.store') }}">
        @csrf
        <label>E-posta <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
        <label>Parola <input type="password" name="password" required autocomplete="current-password"></label>
        @error('email')<p>{{ $message }}</p>@enderror
        <button type="submit">Giriş Yap</button>
    </form>
</main>
</body>
</html>
