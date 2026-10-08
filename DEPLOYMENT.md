# FTP otomatik dağıtım

Yerel ayar dosyasını oluşturun:

```powershell
Copy-Item .env.deploy.local.example .env.deploy.local
```

`.env.deploy.local` içindeki FTP parolasını doldurun. Önce yalnızca değişecek dosyaları görün:

```powershell
.\deploy.ps1
```

Gerçek FTP yüklemesi:

```powershell
.\deploy.ps1 -Deploy
```

İlk başarılı manuel yüklemeden sonra oturum açıldığında otomatik izleyiciyi başlatan Windows görevi:

```powershell
.\register-deploy-task.ps1 -Register
```

İzleyiciyi mevcut oturumda doğrudan test etmek için:

```powershell
.\watch-deploy.ps1
```

Yerel `public/` dosyaları FTP köküne, Laravel dosyaları ise FTP'deki `app/` klasörüne yüklenir. `.env`, `storage`, `vendor`, testler ve yerel araç dosyaları gönderilmez.