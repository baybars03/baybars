# AI Destekli Lise Kocluk Platformu

YKS odakli, lise ogrencileri icin dijital kocluk platformu. Yapay zeka destekli otomatik kocluk ve gercek koclarla birebir calisma imkani sunar.

## Teknoloji

- **Backend:** PHP 8.1+ (saf PHP, framework yok)
- **Frontend:** Tailwind CSS 3.x
- **AI:** Groq API (LLaMA 3.3 70B)
- **Video:** Jitsi Meet (embed)
- **Veritabani:** MySQL 8.0+

## Ozellikler

- AI Koc ile sohbet (Groq API entegrasyonu)
- Gercek koclarla birebir video gorusme (Jitsi Meet)
- Kisisellestirilmis ders calisma plani (AI ile otomatik olusturma)
- Mesajlasma sistemi (ogrenci-koc)
- Randevu ve takvim yonetimi
- Admin paneli (koc onaylama, kullanici yonetimi)
- Freemium model (gunluk mesaj limiti, plan limiti)

## Kullanici Rolleri

| Rol | Aciklama |
|-----|----------|
| **Ogrenci** | YKS hazirlik, AI ve gercek koc kullanimi |
| **Koc** | Ogrencilerle birebir calisma, randevu yonetimi |
| **Admin** | Platform yonetimi, koc onaylama |

## Kurulum

### Gereksinimler

- PHP 8.1+
- MySQL 8.0+
- Composer
- Node.js (Tailwind CSS build icin)

### Adimlar

```bash
# Bagimliliklari yukle
composer install
npm install

# Ortam degiskenlerini ayarla
cp .env.example .env
# .env dosyasini duzenleyin

# Veritabani olustur
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seeds.sql

# Tailwind CSS derle
npm run build:css

# Gelistirme sunucusu
php -S localhost:8000 -t public
```

### Test Hesaplari (seeds.sql ile)

| Email | Sifre | Rol |
|-------|-------|-----|
| admin@kocluk.com | password | Admin |
| ali@example.com | password | Ogrenci |
| ayse@example.com | password | Ogrenci (Premium) |
| mehmet@example.com | password | Koc |
| fatma@example.com | password | Koc |

## Dizin Yapisi

```
baybars/
├── public/           # Web root (entry point)
│   ├── index.php     # Router ve bootstrap
│   ├── css/          # Tailwind CSS
│   └── js/           # Frontend JavaScript
├── src/              # PHP kaynak kodu
│   ├── Core/         # Cekirdek siniflar (Router, DB, View, Auth)
│   ├── Controllers/  # HTTP controller'lar
│   ├── Models/       # Veritabani modelleri
│   ├── Services/     # Dis servis entegrasyonlari (Groq, Jitsi)
│   └── Middleware/   # Auth ve rol middleware
├── templates/        # PHP template dosyalari
│   ├── layouts/      # Ana layout'lar
│   ├── components/   # Yeniden kullanilabilir bilesenler
│   ├── pages/        # Sayfa template'leri
│   └── emails/       # Email template'leri
├── config/           # Yapilandirma dosyalari
├── database/         # SQL schema ve seed dosyalari
└── .env.example      # Ortam degiskenleri ornegi
```

## API Entegrasyonlari

### Groq API

AI kocluk sohbetleri ve otomatik ders plani olusturma icin Groq API kullanilir. `.env` dosyasinda `GROQ_API_KEY` tanimlanmalidir.

### Jitsi Meet

Video gorusmeler Jitsi Meet IFrame API ile embed edilir. Varsayilan olarak `meet.jit.si` public sunucusu kullanilir.

## Guvenlik

- SQL Injection korunmasi: PDO prepared statements
- XSS korunmasi: `htmlspecialchars()` output encoding
- CSRF token korunmasi
- Sifre hashleme: `password_hash()` (bcrypt)
- Session guvenlik: Secure, HttpOnly cookie flags
- Input validation: Server-side dogrulama

## Lisans

Bu proje egitim amaclidir.
